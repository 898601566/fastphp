<?php

namespace view;
class Testn
{

    public function createArr($num, $max)
    {
        $arr = [];
        for ($i = 0; $i < $num; $i++) {
            $arr[] = rand(0, $max);
        }
        return $arr;
    }
}