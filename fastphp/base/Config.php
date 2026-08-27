<?php

namespace fastphp\base;

/**
 * 配置类（单例）：加载 config/ 目录下的 PHP 配置文件
 *
 * 支持点分语法访问多级配置：load('regular_expression') 加载
 * config/regular_expression.php；同一文件只 require 一次（静态属性 $file 缓存）。
 * 应用级配置（数据库、调试开关等）在 .env 中维护，经 env() 读取，不走本类。
 */
class Config
{
    use InstanceTrait;

    /**
     * @var array 已加载配置文件的内存缓存（文件路径 => 配置数组）
     */
    static $file = [];
    /**
     * @var string 配置文件所在目录（默认 APP_PATH/config/）
     */
    static $dir = APP_PATH . 'config/';

    /**
     * @return array
     */
    public static function getDir(): array
    {
        return static::$dir;
    }

    /**
     * @param array $dir
     */
    public static function setDir($dir): void
    {
        static::$dir = $dir;
    }


    /**
     * 加载配置项,请先设置配置项路径
     *
     * 以点分路径逐层下钻：load('a.b.c') 依次取 config/a.php 结果中的
     * ['b']['c']；文件不存在或层级缺失时返回空数组。
     *
     * @param string $name 配置名（文件名[.键名.键名...]）
     *
     * @return array|mixed 配置值，找不到时为空数组
     */
    public function load($name)
    {
        $ret = [];
        if (!empty($name)) {
            $file_path = explode(".", $name);
            if (!empty($file_path)) {
                $real_path = sprintf('%s%s%s', static::$dir, $file_path[0], '.php');
                if (is_file($real_path)) {
                    if (empty(static::$file[$real_path])) {
                        static::$file[$real_path] = require_once($real_path);
                    }
                    $ret = static::$file[$real_path];
                    unset($file_path[0]);
                    foreach ($file_path as $key => $value) {
                        if (isset($ret[$value])) {
                            $ret = $ret[$value];
                        }
                    }
                }
            }
        }
        return $ret;
    }
}
