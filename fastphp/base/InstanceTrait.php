<?php
/**
 * Created by PhpStorm.
 * User: zhengze
 * Date: 2019/7/1
 * Time: 18:29
 */

namespace fastphp\base;

/**
 * 获取类实例(单例)
 * @package app\common\traits
 *
 * 使用方式：类中 use 本 trait 后，调用 类名::instance() 获取进程内唯一实例。
 * 注意：实例在请求生命周期内全局共享，存放可变状态会影响后续调用
 * （例如单测之间的状态残留），新增类时优先考虑无状态设计。
 */
trait InstanceTrait
{

    /**
     * @var static|null 当前类的单例实例
     */
    protected static $instance = null;

    /**
     * 获取单例实例（首次调用时创建）
     *
     * 构造过程中抛出异常时交由 ExceptionHandler 渲染并返回 null，
     * 调用方需注意此时可能拿到 null。
     *
     * @param array $options 传给构造方法的参数
     * @return static|null
     */
    public static function instance($options = [])
    {
        if (is_null(static::$instance)) {
            try {
                static::$instance = new static($options);
            } catch (\Throwable $e) {
                ExceptionHandler::instance()->render($e);
            }
        }
        return static::$instance;
    }
}
