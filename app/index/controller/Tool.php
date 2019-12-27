<?php

namespace app\index\controller;

use common\ArrayTest;
use common\Http;
use fastphp\base\Controller;
use app\models\Item;
use fastphp\base\Url;

class Tool extends Controller
{
    public function index()
    {
        $html = $this->render();
        $this->sendHtml($html);
    }

    public function urlToRaw($encode = '')
    {
        $key_map_value = [];
        $encode = !empty($_POST['encode']) ? $_POST['encode'] : '';
        $raw_str = urldecode($encode);
        $print_arr = [];
        $raw_arr = [];
        if ($raw_str) {
            $raw_arr = explode('&', $raw_str);
            //参数是数组的
            $arr_name_map_value = [];
            foreach ($raw_arr as $key => $value) {
                //祛除空数值的参数名
                if (!empty($value) && $value[strlen($value) - 1] === "=") {
                    unset($raw_arr[$key]);
                    continue;
                }
                //祛除回车
                $raw_arr[$key] = trim($raw_arr[$key], '\n');
                //提取参数是数组的
                $pos = strpos($value, '[]');
                if ($pos) {
                    unset($raw_arr[$key]);
                    $temp = substr($value, 0, $pos);
                    $temp = [$temp, explode("=", $value)[1]];
                    $arr_name_map_value[] = $temp;
                } else {
                    $print_arr[] = explode("=", $value);
                }
            }
            //参数是数组的,顺序key
            $arr_name_count = [];
            //导入参数数组
            foreach ($arr_name_map_value as $key => $value) {
                if (empty($arr_name_count[$value[0]])) {
                    $arr_name_count[$value[0]] = 0;
                }
                $raw_arr[] = sprintf('%s[%s]=%s', $value[0], $arr_name_count[$value[0]], $value[1]);
                $print_arr[] = [sprintf('%s[%s]', $value[0], $arr_name_count[$value[0]]), $value[1]];
                $arr_name_count[$value[0]]++;
            }
        }
        $raw_str = implode('&', $raw_arr);
        $this->assign('raw_str', $raw_str);
        $this->assign('encode', $encode);
        $this->assign('print_arr', $print_arr);
        $html = $this->render();

        $this->sendHtml($html);
    }


}
