<?php
error_reporting(E_ALL);
ini_set('display_errors', 'ON');
ini_set('date.timezone', 'Asia/Shanghai');
//是否分片
define("COMPRESS", FALSE);
//是否运行MAIN函数
define("MAIN", TRUE);
define("DATA_URL", "https://www.ouyi.run/priapi/v5/market/candles");
//查询条数
define("LIMIT", "64");
//精度
define("SIZE", "200");
//查询历史
define("HISTORY", FALSE);
define("WEIXIN", TRUE);
define("DINGDING", TRUE);
define("EMAIL", TRUE);
define("CYCLE", [
    '1W', '1D', '1H',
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
function checkDateOpportunity($timestamp, $bar, $instid)
{
    $search_res = get_data([
        'instId' => $instid,
        'limit' => LIMIT,
        'bar' => $bar,
        't' => $timestamp,
    ]);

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
    if (!empty($search_res['data'])) {
        $search_res = $search_res['data'];
        //要按日期倒序,日期较新的放前面
        array_multisort(array_column($search_res, 0), SORT_DESC, SORT_NUMERIC, $search_res);
        foreach ($search_res as $key => $value) {
            if ($value[KTIME] > $timestamp) {
                unset($search_res[$key]);
            }
        }
        //概率达不到标准的会被剔除
        $res = analysisMarket($search_res, $instid);
        foreach ($res as $time => $value) {
            switch (strtoupper($bar)) {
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
            $now_price = $res[$time]['now_price'];
            $highest_price = $res[$time]['highest_price'];
            $highest_percentage = round($now_price / $highest_price * 100, 2);
            $score = $res[$time]['score'];
            $score_reason = $res[$time]['score_reason'];
            $recommend_price = $res[$time]['recommend_price'];
            $recommend_percentage = $res[$time]['recommend_percentage'];
            $buyPoint = $res[$time]['buyPoint'];
            if (HISTORY) {
                $GLOBALS['markdown_content'] .= json_encode($res[$time], JSON_UNESCAPED_UNICODE) . "<br>";
                $GLOBALS['is_notice'] = TRUE;
            } else {
                if ($timestamp_week == $time || 60 * 60 * 8 * 1000 + $timestamp_week == $time) {
                    $GLOBALS['markdown_content'] .= "- {$instid}-{$score_reason}<br>"
                                                    . ",分数:{$score}"
                                                    . ",现在价格:{$now_price}"
                                                    . ",买点:{$buyPoint}%<br>\n";
                    $GLOBALS['common_suggest'][$instid][$bar] = [
                        'score' => $score,
                        'instid' => $instid,
                        'bar' => $bar,
                        'score_reason' => $score_reason,
                    ];
                    $GLOBALS['is_notice'] = TRUE;
                    break;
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
 * @return array
 */
function analysisMarket($marketData, $instid)
{
    echo "analysisMarket-$instid<br>\n";
    $ma5_value = [];
    $ma10_value = [];
    $ma5 = [];
    $ma10 = [];
    $res = [];
    if (!empty($marketData)) {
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

            $res[$value[KTIME]]['highest_price'] = $res[$value[KTIME]]['highest_price'] ?? 0;
            $res[$value[KTIME]]['highest_price'] =
                $value[KHIGH] >= $res[$value[KTIME]]['highest_price'] ? $value[KHIGH] :
                    $res[$value[KTIME]]['highest_price'];
            $res[$value[KTIME]]['now_price'] = $value[KSTOP];
            $avg = ($value[KLOW] + $value[KHIGH]) / 2;
            $pre_key = $key - 86400 * 7 * 1000;
            if (!empty($marketData[$pre_key])) {
                $pre_avg = ($marketData[$pre_key][KLOW] + $marketData[$pre_key][KHIGH]) / 2;
                $res[$value[KTIME]]['recommend_price'] = ($pre_avg + $avg) / 2;
            } else {
                $res[$value[KTIME]]['recommend_price'] = $avg;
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
                $res[$timestamp]['ma5'] = $ma5[$timestamp];
                $res[$timestamp]['ma10'] = $ma10[$timestamp];
            }
        }

        //计算$instid的最终走向
        $pre_timestamp = '';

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
                //五日平均线
                switch (TRUE) {
                    case $ma5[$timestamp] > $ma5[$pre_timestamp] + $minDifference * 10:
                        $score += $ma5Flag !== NULL ? 0 : 0.51;
                        $ma5Flag = $ma5Flag ?? "五日平均线快速拉升0.51";
                        break;
                    case $ma5[$timestamp] > $ma5[$pre_timestamp] + $minDifference * 8;
                        $score += $ma5Flag !== NULL ? 0 : 0.41;
                        $ma5Flag = $ma5Flag ?? "五日平均线快速拉升0.41";
                        break;
                    case $ma5[$timestamp] > $ma5[$pre_timestamp] + $minDifference * 6;
                        $score += $ma5Flag !== NULL ? 0 : 0.31;
                        $ma5Flag = $ma5Flag ?? "五日平均线快速拉升0.31";
                        break;
                    case $ma5[$timestamp] > $ma5[$pre_timestamp] + $minDifference * 4;
                        $score += $ma5Flag !== NULL ? 0 : 0.21;
                        $ma5Flag = $ma5Flag ?? "五日平均线快速拉升0.21";
                        break;
                    case $ma5[$timestamp] > $ma5[$pre_timestamp] + $minDifference * 2;
                        $score += $ma5Flag !== NULL ? 0 : 0.11;
                        $ma5Flag = $ma5Flag ?? "五日平均线快速拉升0.11";
                        break;
                    case $ma5[$pre_timestamp] > $ma5[$timestamp] + $minDifference * 10:
                        $score -= $ma5Flag !== NULL ? 0 : 0.51;
                        $ma5Flag = $ma5Flag ?? "五日平均线快速下跌0.51";
                        break;
                    case $ma5[$pre_timestamp] > $ma5[$timestamp] + $minDifference * 8;
                        $score -= $ma5Flag !== NULL ? 0 : 0.41;
                        $ma5Flag = $ma5Flag ?? "五日平均线快速下跌0.41";
                        break;
                    case $ma5[$pre_timestamp] > $ma5[$timestamp] + $minDifference * 6;
                        $score -= $ma5Flag !== NULL ? 0 : 0.31;
                        $ma5Flag = $ma5Flag ?? "五日平均线快速下跌0.31";
                        break;
                    case $ma5[$pre_timestamp] > $ma5[$timestamp] + $minDifference * 4;
                        $score -= $ma5Flag !== NULL ? 0 : 0.21;
                        $ma5Flag = $ma5Flag ?? "五日平均线快速下跌0.21";
                        break;
                    case $ma5[$pre_timestamp] > $ma5[$timestamp] + $minDifference * 2;
                        $score -= $ma5Flag !== NULL ? 0 : 0.11;
                        $ma5Flag = $ma5Flag ?? "五日平均线快速下跌0.11";
                        break;
                }
                //十日平均线
                switch (TRUE) {
                    case $ma10[$timestamp] > $ma10[$pre_timestamp] + $minDifference * 10:
                        $score += $ma10Flag !== NULL ? 0 : 0.52;
                        $ma10Flag = $ma10Flag ?? "十日平均线快速拉升0.52";
                        break;
                    case $ma10[$timestamp] > $ma10[$pre_timestamp] + $minDifference * 8;
                        $score += $ma10Flag !== NULL ? 0 : 0.42;
                        $ma10Flag = $ma10Flag ?? "十日平均线快速拉升0.42";
                        break;
                    case $ma10[$timestamp] > $ma10[$pre_timestamp] + $minDifference * 6;
                        $score += $ma10Flag !== NULL ? 0 : 0.32;
                        $ma10Flag = $ma10Flag ?? "十日平均线快速拉升0.32";
                        break;
                    case $ma10[$timestamp] > $ma10[$pre_timestamp] + $minDifference * 4;
                        $score += $ma10Flag !== NULL ? 0 : 0.22;
                        $ma10Flag = $ma10Flag ?? "十日平均线快速拉升0.22";
                        break;
                    case $ma10[$timestamp] > $ma10[$pre_timestamp] + $minDifference * 2;
                        $score += $ma10Flag !== NULL ? 0 : 0.12;
                        $ma10Flag = $ma10Flag ?? "十日平均线快速拉升0.12";
                        break;
                    case $ma10[$pre_timestamp] > $ma10[$timestamp] + $minDifference * 10:
                        $score -= $ma10Flag !== NULL ? 0 : 0.52;
                        $ma10Flag = $ma10Flag ?? "十日平均线快速下跌0.52";
                        break;
                    case $ma10[$pre_timestamp] > $ma10[$timestamp] + $minDifference * 8;
                        $score -= $ma10Flag !== NULL ? 0 : 0.42;
                        $ma10Flag = $ma10Flag ?? "十日平均线快速下跌0.42";
                        break;
                    case $ma10[$pre_timestamp] > $ma10[$timestamp] + $minDifference * 6;
                        $score -= $ma10Flag !== NULL ? 0 : 0.32;
                        $ma10Flag = $ma10Flag ?? "十日平均线快速下跌0.32";
                        break;
                    case $ma10[$pre_timestamp] > $ma10[$timestamp] + $minDifference * 4;
                        $score -= $ma10Flag !== NULL ? 0 : 0.22;
                        $ma10Flag = $ma10Flag ?? "十日平均线快速下跌0.22";
                        break;
                    case $ma10[$pre_timestamp] > $ma10[$timestamp] + $minDifference * 2;
                        $score -= $ma10Flag !== NULL ? 0 : 0.12;
                        $ma10Flag = $ma10Flag ?? "十日平均线快速下跌0.12";
                        break;
                }
                //五日和十日
                if ($ma5[$pre_timestamp] < $ma10[$pre_timestamp]
                    && $ma10[$timestamp] < $ma5[$timestamp]) {
                    //五日平均线上穿十日平均线黄金交叉
                    $score += $goldenCrossFlag !== NULL ? 0 : 0.93;
                    $goldenCrossFlag = $goldenCrossFlag ?? "五日平均线上穿十日平均线黄金交叉0.93";
                }

                if ($ma5[$pre_timestamp] > $ma10[$pre_timestamp]
                    && $ma10[$timestamp] > $ma5[$timestamp]) {
                    //五日平均线下穿十日平均线黄金交叉
                    $score -= $goldenCrossFlag !== NULL ? 0 : 0.93;
                    $goldenCrossFlag = $goldenCrossFlag ?? "五日平均线下穿十日平均线黄金交叉0.93";
                }
                if ($ma5[$pre_timestamp] < $ma10[$pre_timestamp]
                    && $ma5[$timestamp] > $ma5[$pre_timestamp]
                    && $ma5[$timestamp] > $ma10[$timestamp] - $minDifference * 5) {
                    //五日平均线接近上穿十日平均线黄金交叉
                    $score += $goldenCrossFlag !== NULL ? 0 : 0.83;
                    $goldenCrossFlag = $goldenCrossFlag ?? "五日平均线接近上穿十日平均线黄金交叉0.83";
                }

                if ($ma5[$pre_timestamp] > $ma10[$pre_timestamp]
                    && $ma5[$timestamp] < $ma5[$pre_timestamp]
                    && $ma5[$timestamp] < $ma10[$timestamp] + $minDifference * 5) {
                    //五日平均线接近下穿十日平均线黄金交叉
                    $score -= $goldenCrossFlag !== NULL ? 0 : 0.83;
                    $goldenCrossFlag = $goldenCrossFlag ?? "五日平均线接近下穿十日平均线黄金交叉0.83";
                }

                $score *= 100;

                if ($score >= 50 || $score <= -50) {
//                        $score = $score >= 100 ? 90 : $score;
//                        $score = $score  <= -100 ? -90 : $score;
                    $res[$timestamp]['score'] = $score;
                    $res[$timestamp]['score_reason'] =
                        sprintf("%s,%s,%s", $ma5Flag ?? '无', $goldenCrossFlag ?? '无', $ma10Flag ?? '无');
                    $now_price = $res[$timestamp]['now_price'];
                    $recommend_price = $res[$timestamp]['recommend_price'];
                    $highest_price = $res[$timestamp]['highest_price'];
                    $highest_percentage = $res[$timestamp]['highest_percentage'] =
                        round($now_price / $highest_price * 100, 2);
                    $recommend_percentage = $res[$timestamp]['recommend_percentage'] =
                        round($now_price / $recommend_price * 100, 2);
                    $res[$timestamp]['buyPoint'] = round(($recommend_percentage + $highest_percentage) / 2, 2);
                }
            }
            $pre_timestamp = $timestamp;
        }
    }
    //过滤掉没有分数的数据
    foreach ($res as $timestamp => $value) {
        if (empty($value['score'])) {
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
function writeContractLadder()
{
    $s = fopen(__DIR__ . "/contract.md", "a");
    fwrite($s, "|OUYI|最高|中间买点|1|1|1|2|2|2|4|4|4|8|8|8|16|16|16|\n");
    fwrite($s, "|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|\n");
    foreach ($GLOBALS['highest_price'] as $key => $value) {
        $value = round($value, 5);
        $platform = BIMAP[$key];
        $lineStr = "|{$key}({$platform})|{$value}";
        $value *= 0.5;
        $lineStr .= "|" . round($value, 5);
        for ($i = 0; $i < 4; $i++) {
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
function writeFileSuggest()
{
    $s = fopen(__DIR__ . "/suggest.md", "a");
    fwrite($s, $GLOBALS['markdown_content']);
    fwrite($s, "\n");
    fclose($s);
}


function initMessage($bar)
{
    $GLOBALS['is_notice'] = FALSE;
    $GLOBALS['markdown_content'] = HISTORY ? "" : "# " . date("Y-m-d H:i:s", TIME) . " {$bar}币种购买建议\n<br>";
    $GLOBALS['bi_suggest'] = [];
    $GLOBALS['highest_price'] = [];
    $GLOBALS['now_price'] = [];
    $GLOBALS['recommend_buy_price'] = [];
    $GLOBALS['recommend_sell_price'] = [];
    $GLOBALS['percentage'] = [];
}

/**
 * 推送消息
 */
function pushMessage()
{
    if (WEIXIN) {
        @sendWeixin("OUYI恭喜发财", $GLOBALS['markdown_content']);
    }
    if (DINGDING) {
        $data = [
            "markdown" => [
                "title" => "# " . date("Y-m-d H:i:s", TIME) . '币种购买建议',
                "text" => $GLOBALS['markdown_content'],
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
function pushCommonMessage()
{
    $content = '';
    $countCycle = count(CYCLE);
    foreach ($GLOBALS['common_suggest'] as $instid => $value) {
        if (count($GLOBALS['common_suggest'][$instid]) > 1 &&
            count($GLOBALS['common_suggest'][$instid]) >= $countCycle) {
            $score_sum = 0;
            $score_abs_sum = 0;
            $temp = '';
            foreach ($value as $bar => $value2) {
                $score_sum += $value2['score'];
                $score_sum += abs($value2['score']);
                $temp .= implode("-", $value2) . "<br>";
            }
            if ($score_sum === $score_abs_sum) {
                $content .= $temp;
            }
        }
    }
    if (WEIXIN && !empty($content)) {
        @sendWeixin("OUYI恭喜发大财", $content);
    }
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
    if (!empty(COMPRESS)) {
        $instids = array_chunk(BIMAP, 5, TRUE);
        $instids = $instids[floor(date("i", TIME) / 10)];
    }
    foreach ($bars as $bar) {
        echo "$bar-success\n";
        initMessage($bar);
        foreach ($instids as $instid => $platform) {
            echo "$instid-$bar-success\n";
            checkDateOpportunity(TIME . '000', $bar, $instid);
            usleep(300000);
            if (!empty(COMPRESS)) {
                usleep(300000);
            }
        }
        if (!empty($GLOBALS['is_notice'])) {
            pushMessage();
            if (!empty(MAIN)) {
//                writeContractLadder();
                writeFileSuggest();
            }
        } else {
            echo "没有值得推送的内容\n";
        }
    }
    pushCommonMessage();
    return responce("执行完毕");
}


if (!empty(MAIN)) {
//0 */10 8-23 * * * *
    main_handler(1, 1);
}
?>
