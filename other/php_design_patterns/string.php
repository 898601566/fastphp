<?php
echo '\反斜杠在字符串的区别';
echo '<br>';
the_print(strlen("123\0456"));
the_print(strlen('123\0456'));
echo "123\0456";
echo '<br>';
echo '123\0456';
echo '<br>';
echo count("abc");
echo '<br>';
var_dump(is_string(3));
var_dump(is_string('3'));