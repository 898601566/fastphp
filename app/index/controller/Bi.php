<?php

namespace app\index\controller;

use common\Http;
use fastphp\base\Controller;
use Helper\CurlHelper;
use PhpAmqpLib\Connection\AMQPStreamConnection;
use PhpAmqpLib\Message\AMQPMessage;

//是否分片
define("COMPRESS", FALSE);
//是否运行MAIN函数
define("MAIN", TRUE);
define("DATA_URL", "https://www.ouyi.run/priapi/v5/market/candles");
//查询条数
define("LIMIT", "64");
//精度
define("SIZE", "100");
//查询历史
define("HISTORY", FALSE);
define("WEIXIN", TRUE);
define("DINGDING", TRUE);
define("EMAIL", TRUE);
define("INTERVAL", [
//    '1w',
    '1d',
    //    '1h',
]);
define("TIME", time());
define("KRUN", 1);
define("KHIGH", 2);
define("KLOW", 3);
define("KSTOP", 4);
define("BIMAP", [
    'ADA-USDT' => 'Binance合约',
    'BCH-USDT' => 'Binance合约',
    'BNB-USDT' => 'Binance现货',
    'BTC-USDT' => 'Binance合约',
    'CAKE-USDT' => 'Binance现货',
    'DENT-USDT' => 'Binance现货',
    'DODO-USDT' => 'Binance现货',
    'DOGE-USDT' => 'Binance合约',
    'DOT-USDT' => 'Binance合约',
    'EGLD-USDT' => 'Binance合约',
    'EOS-USDT' => 'Binance合约',
    'ETC-USDT' => 'Binance合约',
    'ETH-USDT' => 'Binance合约',
    'FIL-USDT' => 'Binance合约',
    'LINK-USDT' => 'Binance合约',
    'LTC-USDT' => 'Binance合约',
    'MATIC-USDT' => 'Binance现货',
    'MANA-USDT' => 'Binance现货',
    'SXP-USDT' => 'Binance现货',
    'THETA-USDT' => 'Binance合约',
    'TRX-USDT' => 'Binance合约',
    'UNI-USDT' => 'Binance合约',
    'XLM-USDT' => 'Binance合约',
    'XRP-USDT' => 'Binance合约',
]);

class Bi extends Controller
{

    protected function initMessage($bar)
    {
        $GLOBALS['is_notice'] = FALSE;
        $GLOBALS['html_content'] = date("Y-m-d H:i:s", TIME) . '<br>';
        $GLOBALS['markdown_content'] = HISTORY ? "" : "# " . date("Y-m-d H:i:s", TIME) . " {$bar}币种购买建议<br>\n";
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
        $res = CurlHelper::curlPost($send_url, [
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

    protected function pushMessage()
    {

        $GLOBALS['html_content'] .= '</table>';
        if (WEIXIN) {
            $this->sendWeixin("恭喜发财", $GLOBALS['html_content']);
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
                CurlHelper::curlPost("https://oapi.dingtalk.com/robot/send?access_token=f88ab14f61965bd68ec3aa904b5f13953e8d5668c587d623d07a0f19479f98e8"
                    , $data);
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
        echo "analysisMarket-$instid<br>\n";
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
                    $value[KHIGH] >= $GLOBALS['highest_price'][$instid] ? $value[KHIGH] :
                        $GLOBALS['highest_price'][$instid];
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
                    $minDifference =
                        ($ma5[$timestamp] + $ma5[$pre_timestamp] + $ma10[$timestamp] + $ma10[$pre_timestamp]) /
                        (4 * SIZE);
                    $score = 0;
                    $goldenCrossFlag = NULL;
                    $ma10Flag = NULL;
                    $ma5Flag = NULL;

                    if ($ma5[$timestamp] > $ma5[$pre_timestamp] + $minDifference * 7) {
                        //五日平均线快速拉升
                        $score += $ma5Flag !== NULL ? 0 : 0.6;
                        $ma5Flag = $ma5Flag ?? "五日平均线快速拉升0.6";
                    } elseif ($ma5[$timestamp] + $minDifference * 7 < $ma5[$pre_timestamp]) {
                        //五日平均线快速下跌
                        $score -= $ma5Flag !== NULL ? 0 : 0.6;
                        $ma5Flag = $ma5Flag ?? "五日平均线快速下跌0.6";
                    }
                    if ($ma5[$timestamp] > $ma5[$pre_timestamp] + $minDifference * 3) {
                        //五日平均线快速拉升
                        $score += $ma5Flag !== NULL ? 0 : 0.4;
                        $ma5Flag = $ma5Flag ?? "五日平均线快速拉升0.4";
                    } elseif ($ma5[$timestamp] + $minDifference * 3 < $ma5[$pre_timestamp]) {
                        //五日平均线快速下跌
                        $score -= $ma5Flag !== NULL ? 0 : 0.4;
                        $ma5Flag = $ma5Flag ?? "五日平均线快速下跌0.4";
                    } else {

                    }
                    if ($ma5[$timestamp] > $ma5[$pre_timestamp] + 0.5 * $minDifference) {
                        //五日平均线上升趋势
                        $score += $ma5Flag !== NULL ? 0 : 0.1;
                        $ma5Flag = $ma5Flag ?? "五日平均线上升趋势0.1";
                    } elseif ($ma5[$timestamp] + 0.5 * $minDifference < $ma5[$pre_timestamp]) {
                        //五日平均线下降趋势
                        $score -= $ma5Flag !== NULL ? 0 : 0.1;
                        $ma5Flag = $ma5Flag ?? "五日平均线下降趋势0.1";
                    }

                    if ($ma5[$pre_timestamp] < $ma10[$pre_timestamp]
                        && $ma10[$timestamp] < $ma5[$timestamp]) {
                        //五日平均线上穿十日平均线黄金交叉
                        $score += $goldenCrossFlag !== NULL ? 0 : 1;
                        $goldenCrossFlag = $goldenCrossFlag ?? "五日平均线上穿十日平均线黄金交叉1";
                    }

                    if ($ma5[$pre_timestamp] > $ma10[$pre_timestamp]
                        && $ma10[$timestamp] > $ma5[$timestamp]) {
                        //五日平均线下穿十日平均线黄金交叉
                        $score -= $goldenCrossFlag !== NULL ? 0 : 1;
                        $goldenCrossFlag = $goldenCrossFlag ?? "五日平均线下穿十日平均线黄金交叉1";
                    }
                    if ($ma5[$pre_timestamp] < $ma10[$pre_timestamp]
                        && $ma5[$timestamp] > $ma5[$pre_timestamp]
                        && $ma5[$timestamp] > $ma10[$timestamp] - $minDifference * 5) {
                        //五日平均线接近上穿十日平均线黄金交叉
                        $score += $goldenCrossFlag !== NULL ? 0 : 1;
                        $goldenCrossFlag = $goldenCrossFlag ?? "五日平均线接近上穿十日平均线黄金交叉1";
                    }

                    if ($ma5[$pre_timestamp] > $ma10[$pre_timestamp]
                        && $ma5[$timestamp] < $ma5[$pre_timestamp]
                        && $ma5[$timestamp] < $ma10[$timestamp] + $minDifference * 5) {
                        //五日平均线接近下穿十日平均线黄金交叉
                        $score -= $goldenCrossFlag !== NULL ? 0 : 1;
                        $goldenCrossFlag = $goldenCrossFlag ?? "五日平均线接近下穿十日平均线黄金交叉1";
                    }

                    if ($ma10[$timestamp] > $ma10[$pre_timestamp] + $minDifference * 3) {
                        //十日平均线快速拉升
                        $score += $ma10Flag !== NULL ? 0 : 0.2;
                        $ma10Flag = $ma10Flag ?? "十日平均线快速拉升0.2";
                    } elseif ($ma10[$timestamp] + $minDifference * 3 < $ma10[$pre_timestamp]) {
                        //十日平均线快速下跌
                        $score -= $ma10Flag !== NULL ? 0 : 0.2;
                        $ma10Flag = $ma10Flag ?? "十日平均线快速下跌0.2";
                    } else {
                        //十日平均线平缓
                        $score += $ma10Flag !== NULL ? 0 : 0;
                        $ma10Flag = $ma10Flag ?? "十日平均线平缓";
                    }
                    if ($ma10[$timestamp] > $ma10[$pre_timestamp] + 0.5 * $minDifference) {
                        //十日平均线上升趋势
                        $score += $ma10Flag !== NULL ? 0 : 0.1;
                        $ma10Flag = $ma10Flag ?? "十日平均线上升趋势0.1";
                    } elseif ($ma10[$timestamp] + 0.5 * $minDifference < $ma10[$pre_timestamp]) {
                        //十日平均线下降趋势
                        $score -= $ma10Flag !== NULL ? 0 : 0.1;
                        $ma10Flag = $ma10Flag ?? "十日平均线下降趋势0.1";
                    }

                    $score *= 100;

                    $platform = BIMAP[$instid];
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
//                    if ($timestamp == 1621209600000) {
//                        the_print(date("Y-m-d H:i:s", $timestamp / 1000));
//                        the_print('$score:' . $score);
//                        the_print($ma5Flag, "false");
//                        the_print($goldenCrossFlag, "false");
//                        the_print($ma10Flag, "false");
//                        the_print($minDifference, "false");
//                        the_print($minDifference);
//                        the_print('$ma5[$timestamp]:' . $ma5[$timestamp]);
//                        the_print('$ma5[$pre_timestamp]:' . $ma5[$pre_timestamp]);
//                        the_print('$ma10[$timestamp]:' . $ma10[$timestamp]);
//                        the_print('$ma10[$pre_timestamp]:' . $ma10[$pre_timestamp]);
//                        exit;
//                    }
                    if (!empty($title[$timestamp])) {
                        $GLOBALS['bi_suggest'][$timestamp][$instid] = $title[$timestamp];
                        if (HISTORY) {
                            the_print(date("Y-m-d H:i:s", $timestamp / 1000) . " " . $title[$timestamp]);
                            the_print($ma5Flag, "false");
                            the_print($goldenCrossFlag, "false");
                            the_print($ma10Flag, "false");
                            the_print($minDifference, "false");
                        }


                    }
                }

                $pre_timestamp = $timestamp;
            }
        }
        return $title;
    }

    /**
     * 返回某周的开始
     *
     * @param string $timestamp
     * @param int $ret_date //1返回日期,2返回时间戳
     *
     * @return string
     */
    protected function week($timestamp, $ret_date = 1)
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
    protected function checkDateOpportunity($timestamp, $bar, $instid)
    {
        $search_res = $this->getBianceKlinesOne($instid, $bar);
        switch (strtoupper($bar)) {
            case '1W':
                $timestamp_week = $this->week($timestamp / 1000);
                break;
            case '1D':
                $timestamp_week = strtotime(date("Y-m-d", $timestamp / 1000));
                break;
            case '1H':
                $timestamp_week = strtotime(date("Y-m-d H", $timestamp / 1000));
                break;
        }
        $timestamp_week .= '000';

        if (!empty($search_res)) {
            //返回结果按日期倒序,前面的数据是日期较新
            krsort($search_res);
            foreach ($search_res as $key => $value) {
                if ($value[0] > $timestamp) {
                    unset($search_res[$key]);
                }
            }
            //概率达不到标准的会被剔除
            $title = $this->analysisMarket($search_res, $instid);
            foreach ($title as $time => $value) {
                if (HISTORY) {
                    $GLOBALS['markdown_content'] .= date("Y-m-d", $time / 1000) . " " .
                                                    $GLOBALS['bi_suggest'][$time][$instid] .
                                                    "<br>";
                    $GLOBALS['html_content'] .= date("Y-m-d", $time / 1000) . " " .
                                                $GLOBALS['bi_suggest'][$time][$instid] .
                                                "<br>";
                    $GLOBALS['is_notice'] = TRUE;
                } else {
                    if ($timestamp_week == $time || 60 * 60 * 8 * 1000 + $timestamp_week == $time) {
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
                                                        . ",买点:{$buyPoint}%<br>\n";
                        $GLOBALS['html_content'] .= '</tr>';
                        $GLOBALS['is_notice'] = TRUE;
                        break;
                    }
                }
            }
        }
    }

    protected function getBianceKlinesOne($instid = "BNBUSDT", $interval = "1w")
    {
        $limit = LIMIT;
        $instid = str_replace("-", "", $instid);
        $dateStr = "limit={$limit}&symbol={$instid}&interval={$interval}";
        $url = 'https://api.binance.com/api/v3/klines?' . $dateStr;
        $header = ["X-MBX-APIKEY" => "bQFVXRGsAOg8C3i6vZUSa9cMtsfvNBuAnzUbYt9awl1C4h8HWXqaLrpG7C2G31UP"];
        $res = proxy_get($url, [], $header);
        return $res;
    }

    public function bianceKlines($instid = "BNBUSDT", $interval = "1w")
    {
        foreach (INTERVAL as $bar) {
            $this->initMessage($bar);
            append_file("interval.md", $bar);
            foreach (BIMAP as $instid => $platform) {
                echo "$instid-success<br>\n";
                $res = $this->checkDateOpportunity(TIME . '000', $bar, $instid);

                usleep(200000);
            }
            if (!empty($GLOBALS['is_notice'])) {
                $this->pushMessage();
                if (!empty(MAIN)) {
                    $this->writeContractLadder();
                    $this->writeFileSuggest();
                }
            } else {
                echo "没有值得推送的内容<br>\n";
            }
        }
        the_print($GLOBALS['html_content']);
        echo "执行完毕<br>\n";
    }

    /**
     * 写入合约阶梯
     */
    function writeContractLadder()
    {
        $s = fopen(__DIR__ . "/contract.md", "a");
        fwrite($s, "|BI|最高|中间买点|1|1|1|2|2|2|4|4|4|8|8|8|16|16|16|<br>\n");
        fwrite($s, "|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|:-:|<br>\n");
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
            $lineStr .= "|<br>\n";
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
        fwrite($s, "<br>\n");
        fclose($s);
    }

    /**
     * 币安现货被套计算
     */
    public function bianceTrade()
    {
        append_file("trade.md", date("Y-m-d H:i:s") . "套套<br>\n");
        foreach (BIMAP as $key => $value) {
            $res = $this->bianceWaitSell(str_replace("-", "", $key), $value);
            if (!empty($res)) {
                append_file("trade.md", $res);
                echo "$key-success<br><br>\n";
                usleep(500000);
            } else {
                echo "$key-defeated<br><br>\n";
            }
        }
        append_file("trade.md", "<br>\n");
        var_dump($res);
        echo "finish<br>\n";
    }

    /**
     * 币安现货(单个)被套计算
     *
     * @param string $instid
     *
     * @return string
     */
    protected function bianceWaitSell($instid = 'BNBUSDT', $platform = '')
    {
        $timestamp = time() . "000";
        $dateStr = "timestamp={$timestamp}&recvWindow=60000&symbol={$instid}";
        $sign = hash_hmac("sha256", $dateStr,
            "wtYEEGbTRwO2w1BnNklcG8hL6fEue3TXKSFnzDjKIJsOc9klGLcbw8TTYdRmExXH");
        $url = 'https://api.binance.com/api/v3/myTrades?' . $dateStr . "&signature={$sign}";
        $header = ["X-MBX-APIKEY" => "bQFVXRGsAOg8C3i6vZUSa9cMtsfvNBuAnzUbYt9awl1C4h8HWXqaLrpG7C2G31UP"];
        $res = proxy_get($url, [], $header);
        //价格排序
        array_multisort(array_column($res, "price"), SORT_ASC, $res);
        $buyArr = [];
        $sellArr = [];
        //价格录入
        foreach ($res as $key => $value) {
            if (!empty($value["isBuyer"])) {
                $buyArr[] = $value;
            } else {
                $sellArr[] = $value;
            }
        }
        //价格抵消
        foreach ($sellArr as $key1 => &$sellValue) {
            foreach ($buyArr as $key2 => &$buyValue) {
                if ($sellValue['price'] > $buyValue['price'] && $sellValue['quoteQty'] >= 0) {
                    if ($sellValue['quoteQty'] > $buyValue['quoteQty']) {
                        $sellValue['quoteQty'] -= $buyValue['quoteQty'];
                        $buyValue['quoteQty'] = 0;
                        unset($buyArr[$key2]);
                    } else {
                        if ($sellValue['quoteQty'] < $buyValue['quoteQty']) {
                            $buyValue['quoteQty'] -= $sellValue['quoteQty'];
                            $sellValue['quoteQty'] = 0;
                            unset($sellArr[$key1]);
                            break;
                        } else {
                            $buyValue['quoteQty'] = $sellValue['quoteQty'] = 0;
                            unset($sellArr[$key1]);
                            unset($buyArr[$key2]);
                            break;
                        }
                    }
                } else {
                    break;
                }
            }
        }
        $wait_sell = [];
        //构造波段(1.1)价格
        foreach ($buyArr as $key => $value) {
            $wait_sell[] = ['quoteQty' => ceil($value['quoteQty']), 'price' => $value['price'] * 1.11];
        }


        //价格累加,主要是把数额小的合并了
        $pre_key = -1;
        $pre_value = 0;
        $pre_flag = 0;
        foreach ($wait_sell as $key => $wait_value) {
            if ($pre_value) {
                $wait_sell[$key]['quoteQty'] += $pre_value;
                unset($wait_sell[$pre_key]);
                $pre_value = 0;
            }
            if (!empty($wait_sell[$pre_key]) &&
                $wait_sell[$pre_key]['price'] * 1.1 >= $wait_sell[$key]['price']) {
                $wait_sell[$key]['quoteQty'] += $wait_sell[$pre_key]['quoteQty'];
                unset($wait_sell[$pre_key]);
            } elseif ($wait_sell[$key]['quoteQty'] <= 100) {
                $pre_value += $wait_sell[$key]['quoteQty'];
            }
            $pre_key = $key;
        }


        $ret = "";
        $sum = 0;
        foreach ($wait_sell as $key => $value) {
            $ret .= "{$value["price"]}({$value["quoteQty"]}),";
            $sum += $value["quoteQty"];
        }
        echo "|$instid($platform)($sum)|$ret|<br>\n";
        return "|$instid($platform)($sum)|$ret|\n";
    }

}
