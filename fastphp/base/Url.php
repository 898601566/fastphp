<?php

namespace fastphp\base;

class Url
{
    use InstanceTrait;
    protected $module_controller_action;

    /**
     * @param string $relative_path
     * @param string $param
     * @return mixed|string
     */
    public function create_url($relative_path = '', $param = '')
    {
        if (empty($relative_path)) {
            return HOST;
        }
        $this->module_controller_action = $this->formatRelativePath($relative_path);
        $url = sprintf('//%s/%s', HOST, $this->module_controller_action);
        if ($param) {
            $param_str = $this->formatParam($param);
            $url = sprintf("%s?%s", $url, $param_str);
        }
        return $url;
    }

    /**
     * @param $param
     * @return string
     */
    public function formatParam($param)
    {
        $param_arr = [];
        $param_str = $param;
        if (is_array($param)) {
            foreach ($param as $key => $value) {
                $param_arr[] = sprintf('%s=%s', $key, $value);
            }
            $param_str = implode('&', $param_arr);
        }
        return $param_str;
    }

    /**
     * @param $relative_path
     * @return string
     */
    public function formatRelativePath($relative_path)
    {
        $arr = explode('/', $relative_path);
        $count = count($arr);
        switch ($count) {
            case 1:
                $module_controller_action = sprintf("%s/%s/%s", MODULE, CONTROLLER, $arr[0]);
                break;
            case 2:
                $module_controller_action = sprintf("%s/%s/%s", MODULE, $arr[0], $arr[1]);
                break;
            case 3:
                $module_controller_action = sprintf("%s/%s/%s", $arr[0], $arr[1], $arr[2]);
                break;
            default:
                return '';
        }
        return $module_controller_action;
    }

//    /**
//     *  生成带该页面get的链接
//     * @param string $str 控制器/方法
//     * @param type 需要设置的get参数
//     * @return url 生成的链接
//     */
//    function mergeUrl($str, $arr = [], $method = "get.")
//    {
//        return U($str, array_merge(input($method), $arr));
//    }
}
