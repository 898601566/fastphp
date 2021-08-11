<?php
error_reporting(E_ALL);
ini_set('display_errors', 'ON');
define("DATA_URL", "https://www.ouyi.cc/priapi/v5/market/candles");
define("LIMIT", "100");
define("SIZE", "200");
define("HISTORY", FALSE);
define("WEIXIN", TRUE);
define("DINGDING", TRUE);
define("EMAIL", TRUE);
define("CYCLE", ['1W']);
define("TIME", time());
define("BI", [
    '1INCH-USDT',
    'ADA-USDT',
    'ALGO-USDT',
    'ATOM-USDT',
    'BCH-USDT',
    'BSV-USDT',
    'BTC-USDT',
    'BTT-USDT',
    'CRV-USDT',
    'DASH-USDT',
    'DOGE-USDT',
    'DOT-USDT',
    'EOS-USDT',
    'EGLD-USDT',//币安
    'ETC-USDT',
    'ETH-USDT',
    'FIL-USDT',//币安
    'GRT-USDT',
    'IOST-USDT',
    'IOTA-USDT',
    'KNC-USDT',
    'KSM-USDT',
    'LINK-USDT',
    'LTC-USDT',
    'ONT-USDT',
    'OKB-USDT',
    'QTUM-USDT',
    'SUSHI-USDT',
    'THETA-USDT',
    'TRX-USDT',
    'UNI-USDT',
    'XLM-USDT',
    'XMR-USDT',
    'XRP-USDT',
    'XTZ-USDT',
    'YFII-USDT',
    'YFI-USDT',
    'CSPR-USDT',//欧逼

    //        'BNB-USDT',
    //        'O3-USDT',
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
        $header['Content-Type'] = 'application/json';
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
            var_dump($data);
            var_dump($search_res);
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
    $timestamp_week .= '000';
    //返回结果按日期倒序,前面的数据是日期较新
    if (!empty($search_res['data'])) {
        foreach ($search_res['data'] as $key => $value) {
            if ($value[0] > $timestamp) {
                unset($search_res['data'][$key]);
            }
        }
        $title = analysis($search_res['data'], $instid);

        foreach ($title as $time => $value) {
            if (HISTORY) {
                $GLOBALS['html_content'] .= date("Y-m-d", $time) . " " . $value . "<br>";
            } else {
                if ($timestamp_week == $time) {
                    $GLOBALS['html_content'] .= '<tr>';
                    $hight_percentage =
                        round($GLOBALS['now_price'][$time][$instid] /
                              $GLOBALS['hight_price'][$instid] * 100, 2);
                    $now_price = $GLOBALS['now_price'][$time][$instid];
                    $recommend_price = $GLOBALS['recommend_price'][$time][$instid];
                    $recommend_percentage =
                        round($now_price /
                              $recommend_price * 100, 2);
                    $suggest = $now_price <= $recommend_price ? "买它," : '';
                    $buyPoint = round(($recommend_percentage * 2 + $hight_percentage) / 3, 2);
                    $GLOBALS['html_content'] .= "<td>{$GLOBALS['bi_suggest'][$time][$instid]}</td>"
                                                . "<td>{$now_price}</td>"
                                                . "<td>{$recommend_price}</td>"
                                                . "<td>{$buyPoint}%</td>";
                    $GLOBALS['text_content'] .= "- {$suggest}"
                                                . "{$GLOBALS['bi_suggest'][$time][$instid]}"
                                                . ",最高价格:{$GLOBALS['hight_price'][$instid]}"
                                                . ",现在价格:{$now_price}"
                                                . ",建议价格:{$recommend_price}"
                                                . ",现在价格/最高价格:{$hight_percentage}%"
                                                . ",现在价格/建议价格:{$recommend_percentage}%"
                                                . ",买点:{$buyPoint}%\n";
                    $GLOBALS['html_content'] .= '</tr>';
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
            //写入价格数据
            $GLOBALS['hight_price'][$instid] = $GLOBALS['hight_price'][$instid] ?? 0;
            $GLOBALS['hight_price'][$instid] =
                $value[2] >= $GLOBALS['hight_price'][$instid] ? $value[2] : $GLOBALS['hight_price'][$instid];
            $GLOBALS['now_price'][$value[0]][$instid] = $value[4];
            $GLOBALS['recommend_price'][$value[0]][$instid] = $value[3] * 1.05;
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
                //计算最小差值
                $minDifference = ($ma5[$timestamp] + $ma5[$pre_timestamp] + $ma10[$timestamp] + $ma10[$pre_timestamp]) /
                                 (4 * SIZE);
                $score = 0;
                $goldenCrossFlag = FALSE;
                $ma10Flag = FALSE;
                $ma5Flag = FALSE;

                if ($ma5[$timestamp] > $ma5[$pre_timestamp] + $minDifference * 10) {
                    //五日平均线快速拉升
                    $score += $ma5Flag ? 0 : 0.15;
                    $ma5Flag = TRUE;
                } elseif ($ma5[$timestamp] + $minDifference * 10 < $ma5[$pre_timestamp]) {
                    //五日平均线快速下跌
                    $score -= $ma5Flag ? 0 : 0.15;
                    $ma5Flag = TRUE;
                } else {

                }
                if ($ma5[$timestamp] > $ma5[$pre_timestamp]) {
                    //五日平均线上升趋势
                    $score += $ma5Flag ? 0 : 0.1;
                    $ma5Flag = TRUE;
                } elseif ($ma5[$timestamp] < $ma5[$pre_timestamp]) {
                    //五日平均线下降趋势
                    $score -= $ma5Flag ? 0 : 0.1;
                    $ma5Flag = TRUE;
                }

                if ($ma5[$pre_timestamp] < $ma10[$pre_timestamp]
                    && $ma10[$timestamp] < $ma5[$timestamp]) {
                    //五日平均线上穿十日平均线黄金交叉
                    $score += $goldenCrossFlag ? 0 : 0.7;
                    $goldenCrossFlag = TRUE;
                }

                if ($ma5[$pre_timestamp] > $ma10[$pre_timestamp]
                    && $ma10[$timestamp] > $ma5[$timestamp]) {
                    //五日平均线下穿十日平均线黄金交叉
                    $score -= $goldenCrossFlag ? 0 : 0.7;
                    $goldenCrossFlag = TRUE;
                }
                if ($ma5[$timestamp] < $ma10[$timestamp]
                    && $ma5[$timestamp] > $ma10[$timestamp] - $minDifference) {
                    //五日平均线接近上穿十日平均线黄金交叉
                    $score += $goldenCrossFlag ? 0 : 0.5;
                    $goldenCrossFlag = TRUE;
                }

                if ($ma5[$timestamp] > $ma10[$timestamp]
                    && $ma5[$timestamp] < $ma10[$timestamp] + $minDifference) {
                    //五日平均线接近下穿十日平均线黄金交叉
                    $score -= $goldenCrossFlag ? 0 : 0.5;
                    $goldenCrossFlag = TRUE;
                }

                if ($ma10[$timestamp] > $ma10[$pre_timestamp] + $minDifference * 10) {
                    //十日平均线快速拉升
                    $score += $ma10Flag ? 0 : 0.15;
                    $ma10Flag = TRUE;
                } elseif ($ma10[$timestamp] + $minDifference * 10 < $ma10[$pre_timestamp]) {
                    //十日平均线快速下跌
                    $score -= $ma10Flag ? 0 : 0.15;
                    $ma10Flag = TRUE;
                } else {
                    //十日平均线平缓
                    $score += $ma10Flag ? 0 : 0;
                    $ma10Flag = TRUE;
                }
                if ($ma10[$timestamp] > $ma10[$pre_timestamp]) {
                    //十日平均线上升趋势
                    $score += $ma10Flag ? 0 : 0.1;
                    $ma10Flag = TRUE;
                } elseif ($ma10[$timestamp] < $ma10[$pre_timestamp]) {
                    //十日平均线下降趋势
                    $score -= $ma10Flag ? 0 : 0.1;
                    $ma10Flag = TRUE;
                }

                $score *= 100;
                switch (TRUE) {
                    case $score == 0:
                        break;
                    case $score > 50:
                        $score = $score > 80 ? 80 : $score;
                        $title[$timestamp] = $instid . "," . abs($score) . "%概率拉升,考虑建仓了";
                        break;
                    case $score < -50:
                        $score = $score < -80 ? -80 : $score;
                        $title[$timestamp] = $instid . "," . abs($score) . "%概率下跌,考虑减仓了";

                        break;
                }
                if (!empty($title[$timestamp])) {
                    $GLOBALS['bi_suggest'][$timestamp][$instid] = $title[$timestamp];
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
    $GLOBALS['html_content'] = date("Y-m-d H:i:s", TIME) . '<br>';
    $GLOBALS['text_content'] = "# ".date("Y-m-d H:i:s", TIME) . "币种购买建议\n";
    $GLOBALS['bi_suggest'] = [];
    $GLOBALS['hight_price'] = [];
    $GLOBALS['now_price'] = [];
    $GLOBALS['recommend_price'] = [];
    $GLOBALS['percentage'] = [];
    $GLOBALS['html_content'] .= '<table>';
    $GLOBALS['html_content'] .= '<tr>';
    $GLOBALS['html_content'] .= '<th>币种购买建议</th>';
    $GLOBALS['html_content'] .= '<th>现在价格</th>';
    $GLOBALS['html_content'] .= '<th>建议价格</th>';
    $GLOBALS['html_content'] .= '<th>买点(越小越值得买)</th>';
    $GLOBALS['html_content'] .= '</tr>';
    foreach ($instids as $instid) {
        foreach ($bars as $bar) {
            checkDateOpportunity(TIME . '000', $bar, $instid);
            usleep(100000);
        }
    }
    $GLOBALS['html_content'] .= '</table>';
    if (WEIXIN) {
        @send_notice("区块链革命", $GLOBALS['html_content']);
    }
    if (DINGDING) {
        $data = [
            "markdown" => [
                "title" => "# ".date("Y-m-d H:i:s", TIME) . '币种购买建议',
                "text" => $GLOBALS['text_content'],
            ],
            "msgtype" => "markdown",
        ];

        $res =curlPost("https://oapi.dingtalk.com/robot/send?access_token=f88ab14f61965bd68ec3aa904b5f13953e8d5668c587d623d07a0f19479f98e8"
            , $data);
        var_dump($res);
    }
//    if (EMAIL) {
//        $mailAdds = [
//            "898601566@qq.com",
////            "85753328@qq.com",
//        ];
//        foreach ($mailAdds as $value) {
//            $data = [
//                'user' => '85753328@qq.com',
//                'pass' => 'arxyzvxhgqfybidg',
//                'to' => $value,
//                'title' => '恭喜发财',
//                'content' => $GLOBALS['text_content'],
//                'name' => 'Sin',
//            ];
//            $res =curlPost("https://api.qzone.work/api/send.mail", $data);
//            var_dump($res);
//        }
//
//    }
    return responce($event, $context, $GLOBALS['html_content']);
}

//0 */10 8-23 * * * *
main_handler(1, 1);
?>
