<?php
// 加载框架文件
require(__DIR__ . '/../fastphp/Fastphp.php');

if (!empty($argc) && !empty($argv)) {
// 实例化框架类
    echo (new fastphp\Fastphp())->run($argc, $argv);
} else {
// 实例化框架类
    echo (new fastphp\Fastphp())->run();
}


