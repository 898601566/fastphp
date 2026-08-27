<?php

namespace fastphp\base;

use Helper\ArrayHelper;

/**
 * URL 生成类（单例）：按框架路由规则生成链接
 *
 * 生成的地址形如 //host/{模块}/{控制器}/{方法}?参数，
 * 相对路径支持 1~3 段写法（见 formatRelativePath），缺省部分用当前请求补全。
 * 视图中通常直接使用 common/common.php 的全局函数 url()。
 */
class Url
{
    use InstanceTrait;

    /**
     * @var string 补全后的 模块/控制器/方法 路径
     */
    protected $module_controller_action;

    /**
     * 生成 URL
     *
     * @param string $relative_path 相对路径：一段视为方法，两段视为 控制器/方法，
     *                              三段为 模块/控制器/方法，留空返回站点根地址
     * @param array|string $param   查询参数（数组或已拼好的字符串）
     * @return mixed|string 完整 URL
     */
    public function createUrl($relative_path = '', $param = '')
    {
        if (empty($relative_path)) {
            return Request::instance()->host;
        }
        $this->module_controller_action = $this->formatRelativePath($relative_path);
        $url = sprintf('//%s/%s', Request::instance()->host, $this->module_controller_action);
        if ($param) {
            $param_str = $this->formatParam($param);
            $url = sprintf("%s?%s", $url, $param_str);
        }

        return $url;
    }

    /**
     * 拼接查询参数
     *
     * 注意：索引数组会拼成 "值=1" 的形式（值作为键），仅关联数组按 "键=值" 拼接。
     *
     * @param array|string $param 查询参数
     * @return string 拼接后的参数串（a=1&b=2），非数组入参原样返回
     */
    public function formatParam($param)
    {
        $param_arr = [];
        $param_str = $param;
        if (ArrayHelper::isIndexedArray($param)) {
            foreach ($param as $key => $value) {
                $param_arr[] = sprintf('%s=%s', $value, 1);
            }
        } else {
            if (is_array($param)) {
                foreach ($param as $key => $value) {
                    $param_arr[] = sprintf('%s=%s', $key, $value);
                }
            }
        }

        $param_str = implode('&', $param_arr);
        return $param_str;
    }

    /**
     * 按段数补全相对路径为 模块/控制器/方法
     *
     * 一段：当前模块/当前控制器/{方法}；两段：当前模块/{控制器}/{方法}；
     * 三段：{模块}/{控制器}/{方法}；超过三段返回空串。
     *
     * @param string $relative_path 相对路径
     * @return string 补全后的路径
     */
    public function formatRelativePath($relative_path)
    {
        $arr = explode('/', $relative_path);
        $count = count($arr);
        switch ($count) {
            case 1:
                $module_controller_action =
                    sprintf("%s/%s/%s", Request::instance()->module, Request::instance()->controller, $arr[0]);
                break;
            case 2:
                $module_controller_action = sprintf("%s/%s/%s", Request::instance()->module, $arr[0], $arr[1]);
                break;
            case 3:
                $module_controller_action = sprintf("%s/%s/%s", $arr[0], $arr[1], $arr[2]);
                break;
            default:
                return '';
        }
        return $module_controller_action;
    }

    /**
     *  生成带该页面get的链接：保留当前页 GET 参数并追加/覆盖指定参数
     *
     * 典型用途：分页、排序链接在跳转时保持已有筛选条件。
     *
     * @param string $str    控制器/方法 相对路径
     * @param array  $arr    需要追加或覆盖的 get 参数（key => value）
     * @param string $method 参数来源，默认读取当前 GET
     * @return string 生成的链接
     */
    function mergeUrl($str, $arr = [], $method = "get.")
    {
        return $this->createUrl($str, array_merge(Request::instance()->input($method), $arr));
    }
}
