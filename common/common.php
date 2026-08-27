<?php

use GuzzleHttp\Client;


/**
 *打印
 *
 * @param $msg
 * @param int $red
 */
function the_print($msg, $red = 1)
{
    if (is_array($msg)) {
        echo "<pre>";
        var_export($msg);
        echo "</pre>";
    } else {
        $msg = $msg == FALSE ? 'false' : str_replace(';<br>', ";<br>", $msg);
        $red = $red ? 'red' : 'black';
        echo "<p style='font-size: 16px; color: {$red}'><b>{$msg}</b></p>";
    }
}

/**
 * 依次 dump 打印多个变量，并 halt 终止于最后一个
 *
 * @param mixed ...$source 待打印的变量（至少两个才有意义）
 * @return mixed halt 的结果（程序实际已终止）
 */
function halt_plus($source = '')
{
    $args_num = func_num_args();
    $args = func_get_args();
    for ($i = 0; $i < $args_num - 1; $i++) {
        dump($args[$i]);
    }
    return halt($args[$i]);
}


/**
 * 打印变量详情（var_dump 的 pre 美化版，不终止程序）
 *
 * @param mixed $source 待打印的变量
 */
function dump($source = '')
{
    echo "<pre>";
    var_dump($source);
    echo '<br>';
    return;
}

/**
 * 打印变量并终止程序（调试断点用）
 *
 * @param mixed $source 待打印的变量
 */
function halt($source = '')
{
    echo "<pre>";
    var_dump($source);
    exit;
    return;
}


/**
 * 生成框架路由 URL（Url::createUrl 的快捷方式）
 *
 * @param string $url   相对路径：一段为方法，两段为 控制器/方法，三段为 模块/控制器/方法
 * @param array  $param 查询参数
 * @return string 完整 URL
 */
function url($url, $param = [])
{
    $url_obj = \fastphp\base\Url::instance();
    $url = $url_obj->createUrl($url, $param);
    return $url;
}

/**
 * array_merge但是保留key(当索引是数字是 array_merge会重新设置索引)
 *
 * @param array $source_arr1 数组1
 * @param string $source_arr2 数组2
 *
 * @return array 目标数组
 */
function array_merge_plus(array $source_arr1)
{
    $args_num = func_num_args();
    $args_arr = func_get_args();
    for ($i = 1; $i < $args_num; $i++) {
        foreach ($args_arr[$i] as $key => $value) {
            $source_arr1[$key] = $value;
        }
    }
    return $source_arr1;
}

/**
 * 使用一个字符串分割另一个字符串(两次),注意'\n'和"\n"是不同的
 *
 * @param $subject
 * @param $delimiter1
 * @param $delimiter2
 * @param $clear 是否跳过空白字符串,默认跳过
 *
 * @return array
 */
function explode_double($subject, $delimiter1, $delimiter2, $clear = 1)
{
    $subject = explode($delimiter1, $subject);
    $content = [];
    foreach ($subject as $key => $value) {
        if ($clear || (!empty($value) && FALSE == preg_match('/^\s*$/', $value))) {
            $content[] = explode($delimiter2, $value);
        }
    }
    return $content;
}

/**
 * 生成带内联样式的 HTML 标签（调试输出美化用）
 *
 * @param string $tag   标签名，如 p、div
 * @param string $style 内联样式
 * @param string $str   标签内容
 * @return string 拼接后的 HTML 片段
 */
function htmltag($tag, $style, $str)
{
    return '<' . $tag . ' style="' . $style . '">' . $str . '</' . $tag . '>';
}

/**
 * 开启一段 pre 包裹的输出缓冲（与 end_pre 配对使用）
 */
function start_pre()
{
    ob_start();
    echo "<pre>";

}

/**
 * 结束 start_pre 开启的缓冲区，取出 pre 包裹的内容
 *
 * @param int $print 1 时立即输出内容，0 时仅返回
 * @return string 缓冲区中的内容
 */
function end_pre($print = 1)
{
    echo "</pre>";
    $html_content = ob_get_clean();
    $print == 1 ? the_print($html_content) : "";
    return $html_content;
}

/**
 * 追加写入文件（不存在时自动创建）
 *
 * @param string $filename 目标文件路径
 * @param string $str      追加的内容
 */
function append_file($filename, $str)
{
    $s = fopen($filename, "a");
    fwrite($s, $str);
    fclose($s);
}


/**
 * 通过本地代理发起 GET 请求并解析 JSON 响应
 *
 * 走 127.0.0.1:7890 本地代理（用于访问境外接口），跳过证书校验。
 * 注意：请求异常时 $httpRes 未赋值，后续访问会二次报错。
 *
 * @param string $url    请求地址
 * @param array|string $data 查询参数（数组自动拼接）
 * @param array  $header 附加请求头
 * @return array|false json_decode 后的数组；状态码非 200 时返回 false
 */
function proxy_get($url, $data = [], $header = [])
{
    $data = is_array($data) ? http_build_query($data) : trim($data, '&');
    if (!empty($data)) {
        $url = rtrim($url, '&') . (strpos($url, '?') === FALSE ? '?' : '&') . $data;
    }
    $url = trim($url, '&');
    $config = [
        // Base URI is used with relative requests
        'base_uri' => $url,
        // You can set any number of default request options.
        'timeout' => 60,

    ];
    if (!empty($header)) {
        $config['headers'] = $header;
    }

    $client = new Client($config);
    try {
        $httpRes = $client->get('',
            [
                'proxy' => [
                    'http' => '127.0.0.1:7890', // Use this proxy with "http"
                    'https' => '127.0.0.1:7890', // Use this proxy with "https",
                ],
                'verify' => FALSE,
            ]);
    }
    catch (\GuzzleHttp\Exception\GuzzleException $e) {
        the_print($e->getMessage());
//        sdump($e->getMessage());
    }
    if ($httpRes->getStatusCode() != 200) {
        echo __FUNCTION__ . "fail\n";
        var_dump($httpRes->getBody());
        return FALSE;
    }
    return json_decode($httpRes->getBody(), 1);
}

