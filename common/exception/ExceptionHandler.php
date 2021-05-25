<?php

namespace common\exception;

use Exception;
use Monolog\Handler\StreamHandler;
use Monolog\Logger;

/*
 * 重写Handle的render方法，实现自定义异常消息
 */

class ExceptionHandler extends \Helper\exception\ExceptionHandler
{

    public static function render(\Throwable $e)
    {
        sdump($e);
        if (parent::render($e)) {
            if (FALSE == $e instanceof \Helper\exception\BaseException) {
                static::render($e);
            }
        }
    }

    /**
     * 将异常写入日志
     *
     * @param Exception $e
     */
    public static function recordErrorLog(\Throwable $e, $level)
    {
        $log = sprintf("<p style='font-size: 36px;'>%s</p>", $e->getMessage());
        $log .= sprintf("<p style='font-size: 20px;'>%s (%s) %s</p>", $e->getFile(), $e->getLine(), "\n<br>");
        $trace = $e->getTrace();
        foreach ($trace as $key => $value) {
            if (!empty($value['file']) && !empty($value['line'])) {
                $log .= sprintf("<p style='font-size: 20px;'>%s (%s) %s</p>", $value['file'], $value['line'], "\n");
            }
        }
        $Logger = new Logger('Exception');
        $Logger->pushHandler(new StreamHandler(APP_PATH . 'storage/logs/app.log', $level));
        $Logger->error($log);
        return $log;
    }


}
