<?php
// 加载框架文件
// Web 部署时站点根目录应指向本目录（public/），静态资源可直接访问；
// 也支持 CLI 模式：php index.php 模块 控制器 方法
require(__DIR__ . '/../fastphp/Fastphp.php');

if (!empty($argc) && !empty($argv)) {
// 实例化框架类
    echo (new fastphp\Fastphp())->run($argc, $argv);
} else {
// 实例化框架类
    echo (new fastphp\Fastphp())->run();
}


