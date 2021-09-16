<?php

namespace app\index\controller;

use app\index\model\JokeTrade;
use app\index\model\MarketPrice;
use app\index\model\Suggest;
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
define("1D", '1d',);
define("1W", '1w');
define("1H", '1h');
define("TIME", time());
define("KTIME", 0);
define("KRUN", 1);
define("KHIGH", 2);
define("KLOW", 3);
define("KSTOP", 4);
define("BINANCE", "BINANCE");
define("OUYI", "OUYI");
define("BINANCEMAP", [
    'ADA-USDT' => 'Binance合约',
    'BCH-USDT' => 'Binance合约',
    'BNB-USDT' => 'Binance现货',
    'BEL-USDT' => 'Binance现货',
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
    'ONE-USDT' => 'Binance现货',
    'SXP-USDT' => 'Binance现货',
    'THETA-USDT' => 'Binance合约',
    'TRX-USDT' => 'Binance合约',
    'UNI-USDT' => 'Binance合约',
    'VET-USDT' => 'Binance合约',
    'XLM-USDT' => 'Binance合约',
    'XRP-USDT' => 'Binance合约',
]);
define("BINANCETRADEMAP", [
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
    'GRT-USDT' => 'Binance现货',
    'LINK-USDT' => 'Binance合约',
    'LTC-USDT' => 'Binance合约',
    'LUNA-USDT' => 'Binance合约',
    'MATIC-USDT' => 'Binance现货',
    'SXP-USDT' => 'Binance现货',
    'SOL-USDT' => 'Binance合约',
    'SHIB-USDT' => 'Binance现货',
    'THETA-USDT' => 'Binance合约',
    'TRX-USDT' => 'Binance合约',
    'UNI-USDT' => 'Binance合约',
    'XLM-USDT' => 'COMMON合约',
    'XRP-USDT' => 'Binance合约',
]);

define("OUYITRADEMAP", [
    'OKB-USDT' => 'OUYi',
    '1INCH-USDT' => 'OUYi',
    'BCH-USDT' => 'COMMON合约',
    'BSV-USDT' => 'OUYi',
    'DOGE-USDT' => 'COMMON合约',
    'EOS-USDT' => 'COMMON合约',
    'GRT-USDT' => 'OUYi',
    'IOTA-USDT' => 'OUYi',
    'ONT-USDT' => 'OUYi',
    'XLM-USDT' => 'COMMON合约',
]);
define("OUYIMAP", [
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

set_time_limit(3000);

class Bi extends Controller
{

    protected function initMessage($bar)
    {
        $GLOBALS['is_notice'] = FALSE;
        $GLOBALS['html_content'] = date("Y-m-d H:i:s", TIME) . '<br>';
        $GLOBALS['markdown_content'] = HISTORY ? "" : "# " . date("Y-m-d H:i:s", TIME) . " {$bar}币种购买建议<br>\n";
        $GLOBALS['bi_suggest'] = [];
        $GLOBALS['score_reason'] = [];
        $GLOBALS['score'] = [];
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
        $GLOBALS['html_content'] .= HISTORY ? "" : '<th>买点(买时小好,卖时大好)</th>';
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
        $nowPrice = [];

        //要按日期倒序,日期较新的放前面
        array_multisort(array_column($marketData, KTIME), SORT_DESC, SORT_NUMERIC, $marketData);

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
                $GLOBALS['highest_price'][$instid] = $GLOBALS['highest_price'][$instid] ?? 0;
                $GLOBALS['highest_price'][$instid] =
                    $value[KHIGH] >= $GLOBALS['highest_price'][$instid] ? $value[KHIGH] :
                        $GLOBALS['highest_price'][$instid];
                $nowPrice[$value[KTIME]] = $GLOBALS['now_price'][$value[KTIME]][$instid] = $value[KSTOP];
                $avg = ($value[KLOW] + $value[KHIGH]) / 2;
                $pre_key = $key - 86400 * 7 * 1000;
                if (!empty($marketData[$pre_key])) {
                    $pre_avg = ($marketData[$pre_key][KLOW] + $marketData[$pre_key][KHIGH]) / 2;
                    $GLOBALS['recommend_buy_price'][$value[KTIME]][$instid] =
                        ($pre_avg + $avg) / 2;
                    $GLOBALS['recommend_sell_price'][$value[KTIME]][$instid] =
                        ($pre_avg + $avg) / 2;
                } else {
                    $GLOBALS['recommend_buy_price'][$value[KTIME]][$instid] = $avg;
                    $GLOBALS['recommend_sell_price'][$value[KTIME]][$instid] = $avg;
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

            //计算均线值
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

                    if ($ma5[$timestamp] > $ma5[$pre_timestamp] + $minDifference * 7) {
                        //五日均线快速拉升
                        $score += $ma5Flag !== NULL ? 0 : 0.6;
                        $ma5Flag = $ma5Flag ?? "五日均线快速拉升0.6";
                    } elseif ($ma5[$timestamp] + $minDifference * 7 < $ma5[$pre_timestamp]) {
                        //五日均线快速下跌
                        $score -= $ma5Flag !== NULL ? 0 : 0.6;
                        $ma5Flag = $ma5Flag ?? "五日均线快速下跌0.6";
                    }
                    if ($ma5[$timestamp] > $ma5[$pre_timestamp] + $minDifference * 3) {
                        //五日均线快速拉升
                        $score += $ma5Flag !== NULL ? 0 : 0.4;
                        $ma5Flag = $ma5Flag ?? "五日均线快速拉升0.4";
                    } elseif ($ma5[$timestamp] + $minDifference * 3 < $ma5[$pre_timestamp]) {
                        //五日均线快速下跌
                        $score -= $ma5Flag !== NULL ? 0 : 0.4;
                        $ma5Flag = $ma5Flag ?? "五日均线快速下跌0.4";
                    } else {

                    }
                    if ($ma5[$timestamp] > $ma5[$pre_timestamp] + 0.5 * $minDifference) {
                        //五日均线上升趋势
                        $score += $ma5Flag !== NULL ? 0 : 0.1;
                        $ma5Flag = $ma5Flag ?? "五日均线上升趋势0.1";
                    } elseif ($ma5[$timestamp] + 0.5 * $minDifference < $ma5[$pre_timestamp]) {
                        //五日均线下降趋势
                        $score -= $ma5Flag !== NULL ? 0 : 0.1;
                        $ma5Flag = $ma5Flag ?? "五日均线下降趋势0.1";
                    }

                    if ($ma5[$pre_timestamp] < $ma10[$pre_timestamp]
                        && $ma10[$timestamp] < $ma5[$timestamp]) {
                        //五日均线上穿十日均线黄金交叉
                        $score += $goldenCrossFlag !== NULL ? 0 : 1;
                        $goldenCrossFlag = $goldenCrossFlag ?? "五日均线上穿十日均线黄金交叉1";
                    }

                    if ($ma5[$pre_timestamp] > $ma10[$pre_timestamp]
                        && $ma10[$timestamp] > $ma5[$timestamp]) {
                        //五日均线下穿十日均线黄金交叉
                        $score -= $goldenCrossFlag !== NULL ? 0 : 1;
                        $goldenCrossFlag = $goldenCrossFlag ?? "五日均线下穿十日均线黄金交叉1";
                    }
                    if ($ma5[$pre_timestamp] < $ma10[$pre_timestamp]
                        && $ma5[$timestamp] > $ma5[$pre_timestamp]
                        && $ma5[$timestamp] > $ma10[$timestamp] - $minDifference * 5) {
                        $score += $goldenCrossFlag !== NULL ? 0 : 1;
                        $goldenCrossFlag = $goldenCrossFlag ?? "五日均线接近上穿十日均线黄金交叉1";
                    }
                    if ($ma5[$pre_timestamp] > $ma10[$pre_timestamp]
                        && $ma5[$timestamp] < $ma5[$pre_timestamp]
                        && $ma5[$timestamp] < $ma10[$timestamp] + $minDifference * 5) {
                        $score -= $goldenCrossFlag !== NULL ? 0 : 1;
                        $goldenCrossFlag = $goldenCrossFlag ?? "五日均线接近下穿十日均线黄金交叉1";
                    }
                    if ($ma5[$pre_timestamp] < $ma10[$pre_timestamp]
                        && $ma5[$timestamp] < $ma5[$pre_timestamp]
                        && $ma5[$timestamp] > $ma10[$timestamp]
                        && $nowPrice[$timestamp] > $ma10[$timestamp]) {
                        $score += $goldenCrossFlag !== NULL ? 0 : 0.8;
                        $goldenCrossFlag = $goldenCrossFlag ?? "五日均线在十日均线下方,现价突破两线0.8";
                    }
                    if ($ma5[$pre_timestamp] > $ma10[$pre_timestamp]
                        && $ma5[$timestamp] > $ma5[$pre_timestamp]
                        && $ma5[$timestamp] < $ma10[$timestamp]
                        && $nowPrice[$timestamp] < $ma10[$timestamp]) {
                        //五日均线接近下穿十日均线黄金交叉
                        $score -= $goldenCrossFlag !== NULL ? 0 : 0.8;
                        $goldenCrossFlag = $goldenCrossFlag ?? "五日均线在十日均线下方,现价跌破两线0.8";
                    }


                    if ($ma10[$timestamp] > $ma10[$pre_timestamp] + $minDifference * 3) {
                        //十日均线快速拉升
                        $score += $ma10Flag !== NULL ? 0 : 0.2;
                        $ma10Flag = $ma10Flag ?? "十日均线快速拉升0.2";
                    } elseif ($ma10[$timestamp] + $minDifference * 3 < $ma10[$pre_timestamp]) {
                        //十日均线快速下跌
                        $score -= $ma10Flag !== NULL ? 0 : 0.2;
                        $ma10Flag = $ma10Flag ?? "十日均线快速下跌0.2";
                    } else {
                        //十日均线平缓
                        $score += $ma10Flag !== NULL ? 0 : 0;
                        $ma10Flag = $ma10Flag ?? "十日均线平缓";
                    }
                    if ($ma10[$timestamp] > $ma10[$pre_timestamp] + 0.5 * $minDifference) {
                        //十日均线上升趋势
                        $score += $ma10Flag !== NULL ? 0 : 0.1;
                        $ma10Flag = $ma10Flag ?? "十日均线上升趋势0.1";
                    } elseif ($ma10[$timestamp] + 0.5 * $minDifference < $ma10[$pre_timestamp]) {
                        //十日均线下降趋势
                        $score -= $ma10Flag !== NULL ? 0 : 0.1;
                        $ma10Flag = $ma10Flag ?? "十日均线下降趋势0.1";
                    }

                    $score *= 100;

                    if (!empty(BINANCEMAP[$instid])) {
                        $platform = BINANCEMAP[$instid];
                    }
                    if (!empty(OUYIMAP[$instid])) {
                        $platform = OUYIMAP[$instid];
                    }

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
                        $GLOBALS['score'][$timestamp][$instid] = $score;
                        $GLOBALS['score_reason'][$timestamp][$instid] =
                            sprintf("%s,%s,%s", $ma5Flag ?? '', $goldenCrossFlag ?? '', $ma10Flag ?? '');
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
    protected function checkDateOpportunity($timestamp, $bar, $instid, $platform = BINANCE)
    {
        echo "$instid-check<br>\n";

        if ($platform == BINANCE) {

            $search_res = $this->getBinanceKlinesOne($instid, $bar);
        }
        if ($platform == OUYI) {

            $search_res = $this->getOuyiKlinesOne($timestamp, $instid, $bar);
            $search_res = !empty($search_res) ? $search_res['data'] : [];
        }

        switch (strtoupper($bar)) {
            case '1W':
                $timestamp_start = $this->week($timestamp / 1000);
                break;
            case '1D':
                $timestamp_start = strtotime(date("Y-m-d", $timestamp / 1000));
                break;
            case '1H':
                $timestamp_start = strtotime(date("Y-m-d H", $timestamp / 1000));
                break;
        }
        $timestamp_start .= '000';

        if (!empty($search_res)) {
            foreach ($search_res as $key => $value) {
                if ($value[KTIME] > $timestamp) {
                    unset($search_res[$key]);
                }
            }
            //概率达不到标准的会被剔除
            $title = $this->analysisMarket($search_res, $instid);
            foreach ($title as $time => $value) {
                switch (strtoupper($bar)) {
                    case '1W':
                        $timestamp_end = $time + 86400 * 7 * 1000;
                        break;
                    case '1D':
                        $timestamp_end = $time + 86400 * 7 * 1000;
                        break;
                    case '1H':
                        $timestamp_end = $time + 86400 * 7 * 1000;
                        break;
                }
                $now_price = $GLOBALS['now_price'][$time][$instid];
                $highest_price = $GLOBALS['highest_price'][$instid];
                $highest_percentage = round($now_price / $highest_price * 100, 2);
                $bi_suggest = $GLOBALS['bi_suggest'][$time][$instid];
                $score = $GLOBALS['score'][$time][$instid];
                $score_reason = $GLOBALS['score_reason'][$time][$instid];
                if (mb_strpos($bi_suggest, '建')) {
                    $recommend_price = $GLOBALS['recommend_buy_price'][$time][$instid];
                    $suggest = $now_price <= $recommend_price ? "买它," : '';

                } else {
                    $recommend_price = $GLOBALS['recommend_sell_price'][$time][$instid];
                    $suggest = $now_price >= $recommend_price ? "卖它," : '';
                }
                $recommend_percentage = round($now_price / $recommend_price * 100, 2);
                $buyPoint = round(($recommend_percentage + $highest_percentage) / 2, 2);
                if (HISTORY) {
                    $GLOBALS['markdown_content'] .= date("Y-m-d", $time / 1000) . " " .
                                                    $GLOBALS['bi_suggest'][$time][$instid] .
                                                    "<br>";
                    $GLOBALS['html_content'] .= date("Y-m-d", $time / 1000) . " " .
                                                $GLOBALS['bi_suggest'][$time][$instid] .
                                                "<br>";
                    $GLOBALS['is_notice'] = TRUE;
                    $res = Suggest::instance()->save([
                        'inst' => $instid,
                        'cycle' => $bar,
                        'create_time' => $timestamp,
                        'update_time' => $timestamp,
                        'start_time' => $time,
                        'end_time' => $timestamp_end,
                        'suggest' => "$suggest{$bi_suggest}",
                        'highest_price' => $highest_price,
                        'now_price' => $now_price,
                        'recommend_price' => $recommend_price,
                        'buy_point' => $buyPoint,
                        'score' => $score,
                        'score_reason' => $score_reason,
                    ], [
                        'inst' => $instid,
                        'cycle' => $bar,
                        'start_time' => $timestamp_start,
                        'end_time' => $timestamp_end,
                    ]);
                } else {
                    if ($timestamp_start == $time || 60 * 60 * 8 * 1000 + $timestamp_start == $time) {
                        $GLOBALS['html_content'] .= '<tr>';
                        $GLOBALS['html_content'] .= "<td>$suggest{$bi_suggest}</td>"
                                                    . "<td>{$now_price}</td>"
                                                    . "<td>{$recommend_price}</td>"
                                                    . "<td>{$buyPoint}%</td>";
                        $GLOBALS['markdown_content'] .= "- {$suggest}"
                                                        . "{$bi_suggest}"
                                                        . ",最高价格:{$highest_price}"
                                                        . ",现在价格:{$now_price}"
                                                        . ",建议价格:{$recommend_price}"
                                                        . ",现在价格/最高价格:{$highest_percentage}%"
                                                        . ",现在价格/建议价格:{$recommend_percentage}%"
                                                        . ",买点:{$buyPoint}%<br>\n";
                        $GLOBALS['html_content'] .= '</tr>';
                        $GLOBALS['is_notice'] = TRUE;
                        $res = Suggest::instance()->save([
                            'inst' => $instid,
                            'cycle' => $bar,
                            'create_time' => $timestamp,
                            'update_time' => $timestamp,
                            'start_time' => $timestamp_start,
                            'end_time' => $timestamp_end,
                            'suggest' => "$suggest{$bi_suggest}",
                            'highest_price' => $highest_price,
                            'now_price' => $now_price,
                            'recommend_price' => $recommend_price,
                            'buy_point' => $buyPoint,
                            'score' => $score,
                            'score_reason' => $score_reason,
                        ], [
                            'inst' => $instid,
                            'cycle' => $bar,
                            'start_time' => $timestamp_start,
                            'end_time' => $timestamp_end,
                        ]);
                        break;
                    }
                }
            }
        }
    }

    protected function getOuyiKlinesOne($timestamp, $instid = "OKB-USDT", $interval = "1w")
    {
        $limit = LIMIT;
        $interval = strtoupper($interval);
        $dateStr = "limit={$limit}&instId={$instid}&bar={$interval}&t={$timestamp}";
        $url = 'https://www.ouyi.run/priapi/v5/market/candles?' . $dateStr;
        $res = proxy_get($url, []);
        return $res;
    }

    protected function getBinanceKlinesOne($instid = "BNBUSDT", $interval = "1w")
    {
        $limit = LIMIT;
        $instid = str_replace("-", "", $instid);
        $dateStr = "limit={$limit}&symbol={$instid}&interval={$interval}";
        $url = 'https://api2.binance.com/api/v3/klines?' . $dateStr;
        $header = ["X-MBX-APIKEY" => "bQFVXRGsAOg8C3i6vZUSa9cMtsfvNBuAnzUbYt9awl1C4h8HWXqaLrpG7C2G31UP"];
        $res = proxy_get($url, [], $header);
        return $res;
    }

    public function ouyiDayKlines()
    {
        return $this->ouyiKlines("1d");
    }

    public function ouyiWeekKlines()
    {
        return $this->ouyiKlines("1w");
    }


    public function binanceDayKlines()
    {
        return $this->binanceKlines("1d");
    }

    public function binanceWeekKlines()
    {
        return $this->binanceKlines("1w");
    }

    protected function ouyiKlines($interval = "1w", $instidOne = "")
    {
        try {
            $this->initMessage($interval);
            if (!empty($instidOne)) {
                $res = $this->checkDateOpportunity(TIME . '000', $interval, $instidOne, OUYI);
            } else {
                foreach (OUYIMAP as $instid => $platform) {
                    $res = $this->checkDateOpportunity(TIME . '000', $interval, $instid, OUYI);
                    usleep(200000);
                }
            }
            return "执行完毕<br>\n";
        }
        catch (\Exception $exception) {
            sdump($exception);
        }
    }

    protected function binanceKlines($interval = "1w", $instidOne = "")
    {
        try {
            $this->initMessage($interval);
            if (!empty($instidOne)) {
                $res = $this->checkDateOpportunity(TIME . '000', $interval, $instidOne);
            } else {
                foreach (BINANCEMAP as $instid => $platform) {
                    $res = $this->checkDateOpportunity(TIME . '000', $interval, $instid);
                    usleep(200000);
                }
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
            the_print($GLOBALS['html_content']);
            echo "执行完毕<br>\n";
            return "执行完毕<br>\n";
        }
        catch (\Exception $exception) {
            sdump($exception);
        }
    }

    /**
     * 写入合约阶梯
     */
    function writeContractLadder()
    {
        $s = fopen(APP_PATH . "/public/static/币本位阶梯.md", "w");
        fwrite($s, "# 币本位阶梯\n\n");
        fwrite($s, "|BI|最高|3|6|9|\n");
        fwrite($s, "|:-:|:-:|:-:|:-:|:-:|\n");
        $res = MarketPrice::instance()->order(["symbol asc"])->select();
        foreach ($res as $key => $value) {
            $highest_price = round($value["highest_price"], 5);
            $lowest_price = round($value["lowest_price"], 5);
            $symbol = $value["symbol"];
            $rate = round($value["lowest_price"] / $value["highest_price"], 2);
            if ($rate > 0.618) {
                continue;
            }
            $base_rate = round(pow($rate, 1 / 6), 5);
            $lineStr = "|{$symbol}|{$highest_price}";
            echo "|{$symbol}|{$highest_price}|" . $rate . "|{$base_rate}<br>";
            $min = $highest_price * ($base_rate > 0.77 ? 0.77 : $base_rate);
            for ($i = 1; $i <= 3; $i++) {
                $lineStr .= "|";
                for ($j = 1; $j <= 3; $j++) {
                    $value = round($min *= $base_rate, 5);
                    switch (TRUE) {
                        case $value > 100 :
                            $value = intval($value);
                            break;
                        case $value > 10 :
                            $value = round($value, 2);
                            break;
                        case $value > 1:
                            $value = round($value, 2);
                            break;
                        case $value > 0.1 :
                            $value = round($value, 3);
                            break;
                        case $value > 0.01 :
                            $value = round($value, 4);
                            break;
                    }
                    $lineStr .= $value . "-";
                }
                $lineStr = trim($lineStr, "-");
            }
            $lineStr .= "|\n";
            fwrite($s, $lineStr);
        }
        fclose($s);
        sdump($res->toArray());
    }

    /**
     * 写入文件
     */
    function writeFileSuggest()
    {
        $s = fopen(APP_PATH . "/public/static/建议.md", "a");
        fwrite($s, $GLOBALS['markdown_content']);
        fwrite($s, "<br>\n");
        fclose($s);
    }

    /**
     * 币安合约
     */
    public function binanceFutures()
    {
        $res = JokeTrade::instance()->where([
            "platform" => "币安合约",
        ])->select();
        foreach ($res as $key => $value) {
            JokeTrade::instance()->delete($value['id']);
        }
        append_file(APP_PATH . "/public/static/合约.md", date("Y-m-d H:i:s") . "套套<br>\n");
        $timestamp = time() . "000";
        $dateStr = "timestamp={$timestamp}";
        $sign = hash_hmac("sha256", $dateStr,
            "wtYEEGbTRwO2w1BnNklcG8hL6fEue3TXKSFnzDjKIJsOc9klGLcbw8TTYdRmExXH");
        $url = 'https://dapi.binance.com/dapi/v1/positionRisk?' . $dateStr . "&signature={$sign}";
        $header = ["X-MBX-APIKEY" => "bQFVXRGsAOg8C3i6vZUSa9cMtsfvNBuAnzUbYt9awl1C4h8HWXqaLrpG7C2G31UP"];
        $res = proxy_get($url, [], $header);
        foreach ($res as $key => $value) {
            if (!empty($value['positionAmt'])) {
                $value['entryPrice'] = round($value['entryPrice'], 3);
                append_file(APP_PATH . "/public/static/合约.md",
                    "|{$value['symbol']}|{$value['entryPrice']}({$value['positionAmt']})|" . "\n");
                JokeTrade::instance()->insert([
                    'symbol' => $value['symbol'],
                    'platform' => "币安合约",
                    'price' => $value['entryPrice'],
                    'num' => $value['positionAmt'],
                    'create_time' => time(),
                    'update_time' => time(),
                ]);
            }
        }
        append_file(APP_PATH . "/public/static/合约.md", "<br>\n");
        sdump("finish");
    }

    /**
     * 币安现货被套计算
     */
    public function binanceTrade()
    {
        $res = JokeTrade::instance()->where([
            "platform" => "币安",
        ])->select();
        foreach ($res as $key => $value) {
            JokeTrade::instance()->delete($value['id']);
        }
        append_file(APP_PATH . "/public/static/现货.md", date("Y-m-d H:i:s") . "套套<br>\n");
        foreach (BINANCETRADEMAP as $key => $value) {
            $res = $this->binanceWaitSell(str_replace("-", "", $key), $value);
            if (!empty($res)) {
                append_file(APP_PATH . "/public/static/现货.md", $res);
                echo "$key-success<br><br>\n";
                usleep(200000);
            } else {
                echo "$key-defeated<br><br>\n";
            }
        }
        append_file(APP_PATH . "/public/static/现货.md", "<br>\n");
        sdump("finish");
    }

    /**
     * 欧意现货被套计算
     */
    public function ouyiTrade()
    {
        $res = JokeTrade::instance()->where([
            "platform" => "欧易",
        ])->select();
        foreach ($res as $key => $value) {
            JokeTrade::instance()->delete($value['id']);
        }
        append_file(APP_PATH . "/public/static/欧易现货.md", date("Y-m-d H:i:s") . "套套<br>\n");
        foreach (OUYITRADEMAP as $key => $value) {
            $res = $this->ouyiWaitSell($key, $value);
            if (!empty($res)) {
                append_file(APP_PATH . "/public/static/欧易现货.md", $res);
                echo "$key-success<br><br>\n";
            } else {
                echo "$key-defeated<br><br>\n";
            }
        }
        append_file(APP_PATH . "/public/static/欧易现货.md", "<br>\n");
        sdump("finish");
    }

    /**
     * 欧意现货(单个)被套计算
     *
     * @param string $instid
     *
     * @return string
     */
    protected function ouyiWaitSell($instid = 'OKB-USDT', $platform = '')
    {
        $utc = gmdate("Y-m-d\TH:i:s\Z");
        $requestPath = "/api/v5/trade/fills-history?instType=SPOT&instId=" . $instid;
        $dateStr = $utc . 'GET' . $requestPath;
        $sign = base64_encode(hash_hmac("sha256", $dateStr,
            "79259294E6138A03173896A6A75E6B7A", TRUE));
        $url = 'https://www.okex.com' . $requestPath;
        $header = [
            "OK-ACCESS-KEY" => "79d27763-a463-4cc2-94e5-d9861347fb43",
            "OK-ACCESS-SIGN" => $sign,
            "OK-ACCESS-TIMESTAMP" => $utc,
            "OK-ACCESS-PASSPHRASE" => "Ap225851",
            "OK-TEXT-TO-SIGN" => $dateStr,
        ];
        $res = proxy_get($url, [], $header)['data'];
        //价格排序
        array_multisort(array_column($res, "fillPx"), SORT_DESC, $res);
        $buyArr = [];
        $sellArr = [];
        //价格录入
        foreach ($res as $key => $value) {
            $value['quoteQty'] = $value['fillPx'] * $value['fillSz'];
            if (!empty($value["side"] == "buy")) {
                $buyArr[] = $value;
            } else {
                $sellArr[] = $value;
            }
        }
        //价格抵消
        foreach ($buyArr as $key2 => &$buyValue) {
            foreach ($sellArr as $key1 => &$sellValue) {
                if ($sellValue['fillPx'] > $buyValue['fillPx'] * 1.02 && $sellValue['quoteQty'] >= 0 &&
                    $buyValue['quoteQty'] >= 0) {
                    if ($sellValue['quoteQty'] > $buyValue['quoteQty']) {
                        $sellValue['quoteQty'] -= $buyValue['quoteQty'];
                        $buyValue['quoteQty'] = 0;
                        unset($buyArr[$key2]);
                    } else {
                        if ($sellValue['quoteQty'] < $buyValue['quoteQty']) {
                            $buyValue['quoteQty'] -= $sellValue['quoteQty'];
                            $sellValue['quoteQty'] = 0;
                            unset($sellArr[$key1]);
                        } else {
                            $buyValue['quoteQty'] = $sellValue['quoteQty'] = 0;
                            unset($sellArr[$key1]);
                            unset($buyArr[$key2]);
                        }
                    }
                }
                if ($buyValue['quoteQty'] < 1) {
                    unset($buyArr[$key2]);
                }
                if ($sellValue['quoteQty'] < 1) {
                    unset($sellArr[$key1]);
                }
            }
        }

        $wait_sell = [];
        //构造波段(1.1)价格
        foreach ($buyArr as $key => $value) {
            $wait_sell[] = ['quoteQty' => ceil($value['quoteQty']), 'fillPx' => $value['fillPx'] * 1.11];
        }
        //价格排序
        array_multisort(array_column($wait_sell, "fillPx"), SORT_ASC, $wait_sell);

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
            if ($wait_sell[$key]['quoteQty'] <= 300) {
                if (!empty($wait_sell[$pre_key]) &&
                    $wait_sell[$pre_key]['fillPx'] * 1.1 >= $wait_sell[$key]['fillPx']) {
                    $wait_sell[$key]['quoteQty'] += $wait_sell[$pre_key]['quoteQty'];
                    unset($wait_sell[$pre_key]);
                } elseif ($wait_sell[$key]['quoteQty'] <= 100) {
                    $pre_value += $wait_sell[$key]['quoteQty'];
                }
            }
            $pre_key = $key;
        }


        $ret = "";
        $sum = 0;
        foreach ($wait_sell as $key => $value) {
            $ret .= "{$value["fillPx"]}({$value["quoteQty"]}),";
            $sum += $value["quoteQty"];
            if ($value["quoteQty"] > 10) {
                JokeTrade::instance()->insert([
                    'symbol' => $instid,
                    'platform' => "欧易",
                    'price' => $value["fillPx"],
                    'num' => $value["quoteQty"],
                    'create_time' => time(),
                    'update_time' => time(),
                ]);
            }
        }
        if ($sum > 10) {
            echo "|$instid($platform)($sum)|$ret|<br>\n";
            return "|$instid($platform)($sum)|$ret|\n";
        } else {
            return "";
        }
    }

    /**
     * 币安现货(单个)被套计算
     *
     * @param string $instid
     *
     * @return string
     */
    protected function binanceWaitSell($instid = 'BNBUSDT', $platform = '')
    {
        $timestamp = time() . "000";
        $dateStr = "timestamp={$timestamp}&recvWindow=60000&symbol={$instid}";
        $sign = hash_hmac("sha256", $dateStr,
            "wtYEEGbTRwO2w1BnNklcG8hL6fEue3TXKSFnzDjKIJsOc9klGLcbw8TTYdRmExXH");
        $url = 'https://api.binance.com/api/v3/myTrades?' . $dateStr . "&signature={$sign}";
        $header = ["X-MBX-APIKEY" => "bQFVXRGsAOg8C3i6vZUSa9cMtsfvNBuAnzUbYt9awl1C4h8HWXqaLrpG7C2G31UP"];
        $res = proxy_get($url, [], $header);
        //价格排序
        array_multisort(array_column($res, "price"), SORT_DESC, $res);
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
        foreach ($buyArr as $key2 => &$buyValue) {
            foreach ($sellArr as $key1 => &$sellValue) {
                if ($sellValue['price'] > $buyValue['price'] * 1.02 && $sellValue['quoteQty'] >= 0 &&
                    $buyValue['quoteQty'] >= 0) {
                    if ($sellValue['quoteQty'] > $buyValue['quoteQty']) {
                        $sellValue['quoteQty'] -= $buyValue['quoteQty'];
                        $buyValue['quoteQty'] = 0;
                        unset($buyArr[$key2]);
                    } else {
                        if ($sellValue['quoteQty'] < $buyValue['quoteQty']) {
                            $buyValue['quoteQty'] -= $sellValue['quoteQty'];
                            $sellValue['quoteQty'] = 0;
                            unset($sellArr[$key1]);
                        } else {
                            $buyValue['quoteQty'] = $sellValue['quoteQty'] = 0;
                            unset($sellArr[$key1]);
                            unset($buyArr[$key2]);
                        }
                    }
                }
                if ($buyValue['quoteQty'] < 1) {
                    unset($buyArr[$key2]);
                }
                if ($sellValue['quoteQty'] < 1) {
                    unset($sellArr[$key1]);
                }
            }
        }

        $wait_sell = [];
        //构造波段(1.1)价格
        foreach ($buyArr as $key => $value) {
            $wait_sell[] = ['quoteQty' => ceil($value['quoteQty']), 'price' => $value['price'] * 1.11];
        }
        //价格排序
        array_multisort(array_column($wait_sell, "price"), SORT_ASC, $wait_sell);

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
            if ($wait_sell[$key]['quoteQty'] <= 300) {
                if (!empty($wait_sell[$pre_key]) &&
                    $wait_sell[$pre_key]['price'] * 1.1 >= $wait_sell[$key]['price']) {
                    $wait_sell[$key]['quoteQty'] += $wait_sell[$pre_key]['quoteQty'];
                    unset($wait_sell[$pre_key]);
                } elseif ($wait_sell[$key]['quoteQty'] <= 100) {
                    $pre_value += $wait_sell[$key]['quoteQty'];
                }
            }
            $pre_key = $key;
        }


        $ret = "";
        $sum = 0;
        foreach ($wait_sell as $key => $value) {
            $value["price"] = (string)$value["price"];
            $ret .= "{$value["price"]}({$value["quoteQty"]}),";
            $sum += $value["quoteQty"];
            if ($value["quoteQty"] > 10) {
                JokeTrade::instance()->insert([
                    'symbol' => $instid,
                    'platform' => "币安",
                    'price' => $value["price"],
                    'num' => $value["quoteQty"],
                    'create_time' => time(),
                    'update_time' => time(),
                ]);
            }
        }
//        if (!empty($sellArr)) {
//            foreach ($sellArr as $key => $value) {
//                if ($value["quoteQty"] > 10) {
//                    $ret .= "{$value["fillPx"]}(-{$value["quoteQty"]}),";
//                }
//            }
//        }
        if ($sum > 10) {
            echo "|$instid($platform)($sum)|$ret|<br>\n";
            return "|$instid($platform)($sum)|$ret|\n";
        } else {
            return "";
        }


    }

}

