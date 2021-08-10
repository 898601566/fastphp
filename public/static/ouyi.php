<?php
error_reporting(E_ALL);
ini_set('display_errors', 'ON');
define("DATA_URL", "https://www.ouyi.cc/priapi/v5/market/candles");
define("LIMIT", "60");
define("SIZE", "200");
define("HISTORY", TRUE);
define("WEIXIN", FALSE);
define("EMAIL", TRUE);
define("CYCLE", ['1W']);
define("BI", [
//    'UNI-USDT',
//    'BTC-USDT',
//    'ETC-USDT',
//    'BCH-USDT',
//    'FIL-USDT',
//    'LINK-USDT',
    'DOGE-USDT',
//    'ETH-USDT',
//    'EOS-USDT',
//    'THETA-USDT',
//    'LTC-USDT',
//    'DOT-USDT',
//    'ADA-USDT',
//    'EGLD-USDT',
//    'TRX-USDT',
//    'XLM-USDT',
//    'XRP-USDT',
//    'OKB-USDT',
//    'GRT-USDT',
//    'IOTA-USDT',
//    'BSV-USDT',

    //        'BNB-USDT',
    //        'O3-USDT',
    //'CSPR-USDT',
]);

/**
 * 打印
 *
 * @param $event
 * @param $context
 * @param $msg
 *
 * @return bool|mixed
 */
function responce($event, $context, $msg)
{
    if (is_numeric($event) && is_numeric($context)) {
        return json(['code' => 0, 'msg' => $msg]);
    } else {
        return $msg;
    }

}

/**
 * json格式返回
 *
 * @param array $response
 * @param int $code
 *
 * @return bool
 */
function json(array $response, $code = 0)
{
    header("Content-Type:application/json; charset=utf-8;");
    if (!empty($code)) {
        // 发送状态码
        http_response_code($code);
    }
    echo json_encode($response, JSON_UNESCAPED_UNICODE);
    exit;
    return TRUE;
}


/**
 * @param string $url get请求地址
 * @param int $httpCode 返回状态码
 *
 * @return mixed
 */
function curlGet($url, array $data = [], &$httpCode = 0)
{
    $data = is_array($data) ? http_build_query($data) : trim($data, '&');
    $url = rtrim($url, '&') . (strpos($url, '?') === FALSE ? '?' : '&') . $data;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);

    //不做证书校验,部署在linux环境下请改为true
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, TRUE);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    $file_contents = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return $file_contents;
}

/**
 * @param string $url post请求地址
 * @param array $params
 * @param array $header
 *
 * @return mixed
 */
function curlPost($url, array $params = [], $header = [])
{
    $data_string = json_encode($params);
    $ch = curl_init();
//   设置url
    curl_setopt($ch, CURLOPT_URL, $url);
//    移除返回的头信息
    curl_setopt($ch, CURLOPT_HEADER, 0);
//    信息以字符串返回
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//    在尝试连接时等待的秒数
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
//    请求类型,true为post
    curl_setopt($ch, CURLOPT_POST, 1);
//    证书校验
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, TRUE);
//    传送数据
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data_string);
//    设置 HTTP 头字段的数组
    if (empty($header['Content-Type'])) {
        $header['Content-Type'] = 'Content-Type:application/json';
    }
    foreach ($header as $key => $value) {
        $header[$key] = "$key:$value";
    }
    curl_setopt(
        $ch, CURLOPT_HTTPHEADER, $header
    );
    $data = curl_exec($ch);
    curl_close($ch);
    return ($data);
}

/**
 * 打印数据并结束
 *
 * @param ...$param
 */
function sdump(...$param)
{
    echo "<pre>";
    foreach ($param as $value) {
        var_export($value);
        echo "<br>\n";
    }
    exit;
}

/**
 * 获取数据
 *
 * @param $data
 *
 * @return mixed|void
 */
function get_data($data)
{
    $search_res = curlGet(DATA_URL, $data);
    if (!empty($search_res)) {
        $search_res = json_decode($search_res, 1);
        if (isset($search_res['code']) && $search_res['code'] == 0) {
            return $search_res;
        } else {
            echo "<pre>";
            var_dump($search_res);
//            exit;
        }
    }
}

/**
 * 发送提醒
 *
 * @param $title
 * @param $content
 *
 * @return mixed|void
 */
function send_notice($title, $content)
{
    $send_url =
        "http://pushplus.hxtrip.com/send";
    $res = curlPost($send_url, [
        'token' => '2b81a709f67a42b592de14b7131173f2',
        'title' => "$title",
        'content' => $content,
        'template' => 'json',
    ]);
    if (!empty($res)) {
        return $res;
    } else {
        var_dump($res);
        exit;
    }
}

/**
 * 返回某周的开始
 *
 * @param string $timestamp
 * @param int $ret_date //1返回日期,2返回时间戳
 *
 * @return string
 */
function week($timestamp, $ret_date = 1)
{
    [$y, $m, $d, $w] = explode('-', date('Y-m-d-w', $timestamp));
    if ($w == 0) {
        $w = 7;
    }
    //修正周日的问题
    $week_start_time = mktime(0, 0, 0, $m, $d - $w + 1, $y);
    return $week_start_time;
}

/**
 * 获取检测机会
 *
 * @param $timestamp 时间戳(毫秒)
 * @param $bar 时间周期
 * @param $instid 币种
 *
 * @return bool|void
 */
function checkDateOpportunity($timestamp, $bar, $instid)
{
    $translate = [
        '1' => '开',
        '2' => '高',
        '3' => '低',
        '4' => '收',
    ];
    $search_res = get_data([
        'instId' => $instid,
        'limit' => LIMIT,
        'bar' => $bar,
        't' => $timestamp,
    ]);
    $timestamp_week = week($timestamp / 1000);
    //返回结果按日期倒序,前面的数据是日期较新
    if (!empty($search_res['data'])) {
        foreach ($search_res['data'] as $key => $value) {
            if ($value[0] > $timestamp) {
                unset($search_res['data'][$key]);
            }
        }
        $title = analysis($search_res['data'], $instid);
        foreach ($title as $time => $value) {
            $time /= 1000;
            if (HISTORY) {
                $GLOBALS['mail_content'] .= date("Y-m-d", $time) . " " . $value . "<br>";
            } else {
                if ($timestamp_week == $time) {
                    $GLOBALS['mail_content'] .= $value . "<br>";
                }
            }
        }
    }
}

/**
 * 分析数据
 *
 * @param $market_data
 *
 * @return bool|void
 */
function analysis($marketData, $instid)
{
    $ma5_value = [];
    $ma10_value = [];
    $ma5 = [];
    $ma10 = [];
    if (!empty($marketData)) {
        //初始化
        foreach ($marketData as $key => $value) {
            $ma10_value[$value[0]] = [];
            $ma5_value[$value[0]] = [];
        }
        //根据日期写入均线数据
        foreach ($marketData as $value) {
            foreach ($ma5_value as $timestamp => $item) {
                if ($timestamp >= $value[0] && count($ma5_value[$timestamp]) < 5) {
                    $ma5_value[$timestamp][] = $value[4];
                }
            }
            foreach ($ma10_value as $timestamp => $item) {
                if ($timestamp >= $value[0] && count($ma10_value[$timestamp]) < 10) {
                    $ma10_value[$timestamp][] = $value[4];
                }
            }
        }
        //清理无效数据
        foreach ($ma10_value as $timestamp => $item) {
            if (count($ma10_value[$timestamp]) < 10) {
                unset($ma10_value[$timestamp]);
                unset($ma5_value[$timestamp]);
            } else {
                $ma5[$timestamp] = array_sum($ma5_value[$timestamp]) / 5;
                $ma10[$timestamp] = array_sum($ma10_value[$timestamp]) / 10;
            }
        }

        //计算平均线值
        foreach ($ma10_value as $timestamp => $item) {
            if (count($ma10_value[$timestamp]) < 10) {
                unset($ma10_value[$timestamp]);
                unset($ma5_value[$timestamp]);
            } else {
                $ma5[$timestamp] = array_sum($ma5_value[$timestamp]) / 5;
                $ma10[$timestamp] = array_sum($ma10_value[$timestamp]) / 10;
            }
        }
        //计算$instid的最终走向
        $pre_timestamp = '';
        $title = [];
        $ma10 = array_reverse($ma10, TRUE);
        $ma5 = array_reverse($ma5, TRUE);
        foreach ($ma10 as $timestamp => $item) {
            if (!empty($pre_timestamp)) {
                //最小差值
                $minDifference = ($ma5[$timestamp] + $ma5[$pre_timestamp] + $ma10[$timestamp] + $ma10[$pre_timestamp]) /
                                 (4 * SIZE);
                //五日平均线和十日平均线黄金交叉
                if ($ma5[$timestamp] <= $ma10[$timestamp] + $minDifference &&
                    $ma5[$timestamp] >= $ma10[$timestamp] - $minDifference) {
                    if ($ma5[$timestamp] > $ma5[$pre_timestamp]) {
                        $title[$timestamp] = '注意了' . $instid . ',大概率拉升,可以考虑建仓了';
                    } else {
                        $title[$timestamp] = '注意了' . $instid . ',大概率下跌,先稳一波,出点货';
                    }
                } elseif ($ma5[$pre_timestamp] >= $ma10[$pre_timestamp]
                          && $ma10[$timestamp] >= $ma5[$timestamp]) {
                    $title[$timestamp] = '注意了' . $instid . ',大概率下跌,先稳一波,出点货';
                } elseif ($ma5[$pre_timestamp] >= $ma10[$pre_timestamp]
                          && $ma10[$timestamp] >= $ma5[$timestamp]) {
                    $title[$timestamp] = '注意了' . $instid . ',大概率上升,先稳一波,出点货';
                } else {
                    //五日平均线走缓
                    if ($ma5[$timestamp] <= $ma5[$pre_timestamp] + $minDifference &&
                        $ma5[$timestamp] >= $ma5[$pre_timestamp] - $minDifference) {
                        //十日ma在五日ma上方
                        if ($ma10[$timestamp] >= $ma5[$timestamp]) {
                            $title[$timestamp] = '市场波动' . $instid . ',考虑分批加仓';
                        } else {
                            $title[$timestamp] = '市场波动' . $instid . ',考虑分批减仓';
                        }
                    } else {
                        //五日平均线走陡峭
                        if ($ma5[$timestamp] - $ma5[$pre_timestamp] >= $minDifference * 10) {
                            $title[$timestamp] = '市场波动' . $instid . ',考虑分批加仓';
                        }
                    }
                }
            }
            $pre_timestamp = $timestamp;
        }
    }
    return $title;
}

/**
 * 主体
 *
 * @param $event
 * @param $context
 *
 * @return bool|mixed
 */
function main_handler($event, $context)
{

//    var_dump($event);
//    var_dump($context);
    $instids = BI;
    $bars = CYCLE;
    $time = time();
    $GLOBALS['mail_content'] = date("Y-m-d", $time) . '<br>';
    foreach ($instids as $instid) {
        foreach ($bars as $bar) {
            checkDateOpportunity($time . '000', $bar, $instid);
            usleep(100000);
        }
    }
    if (WEIXIN) {
        @send_notice("区块链革命", $GLOBALS['mail_content']);
    }
    if (EMAIL) {
        $mailAdds = [
            "898601566@qq.com",
            //        "1607262438@qq.com",
        ];
        foreach ($mailAdds as $value) {
            @curlGet("https://api.qzone.work/api/send.mail?user=85753328@qq.com&pass=arxyzvxhgqfybidg&to=$value&title=区块链革命&content={$GLOBALS['mail_content']}&name=Sin");
        }
    }
    return responce($event, $context, $GLOBALS['mail_content']);
}

//0 */10 8-23 * * * *
main_handler(1, 1);
?>
