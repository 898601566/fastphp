<?php
/**
 * @param string $url get请求地址
 * @param int $httpCode 返回状态码
 * @return mixed
 */
function curl_get($url, &$httpCode = 0, $token = '')
{
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

    //不做证书校验,部署在linux环境下请改为true
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    $header = array(
        'Content-Type: application/json',
        'my-api-version:v1',
        'my-platform:pc',
        'my-dev-hash:40f9461be8166e02b2ddd55b8838d392',
    );
    if (!empty($token)) {
        $header[] = "my-u-token:$token";
    }
    curl_setopt(
        $ch, CURLOPT_HTTPHEADER, $header
    );
    $file_contents = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $file_contents;
}

$start_time = !empty($_GET['start_time']) ? $_GET['start_time'] : time();
$step = !empty($_GET['step']) ? $_GET['step'] : time();
$end_time = $start_time + $step;
$type = !empty($_GET['type']) ? $_GET['type'] : 1;
$url = "http://fang2.8.4.branch.fang-opcenter-api-v1.dev.taobeihai.com/admin_operator/finance/bean_order_to_record?type={$type}&start_time={$start_time}&end_time={$end_time}";
$toekn = 'eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJpYXQiOjE1Njg4ODMwMzEsImV4cCI6MTU3NDA2NzAzMSwic3ViIjoiMzkiLCJqdGkiOiJiN2MwMjQ0MGZjZDQ1NzBhNDVhMGQ4OTFjYmI5MjRhYiIsImV4dCI6W119.fEwdOk-8vkA-pUGqGP9Mi-j_H8vsDQBqAYbZ7olGkhE';
$http_code = 200;
$res = curl_get($url,$http_code,$toekn);
header('Content-type: text/json');
header('Content-type: application/json');
$ret = json_decode($res, true);
$ret['start_time'] = $start_time;
$ret['end_time'] = $end_time;
$ret['type'] = $type;
$ret['step'] = $step;
$ret = json_encode($ret, JSON_UNESCAPED_UNICODE);
echo $ret;
exit;
//return json_encode();
//echo "<pre>";
//var_dump([$res]);
//exit;