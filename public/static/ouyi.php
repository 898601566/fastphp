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
define("CYCLE", ['1W', '1D', '1H']);
define("TIME", time());
define("KRUN", 1);
define("KHIGH", 2);
define("KLOW", 3);
define("KSTOP",4);
define("BI", [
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
function curlGet($url, array $data = [], &$httpCode = 0)
{
    $data = is_array($data) ? http_build_query($data) : trim($data, '&');
    $url = rtrim($url, '&') . (strpos($url, '?') === FALSE ? '?' : '&') . $data;
    $ch = curl_init();
    var_dump($url);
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
            $timestamp_week = strtotime(date("Y-m-d", $timestamp / 1000));
            break;
        case '1H':
            $timestamp_week = strtotime(date("Y-m-d H", $timestamp / 1000));
            break;
    }
    $timestamp_week .= '000';

    //返回结果按日期倒序,前面的数据是日期较新
    if (!empty($search_res['data'])) {
        foreach ($search_res['data'] as $key => $value) {
            if ($value[0] > $timestamp) {
//                unset($search_res['data'][$key]);
            }
        }
        //概率达不到标准的会被剔除
        $title = analysisMarket($search_res['data'], $instid);
        foreach ($title as $time => $value) {
            if (HISTORY) {
                $GLOBALS['markdown_content'] .= date("Y-m-d", $time / 1000) . " " .
                                                $GLOBALS['bi_suggest'][$time][$instid] .
                                                "<br>";
                $GLOBALS['html_content'] .= date("Y-m-d", $time / 1000) . " " . $GLOBALS['bi_suggest'][$time][$instid] .
                                            "<br>";
            } else {
                if ($timestamp_week == $time) {
                    $GLOBALS['html_content'] .= '<tr>';
                    $highest_percentage =
                        round($GLOBALS['now_price'][$time][$instid] /
                              $GLOBALS['highest_price'][$instid] * 100, 2);
                    $now_price = $GLOBALS['now_price'][$time][$instid];

                    $bi_suggest = $GLOBALS['bi_suggest'][$time][$instid];
                    if (mb_strpos($bi_suggest, '建')) {
                        $recommend_price = $GLOBALS['recommend_buy_price'][$time][$instid];
                        $suggest = $now_price <= $recommend_price ? "买它," : '';

                    } else {
                        $recommend_price = $GLOBALS['recommend_sell_price'][$time][$instid];
                        $suggest = $now_price >= $recommend_price ? "卖它," : '';
                    }
                    $suggest = date("Y-m-d H:i:s", $time / 1000) . " $suggest";
                    $recommend_percentage =
                        round($now_price /
                              $recommend_price * 100, 2);
                    $buyPoint = round(($recommend_percentage + $highest_percentage) / 2, 2);
                    $GLOBALS['html_content'] .= "<td>$suggest{$bi_suggest}</td>"
                                                . "<td>{$now_price}</td>"
                                                . "<td>{$recommend_price}</td>"
                                                . "<td>{$buyPoint}%</td>";
                    $GLOBALS['markdown_content'] .= "- {$suggest}"
                                                    . "{$bi_suggest}"
                                                    . ",最高价格:{$GLOBALS['highest_price'][$instid]}"
                                                    . ",现在价格:{$now_price}"
                                                    . ",建议价格:{$recommend_price}"
                                                    . ",现在价格/最高价格:{$highest_percentage}%"
                                                    . ",现在价格/建议价格:{$recommend_percentage}%"
                                                    . ",买点:{$buyPoint}%\n";
                    $GLOBALS['html_content'] .= '</tr>';
                    $GLOBALS['is_notice'] = TRUE;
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
function analysisMarket($marketData, $instid)
{
    echo "analysisMarket-$instid\n";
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
                    $ma5_value[$timestamp][] = $value[KSTOP];
                }
            }
            foreach ($ma10_value as $timestamp => $item) {
                if ($timestamp >= $value[0] && count($ma10_value[$timestamp]) < 10) {
                    $ma10_value[$timestamp][] = $value[KSTOP];
                }
            }
            //写入价格数据
            $GLOBALS['highest_price'][$instid] = $GLOBALS['highest_price'][$instid] ?? 0;
            $GLOBALS['highest_price'][$instid] =
                $value[KHIGH] >= $GLOBALS['highest_price'][$instid] ? $value[KHIGH] : $GLOBALS['highest_price'][$instid];
            $GLOBALS['now_price'][$value[0]][$instid] = $value[KSTOP];
            $GLOBALS['recommend_buy_price'][$value[0]][$instid] = $value[KLOW] * 1.05;
            $GLOBALS['recommend_sell_price'][$value[0]][$instid] = $value[KHIGH] / 1.05;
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
                    $score += $ma5Flag ? 0 : 0.25;
                    $ma5Flag = TRUE;
                } elseif ($ma5[$timestamp] + $minDifference * 10 < $ma5[$pre_timestamp]) {
                    //五日平均线快速下跌
                    $score -= $ma5Flag ? 0 : 0.25;
                    $ma5Flag = TRUE;
                } else {

                }
                if ($ma5[$timestamp] > $ma5[$pre_timestamp]) {
                    //五日平均线上升趋势
                    $score += $ma5Flag ? 0 : 0.25;
                    $ma5Flag = TRUE;
                } elseif ($ma5[$timestamp] < $ma5[$pre_timestamp]) {
                    //五日平均线下降趋势
                    $score -= $ma5Flag ? 0 : 0.25;
                    $ma5Flag = TRUE;
                }

                if ($ma5[$pre_timestamp] < $ma10[$pre_timestamp]
                    && $ma10[$timestamp] < $ma5[$timestamp]) {
                    //五日平均线上穿十日平均线黄金交叉
                    $score += $goldenCrossFlag ? 0 : 1;
                    $goldenCrossFlag = TRUE;
                }

                if ($ma5[$pre_timestamp] > $ma10[$pre_timestamp]
                    && $ma10[$timestamp] > $ma5[$timestamp]) {
                    //五日平均线下穿十日平均线黄金交叉
                    $score -= $goldenCrossFlag ? 0 : 1;
                    $goldenCrossFlag = TRUE;
                }
                if ($ma5[$pre_timestamp] < $ma10[$pre_timestamp]
                    && $ma5[$timestamp] > $ma10[$timestamp] - $minDifference) {
                    //五日平均线接近上穿十日平均线黄金交叉
                    $score += $goldenCrossFlag ? 0 : 0.8;
                    $goldenCrossFlag = TRUE;
                }

                if ($ma5[$pre_timestamp] > $ma10[$pre_timestamp]
                    && $ma5[$timestamp] < $ma10[$timestamp] + $minDifference) {
                    //五日平均线接近下穿十日平均线黄金交叉
                    $score -= $goldenCrossFlag ? 0 : 0.8;
                    $goldenCrossFlag = TRUE;
                }

                if ($ma10[$timestamp] > $ma10[$pre_timestamp] + $minDifference * 10) {
                    //十日平均线快速拉升
                    $score += $ma10Flag ? 0 : 0.25;
                    $ma10Flag = TRUE;
                } elseif ($ma10[$timestamp] + $minDifference * 10 < $ma10[$pre_timestamp]) {
                    //十日平均线快速下跌
                    $score -= $ma10Flag ? 0 : 0.25;
                    $ma10Flag = TRUE;
                } else {
                    //十日平均线平缓
                    $score += $ma10Flag ? 0 : 0;
                    $ma10Flag = TRUE;
                }
                if ($ma10[$timestamp] > $ma10[$pre_timestamp]) {
                    //十日平均线上升趋势
                    $score += $ma10Flag ? 0 : 0.25;
                    $ma10Flag = TRUE;
                } elseif ($ma10[$timestamp] < $ma10[$pre_timestamp]) {
                    //十日平均线下降趋势
                    $score -= $ma10Flag ? 0 : 0.25;
                    $ma10Flag = TRUE;
                }

                $score *= 100;
                $platform = BI[$instid];
                switch (TRUE) {
                    case $score == 0:
                        break;
                    case $score >= 50:
                        $score = $score >= 100 ? 90 : $score;
                        $title[$timestamp] = "$instid($platform)," . abs($score) . "%概率拉升,该考虑建仓了";
                        break;
                    case $score <= -50:
                        $score = $score <= -100 ? -90 : $score;
                        $title[$timestamp] = "$instid($platform)," . abs($score) . "%概率下跌,该考虑减仓了";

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
 * 写入合约阶梯
 */
function writeContractLadder()
{
    $s = fopen(__DIR__ . "/contract.md", "a");
    fwrite($s, "|BI|最高|中间买点|1|1|1|2|2|2|4|4|4|8|8|8|16|16|16|\n");
    fwrite($s, "|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|\n");
    foreach ($GLOBALS['highest_price'] as $key => $value) {
        $value = round($value, 5);
        $platform = BI[$key];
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
    $GLOBALS['html_content'] = date("Y-m-d H:i:s", TIME) . '<br>';
    $GLOBALS['markdown_content'] = HISTORY ? "" : "# " . date("Y-m-d H:i:s", TIME) . " {$bar}币种购买建议\n";
    $GLOBALS['bi_suggest'] = [];
    $GLOBALS['highest_price'] = [];
    $GLOBALS['now_price'] = [];
    $GLOBALS['recommend_buy_price'] = [];
    $GLOBALS['recommend_sell_price'] = [];
    $GLOBALS['percentage'] = [];
    $GLOBALS['html_content'] .= HISTORY ? "" : '<table>';
    $GLOBALS['html_content'] .= HISTORY ? "" : '<tr>';
    $GLOBALS['html_content'] .= HISTORY ? "" : "<th>{$bar}币种购买建议</th>";
    $GLOBALS['html_content'] .= HISTORY ? "" : '<th>现在价格</th>';
    $GLOBALS['html_content'] .= HISTORY ? "" : '<th>建议价格</th>';
    $GLOBALS['html_content'] .= HISTORY ? "" : '<th>买点(越小越值得买)</th>';
    $GLOBALS['html_content'] .= HISTORY ? "" : '</tr>';
}

function pushMessage()
{

    $GLOBALS['html_content'] .= '</table>';
    if (WEIXIN) {
        @sendWeixin("恭喜发财", $GLOBALS['html_content']);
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
    $instids = BI;
    if (!empty(COMPRESS)) {
        $instids = array_chunk(BI, 5, TRUE);
        $instids = $instids[floor(date("i", TIME) / 10)];
    }
    foreach ($bars as $bar) {
        initMessage($bar);
        foreach ($instids as $instid => $platform) {
            echo "$instid-success\n";
            checkDateOpportunity(TIME . '000', $bar, $instid);
            usleep(200000);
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
    return responce("执行完毕");
}


if (!empty(MAIN)) {
//0 */10 8-23 * * * *
    main_handler(1, 1);
}
?>
