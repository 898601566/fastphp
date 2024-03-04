<?php

namespace app\index\controller;

use app\index\model\DayBaseAnalysis;
use app\index\model\DayBtcAnalysis;
use app\index\model\WeekBaseAnalysis;
use common\Http;
use fastphp\base\Controller;
use fastphp\base\Request;
use Helper\DateHelper;

class Bi extends Controller
{
    function getAnlysis()
    {
        $param = Request::instance()->input_extract(
            [
                "symbol" => "BTC",
                "cycle" => "1D",
                "date" => "2021-05-01",
            ]
        );
        $model = DayBaseAnalysis::instance();
        if (strtoupper($param["cycle"]) == "1W") {
            $model = WeekBaseAnalysis::instance();
        }

        $list = $model->order(["start_date asc"])
                      ->where("symbol", "=", $param["symbol"])
                      ->where("start_date", ">=", "2021-05-01")
                      ->select();
        $date_list = [];
        foreach ($list as $key => $value) {
            $date_list[] = DateHelper::toDate($value["start_date"], "n-j");
            $price_list[] = round($value["now_price"], 3);
            $highest_price_list[] = round($value["highest_price"], 3);
            $lowest_price_list[] = round($value["lowest_price"], 3);
            $avg_highest_price_list[] = round($value["avg_highest_price"], 3);
            $avg_lowest_price_list[] = round($value["avg_lowest_price"], 3);
            $rsi_list[] = $value["rsi"];
            $avg_highest_ratio_list[] = round($value["avg_highest_ratio"]* 100, 3) ;
            $avg_lowest_ratio_list[] = round($value["avg_lowest_ratio"]* 100, 3) ;
            $avg_highest_change_list[] = round($value["avg_highest_change"], 3);
            $avg_lowest_change_list[] = round($value["avg_lowest_change"], 3);
        }
        $this->sendJson([
            "code" => 0,
            "msg" => "ok",
            "data" => [
                "title" => $param["symbol"] . "-" . $param["cycle"],
                "price_list" => $price_list,
                "highest_price_list" => $highest_price_list,
                "lowest_price_list" => $lowest_price_list,
                "date_list" => $date_list,
                "avg_highest_price_list" => $avg_highest_price_list,
                "avg_lowest_price_list" => $avg_lowest_price_list,
                "rsi_list" => $rsi_list,
                "avg_highest_ratio_list" => $avg_highest_ratio_list,
                "avg_lowest_ratio_list" => $avg_lowest_ratio_list,
                "avg_highest_change_list" => $avg_highest_change_list,
                "avg_lowest_change_list" => $avg_lowest_change_list,
            ],
        ]);
    }

    function showAnlysis()
    {
        $param = Request::instance()->input_extract(
            [
                "symbol" => "BTC",
                "cycle" => "1W",
                "date" => "2021-05-01",
            ]
        );
        $html = $this->render('showAnlysis', $param);
        $this->sendHtml($html);
    }
}

