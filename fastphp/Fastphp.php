<?php /** @noinspection PhpIncludeInspection */

namespace fastphp;

use common\exception\BaseException;
use common\exception\ExceptionHandler;
use common\exception\ErrorHandler;
use fastphp\base\Config;
use fastphp\base\InstanceTrait;
use fastphp\base\Request;
use fastphp\base\Response;


class Fastphp
{
//    use InstanceTrait;
    protected $config = null;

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
        spl_autoload_register([$this, 'loadClass']);
        //加载配置文件
        $this->config = Config::instance()->load('config.');
//      根据配置开启调试模式
        defined('APP_DEBUG') or define('APP_DEBUG', $this->config['app_debug']);
        //设置开发环境
        $this->setReporting();
//        设置数据库信息
        $this->setDbConfig();
//        设置异常处理
        set_error_handler([ErrorHandler::instance(), 'render']);
        set_exception_handler([ExceptionHandler::instance(), 'render']);
//        register_shutdown_function
    }

    public function run()
    {
//      检测敏感字符并删除(反引用一个引用字符串)
        $this->removeMagicQuotes();
//      删除自定义全局变量
        $this->unregisterGlobals();
//      处理路由
        $view = $this->route();
//      输出内容
        $return_type = $this->config['return_type'];
        if (!empty($view)) {
            Response::instance()->$return_type($view);
        }
    }

    /**
     *  配置数据库信息
     */
    public function setDbConfig()
    {
        if ($this->config['db']) {
            $db_config = $this->config['db'];
            defined('DB_HOST') or define('DB_HOST', $db_config['host']);
            defined('DB_NAME') or define('DB_NAME', $db_config['dbname']);
            defined('DB_USER') or define('DB_USER', $db_config['username']);
            defined('DB_PASS') or define('DB_PASS', $db_config['password']);
        }
    }

    /**
     *  路由处理
     */
    public function route()
    {
        $request = Request::instance();
        $request->init();
        $controller = sprintf('app\%s\controller\%s', $request->module, $request->controller);
        $module = sprintf('%sapp/%s', APP_PATH, $request->module);
        if (!is_dir($module)) {
            BaseException::instance()->throwException($module . '模块不存在');
            return null;
        }
        if (!class_exists($controller)) {
            BaseException::instance()->throwException($request->controller . '控制器不存在');
            return null;
        }
        if (!is_callable([$controller, $request->action])) {
            BaseException::instance()->throwException($request->action . '方法不存在');
            return null;
        }
        // 如果控制器和操作名存在，则实例化控制器，因为控制器对象里面
        // 还会用到控制器名和操作名，所以实例化的时候把他们俩的名称也
        // 传进去。结合Controller基类一起看
        $dispatch = new $controller($request->controller, $request->action);
        // $dispatch保存控制器实例化后的对象，我们就可以调用它的方法，
        // 也可以像方法中传入参数，以下等同于：
        // $dispatch->$request->$this->getAction($param);
        $view = call_user_func_array(array($dispatch, $request->action), $request->get);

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
     *  设置开发环境
     */
    public function setReporting()
    {
        if (APP_DEBUG == true) {
            error_reporting(E_ALL);
            ini_set('display_errors', 'ON');
        } else {
            error_reporting(E_ALL);
            ini_set('display_errors', 'Off');
            ini_set('log_errors', 'On');
        }
    }

    // 自动加载类
    public function loadClass($className)
    {

//        echo $className;
//        echo "<br>";
        $classMap = $this->classMap();
        if (isset($classMap[$className])) {
            // 包含内核文件
            $file = $classMap[$className];
        } elseif (strpos($className, '\\') !== false) {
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
     * 删除敏感字符
     * @param type $value
     * @return type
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
     * 检测敏感字符并删除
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
            'fastphp\base\Model' => CORE_PATH . '/base/Model.php',
            'fastphp\base\View' => CORE_PATH . '/base/View.php',
            'fastphp\db\PDOOBJ' => CORE_PATH . '/db/PDOOBJ.php',
            'fastphp\db\Query' => CORE_PATH . '/db/Query.php',
        ];
    }

}
