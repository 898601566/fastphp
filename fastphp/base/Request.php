<?php

namespace fastphp\base;

/**
 * Class Request
 * @package fastphp\base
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

    public function init()
    {
        $this->url = '';
        $this->get = [];
        $this->config = Config::instance()->load('config');
        $this->module = $this->config['default_module'];
        $this->controller = $this->config['default_controller'];
        $this->action = $this->config['default_action'];
        $this->initMiddle();
        $this->initServer();
        $this->initHeader();
        $this->initHost();
        $this->param = [];
        $this->request = [];
        $url = $_SERVER['REQUEST_URI'];
        $url = $this->filterUrl($url);
        $this->analysisUrl($url);
    }

    /**
     * 本地项目去除project_name
     * @param $url
     * @return string|string[]|null
     */
    public function filterUrl($url)
    {
        //本地项目去除project名
        $pattern = sprintf('/%s/', $this->config['project_name']);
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
     * 初始化中间件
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
     * 初始化Header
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
     * 解析URL,分离 module  controller action
     * @get $url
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
            $this->controller = $value ? ucfirst($value) : $this->controller;
            $value = array_shift($url_arr);
            $this->action = $value ? $value : $this->action;
        }
        //斜杆参数
        $this->get = $this->formatGet($url_arr);
        $this->post = $_POST;
        $this->request = array_merge($this->get, $this->post);
    }

    /**
     * 初始化Server
     */
    public function initHost()
    {
        $this->host =
            rtrim(sprintf('//%s/%s', $_SERVER['HTTP_HOST'], Config::instance()->load('config.project_name')), '/');
    }

    /**
     * 格式化url传入参数
     * @get $source_get
     * @return mixed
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
        $input = $this->input($request_method . '.');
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
     * 获取输入数据
     * @param string $key
     * @param null $default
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
    }

    /**
     * 获取输入数据
     * @param string $key
     * @param null $default
     */
    public function request($key, $default = NULL)
    {
        $this->input($key, $default);
    }

    /**
     * 获取get数据
     * @param string $key
     * @param null $default
     */
    public function get($key = '', $default = NULL)
    {
        return isset($this->get[$key]) ? $this->get[$key] : $default;
    }

    /**
     * 获取post数据
     * @param string $key
     * @param null $default
     */
    public function post($key = '', $default = NULL)
    {
        return isset($this->post[$key]) ? $this->post[$key] : $default;
    }

}
