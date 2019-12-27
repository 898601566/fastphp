<?php
/**
 * User: zhengze
 * Date: 2019/11/13
 * Time: 15:34
 */
include __DIR__ . '/../vendor/autoload.php';
define("ROOT_PATH", dirname(__DIR__) . "autoload.php/");
define('APP_PATH', __DIR__ . '/php_design_patterns/');
function __autoload($class)
{
    $file = [];
    $file[] = $class . '.php';
    $file[] = APP_PATH . str_replace('\\', '/', $class) . '.php';
    foreach ($file as $key => $value) {
        if (is_file($value)) {
            include $value;
            return;
        }
    }
}

spl_autoload_register('__autoload');
