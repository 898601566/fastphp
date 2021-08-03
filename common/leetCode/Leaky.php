<?php

namespace common\leetCode;

class Leaky
{
    public $contain = 0;
    public $leakSpeed = 0;
    public $water = 0;
    public $preTime = 0;
    public $_redis = 0;

    /**
     * @param $contain 容量
     * @param $leakSpeed 漏出速度
     */
    public function __construct($contain, $leakSpeed)
    {
        $this->_redis = new \Redis();
        $this->_redis->connect('redis');
        $this->_redis->hMSet("leaky", [
            'contain' => $contain,
            'leakSpeed' => $leakSpeed,
            'water' => $this->water,
            'preTime' => $this->leakSpeed,
        ]);
    }

    /**
     * 漏桶算法
     * @Author
     * @DateTime
     *
     * @param    [type]     $addNum             [int 每次注入桶中的水量]
     *
     * @return   [type]                         [bool,返回可否继续注入true/false]
     */
    public function leaky($addNum)
    {
        $leaky = $this->_redis->hGetAll("leaky");
        $curTime = time();
        //上次结束到本次开始，流出去的水
        $leakWater = ($curTime - $leaky['preTime']) * $leaky['leakSpeed'];
        //上次结束时候的水量减去流出去的水，也就是本次初始水量
        $leaky['water'] = $leaky['water'] - $leakWater;
        //水量不可能为负，漏出大于进入则水量为0
        $leaky['water'] = ($leaky['water'] >= 0) ? $leaky['water'] : 0;
        //更新本次漏完水的时间
        $leaky['preTime'] = $curTime;
        //水小于总容量则可注入，否则不可注入
        if (($leaky['water'] + $addNum) <= $leaky['contain']) {
            $leaky['water'] += $addNum;
            $this->_redis->hMSet("leaky", $leaky);
            return TRUE;
        } else {
            $leaky['water'] = $leaky['contain'];
            $this->_redis->hMSet("leaky", $leaky);
            return FALSE;
        }
    }

    public function run()
    {

        for ($i = 0; $i < 30; $i++) {
            $res = $this->leaky($i);
            var_dump($res);
            usleep(100000);
        }

    }
}
