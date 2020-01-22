<?php

namespace common;

use fastphp\base\InstanceTrait;

class ArrayTest
{

    use InstanceTrait;
    public function run()
    {
        $this->add();
    }

    public function add()
    {
        $array1 = array("color" => "red", 2, 4);
        $array2 = array("a", "b", "color" => "green", "shape" => "trapezoid", 4);
        $array3 = array("a", "b");
        $array4 = array("c", "d");
        $array5 = $array1 + $array2;
        $array6 = $array3 + $array4;
        the_print('$array1');
        var_export($array1);
        the_print('$array2');
        var_export($array2);
        the_print('$array3');
        var_export($array3);
        the_print('$array4');
        var_export($array4);
        the_print('$array5 = $array1 + $array2');
        var_export($array5);
        the_print('$array6 = $array3 + $array4');
        var_export($array6);
        the_print('结论:只保留第一个数组的');
        return null;
    }

    function test()
    {
        $array1 = array("color" => "red", 2, 4);
        $array2 = array("a", "b", "color" => "green", "shape" => "trapezoid", 4);
        $array3 = array(1, 2, 3, 4);
        $array4 = array(5, 6, 7, 8, 9);
        var_dump($array1);
        var_dump($array2);
        $array5 = $array1 + $array2;
        $array6 = array_merge($array1, $array2);
        var_dump($array5);
        var_dump($array6);
        $array7 = $array3 + $array4;
        var_dump($array7);

        $array8 = [
            'i' => 0,
            'o' => null,
            '8' => 0,
            'h' => 0,
            'g' => 0,
            'f' => 1,
            'k' => 1,
            'l' => 1,
        ];
        $array8 = array_filter($array8);
        var_dump($array8);
    }


}

