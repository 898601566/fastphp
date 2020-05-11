<?php

namespace common\exception;

use fastphp\base\InstanceTrait;

use Exception;

use fastphp\base\Request;
use fastphp\base\Response;
use fastphp\base\View;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;
use fastphp\base\Config;

/*
 * 重写Handle的render方法，实现自定义异常消息
 */

class ErrorHandler
{
    use InstanceTrait;

    private $code;
    private $msg;
    private $data;

    /**
     * 渲染异常
     * @param Exception $e
     * @return \think\Response|\think\response\Json
     */
    public function render($errno, $errstr, $errfile, $errline)
    {
        ob_start();
        the_print("错误编号errno: $errno");
        the_print("错误信息errstr: $errstr", 0);
        the_print("出错文件errfile: $errfile", 0);
        the_print("出错行号errline: $errline", 0);
        $html_content = ob_get_clean();
        $html = View::instance()->errorPage(Request::instance()->host, $html_content, 999);
        return Response::instance()->html($html);
    }
}
