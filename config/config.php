<?php

$config['db'] = [];
// 数据库配置
$config['db']['host'] = 'localhost';
$config['db']['username'] = 'root';
$config['db']['password'] = 'root';
$config['db']['dbname'] = 'test';

// 默认控制器和操作名
$config['default_module'] = 'index';
$config['default_controller'] = 'index';
$config['default_action'] = 'index';

//项目名称用于路由
$config['project_name'] = 'fastphp';

return $config;