<?php
error_reporting(E_ALL);
ini_set('display_errors', 'ON');
ini_set('date.timezone', 'Asia/Shanghai');
//是否分片
define("COMPRESS", FALSE);
//是否运行MAIN函数
define("MAIN", TRUE);
define("OUYI_URL", "https://www.ouyi.run/priapi/v5/market/candles");
define("BINANCE_URL", "https://api.yshyqxx.com/api/v1/klines");
define("BINANCE", "BINANCE");
define("OUYI", "OUYI");
define("PLATFORM", OUYI);
define("MA", "Moving Average");
define("EMA", "Exponential Moving Average");
define("NORM", MA);
//查询条数
define("LIMIT", "128");
//精度
define("SIZE", "200");
//查询历史
define("HISTORY", FALSE);
define("LADDER", FALSE);
define("WEIXIN", TRUE);
define("DINGDING", TRUE);
define("EMAIL", TRUE);
define("CYCLE", [
    '1W',
    '1D',
    //    '1H',
]);
define("TIME", time());
define("KTIME", 0);
define("KRUN", 1);
define("KHIGH", 2);
define("KLOW", 3);
define("KSTOP", 4);
define("BIMAP", [
    '1INCH-USDT' => 'Ouyi',
    'ADA-USDT' => 'Common',
    'ALGO-USDT' => 'Ouyi',
    'ATOM-USDT' => 'Ouyi',
    'BCH-USDT' => 'Common',
    'BSV-USDT' => 'Ouyi',
    'BTC-USDT' => 'Common',
    'BTT-USDT' => 'Ouyi',
    'CRV-USDT' => 'Ouyi',
    'DASH-USDT' => 'Ouyi',
    'DENT-USDT' => 'Binance',
    'DOGE-USDT' => 'Common',
    'DOT-USDT' => 'Common',
    'EOS-USDT' => 'Common',
    'EGLD-USDT' => 'Binance',
    'ETC-USDT' => 'Common',
    'ETH-USDT' => 'Common',
    'FIL-USDT' => 'Binance',
    'GRT-USDT' => 'Ouyi',
    'IOST-USDT' => 'Ouyi',
    'IOTA-USDT' => 'Ouyi',
    'KNC-USDT' => 'Ouyi',
    'KSM-USDT' => 'Ouyi',
    'LINK-USDT' => 'Common',
    'LTC-USDT' => 'Common',
    'ONT-USDT' => 'Ouyi',
    'OKB-USDT' => 'Ouyi',
    'QTUM-USDT' => 'Ouyi',
    'SUSHI-USDT' => 'Ouyi',
    'THETA-USDT' => 'Common',
    'TRX-USDT' => 'Ouyi',
    'UNI-USDT' => 'Common',
    'XLM-USDT' => 'Common',
    'XMR-USDT' => 'Ouyi',
    'XRP-USDT' => 'Common',
    'XTZ-USDT' => 'Ouyi',
    'YFII-USDT' => 'Ouyi',
    'YFI-USDT' => 'Ouyi',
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
function responce($msg)
{
    echo "执行完毕\n";
    return $msg;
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
function curlGet($url, array $data = [], $header = [])
{
    $ch = curl_init();
    if (!empty($data)) {
        $data = is_array($data) ? http_build_query($data) : trim($data, '&');
        $url = rtrim($url, '&') . (strpos($url, '?') === FALSE ? '?' : '&') . $data;
        $url = rtrim($url, '&');
    }
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
//    设置 HTTP 头字段的数组
    if (empty($header)) {
        foreach ($header as $key => $value) {
            $header[$key] = "$key:$value";
        }
        curl_setopt(
            $ch, CURLOPT_HTTPHEADER, array_values($header)
        );
    }
//    证书校验
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, TRUE);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 10);
    $file_contents = curl_exec($ch);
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
        echo "\n";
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
function get_ouyi_data($data)
{
    $search_res = curlGet(OUYI_URL, $data);
    if (!empty($search_res)) {
        $search_res = json_decode($search_res, 1);
        if (isset($search_res['code']) && $search_res['code'] == 0) {
            return $search_res['data'];
        } else {
            echo "<pre>";
            var_dump($data);
            var_dump($search_res);
        }
    } else {
        var_dump($data);
        echo "获取失败\n";
    }
}

/**
 * 获取数据
 *
 * @param $data
 *
 * @return mixed|void
 */
function get_binance_data($data)
{
    $search_res = curlGet(BINANCE_URL, $data);
    if (!empty($search_res)) {
        $search_res = json_decode($search_res, 1);
        if ($search_res && empty($search_res['code'])) {
            return $search_res;
        } else {
            echo "<pre>";
            var_dump($data);
            var_dump($search_res);
            return [];
        }
    } else {
        var_dump($data);
        echo "获取失败\n";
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
function sendWeixin($title, $content)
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
function filterData($timestamp, $bar, $instid)
{
    $temp_instid = str_replace("-", "", $instid);
    switch (PLATFORM) {
        case OUYI:
            $search_res = get_ouyi_data([
                'instId' => $instid,
                'limit' => LIMIT,
                'bar' => $bar,
                't' => $timestamp,
            ]);
            if (!empty($search_res)) {
                $search_res = get_binance_data([
                    'symbol' => $temp_instid,
                    'limit' => LIMIT,
                    'interval' => strtolower($bar),
                ]);
            }
            break;
        case BINANCE:
            $search_res = get_binance_data([
                'symbol' => $temp_instid,
                'limit' => LIMIT,
                'interval' => strtolower($bar),
            ]);
            if (!empty($search_res)) {
                $search_res = get_ouyi_data([
                    'instId' => $instid,
                    'limit' => LIMIT,
                    'bar' => $bar,
                    't' => $timestamp,
                ]);
            }
            break;
        default:
            break;
    }


    switch (strtoupper($bar)) {
        case '1W':
            $timestamp_week = week($timestamp / 1000);
            break;
        case '1D':
            $timestamp_week = strtotime(date("Y-m-d 00:00:00", $timestamp / 1000));
            break;
        case '1H':
            $timestamp_week = strtotime(date("Y-m-d H:00:00", $timestamp / 1000));
            break;
    }
    $timestamp_week .= '000';
    //返回结果按日期倒序,前面的数据是日期较新
    if (!empty($search_res)) {
        //概率达不到标准的会被剔除
        $res = analysisMarket($search_res, $instid, $bar);
        $ret = [];
        foreach ($res as $time => $value) {
            if (HISTORY) {
                $ret = $res;
            } else {
                if ($timestamp_week == $time || 60 * 60 * 8 * 1000 + $timestamp_week == $time) {
                    $ret = $res[$time];
                    break;
                }
            }
        }
        return $ret;
    }
}

/**
 * 分析数据
 *
 * @param $market_data
 *
 * @return array
 */
function analysisMarket($marketData, $instid, $bar)
{
    echo "analysisMarket-$instid\n";
    $ma5_value = [];
    $ma10_value = [];
    $ma5 = [];
    $ma10 = [];
    $res = [];
    if (!empty($marketData)) {
        //要按日期倒序,日期较新的放前面
        array_multisort(array_column($marketData, KTIME), SORT_DESC, SORT_NUMERIC, $marketData);
        //初始化
        foreach ($marketData as $key => $value) {
            $ma10_value[$value[KTIME]] = [];
            $ma5_value[$value[KTIME]] = [];
        }
        //根据日期写入均线数据,这里需要日期降序的数组
        foreach ($marketData as $key => $value) {
            foreach ($ma5_value as $timestamp => $item) {
                if ($timestamp >= $value[KTIME] && count($ma5_value[$timestamp]) < 5) {
                    $ma5_value[$timestamp][] = $value[KSTOP];
                }
            }
            foreach ($ma10_value as $timestamp => $item) {
                if ($timestamp >= $value[KTIME] && count($ma10_value[$timestamp]) < 10) {
                    $ma10_value[$timestamp][] = $value[KSTOP];
                }
            }
            //写入价格数据
            $res[$value[KTIME]]['highestPrice'] = $value[KHIGH];
            $res[$value[KTIME]]['nowPrice'] = $value[KSTOP];
            $avg = ($value[KLOW] + $value[KSTOP]) / 2;
            $pre_key = $key - 86400 * 7 * 1000;
            if (!empty($marketData[$pre_key])) {
                $pre_avg = ($marketData[$pre_key][KLOW] + $marketData[$pre_key][KSTOP]) / 2;
                $res[$value[KTIME]]['recommendPrice'] = ($pre_avg + $avg) / 2;
            } else {
                $res[$value[KTIME]]['recommendPrice'] = $avg;
            }
        }

        foreach ($ma10_value as $timestamp => $item) {
            //清理无效数据
            if (count($ma10_value[$timestamp]) < 10) {
                unset($ma10_value[$timestamp]);
                unset($ma5_value[$timestamp]);
            } else {
                switch (NORM) {
                    case MA:
                        //                计算ma
                        $ma5[$timestamp] = array_sum($ma5_value[$timestamp]) / 5;
                        $ma10[$timestamp] = array_sum($ma10_value[$timestamp]) / 10;
                        break;
                    case EMA:
//                计算ema
                        $sum_value = 0;
                        $sum_key = 0;
                        foreach ($ma5_value[$timestamp] as $key => $value) {
                            $sum_value += $value * (5 - $key);
                            $sum_key += 5 - $key;
                        }
                        $ma5[$timestamp] = $sum_value / $sum_key;

                        $sum_value = 0;
                        $sum_key = 0;
                        foreach ($ma10_value[$timestamp] as $key => $value) {
                            $sum_value += $value * (10 - $key);
                            $sum_key += 10 - $key;
                        }
                        $ma10[$timestamp] = $sum_value / $sum_key;
                        break;
                }
                $res[$timestamp]['ma5'] = $ma5[$timestamp];
                $res[$timestamp]['ma10'] = $ma10[$timestamp];
            }
        }

        //计算$instid的最终走向
        //上一个时间戳
        $pre_timestamp = '';
        //上上一个时间戳
        $pre_timestamp2 = '';

        //按日期升序,日期新的放后面,因为要用到前面的值
        ksort($ma10, TRUE);
        ksort($ma5, TRUE);
        foreach ($ma10 as $timestamp => $item) {
            if (!empty($pre_timestamp)) {
                //计算最小差值
                $minDifference =
                    ($ma5[$timestamp] + $ma5[$pre_timestamp] + $ma10[$timestamp] + $ma10[$pre_timestamp]) /
                    (4 * SIZE);
                $score = 0;
                $goldenCrossFlag = NULL;
                $ma10Flag = NULL;
                $ma5Flag = NULL;
                //五日均线
                switch (TRUE) {
                    case $ma5[$timestamp] > $ma5[$pre_timestamp] + $minDifference * 10:
                        $score += $ma5Flag !== NULL ? 0 : 0.51;
                        $ma5Flag = $ma5Flag ?? "五日均线快速拉升0.51";
                        break;
                    case $ma5[$timestamp] > $ma5[$pre_timestamp] + $minDifference * 8;
                        $score += $ma5Flag !== NULL ? 0 : 0.41;
                        $ma5Flag = $ma5Flag ?? "五日均线快速拉升0.41";
                        break;
                    case $ma5[$timestamp] > $ma5[$pre_timestamp] + $minDifference * 6;
                        $score += $ma5Flag !== NULL ? 0 : 0.31;
                        $ma5Flag = $ma5Flag ?? "五日均线快速拉升0.31";
                        break;
                    case $ma5[$timestamp] > $ma5[$pre_timestamp] + $minDifference * 4;
                        $score += $ma5Flag !== NULL ? 0 : 0.21;
                        $ma5Flag = $ma5Flag ?? "五日均线快速拉升0.21";
                        break;
                    case $ma5[$timestamp] > $ma5[$pre_timestamp] + $minDifference * 2;
                        $score += $ma5Flag !== NULL ? 0 : 0.11;
                        $ma5Flag = $ma5Flag ?? "五日均线快速拉升0.11";
                        break;
                    case $ma5[$pre_timestamp] > $ma5[$timestamp] + $minDifference * 10:
                        $score -= $ma5Flag !== NULL ? 0 : 0.51;
                        $ma5Flag = $ma5Flag ?? "五日均线快速下跌0.51";
                        break;
                    case $ma5[$pre_timestamp] > $ma5[$timestamp] + $minDifference * 8;
                        $score -= $ma5Flag !== NULL ? 0 : 0.41;
                        $ma5Flag = $ma5Flag ?? "五日均线快速下跌0.41";
                        break;
                    case $ma5[$pre_timestamp] > $ma5[$timestamp] + $minDifference * 6;
                        $score -= $ma5Flag !== NULL ? 0 : 0.31;
                        $ma5Flag = $ma5Flag ?? "五日均线快速下跌0.31";
                        break;
                    case $ma5[$pre_timestamp] > $ma5[$timestamp] + $minDifference * 4;
                        $score -= $ma5Flag !== NULL ? 0 : 0.21;
                        $ma5Flag = $ma5Flag ?? "五日均线快速下跌0.21";
                        break;
                    case $ma5[$pre_timestamp] > $ma5[$timestamp] + $minDifference * 2;
                        $score -= $ma5Flag !== NULL ? 0 : 0.11;
                        $ma5Flag = $ma5Flag ?? "五日均线快速下跌0.11";
                        break;
                }


                //十日均线
                switch (TRUE) {
                    case $ma10[$timestamp] > $ma10[$pre_timestamp] + $minDifference * 10:
                        $score += $ma10Flag !== NULL ? 0 : 0.52;
                        $ma10Flag = $ma10Flag ?? "十日均线快速拉升0.52";
                        break;
                    case $ma10[$timestamp] > $ma10[$pre_timestamp] + $minDifference * 8;
                        $score += $ma10Flag !== NULL ? 0 : 0.42;
                        $ma10Flag = $ma10Flag ?? "十日均线快速拉升0.42";
                        break;
                    case $ma10[$timestamp] > $ma10[$pre_timestamp] + $minDifference * 6;
                        $score += $ma10Flag !== NULL ? 0 : 0.32;
                        $ma10Flag = $ma10Flag ?? "十日均线快速拉升0.32";
                        break;
                    case $ma10[$timestamp] > $ma10[$pre_timestamp] + $minDifference * 4;
                        $score += $ma10Flag !== NULL ? 0 : 0.22;
                        $ma10Flag = $ma10Flag ?? "十日均线快速拉升0.22";
                        break;
                    case $ma10[$timestamp] > $ma10[$pre_timestamp] + $minDifference * 2;
                        $score += $ma10Flag !== NULL ? 0 : 0.12;
                        $ma10Flag = $ma10Flag ?? "十日均线快速拉升0.12";
                        break;
                    case $ma10[$pre_timestamp] > $ma10[$timestamp] + $minDifference * 10:
                        $score -= $ma10Flag !== NULL ? 0 : 0.52;
                        $ma10Flag = $ma10Flag ?? "十日均线快速下跌0.52";
                        break;
                    case $ma10[$pre_timestamp] > $ma10[$timestamp] + $minDifference * 8;
                        $score -= $ma10Flag !== NULL ? 0 : 0.42;
                        $ma10Flag = $ma10Flag ?? "十日均线快速下跌0.42";
                        break;
                    case $ma10[$pre_timestamp] > $ma10[$timestamp] + $minDifference * 6;
                        $score -= $ma10Flag !== NULL ? 0 : 0.32;
                        $ma10Flag = $ma10Flag ?? "十日均线快速下跌0.32";
                        break;
                    case $ma10[$pre_timestamp] > $ma10[$timestamp] + $minDifference * 4;
                        $score -= $ma10Flag !== NULL ? 0 : 0.22;
                        $ma10Flag = $ma10Flag ?? "十日均线快速下跌0.22";
                        break;
                    case $ma10[$pre_timestamp] > $ma10[$timestamp] + $minDifference * 2;
                        $score -= $ma10Flag !== NULL ? 0 : 0.12;
                        $ma10Flag = $ma10Flag ?? "十日均线快速下跌0.12";
                        break;
                }
                //五日和十日
                if ($ma5[$pre_timestamp] < $ma10[$pre_timestamp]
                    && $ma10[$timestamp] < $ma5[$timestamp]) {
                    $score += $goldenCrossFlag !== NULL ? 0 : 3;
                    $goldenCrossFlag = $goldenCrossFlag ?? "五日均线上穿十日均线黄金交叉3";
                }

                if ($ma5[$pre_timestamp] > $ma10[$pre_timestamp]
                    && $ma10[$timestamp] > $ma5[$timestamp]) {
                    $score -= $goldenCrossFlag !== NULL ? 0 : 3;
                    $goldenCrossFlag = $goldenCrossFlag ?? "五日均线下穿十日均线死亡交叉3";
                }
                if ($ma5[$pre_timestamp] < $ma10[$pre_timestamp]
                    && $ma5[$timestamp] > $ma5[$pre_timestamp]
                    && $ma5[$timestamp] > $ma10[$timestamp] - $minDifference) {
                    $score += $goldenCrossFlag !== NULL ? 0 : 3;
                    $goldenCrossFlag = $goldenCrossFlag ?? "五日均线接近上穿十日均线黄金交叉3";
                }

                if ($ma5[$pre_timestamp] > $ma10[$pre_timestamp]
                    && $ma5[$timestamp] < $ma5[$pre_timestamp]
                    && $ma5[$timestamp] < $ma10[$timestamp] + $minDifference) {
                    $score -= $goldenCrossFlag !== NULL ? 0 : 3;
                    $goldenCrossFlag = $goldenCrossFlag ?? "五日均线接近下穿十日均线死亡交叉3";
                }

                if ($ma5[$pre_timestamp] < $ma10[$pre_timestamp]
                    && $ma5[$timestamp] < $ma10[$timestamp]
                    && $res[$timestamp]['nowPrice'] > $ma10[$timestamp]) {
                    $score += 0.8;
                    $goldenCrossFlag .= ",五日均线在十日均线下方,现价突破两线0.8";
                }

                if ($ma5[$pre_timestamp] > $ma10[$pre_timestamp]
                    && $ma5[$timestamp] > $ma10[$timestamp]
                    && $res[$timestamp]['nowPrice'] < $ma10[$timestamp]) {
                    $score -= 0.8;
                    $goldenCrossFlag .= ",五日均线在十日均线下方,现价跌破两线0.8";
                }


                if (!empty($pre_timestamp2)) {
                    switch (TRUE) {
                        case $ma5[$pre_timestamp2] > $ma5[$pre_timestamp] && $ma5[$timestamp] > $ma5[$pre_timestamp]:
                            $score += 1.5;
                            $ma5Flag .= ",五日均线转折向上1.5";
                            break;
                        case $ma5[$pre_timestamp2] < $ma5[$pre_timestamp] && $ma5[$timestamp] < $ma5[$pre_timestamp]:
                            $score -= 1.5;
                            $ma5Flag .= ",五日均线转折向下1.5";
                            break;
                    }
                    switch (TRUE) {
                        case $ma10[$pre_timestamp2] > $ma10[$pre_timestamp] &&
                             $ma10[$timestamp] > $ma10[$pre_timestamp2]:
                            $score += 1.5;
                            $ma10Flag .= ",十日均线转折向上1.5";
                            break;
                        case $ma10[$pre_timestamp2] < $ma10[$pre_timestamp] &&
                             $ma10[$timestamp] < $ma10[$pre_timestamp]:
                            $score -= 1.5;
                            $ma10Flag .= ",十日均线转折向下1.5";
                            break;
                    }
                }

                $score *= 100;

//                if ($timestamp == 1620000000000) {
//                    the_print(date("Y-m-d H:i:s", $timestamp / 1000));
//                    the_print('$score:' . $score);
//                    the_print($ma5Flag, "false");
//                    the_print($goldenCrossFlag, "false");
//                    the_print($ma10Flag, "false");
//                    the_print($minDifference, "false");
//                    the_print($minDifference);
//                    the_print('$ma5[$timestamp]:' . $ma5[$timestamp]);
//                    the_print('$ma5[$pre_timestamp]:' . $ma5[$pre_timestamp]);
//                    the_print('$ma10[$timestamp]:' . $ma10[$timestamp]);
//                    the_print('$ma10[$pre_timestamp]:' . $ma10[$pre_timestamp]);
//                    exit;
//                }


                if (abs($score) >= 120) {
//                        $score = $score >= 100 ? 90 : $score;
//                        $score = $score  <= -100 ? -90 : $score;
                    $res[$timestamp]['timestamp'] = $timestamp;
                    $res[$timestamp]['bar'] = $bar;
                    $res[$timestamp]['instid'] = $instid;
                    $res[$timestamp]['score'] = $score;
                    $res[$timestamp]['scoreReason'] =
                        sprintf("%s,%s,%s", $ma5Flag ?? '无', $goldenCrossFlag ?? '无', $ma10Flag ?? '无');
                    $nowPrice = $res[$timestamp]['nowPrice'];
                    $recommendPrice = $res[$timestamp]['recommendPrice'];
                    $highestPrice = max(array_column($res, 'highestPrice'));
                    $highest_percentage = $res[$timestamp]['highest_percentage'] =
                        round($nowPrice / $highestPrice * 100, 2);
                    $recommend_percentage = $res[$timestamp]['recommend_percentage'] =
                        round($nowPrice / $recommendPrice * 100, 2);
                    $res[$timestamp]['buyPoint'] = round(($recommend_percentage + $highest_percentage * 3) / 4, 2);
                }
            }

            $pre_timestamp2 = $pre_timestamp;
            $pre_timestamp = $timestamp;
        }
    }
    //过滤掉没有分数的数据
    foreach ($res as $timestamp => $value) {
        if (empty($value['score']) && FALSE == LADDER) {
            unset($res[$timestamp]);
        }
    }
    return $res;
}

function the_print($data)
{
    echo $data . "\n";
}

/**
 * 写入合约阶梯
 */
function writeContractLadder($data)
{
    $s = fopen(__DIR__ . "/contract.md", "a");
    fwrite($s, "|BI|最高|1|1|1|2|2|2|4|4|4|8|8|8|16|16|16||\n");
    fwrite($s, "|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|\n");
    foreach ($data as $key => $value) {
        $value = round($value, 5);
        $platform = BIMAP[$key];
        $lineStr = "|{$key}({$platform})|{$value}";
        $value *= 0.618;
        for ($i = 0; $i < 5; $i++) {
            $lineStr .= "|" . round($value * 0.9, 5);
            $lineStr .= "|" . round($value * 0.8, 5);
            $lineStr .= "|" . round($value *= 0.7, 5);
        }
        $lineStr .= "|\n";
        fwrite($s, $lineStr);
    }
    fclose($s);
}

/**
 * 写入文件
 */
function writeFileSuggest(array $content)
{
    $content = implode("\n", $content);
    $content = str_replace("<br>", "\n", $content);
    $content = str_replace("<td>", "", $content);
    $content = str_replace("</td>", ",", $content);
    if (!empty($content)) {
        $s = fopen(__DIR__ . "/suggest.md", "a");
        fwrite($s, $content);
        fwrite($s, "\n");
        fclose($s);
    }

}

function splice_table(array $content)
{
    $head = "<table><tr>"
            . "<th>名称</th>"
            . "<th>买点</th>"
            . "<th>分数</th>"
            . "<th>原因</th>"
            . "<th>价格</th>
                </tr>";
    $body = "";
    foreach ($content as $key => $value) {
        $value = preg_replace('/[\x{4e00}-\x{9fa5}]{2}:/u', "", $value);
        $body .= "<tr>$value</tr>";
    }
    $end = "</table>";
    return $head . $body . $end;
}


/**
 * 推送消息
 */
function pushMessage(array $content)
{
    if (WEIXIN) {

        @sendWeixin("OUYI" . "币种购买建议", splice_table($content));
    }
    if (DINGDING) {
        $content = implode("\n", $content);
        $content = str_replace("<br>", "\n", $content);
        $content = str_replace("<td>", "", $content);
        $content = str_replace("</td>", ",", $content);
        $data = [
            "markdown" => [
                "title" => "# OUYI" . "币种购买建议",
                "text" => $content,
            ],
            "msgtype" => "markdown",
        ];
        $res =
            curlPost("https://oapi.dingtalk.com/robot/send?access_token=f88ab14f61965bd68ec3aa904b5f13953e8d5668c587d623d07a0f19479f98e8"
                , $data);
    }
}

/**
 * 推送发大财的消息
 */
function pushCommonMessage($res)
{
    $content = [];
    $countCycle = count(CYCLE);
    foreach ($res as $instid => $value) {
        $value = array_filter($value);
        if (count($value) > 1 &&
            count($value) >= $countCycle) {
            $score_sum = 0;
            $score_abs_sum = 0;
            $temp = [];
            foreach ($value as $bar => $value2) {
                $score_sum += $value2['score'];
                $score_abs_sum += abs($value2['score']);
                $temp[] = splice_content($value2);
            }
            if ($score_sum === $score_abs_sum) {
                foreach ($temp as $value2) {
                    $content[] = $value2;
                }
            }
        }
    }
    if (WEIXIN && !empty($content)) {
        @sendWeixin("OUYI恭喜发大财", splice_table($content));
    }
}

/**
 * 拼接内容
 *
 * @param $data
 *
 * @return string
 */
function splice_content($data)
{
    $content = '';
    if (!empty($data)) {
        if (HISTORY) {
            foreach ($data as $time => $value) {
                $date = date("Y-m-d H:i:s", $value['timestamp'] / 1000);
                $content .= "- 日期:{$date},"
                            . "名称:{$value['instid']}-{$value['bar']},"
                            . "买点:{$value['buyPoint']}%,"
                            . "分数:{$value['score']},"
                            . "原因:{$value['scoreReason']},"
                            . "价格:{$value['nowPrice']},<br>";
            }
        } else {
            $time = $data['timestamp'];
            switch (strtoupper($data['bar'])) {
                case '1W':
                    $timestamp_end = $time + 60 * 60 * 24 * 7 * 1000;
                    break;
                case '1D':
                    $timestamp_end = $time + 60 * 60 * 24 * 1 * 1000;
                    break;
                case '1H':
                    $timestamp_end = $time + 60 * 60 * 1000;
                    break;
            }
            $content .= "- <td>名称:{$data['instid']}-{$data['bar']}</td>"
                        . "<td>买点:{$data['buyPoint']}%</td>"
                        . "<td>分数:{$data['score']}</td>"
                        . "<td>原因:{$data['scoreReason']}</td>"
                        . "<td>价格:{$data['nowPrice']}</td>";
        }
    }
    return $content;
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
    $bars = CYCLE;
    $instids = BIMAP;
    $contentArr = [];
    if (!empty(COMPRESS)) {
        $instids = array_chunk(BIMAP, 5, TRUE);
        $instids = $instids[floor(date("i", TIME) / 10)];
    }
    $highestPrice = [];
    $res = [];
    foreach ($bars as $bar) {
        echo "$bar-success\n";
        $content[$bar] = [PLATFORM . "的{$bar}币种" . NORM . "购买建议"];
        foreach ($instids as $instid => $platform) {
            echo "$instid-$bar-success\n";
            if (empty($res[$instid])) {
                $res[$instid] = [];
            }
            $res[$instid][$bar] = filterData(TIME . '000', $bar, $instid);
            if (FALSE == LADDER) {
                $content[$bar][$instid] = splice_content($res[$instid][$bar]);
            }
            usleep(300000);
            if (!empty(COMPRESS)) {
                usleep(300000);
            }
            if (!empty(HISTORY) && !empty($res[$instid][$bar])) {
                $highestPriceArr = array_column($res[$instid][$bar], 'highestPrice');
                $highestPrice[$instid] = max($highestPriceArr);
            }
        }
        if (!empty(LADDER) && !empty($highestPrice)) {
            writeContractLadder($highestPrice);
            return responce("执行完毕");
        }
    }
    //$content里默认有一个标题,大于一才是有真实数据
    if (!empty($content)) {
        $contentArr = [];
        foreach ($content as $bar => $value) {
            $value = array_filter($value);
            if (count($value) > 1) {
                foreach ($value as $key => $value2) {
                    $contentArr[] = $value2;
                }
            }
        }
        if (!empty($contentArr)) {
            if (empty(HISTORY)) {
                pushMessage($contentArr);
            }
            if (!empty(MAIN)) {
                writeFileSuggest($contentArr);
            }
        } else {
            echo "没有值得推送的内容\n";
        }
    } else {
        echo "没有值得推送的内容\n";
    }
    if (empty(HISTORY)) {
        pushCommonMessage($res);
    }
    return responce("执行完毕");
}


if (!empty(MAIN)) {
//    writeContractLadder(['BSV-USDT'=>'440']);
//0 */10 8-23 * * * *
    main_handler(1, 1);
}
?>
