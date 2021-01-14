<?php

namespace app\index\controller;

use common\ArrayTest;
use fastphp\base\Controller;
use app\models\Item;


class Index extends Controller
{
    public function exception_handler($exception)
    {
        echo "Uncaught exception 1: ", $exception->getMessage(), "\n";
    }

    public function index($str = "hello world")
    {
       return $this->navigate();
    }

    public function navigate()
    {
//        $a = true;
//        if ($a) {
//            echo "true";
//        } else labelaa: {
//        echo "false";
//    }
        $view = $this->render(__FUNCTION__);
//        echo "<pre>";
//        var_dump([$view]);
//        exit;
        return $view;
//        return null;
    }

    public function arrayTest()
    {

        $obj = new ArrayTest();
        $obj->run();

    }

}
