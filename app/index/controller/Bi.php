<?php

namespace app\index\controller;

use app\index\model\DayBaseAnalysis;
use app\index\model\DayBtcAnalysis;
use common\Http;
use fastphp\base\Controller;
use Helper\DateHelper;

class Bi extends Controller
{
    function getBtcAnlysis()
    {
        $symbol = "ETH";
        $list = DayBaseAnalysis::instance()->order(["start_date asc"])
                              ->where("symbol", "=", "ETH")
                              ->where("start_date", ">=", "2021-05-01")
                              ->select();
        $date_list = [];
        foreach ($list as $key => $value) {
            $date_list[] = DateHelper::toDate($value["start_date"], "n-j");
            $price_list[] = round($value["now_price"],5);
            $avg_highest_price_list[] = round($value["avg_highest_price"],5);
            $avg_lowest_price_list[] = round($value["avg_lowest_price"],5);
            $rsi_list[] = $value["rsi"];
            $avg_highest_ratio_list[] = round($value["avg_highest_ratio"],5)*100;
            $avg_lowest_ratio_list[] = round($value["avg_lowest_ratio"],5)*100;
        }
        $this->sendJson([
            "code" => 123,
            "msg" => "ok",
            "data" => [
                "title" => $symbol,
                "price_list" => $price_list,
                "date_list" => $date_list,
                "avg_highest_price_list" => $avg_highest_price_list,
                "avg_lowest_price_list" => $avg_lowest_price_list,
                "rsi_list" => $rsi_list,
                "avg_highest_ratio_list" => $avg_highest_ratio_list,
                "avg_lowest_ratio_list" => $avg_lowest_ratio_list,
            ],
        ]);
    }

    function btcAnlysis()
    {
        $html = $this->render('btcAnlysis');
        $this->sendHtml($html);
    }
}

