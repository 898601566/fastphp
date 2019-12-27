<?php

/**
 * 模拟登录
 */
//初始化变量
$cookie_file = $_SERVER['DOCUMENT_ROOT'] . '/funny/' . 666 . '.cookie';
$login_url = "http://localhost/tp5/public/index.php/front/login/index.html";
$verify_code_url = "http://localhost/tp5/public/index.php/front/login/captcha.html";
$url = "http://localhost/tp5/public/index.php/front/login/verify.html";
$url = "http://localhost/tp5/public/index.php/front/Index/index.html";
echo "正在获取COOKIE...\n";
$curl = curl_init();
$timeout = 5;
curl_setopt($curl, CURLOPT_URL, $login_url);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($curl, CURLOPT_CONNECTTIMEOUT, $timeout);
curl_setopt($curl, CURLOPT_COOKIEFILE, iconv('UTF-8', 'GBK', $cookie_file)); //获取COOKIE并存储
$contents = curl_exec($curl);
curl_close($curl);
var_dump($contents);
exit();

echo "COOKIE获取完成，正在取验证码...\n";
//取出验证码
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $verify_code_url);
curl_setopt($curl, CURLOPT_COOKIEJAR, iconv('UTF-8', 'GBK', $cookie_file));
curl_setopt($curl, CURLOPT_HEADER, 0);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
$img = curl_exec($curl);
curl_close($curl);

$fp = fopen("verifyCode.jpg", "w");
fwrite($fp, $img);
fclose($fp);
echo "验证码取出完成，正在休眠，20秒内请把验证码填入code.txt并保存\n";
//停止运行20秒
sleep(30);

echo "休眠完成，开始取验证码...\n";
$code = file_get_contents("code.txt");
echo "验证码成功取出：$code\n";
echo "正在准备模拟登录...\n";

$post = "username=25145&password=170718&captcha=$code";
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_HEADER, 0);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($curl, CURLOPT_POST, 1);
curl_setopt($curl, CURLOPT_POSTFIELDS, $post);
curl_setopt($curl, CURLOPT_COOKIEFILE, iconv('UTF-8', 'GBK', $cookie_file));
$result = curl_exec($curl);
curl_close($curl);

//这一块根据自己抓包获取到的网站上的数据来做判断
var_dump($result);
if (substr_count($result, "登录成功"))
{
    echo "登录成功\n";
}
else
{
    echo "登录失败\n";
    exit;
}