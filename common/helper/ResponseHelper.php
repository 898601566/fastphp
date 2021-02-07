<?php
/**
 * User: zhengze
 * Date: 2019/7/2
 * Time: 17:45
 */

namespace app\common\helper;

/**
 * Class ResponseHelper
 * @package common
 */
class ResponseHelper
{

    /**
     * 获取返回格式
     */
    public static function getResponseExample($data = [])
    {
        $ret = [
            'code' => 0,
            'msg' => 'success',
            'data' => $data,
        ];
        if (env('app_debug', FALSE)) {
            $runtime = static::getRuntime();
            $ret['system'] = [
                'request_time' => \request()->time(),
                'runtime' => $runtime,
            ];
        }
        return $ret;
    }

    /**
     * 获取运行时间
     */
    public static function getRuntime()
    {
        $app = app();
        $runtime = number_format(microtime(TRUE) - $app->getBeginTime(), 10, '.', '');
        $runtime = number_format((float)$runtime, 6) . 's';
        return $runtime;
    }

}
