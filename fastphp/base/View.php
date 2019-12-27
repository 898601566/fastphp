<?php

namespace fastphp\base;

class View
{
    use InstanceTrait;
    protected $_controller = null;
    protected $_action = null;
    protected $_variable = [];
    protected $_load_template = 1;

    /**
     * @param null $controller
     */
    public function setController($controller)
    {
        $this->_controller = $controller;
    }

    /**
     * @param null $action
     */
    public function setAction($action)
    {
        $this->_action = $action;
    }


    /**
     * 设置变量
     * @param type $key
     * @param type $value
     */
    public function assign($key, $value = '')
    {
        if (is_array($key)) {
            foreach ($key as $key1 => $value1) {
                $this->_variable[$key1] = $value1;
            }
        } else {
            $this->_variable[$key] = $value;
        }
    }

    /**
     * 渲染视图
     * @param array $variable
     */
    public function render($action_name = '', $variable = [])
    {
        $action_name = $action_name ? $action_name : $this->_action;
        foreach ($variable as $key1 => $value1) {
            $this->_variable[$key1] = $value1;
        }
        extract($this->_variable);

        $html_content_file = sprintf('%sapp/%s/view/%s/%s.php', APP_PATH, MODULE, strtolower(CONTROLLER), $action_name);
        ob_start();
        ob_implicit_flush(false);
        //判断视图文件是否存在
        if (is_file($html_content_file)) {
            include($html_content_file);
        } else {
            echo "<h1>无法找到视图文件</h1>：$html_content_file";
        }
        $html_content = ob_get_clean();
        $view = $this->loadTemplate($html_content);
        return $view;
    }

    /**
     * 加载模板
     * @param $html_content
     */
    public function loadTemplate($html_content)
    {
        if ($this->_load_template) {
            ob_start();
            ob_implicit_flush(false);
            $default_template_file = sprintf('%sapp/%s/view/template.php', APP_PATH, MODULE);
            $controller_template_file = sprintf('%sapp/%s/view/%s/template.php', APP_PATH, MODULE, strtolower(CONTROLLER));
//      导入模板
            if (is_file($controller_template_file)) {
                include($controller_template_file);
            } else {
                include($default_template_file);
            }
            $view = ob_get_clean();
            return $view;
        }
        return $html_content;
    }
}
