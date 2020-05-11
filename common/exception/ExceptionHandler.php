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

class ExceptionHandler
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
    public function render(\Throwable $e)
    {
        $code = 500;
        $msg = '对不起,有一个特殊错误出现,请联系运营';
        $data = [];
        if ($e instanceof BaseException) {
            //自定义异常
            $code = $e->getCode();
            $msg = $e->getMessage();
            $data = $e->getData();
        }

        $log = $this->recordErrorLog($e, Logger::NOTICE);
        if (Config::instance()->load('config.app_debug')) {
            $this->printException($e, $log);
            return true;
        }
        $request = Request::instance();
        $data['request_url'] = $request->url;
        $result = [
            'code' => intval($code),
            'msg' => $msg,
            'data' => $data,
        ];
        Response::instance()->json($result);

        return true;
    }

    /**
     * 测试的时候打印异常
     * @param Exception $e
     * @param $log
     * @return bool
     */
    private function printException(\Throwable $e, $log)
    {
        $html = View::instance()->errorPage(Request::instance()->host, $log, 100);
        return Response::instance()->html($html);
    }

    /**
     * 将异常写入日志
     * @param Exception $e
     */
    private function recordErrorLog(\Throwable $e, $level)
    {
        $log = sprintf("<p style='font-size: 36px;'>%s</p>",  $e->getMessage());
        $log .= sprintf("<p style='font-size: 20px;'>%s (%s) %s</p>", $e->getFile(), $e->getLine(), "\n<br>");
        $trace = $e->getTrace();
        foreach ($trace as $key => $value) {
            if (!empty($value['file']) && !empty($value['line'])) {
                $log .= sprintf("<p style='font-size: 20px;'>%s (%s) %s</p>", $value['file'], $value['line'], "\n");
            }
        }
//        sdump($log,$trace);
        $Logger = new Logger('Exception');
        $Logger->pushHandler(new StreamHandler(APP_PATH . 'storage/logs/app.log', $level));
        $Logger->error($log);
        return $log;
    }


}
