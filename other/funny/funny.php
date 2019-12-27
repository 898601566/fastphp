
<?php

header("Content-type:text/html;charset=utf-8");
mb_http_output('UTF-8');
class acfun
{

    public function login($user, $pwd)
    {
        echo $_SERVER['DOCUMENT_ROOT'];
        $url = 'http://www.acfun.cn/login.aspx';
        $path = $_SERVER['DOCUMENT_ROOT'] . '/funny/' . $user . '.cookie';
        $postFields = 'username=' . urlencode($user) . '&password=' . $pwd;
        $post = [
            'username' => $user,
            'password' => $pwd,
//            'captcha' => 'umss'
        ];
//        if (!is_file(iconv('UTF-8', 'GBK', $path)))
//        {
        file_put_contents(iconv('UTF-8', 'GBK', $path), '');
        $login = curl_init($url);
        curl_setopt($login, CURLOPT_HEADER, 0);
        curl_setopt($login, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($login, CURLOPT_POST, 1);
        curl_setopt($login, CURLOPT_POSTFIELDS, http_build_query($post));
        curl_setopt($login, CURLOPT_COOKIEJAR, iconv('UTF-8', 'GBK', $path));
        $output = curl_exec($login);
//            file_put_contents($path, $output);
        curl_close($login);
//        }
        return $output;
    }

    public function sign($cookieFile)
    {
        $url = 'http://www.acfun.cn/webapi/record/actions/signin';
         $post = [
            'channel' => 0,
            'date' => time()."000",
//            'captcha' => 'umss'
        ];
        $sign = curl_init($url);
        curl_setopt($sign, CURLOPT_HEADER, 0);
        curl_setopt($sign, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($sign, CURLOPT_POST, 1);
        curl_setopt($sign, CURLOPT_POSTFIELDS, http_build_query($post));
        curl_setopt($sign, CURLOPT_COOKIEFILE, iconv('UTF-8', 'GBK', $cookieFile));
        $result = curl_exec($sign);
//        var_dump(iconv('UTF-8','GBK',$result));
        curl_close($sign);
        return $result;
    }

    function get_content($url, $cookie)
    {
        $url = 'http://www.acfun.cn/webapi/record/actions/signin';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HEADER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie); //读取cookie
//         exit;
        $rs = curl_exec($ch); //执行cURL抓取页面内容
        curl_close($ch);
        return $rs;
    }

    public function test()
    {
        return "test";
    }

}

?>
