<?php /** @noinspection PhpIncludeInspection */

namespace fastphp;

use common\exception\BaseException;
use common\exception\ErrorHandler;
use common\exception\ExceptionHandler;
use common\exception\SystemException;
use Dotenv\Dotenv;
use fastphp\base\Request;
use fastphp\base\Response;
use Helper\EnvHelper;
use model\PDOOBJ;


/**
 * 框架引导类
 *
 * 职责分为两个阶段：
 * 1. 构造阶段（__construct）：加载 Composer 自动加载与公共函数、解析 .env 环境配置、
 *    设置错误报告级别、初始化数据库连接参数、注册全局错误/异常处理器；
 * 2. 运行阶段（run）：清理遗留全局状态后进行路由分发，将控制器返回值交给 Response 输出。
 *
 * 使用方式见入口文件 index.php：
 *   echo (new fastphp\Fastphp($config))->run();
 */
class Fastphp
{
//    use InstanceTrait;

    /**
     * @var array|null 框架配置（入口传入的配置已迁移至 .env，此属性当前未实际使用）
     */
    protected $config = NULL;

    /**
     * 构造方法：完成框架启动前的全部初始化工作
     *
     * 注意：入口 index.php 虽以 new Fastphp($config) 形式传入配置数组，
     * 但本方法未声明参数（PHP 会静默忽略多余实参），配置实际统一从 .env 读取。
     */
    public function __construct()
    {
//        设置核心目录
        defined('CORE_PATH') or define('CORE_PATH', __DIR__);
//        设置应用目录
        defined('APP_PATH') or define('APP_PATH', __DIR__ . '/../');
        //composer加载类
        require_once(APP_PATH . 'vendor/autoload.php');
        //加载公共文件
        require_once(APP_PATH . 'common/common.php');
//        SPL Autoload
        //加载配置文件
        $dotenv = EnvHelper::instance()->load(APP_PATH . ".env");
//      根据配置开启调试模式
        defined('APP_DEBUG') or define('APP_DEBUG', env('app.app_debug'));
        //设置开发环境测试/正式
        $this->setReporting();

        //设置PDO连接数据库信息
        PDOOBJ::setConfig(env('database.host'),
            env('database.dbname'),
            env('database.username'),
            env('database.password'));
//        设置错误处理
        set_error_handler([ErrorHandler::class, 'render']);
//        设置异常处理
        set_exception_handler([ExceptionHandler::class, 'render']);
//        载入环境文件
    }

    /**
     * 应用运行入口
     *
     * @param int   $argc 命令行参数个数（CLI 模式传入，Web 模式为 0）
     * @param array $argv 命令行参数，$argv[1..3] 依次为：模块/控制器/方法
     * @return void 响应内容由 Response 直接输出（内部 echo + exit）
     */
    public function run($argc = 0, $argv = [])
    {
//      检测敏感字符并删除(反引用一个引用字符串)
        $this->removeMagicQuotes();
//      删除自定义全局变量
        $this->unregisterGlobals();
//      处理路由
        $view = $this->route($argc, $argv);
//      输出内容
        $return_type = env('app.return_type');
        if (!empty($view)) {
            Response::instance()->$return_type($view);
        }
    }

    /**
     *  路由处理：解析请求 → 校验 → 实例化控制器并调用对应方法
     *
     * 支持两种入口：
     * - Web：Request::init() 从 $_SERVER['REQUEST_URI'] 解析出 模块/控制器/方法 与斜杠参数
     * - CLI：$argv[1..3] 直接指定 模块/控制器/方法，GET 参数置空
     *
     * 校验失败（模块目录/控制器类/方法不存在）时抛出 SystemException 中文常量异常。
     *
     * @param int   $argc 命令行参数个数
     * @param array $argv 命令行参数
     * @return mixed 控制器方法的返回值（通常为渲染后的视图字符串）
     */
    public function route($argc, $argv)
    {
        $request = Request::instance();

        if (!empty($argc) && !empty($argv)) {
            $request->module = $argv[1];
            $request->controller = $argv[2];
            $request->action = $argv[3];
            $request->get = [];
        } else {
            $request->init();
        }

        $controller = sprintf('app\%s\controller\%s', $request->module, $request->controller);
        $module = sprintf('%s/app/%s', APP_PATH, $request->module);
//        var_dump($argv,111);
//        var_dump($module, $controller, $request->action);
//        exit;
        if (!is_dir($module)) {
            BaseException::throwException(SystemException::模块不存在);
            return NULL;
        }
        if (!class_exists($controller)) {
            BaseException::throwException(SystemException::控制器不存在);
            return NULL;
        }
        if (!is_callable([$controller, $request->action])) {
            BaseException::throwException(SystemException::方法不存在);
            return NULL;
        }

        // 如果控制器和操作名存在，则实例化控制器，因为控制器对象里面
        // 还会用到控制器名和操作名，所以实例化的时候把他们俩的名称也
        // 传进去。结合Controller基类一起看
        $dispatch = new $controller($request->controller, $request->action);
        // $dispatch保存控制器实例化后的对象，我们就可以调用它的方法，
        // 也可以像方法中传入参数，以下等同于：
        // $dispatch->$request->$this->getAction($param);
        $view = call_user_func_array([$dispatch, $request->action], $request->get);
        return $view;
    }


    /**
     * 检测自定义全局变量并移除。因为 register_globals 已经弃用，如果
     * 已经弃用的 register_globals 指令被设置为 on，那么局部变量也将
     * 在脚本的全局作用域中可用。 例如， $_POST['foo'] 也将以 $foo 的
     * 形式存在，这样写是不好的实现，会影响代码中的其他变量。 相关信息，
     * 参考: http://php.net/manual/zh/faq.using.php#faq.register-globals
     */
    public function unregisterGlobals()
    {
        if (ini_get('register_globals')) {
            $array = ['_SESSION', '_POST', '_GET', '_COOKIE', '_REQUEST', '_SERVER', '_ENV', '_FILES'];
            foreach ($array as $key => $value) {
                foreach ($GLOBALS[$value] as $key => $value1) {
                    if ($value1 === $GLOBALS[$key]) {
                        unset($GLOBALS[$key]);
                    }
                }
            }
        }
    }

    /**
     *  设置开发环境：根据 APP_DEBUG 决定错误展示方式
     *
     * 调试模式：错误直接输出到页面，便于开发排查；
     * 生产模式：关闭页面展示，改为写入错误日志。
     */
    public function setReporting()
    {

        if (APP_DEBUG == TRUE) {
            error_reporting(E_ALL);
            ini_set('display_errors', 'ON');
        } else {
            error_reporting(E_ALL);
            ini_set('display_errors', 'Off');
            ini_set('log_errors', 'On');
        }

    }

    /**
     * 自动加载类（历史遗留，当前未被启用）
     *
     * Composer 的 PSR-4 自动加载已完全接管类加载（见 composer.json 的 autoload 配置），
     * 本方法与 classMap() 仅作保留参考，无 spl_autoload_register 注册调用。
     *
     * @param string $className 含命名空间的完整类名
     */
    public function loadClass($className)
    {
//        echo $className;
//        echo "<br>";
//        echo "<br>";
        $classMap = $this->classMap();
        if (isset($classMap[$className])) {
            // 包含内核文件
            $file = $classMap[$className];
        } elseif (strpos($className, '\\') !== FALSE) {
            // 包含应用（application目录）文件
            $file = APP_PATH . str_replace('\\', '/', $className) . '.php';
//            echo $file;
//            echo "<br>";
            if (!is_file($file)) {
                return;
            }
        } else {
            return;
        }

        include_once $file;
        // 这里可以加入判断，如果名为$className的类、接口或者性状不存在，则在调试模式下抛出错误
    }

    /**
     * 递归删除敏感字符（反转义）
     *
     * 注意：数组分支存在历史缺陷——循环内赋值目标写成了局部变量 $value 而非 $source，
     * 且缺少 return，数组入参不会被实际处理；所幸 magic_quotes 机制已在 PHP 5.4 移除，
     * 上游 removeMagicQuotes() 亦为空实现，本方法当前不会被调用。
     *
     * @param string|array $source 待处理的字符串或数组
     * @return string|array|null 处理后的数据
     */
    public function stripSlashesDeep($source)
    {
        if (is_array($source)) {
            foreach ($source as $key => $value) {
                $value[$key] = stripSlashesDeep($value);
            }
        } else {
            return $source = stripslashes($source);
        }
    }

    /**
     * 检测敏感字符并删除（空实现）
     *
     * magic_quotes_gpc 已在 PHP 5.4.0 移除，无需再处理，保留方法壳以兼容旧调用链。
     */
    public function removeMagicQuotes()
    {
//        if (get_magic_quotes_gpc()) {
//            $_GET = !empty($_GET) ? $this->stripSlashesDeep($_GET) : '';
//            $_POST = !empty($_POST) ? $this->stripSlashesDeep($_POST) : '';
//            $_REQUEST = !empty($_REQUEST) ? $this->stripSlashesDeep($_REQUEST) : '';
//            $_COOKIE = !empty($_COOKIE) ? $this->stripSlashesDeep($_COOKIE) : '';
//            $_SESSION = !empty($_SESSION) ? $this->stripSlashesDeep($_SESSION) : '';
//        }
    }

    /**
     * 内核文件命名空间映射关系
     */
    protected function classMap()
    {
        return [
            'fastphp\base\Controller' => CORE_PATH . '/base/Controller.php',
            'fastphp\base\View' => CORE_PATH . '/base/View.php',
        ];
    }

}
