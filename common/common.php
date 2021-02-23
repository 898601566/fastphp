<?php
/**
 *打印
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

function halt_plus($source = '')
{
    $args_num = func_num_args();
    $args = func_get_args();
    for ($i = 0; $i < $args_num - 1; $i++) {
        dump($args[$i]);
    }
    return halt($args[$i]);
}


function dump($source = '')
{
    echo "<pre>";
    var_dump($source);
    echo '<br>';
    return;
}

function halt($source = '')
{
    echo "<pre>";
    var_dump($source);
    exit;
    return;
}


function url($url, $param = [])
{
    $url_obj = \fastphp\base\Url::instance();
    $url = $url_obj->createUrl($url, $param);
    return $url;
}

/**
 * array_merge但是保留key(当索引是数字是 array_merge会重新设置索引)
 * @param array $source_arr1 数组1
 * @param string $source_arr2 数组2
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
 * @param $subject
 * @param $delimiter1
 * @param $delimiter2
 * @param $clear 是否跳过空白字符串,默认跳过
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

//css
function htmltag($tag, $style, $str)
{
    return '<' . $tag . ' style="' . $style . '">' . $str . '</' . $tag . '>';
}

/**
 * 输出多个参数内容,终止运行
 * 如果参数中有数字零,则终止运行
 * @param mixed $param
 */
function sdump($source = '')
{
    echo '<pre>';
    $exit = 1;
    $args_num = func_num_args();
    $args = func_get_args();
    for ($i = 0; $i < $args_num; $i++) {
        if (is_bool($args[$i]) || empty($args[$i])) {
            var_dump($args[$i]);
        } else {
            print_r($args[$i]);
        }
        if ($i < $args_num - 1) {
            echo '<br>====================next====================<br>';
        }
        if ($args[$i] === 0) {
            $exit = 0;
        }
    }
    if ($exit) {
//        $log = \think\facade\Log::getLog();
        if (!empty($log['sql'])) {
            echo '<br>====================sql====================<br>';
            $sql_source = $log['sql'];
            $sql = [];
            foreach ($sql_source as $key => $value) {
                if (strpos($value, 'SQL') !== FALSE) {
                    if (strpos($value, 'SHOW') === FALSE) {
                        $sql[] = preg_replace('/(\[.*\])(.+)(\[.*\])/', '$1$3$2', $value);
                    }
                }
            }
            print_r($sql);
        }
//        $file = \think\facade\Debug::getFile(true);
        if (!empty($file)) {
            echo '<br>====================file====================<br>';
            print_r($file);
        }
        echo '</pre>';
        exit(__FUNCTION__);
    }
}

function php_dump($str)
{
    $arr = explode("\n", $str);
    sdump($arr);
}

function start_pre()
{
    ob_start();
    echo "<pre>";

}

function end_pre($print = 1)
{
    echo "</pre>";
    $html_content = ob_get_clean();
    $print == 1 ? the_print($html_content) : "";
    return $html_content;
}

function sql_type_to_php_type($str)
{
    $ret = preg_replace("/.*int.*/", 'int', $str);
    $ret = preg_replace("/.*(char|text|date).*/", 'string', $ret);
    $ret = preg_replace("/.*deci.*/", 'float', $ret);
    return $ret;
}
