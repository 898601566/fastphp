<?php

class Http
{
    protected $form_data;
    protected $doclever_body;
    protected $result;

    public function form_data_array($form_data)
    {
        $str = $form_data;
        $str = urldecode($str);
//        $str = preg_replace('/\n/', ',', $str);
        $arr = explode('&', $str);
        $this->form_data = [];
        foreach ($arr as $key => $value) {
            $value = explode('=', $value);
            $this->form_data[$value[0]] = $value[1];
        }
    }

    public function doclever_body_array($doclever_body)
    {
        $str = $doclever_body;
        $str = preg_replace('/\r\s文本\r\s/', ' ', $str);
        $str = preg_replace('/\n/', ',', $str);
        $arr = explode(',', $str);
        $this->doclever_body = [];
        foreach ($arr as $key => $value) {
            $value = explode(' ', $value);
            $this->doclever_body[$value[0]] = $value[1];
        }

    }

    public function result_doclever_http()
    {
        foreach ($this->doclever_body as $key => $value) {
            $this->doclever_body[$key] = preg_replace("/\r*\n*\s*/", '', $value);
        }

        foreach ($this->form_data as $key => $value) {
            $this->form_data[$key] = preg_replace('/\r*\n*\s*/', '', $value);
        }

        $this->result = array_merge_recursive($this->doclever_body, $this->form_data);
        echo "<pre>";
        var_dump([$this->result]);
        exit;
    }

    public function print_result()
    {
        echo "<pre>";
        var_export($this->result);
    }

    public function print_doclever_body()
    {
        echo "<pre>";
        var_export($this->doclever_body);
    }

    public function print_form_data()
    {
        echo "<pre>";
        var_export($this->form_data);
    }
}

$str = "information_id=&nocell=false&if_no_houses=&otype=floor_door&usertype=1&medium_group_id=1&mode_type=1&villa_type=&houses_id=1&houses_name=%E4%BF%8A%E6%9D%B0%E5%8D%8E%E5%BA%9C&area_id=1&road_id=9&build_id=&build_name=1%23&unit_name=1%23&build_floor=1&build_floors=2&housing_id=&floor_door=0102&mode_id=&room=1&hall=2&kitchen=3&toilet=4&balcony=3&house_build_space=100&decorated_status=2&orientations=5&total_price=99&daylighting=&information_title=%E8%BF%99%E6%98%AF%E8%92%8B%E4%B8%80%E4%B8%80%E7%9A%84%E6%88%BF%E5%95%8A%2C%E5%A5%A2%E5%8D%8E%E5%A4%A7%E6%B0%94%E4%B8%8A%E6%A1%A3%E6%AC%A1&selling_point_desc=%E8%BF%99%E6%98%AF%E8%92%8B%E4%B8%80%E4%B8%80%E7%9A%84%E6%88%BF%E5%95%8A%2C%E8%BF%99%E6%98%AF%E8%92%8B%E4%B8%80%E4%B8%80%E7%9A%84%E6%88%BF%E5%95%8A%2C%E8%BF%99%E6%98%AF%E8%92%8B%E4%B8%80%E4%B8%80%E7%9A%84%E6%88%BF%E5%95%8A%2C%E8%BF%99%E6%98%AF%E8%92%8B%E4%B8%80%E4%B8%80%E7%9A%84%E6%88%BF%E5%95%8A&features%5B%5D=1&features%5B%5D=2&features%5B%5D=7&imgs%5B%5D=image%2Fershou_information%2F1137438%2F2019%2F11%2F20%2F101628%2FFnXanhT5a5VWelnc3qoIwZL_MMnm.jpg&imgs%5B%5D=image%2Fershou_information%2F1137438%2F2019%2F11%2F20%2F101628%2FFhXStqb43BzQTSg8LV5u_q2Hxhsb.jpg&imgs%5B%5D=image%2Fershou_information%2F1137438%2F2019%2F11%2F20%2F101628%2FFl5A8VqswSmTUeiCwVddqIg7FMC2.jpg&imgs%5B%5D=image%2Fershou_information%2F1137438%2F2019%2F11%2F20%2F101629%2FFiVIAJyBofLYqPNyF2lySrwTAKgb.jpg&imgs%5B%5D=image%2Fershou_information%2F1137438%2F2019%2F11%2F20%2F101629%2FFiL1rxOF5yYW-n2m8TIRc1B36OKt.jpg&lsimgs%5B0%5D%5Bimg_url%5D=image%2Fershou_information%2F1137438%2F2019%2F11%2F20%2F101628%2FFnXanhT5a5VWelnc3qoIwZL_MMnm.jpg&lsimgs%5B0%5D%5Bfull_img_url%5D=https%3A%2F%2Fbucket-dev.365haofang.com%2F_RAW_%2Fimage%2Fershou_information%2F1137438%2F2019%2F11%2F20%2F101628%2FFnXanhT5a5VWelnc3qoIwZL_MMnm.jpg&lsimgs%5B1%5D%5Bimg_url%5D=image%2Fershou_information%2F1137438%2F2019%2F11%2F20%2F101628%2FFhXStqb43BzQTSg8LV5u_q2Hxhsb.jpg&lsimgs%5B1%5D%5Bfull_img_url%5D=https%3A%2F%2Fbucket-dev.365haofang.com%2F_RAW_%2Fimage%2Fershou_information%2F1137438%2F2019%2F11%2F20%2F101628%2FFhXStqb43BzQTSg8LV5u_q2Hxhsb.jpg&lsimgs%5B2%5D%5Bimg_url%5D=image%2Fershou_information%2F1137438%2F2019%2F11%2F20%2F101628%2FFl5A8VqswSmTUeiCwVddqIg7FMC2.jpg&lsimgs%5B2%5D%5Bfull_img_url%5D=https%3A%2F%2Fbucket-dev.365haofang.com%2F_RAW_%2Fimage%2Fershou_information%2F1137438%2F2019%2F11%2F20%2F101628%2FFl5A8VqswSmTUeiCwVddqIg7FMC2.jpg&lsimgs%5B3%5D%5Bimg_url%5D=image%2Fershou_information%2F1137438%2F2019%2F11%2F20%2F101629%2FFiVIAJyBofLYqPNyF2lySrwTAKgb.jpg&lsimgs%5B3%5D%5Bfull_img_url%5D=https%3A%2F%2Fbucket-dev.365haofang.com%2F_RAW_%2Fimage%2Fershou_information%2F1137438%2F2019%2F11%2F20%2F101629%2FFiVIAJyBofLYqPNyF2lySrwTAKgb.jpg&lsimgs%5B4%5D%5Bimg_url%5D=image%2Fershou_information%2F1137438%2F2019%2F11%2F20%2F101629%2FFiL1rxOF5yYW-n2m8TIRc1B36OKt.jpg&lsimgs%5B4%5D%5Bfull_img_url%5D=https%3A%2F%2Fbucket-dev.365haofang.com%2F_RAW_%2Fimage%2Fershou_information%2F1137438%2F2019%2F11%2F20%2F101629%2FFiL1rxOF5yYW-n2m8TIRc1B36OKt.jpg&cover=&medium_truename=%E5%A4%A9%E7%BA%BF%E5%AE%9D%E5%AE%9D&phone=13557292307&if_elevator=1&disFloors=false&meidum_if_buy_ershou_package=1&address=";
$str2 = '
houses_name
文本
小区名称
houses_id
文本
小区ID
build_name
文本
楼栋号
build_id
文本
楼栋ID
unit_name
文本
单元号
build_floor
文本
楼层
build_floors
文本
共有楼层
door
文本
门牌号（套间使用）
mode_id
文本
户型ID（自动匹配时不用传）
room
文本
室（自动匹配时不用传）
hall
文本
厅（自动匹配时不用传）
kitchen
文本
厨（自动匹配时不用传）
toilet
文本
卫（自动匹配时不用传）
balcony
文本
阳台（自动匹配时不用传）
orientations
文本
朝向
decorated_status
文本
装修
house_build_space
文本
建筑面积（自动匹配时不用传）
if_elevator
文本
是否有电梯（自动匹配时不用传）
information_title
文本
标题
selling_point_desc
文本
卖点
features[]
文本
特色，多个提交:medium_choice_feature
imgs[]
文本
图片，多个type="hidden" name="imgs[]"
medium_phone
文本
中介手机号
medium_truename
文本
中介名称
total_price
文本
售价
property_type
文本
物业类型对应houses_property_type
daylighting
文本
采光，自建房 对应配置文件 daylighting
address
文本
自建房或无小区的地址
villa_type
文本
别墅的建筑字段 1：独栋  2：连排
if_no_houses
文本
是否是无小区别墅  1：是  2：不是
mode_type
文本
房型
floor_door
文本
门牌号(别墅使用)
houses_areas
文本
区域（地皮，商铺，写字楼）
medium_group_id
文本
发布类型1中介2业主
area_id
文本
区域
road_id
文本
路段
';

$obj = new Http();
$obj->doclever_body_array($str2);
$obj->form_data_array($str);
$obj->result_doclever_http();
//$obj->print_doclever_body();
//$obj->print_form_data();
//$obj->print_result();
