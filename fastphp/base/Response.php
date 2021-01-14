<?php

namespace fastphp\base;

class Response
{
    use InstanceTrait;
    public function html($content, $code = 0)
    {
        if (!empty($code)) {
            // 发送状态码
            http_response_code($code);
        }
        echo $content;
        exit;
        return true;
    }

    public function json($content, $code = 0)
    {
        header("Content-Type:application/json; charset=utf-8;");
        if (!empty($code)) {
            // 发送状态码
            http_response_code($code);
        }
        echo json_encode($content, JSON_UNESCAPED_UNICODE);
        exit;
        return true;
    }

}
