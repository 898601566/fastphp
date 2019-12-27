<?php

namespace app\index\controller;

use common\design_pattern\singleton\Singleton;
use fastphp\base\Controller;
use fastphp\base\Url;
//use common\design_pattern\Singleton;
class DesignPattern extends Controller
{
    public function singleton()
    {
        the_print("通过一个类的静态属性保存类的实例,通过类的静态方法获取实例,保证每次获取都是同一实例");
        $obj = Singleton::getInstance();
    }

}
