<?php

namespace fastphp\base;

class Controller
{

    protected $_controller = null;
    protected $_action = null;
    /**
     * @var View|null
     */
    protected $_view = null;
    /**
     * @var Response|null
     */
    protected $_response = null;

    public function __construct($controller_name, $action_name)
    {
        $this->_controller_name = $controller_name;
        $this->_action_name = $action_name;
        $this->_view = View::instance();
        $this->_view->setAction($action_name);
        $this->_view->setController($controller_name);
        $this->_response = Response::instance();
    }

    /**
     * 设置变量
     * @param type $key
     * @param type $value
     */
    protected function assign($key, $value = [])
    {
        $this->_view->assign($key, $value);
    }

    /**
     * 渲染视图
     * @param array $source
     */
    protected function render($action_name = '', $variable = [])
    {
        $view = $this->_view->render($action_name, $variable);
        return $view;
    }

    /**
     * html格式返回
     * @param $content
     * @param int $code
     */
    protected function sendHtml($content = '', $code = 0)
    {
        $this->_response->html($content, $code);
    }

    /**
     * json格式返回
     * @param $content
     * @param int $code
     */
    protected function sendJson($content, $code = 0)
    {
        $this->_response->json($content, $code);
    }

    /**
     * html格式返回
     * @param $content
     * @param int $code
     */
    protected function html($content = '', $code = 0)
    {
        $this->_response->html($content, $code);
    }

    /**
     * json格式返回
     * @param $content
     * @param int $code
     */
    protected function json($content, $code = 0)
    {
        $this->_response->json($content, $code);
    }


}
