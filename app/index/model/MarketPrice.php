<?php

namespace app\index\model;

use fastphp\base\InstanceTrait;
use model\Model;

/**
 * MarketPrice
 */
class MarketPrice extends Model
{
    use  InstanceTrait;

    /**
     * 自定义当前模型操作的数据库表名称，
     * 如果不指定，默认为类名称的小写字符串，
     * 这里就是 item 表
     * @var string
     */
    public $table = 'market_price';
    public $id = "id";
}
