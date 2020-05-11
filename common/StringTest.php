<?php

namespace common;

use fastphp\base\InstanceTrait;

class StringTest
{
    use InstanceTrait;

    public function run()
    {
        the_print('strcmp("字符串","字符串")');
        the_print(strcmp("a","bsd"));
        the_print('\反斜杠在字符串的区别');
        the_print('strlen("123\0456")');
        the_print("123\0456", 0);
        the_print("strlen('123\\0456')");
        the_print('123\0456', 0);
        the_print('count("abc")');
        the_print(count("abc"));
        the_print('is_string(3)');
        the_print(is_string(3));
        the_print('is_string("3")');
        the_print(is_string("3"));
    }
}
