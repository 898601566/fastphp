<?php

namespace app\index\controller;

use common\exception\BaseException;
use common\exception\ExceptionHandler;
use common\ArrayTest;
use common\Ob;
use common\PdoExample;
use common\Sort;
use common\StringTest;
use fastphp\base\Controller;
use app\models\Item;
use fastphp\base\Url;

class DefaultFunction extends Controller
{
    public function exception_handler($exception)
    {
        echo "Uncaught exception 1: ", $exception->getMessage(), "finish script\n";
    }

    public function exceptionHandlerTest($str = "hello world")
    {
        $str = "3#";
        $str = str_replace("第", '', $str);
        $str = str_replace("栋", '#', $str);
//        echo "<pre>";
//        var_dump([$str]);
//        var_dump([PARAM_STR]);
//        var_dump([PARAM_ARRAY]);
//        exit;
        $exception = ExceptionHandler::instance();
        set_exception_handler([ExceptionHandler::instance(), 'render']);
        BaseException::instance()->throwException('Uncaught Exception');
    }

    public function stringTest()
    {
        ob_start();
        $obj = StringTest::instance();
        $obj->run();
        $html_content = ob_get_clean();
        $html = $this->_view->loadTemplate($html_content);
        $this->sendHtml($html);
    }

    public function arrayTest()
    {
        ob_start();
        $obj = ArrayTest::instance();
        $obj->run();
        $html_content = ob_get_clean();
        $html = $this->_view->loadTemplate($html_content);
        $this->sendHtml($html);
    }

    public function pdo()
    {
        ob_start();
        $obj = PdoExample::instance();
        $obj->run();
        $html_content = ob_get_clean();
        $html = $this->_view->loadTemplate($html_content);
        $this->sendHtml($html);
    }

    public function sort()
    {
        ob_start();
        $obj = Sort::instance();
        $obj->run();
        $html_content = ob_get_clean();
        $html = $this->_view->loadTemplate($html_content);
        $this->sendHtml($html);
    }

    public function ob()
    {
        $html_content = "框架要用到ob,这方面直接看源码";
        $obj = Ob::instance();
        $obj->run();
        $html = $this->_view->loadTemplate($html_content);
        $this->sendHtml($html);
    }

}
