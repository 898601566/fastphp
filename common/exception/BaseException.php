<?php

namespace common\exception;


use fastphp\base\Config;
use fastphp\base\InstanceTrait;
use fastphp\base\Request;

/**
 * Class BaseException
 * 自定义异常类的基类
 */
class BaseException extends \Helper\exception\BaseException
{

}

class SystemException extends \Helper\exception\BaseException
{
    const 模块不存在 = ['msg' => '模块不存在', 'code' => 10001,];
    const 控制器不存在 = ['msg' => '控制器不存在', 'code' => 10002,];
    const 方法不存在 = ['msg' => '方法不存在', 'code' => 10003,];

}
