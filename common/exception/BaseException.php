<?php

namespace common\exception;


use fastphp\base\InstanceTrait;

/**
 * Class BaseException
 * 自定义异常类的基类
 */
class BaseException extends \Exception
{

    use InstanceTrait;
    protected $code = 10003;
    protected $msg = '非法参数';
    protected $errorCodeFile = 'error_code_config';
    protected $module = 'Parameter';
    protected $data = [];

    /**
     * 构造函数，接收一个关联数组
     * @param array $params 关联数组应包含code、msg和data，且不应该是空值
     */
    public function __construct($params = [])
    {
        if (!is_array($params)) {
            return;
        }
        if (array_key_exists('code', $params)) {
            $this->code = $params['code'];
        }
        if (array_key_exists('msg', $params)) {
            $this->msg = $params['msg'];
        }
        if (array_key_exists('data', $params)) {
            $this->data = array_merge($this->data, $params['data']);;
        }
    }

    /**
     * 设置异常的信息
     * @param $info 关联数组 key可以为code,msg,data
     * @return $this
     */
    public function setInfo($info)
    {
        if (array_key_exists('code', $info)) {
            $this->code = $info['code'];
        }
        if (array_key_exists('msg', $info)) {
            $this->msg = $info['msg'];
        }
        if (array_key_exists('data', $info)) {
            $this->data = array_merge($this->data, $info['data']);
        }
        return $this;
    }

    /**
     * 获取异常返回信息 code,msg,data
     * @return array
     */
    public function getInfo()
    {
        return [
            'code' => $this->code,
            'msg' => $this->msg,
            'data' => $this->data,
        ];
    }


    /**
     * 添加异常返回信息的data
     * @param int|mixed $data
     */
    public function addData($data)
    {
        $this->data = array_merge($this->data, $data);
    }

    /**
     * 解析$exception_name,返回配置数组
     * @param $exception_name module首先使用控制器名,可以使用module.exception_name的格式进行设置
     * @param $exception_name
     * @return array
     */
    protected function _parse_exception_name($exception_name)
    {
        $exception_config = [];
        //拼接module.exception_name
        $controller = request()->controller();
        $controller = strstr($controller, '.');
        $this->module = trim($controller, '.');
        if (strpos($exception_name, '.')) {
            $this->module = strstr($exception_name, '.', true);
            $exception_name = strstr($exception_name, '.');
            $exception_name = trim($exception_name, '.');
        }
        $config_name = sprintf("%s.%s.%s", $this->errorCodeFile, ucwords($this->module), $exception_name);
        $exception_config = config($config_name);
        //如果没找到遍历一遍错误文件
        if ($exception_config == false) {
            $error_code_config = config($this->errorCodeFile . ".");
            if ($error_code_config && is_array($error_code_config)) {
                foreach ($error_code_config as $key => $value) {
                    if (key_exists($exception_name, $value)) {
                        $config_name = sprintf("%s.%s.%s", $this->errorCodeFile, $key, $exception_name);
                        $exception_config = config($config_name);
                        return $exception_config;
                    }
                }
            }
        }
        return $exception_config;
    }


    /**
     * 抛出异常,具体异常参考$this->errorCodeFile设置的文件
     * @param $exception_name module首先使用控制器名,可以使用module.exception_name的格式进行设置
     * @param string $msg
     * @param array $data
     * @throws BaseException
     * @throws \ReflectionException
     */
    public function throwException($exception_name = '', $msg = '', $data = [])
    {
        $this->data = array_merge($this->data, ['exception_type' => $msg ? $exception_name . '/' . $msg : $exception_name]);;
        $exception_config = $this->_parse_exception_name($exception_name);
        if ($exception_config && is_array($exception_config)) {
//            如果找到了异常配置文件,就用配置文件的内容,内容包括code和msg
            $this->setInfo($exception_config);
            //自定义异常
            if (!empty($msg)) {
                $this->msg = $msg;
            }
            if (!empty($data)) {
                $this->data = array_merge($this->data, $data);
            }
            throw $this;
        } else {
            //没有配置,没有自定义异常
            if ($msg == false) {
                $this->throwException('System.invalid_operate');
            }
        }

    }
}

