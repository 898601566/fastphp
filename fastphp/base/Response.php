<?php

namespace fastphp\base;

/**
 * 响应类（单例）：负责最终内容的输出
 *
 * 注意：两个方法内部均为 echo + exit，调用后程序直接终止，
 * 之后的任何代码都不会执行；返回值 true 永远不可达。
 */
class Response
{
    use InstanceTrait;

    /**
     * 输出 HTML 内容并终止程序
     *
     * @param string $content 待输出内容
     * @param int    $code    HTTP 状态码，非 0 时通过 http_response_code 发送
     * @return bool 永远不会真正返回（前面已 exit）
     */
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

    /**
     * 输出 JSON 内容并终止程序
     *
     * @param mixed $content 待输出内容，JSON_UNESCAPED_UNICODE 保留中文原文
     * @param int   $code    HTTP 状态码，非 0 时通过 http_response_code 发送
     * @return bool 永远不会真正返回（前面已 exit）
     */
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
