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

        $this->navigate();
    }

    public function navigate()
    {
        echo $this->render(__FUNCTION__);
        exit;
    }

    public function arrayTest()
    {

        $obj = new ArrayTest();
        $obj->run();

    }

}
