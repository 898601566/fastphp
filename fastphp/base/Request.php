<?php

namespace fastphp\base;

/**
 * Class Request
 * @package fastphp\base
 *
 * 请求上下文（单例）：承载一次请求的全部信息
 *
 * 核心职责：
 * 1. URL 解析（analysisUrl）：将 /模块/控制器/方法/key/value 拆解为路由三要素 + 斜杠参数；
 * 2. 输入获取（get/post/input/input_extract）：统一入口读取请求数据。
 *
 * 斜杠参数成对合并进 $_GET，并通过 Fastphp::route() 的 call_user_func_array
 * 作为方法参数传入 action，因此 action 形参名需与斜杠参数名一致。
 */
class Request
{
    use InstanceTrait;

    public $url;
    public $module;
    public $controller;
    public $action;
    public $get;
    public $config;
    public $param;
    public $request;
    public $header;
    public $server;
    public $host;
    public $project_name;

    public function __construct()
    {
    }

    /**
     * 初始化请求上下文（Web 模式入口，由 Fastphp::route() 调用）
     *
     * 流程：从 .env 读取默认路由兜底 → 应答 OPTIONS 预检 →
     * 采集 $_SERVER/请求头/host → 解析 REQUEST_URI 得出路由与参数。
     */
    public function init()
    {
        $this->url = '';
        $this->get = [];
        $this->module =env('app.default_module');
        $this->controller =env('app.default_controller');
        $this->action =env('app.default_action');
        $this->initMiddle();
        $this->initServer();
        $this->initHeader();
        $this->initHost();
        $this->param = [];
        $this->request = [];
        $url = str_replace("//","/",$_SERVER['REQUEST_URI']);
        $url = $this->filterUrl($url);
        $this->analysisUrl($url);
    }

    /**
     * 本地项目去除project_name
     *
     * 当应用部署在子目录（如 http://host/fastphp/index/...）时，
     * 依据 .env 的 app.project_name 配置剔除 URL 中的项目名前缀，
     * 使后续解析不受到子目录干扰。
     *
     * @param string $url 原始 URL 路径
     * @return string|string[]|null 剔除项目名后的 URL
     */
    public function filterUrl($url)
    {
        //本地项目去除project名
        $pattern = sprintf('/%s/', env('app.project_name'));
        if (preg_match($pattern, $url)) {
            $url = preg_replace($pattern, '', $url);
        } else {
            $pattern = '';
        }
        return $url;
    }

    /**
     * 初始化Server
     */
    public function initServer()
    {
        $this->server = $_SERVER;
    }

    /**
     * 初始化中间件：CORS 跨域预检应答
     *
     * OPTIONS 请求直接返回跨域许可头与成功 JSON 并终止，
     * 允许的请求头中包含自定义的 admin-token、sessionId。
     */
    public function initMiddle()
    {
        if (strtoupper($_SERVER['REQUEST_METHOD']) == "OPTIONS") {
            header('Access-Control-Allow-Origin: *');
            header('Access-Control-Allow-Credentials: true');
            header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE');
            header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, admin-token, sessionId");
            $ret_json = [
                'code' => 0,
                'msg' => 'success',
                'data' => [
                    'CrossMiddleware' => 'success'
                ]
            ];
            Response::instance()->json($ret_json);
            exit;
        }
    }

    /**
     * 初始化Header：提取请求头并统一转为小写键
     *
     * 优先使用 apache_request_headers()；不可用时（如内置服务器、Nginx+FastCGI）
     * 从 $_SERVER 的 HTTP_ 前缀项及 CONTENT_TYPE/CONTENT_LENGTH 还原。
     */
    public function initHeader()
    {
        $header = [];
        if (function_exists('apache_request_headers') && $result = apache_request_headers()) {
            $header = $result;
        } else {
            $server = $this->server;
            foreach ($server as $key => $val) {
                if (0 === strpos($key, 'HTTP_')) {
                    $key = str_replace('_', '-', strtolower(substr($key, 5)));
                    $header[$key] = $val;
                }
            }
            if (isset($server['CONTENT_TYPE'])) {
                $header['content-type'] = $server['CONTENT_TYPE'];
            }
            if (isset($server['CONTENT_LENGTH'])) {
                $header['content-length'] = $server['CONTENT_LENGTH'];
            }
        }
        $this->header = array_change_key_case($header);
    }

    /**
     * 解析URL,分离 module controller action
     *
     * 规则（/模块/控制器/方法/key1/value1/key2/value2）：
     * 1. 先截取 "?" 前的路径部分，忽略文件后缀（如 .html）；
     * 2. 依次取前三段填充 模块/控制器/方法，缺省回退到 .env 默认值；
     * 3. 剩余段两两配对解析为斜杠参数（见 formatGet）；
     * 4. param = 斜杠参数与 $_POST 的合并，供 input() 默认来源使用。
     *
     * @param string $url 已剔除项目名前缀的 URL 路径
     */
    public function analysisUrl($url)
    {
        //读取url "?"前面的部分
        $get_str = '';
        $url_arr = '';
        if (strpos($url, '?') !== FALSE) {
            $get_str = trim(strstr($url, '?'), '?');
            $url = strstr($url, '?', TRUE);
            $this->url = $_SERVER['HTTP_HOST'] . $url;
        }

        //读取url "?"前面的部分(忽略后缀)
        if (strpos($url, '.') !== FALSE) {
            $url = strstr($url, '.', TRUE);
        }
//          删除前后的“/”
        $url = trim($url, '/');
        if (!empty($url)) {
            if (strpos($url, "public") !== FALSE) {
                $url = substr($url, strpos($url, "public") + strlen("public"));
            }
//          转成数组
            $url_arr = explode('/', $url);
//            清除空值
            $url_arr = array_filter($url_arr);
            $value = array_shift($url_arr);
//            //swoole去除favicon
//            $value = $value == 'favicon' ? $this->module : $value;
            $this->module = $value ? $value : $this->module;
            $value = array_shift($url_arr);
            $this->controller = $value ? $value : $this->controller;
            $value = array_shift($url_arr);
            $this->action = $value ? $value : $this->action;
        }
        //斜杆参数
        $this->get = $this->formatGet($url_arr);
        $this->post = $_POST;
        $this->param = $this->request = array_merge($this->get, $this->post);
    }

    /**
     * 初始化 host：拼接待办 URL 的根地址（//host/项目名，供 Url::createUrl 使用）
     */
    public function initHost()
    {
        $this->host =
            rtrim(sprintf('//%s/%s', $_SERVER['HTTP_HOST'], env('app.project_name'), '/'));
    }

    /**
     * 格式化url传入参数：斜杠参数成对转关联数组
     *
     * 段序为奇数的作为键、偶数的作为值（/id/5 → ['id' => 5]），
     * 结果与 $_GET 合并后写回超全局变量。
     *
     * @param array $source_get URL 解析后剩余的参数段
     * @return array 合并后的 $_GET
     */
    public function formatGet($source_get)
    {
        if (!empty($source_get) && is_array($source_get)) {
//            斜杆参数的形式
            $get_count = count($source_get);
            for ($i = 0; $i < $get_count; $i++) {
                if ($i % 2 == 0) {
                    $value = empty($source_get[$i + 1]) ? '' : $source_get[$i + 1];
                    $this->get[$source_get[$i]] = $value;
                }
            }
        }
        $_GET = array_merge($this->get, $_GET);
        return $_GET;
    }

    /**
     * 按照规则(默认值,部分提取)返回request数组
     * @param Array $rule 数组
     * <br>['field'=>'default_value']
     * @param string $request_method 获取方式 get,post,param(默认)
     * @return Array
     */
    public function input_extract($rule, $request_method = '')
    {
        $ret = [];
        $input = $this->input(empty($request_method) ? '' : $request_method . '.');
        foreach ($rule as $key => $value) {
            if (!is_numeric($key) && isset($input[$key])) {
                $ret[$key] = $input[$key];
            } else {
                $ret[$key] = $value;
            }
        }
        return $ret;
    }

    /**
     * 获取输入数据（按来源前缀取整组数据）
     *
     * 注意：本方法按 "get.xxx" 前缀返回对应的整组数组，$key 与 $default
     * 参数当前未被真正使用（不按键取值、不应用默认值）。
     *
     * @param string $key    来源前缀，如 'get'、'post'、'param'，留空默认 param
     * @param null   $default 未使用
     * @return array 对应来源的数据集合
     */
    public function input($key = '', $default = NULL)
    {
        if ($pos = strpos($key, '.')) {
            // 指定参数来源
            $method = substr($key, 0, $pos);
            if (in_array($method, [
                'get', 'post', 'put', 'patch', 'delete', 'route', 'param', 'request', 'session', 'cookie', 'server',
                'env', 'path', 'file'
            ])) {
                $key = substr($key, $pos + 1);
            } else {
                $method = 'param';
            }
        } else {
            // 默认为自动判断
            $method = 'param';
        }
        return $this->$method;
    }

    /**
     * 获取输入数据（历史遗留：缺少 return，调用不会得到返回值，请改用 input/get/post）
     *
     * @param string $key
     * @param null   $default
     */
    public function request($key, $default = NULL)
    {
        $this->input($key, $default);
    }

    /**
     * 获取get数据：按键取斜杠参数与查询字符串合并后的值
     *
     * @param string $key      键名，留空不推荐（返回 null）
     * @param mixed  $default  键不存在时的默认值
     * @return mixed
     */
    public function get($key = '', $default = NULL)
    {
        return isset($this->get[$key]) ? $this->get[$key] : $default;
    }

    /**
     * 获取post数据：按键取表单数据
     *
     * @param string $key     键名，留空不推荐（返回 null）
     * @param mixed  $default 键不存在时的默认值
     * @return mixed
     */
    public function post($key = '', $default = NULL)
    {
        return isset($this->post[$key]) ? $this->post[$key] : $default;
    }

}
