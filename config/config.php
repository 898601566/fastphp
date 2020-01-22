<?php

$config['db'] = [];
// 数据库配置
$config['db']['host'] = 'mysql';
$config['db']['username'] = 'root';
$config['db']['password'] = 'Ro225851';
$config['db']['dbname'] = 'fastphp';

// 默认控制器和操作名
$config['default_module'] = 'index';
$config['default_controller'] = 'index';
$config['default_action'] = 'index';

//项目名称用于本地环境路由 eg:fastphp
$config['project_name'] = '';

//是否是测试模式
$config['app_debug'] = true;
//输出类型,已实现html和json
$config['return_type'] = 'html';
return $config;