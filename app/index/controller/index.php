<?php

namespace app\index\controller;

use app\models\Item;
use common\ArrayTest;
use common\Sort;
use fastphp\base\Controller;

class index extends Controller
{
    public function exception_handler($exception)
    {
        echo "Uncaught exception 1: ", $exception->getMessage(), "\n";
    }

    public function index($str = "hello world")
    {
        $arr = [
            "Apple", "Banana", "Orange", "Cherry", 6, 20, 300, 4000, 50000, 13132693017, 1
        ];
//        Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/107.0.0.0 Safari/537.36 NetType/WIFI MicroMessenger/7.0.20.1781(0x6700143B) WindowsWechat(0x63090719) XWEB/8391 Flue',

        the_print($_SERVER);
        the_print($arr);
        \sort($arr, SORT_STRING);
        the_print($arr);
        exit;
        return $this->navigate();
    }

    public function navigate()
    {
        $view = $this->render(__FUNCTION__);
        return $view;
    }

    public function arrayTest()
    {
        $obj = new ArrayTest();
        $obj->run();
    }

}
