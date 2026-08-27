<?php

namespace fastphp\base;

/**
 * 控制器基类（MVC 中的 C）
 *
 * 所有应用控制器继承本类，由 Fastphp::route() 统一实例化并调用。
 * 子类 action 的两种响应方式：
 * - 视图：$this->assign() 赋值后 return $this->render()，返回值由框架统一输出；
 * - 直接输出：调用 sendJson()/sendHtml()，内部立即输出并终止程序。
 */
class Controller
{

    /**
     * @var string|null 控制器名（历史遗留，实际赋值到了下方动态属性 _controller_name）
     */
    protected $_controller = null;
    /**
     * @var string|null 方法名（历史遗留，实际赋值到了下方动态属性 _action_name）
     */
    protected $_action = null;
    /**
     * @var View|null
     */
    protected $_view = null;
    /**
     * @var Response|null
     */
    protected $_response = null;

    /**
     * 构造方法：记录当前控制器/方法名，并初始化视图与响应单例
     *
     * @param string $controller_name 控制器名（来自 URL 解析结果）
     * @param string $action_name     方法名（来自 URL 解析结果）
     */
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
     * 设置变量：向视图传递模板变量（等待 render 时 extract 到模板作用域）
     *
     * @param string|array $key   变量名；传数组时可批量赋值（key => value）
     * @param mixed        $value 变量值，默认空数组
     */
    protected function assign($key, $value = [])
    {
        $this->_view->assign($key, $value);
    }

    /**
     * 渲染视图：定位 app/{模块}/view/{控制器小写}/{方法名}.php 并套用布局模板
     *
     * @param string $action_name 视图名，留空取当前 action 名
     * @param array  $variable    本次渲染的临时模板变量（与 assign 的变量合并）
     * @return string 渲染后的完整 HTML
     */
    protected function render($action_name = '', $variable = [])
    {
        $view = $this->_view->render($action_name, $variable);
        return $view;
    }

    /**
     * html格式返回：立即输出内容并终止程序（内部 echo + exit）
     *
     * @param string $content 输出内容
     * @param int    $code    HTTP 状态码，0 表示不设置
     */
    protected function sendHtml($content = '', $code = 0)
    {
        $this->_response->html($content, $code);
    }

    /**
     * json格式返回：立即输出 JSON 并终止程序（内部 echo + exit）
     *
     * @param mixed $content 输出内容（数组会被 json_encode）
     * @param int   $code    HTTP 状态码，0 表示不设置
     */
    protected function sendJson($content, $code = 0)
    {
        $this->_response->json($content, $code);
    }

    /**
     * html格式返回（sendHtml 的别名，立即输出并终止）
     *
     * @param string $content 输出内容
     * @param int    $code    HTTP 状态码，0 表示不设置
     */
    protected function html($content = '', $code = 0)
    {
        $this->_response->html($content, $code);
    }

    /**
     * json格式返回（sendJson 的别名，立即输出并终止）
     *
     * @param mixed $content 输出内容（数组会被 json_encode）
     * @param int   $code    HTTP 状态码，0 表示不设置
     */
    protected function json($content, $code = 0)
    {
        $this->_response->json($content, $code);
    }


}
