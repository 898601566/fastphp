<?php

namespace common\exception;

use fastphp\base\InstanceTrait;

use Exception;

use fastphp\base\Request;
use fastphp\base\Response;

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
    public function render(Exception $e)
    {
        if ($e instanceof BaseException) {
            //自定义异常,不记录日志
            $info = $e->getInfo();
            foreach ($info as $key => $value) {
                $this->$key = $value;
            }
        } else {
//            if (config('app_debug')) {
//                echo "<pre>";
//                var_dump([$e->getMessage()]);
//                exit;
//            }
            $this->code = 500;
            $this->msg = '对不起,有一个特殊错误出现,请联系运营';
            $this->recordErrorLog($e);
        }
        $request = Request::instance();
        $this->data['request_url'] =  $request->url;
//        $this->data['log'] = '已写入';
        $result = [
            'code' => intval($this->code),
            'msg' => $this->msg,
            'data' => $this->data,
        ];
        Response::instance()->json($result);
    }

    /**
     * 将异常写入日志
     * @param Exception $e
     */
    private function recordErrorLog(Exception $e)
    {
        $log = $e->getMessage() . "\n";
        $trace = $e->getTrace();
        foreach ($trace as $key => $value) {
            if (!empty($value['file']) && !empty($value['line'])) {
                $log .= sprintf("%s (%s) %s", $value['file'], $value['line'], "\n");
            }
        }
//        Log::error($log);
    }

}
