<?php /** @noinspection ALL */

namespace fastphp\base;

use app\index\controller\Tool;

/**
 * 视图类（单例，MVC 中的 V）
 *
 * 渲染流程：assign 累积模板变量 → render 将变量 extract 进模板作用域并 include
 * 视图文件 → loadTemplate 再将内容套进布局模板，得到最终 HTML。
 *
 * 视图文件定位规则：app/{模块}/view/{控制器小写}/{方法名}.php；
 * 布局查找顺序：控制器级 view/{控制器小写}/template.php 优先，否则用模块级 view/template.php。
 */
class View
{
    use InstanceTrait;

    /**
     * @var string|null 当前控制器名（由 Controller 基类构造时注入）
     */
    protected $_controller = null;
    /**
     * @var string|null 当前方法名（由 Controller 基类构造时注入）
     */
    protected $_action = null;
    /**
     * @var array 模板变量池（assign 累积，render 时 extract）
     */
    protected $_variable = [];
    /**
     * @var int 是否套用布局模板（1 开启 / 0 关闭）
     */
    protected $_load_template = 1;

    /**
     * 设置当前控制器名
     *
     * @param string $controller 控制器名
     */
    public function setController($controller)
    {
        $this->_controller = $controller;
    }

    /**
     * 设置当前方法名（决定 render 默认加载的视图文件）
     *
     * @param string $action 方法名
     */
    public function setAction($action)
    {
        $this->_action = $action;
    }


    /**
     * 设置变量：向模板变量池写入变量（支持批量）
     *
     * @param string|array $key   变量名；传数组时可批量赋值（key => value）
     * @param mixed        $value 变量值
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
     *
     * 变量池 extract 后 include 视图文件（app/{模块}/view/{控制器小写}/{视图名}.php），
     * 视图文件不存在时直接把视图名当内容输出（用于直接输出字符串的场景）。
     *
     * @param string $action_name 视图名，留空取当前 action 名
     * @param array  $variable    本次渲染的临时变量（与 assign 累积的变量合并）
     * @return string 套用布局后的完整 HTML
     */
    public function render($action_name = '', $variable = [])
    {
        $action_name = $action_name ? $action_name : $this->_action;
        foreach ($variable as $key1 => $value1) {
            $this->_variable[$key1] = $value1;
        }
        extract($this->_variable);
        $Request = Request::instance();
        $html_content_file = sprintf('%sapp/%s/view/%s/%s.php', APP_PATH, $Request->module, strtolower($Request->controller), $action_name);
        ob_start();
        ob_implicit_flush(false);
        //判断视图文件是否存在
        if (is_file($html_content_file)) {
            include($html_content_file);
            $html_content = ob_get_clean();
        } else {
            $html_content = $action_name;
        }
        $view = $this->loadTemplate($html_content);
//        $view = $this->setTagLib($view);
        return $view;
    }


    /**
     * 模板标签替换：将 {$var} 形式的标签替换为对应变量值
     *
     * 当前未启用（render 中的调用已被注释），保留作扩展参考。
     *
     * @param string $view 待替换的模板内容
     * @return string 替换后的内容
     */
    public function setTagLib($view)
    {
//        (\|default="(.*)")?
        $pattern = '/\{\$(.*)\}/';
        preg_match_all($pattern, $view, $matches);
        foreach ($matches[0] as $key => $value) {
            $search = sprintf('{$%s}', $value);
            $replace = $matches[1][$key];
            $view = str_replace($search, $$replace, $view);
        }
        return $view;
    }

    /**
     * 加载布局模板：将渲染好的视图内容包裹进布局页
     *
     * 布局内通过 $html_content 变量拿到视图内容。
     * 查找顺序：控制器级 view/{控制器小写}/template.php 优先，缺失时回退到
     * 模块级 view/template.php（布局中可通过反射 Tool 类的公共方法生成导航）。
     * _load_template 为 0 时跳过包裹，直接返回原内容。
     *
     * @param string $html_content 视图渲染结果
     * @return string 布局包裹后的完整页面
     */
    public function loadTemplate($html_content)
    {
        if ($this->_load_template) {
            ob_start();
            ob_implicit_flush(false);
            $Request = Request::instance();
            $default_template_file = sprintf('%sapp/%s/view/template.php', APP_PATH, $Request->module);
            $controller_template_file = sprintf('%sapp/%s/view/%s/template.php', APP_PATH, $Request->module, strtolower($Request->controller));
//      导入模板
            if (is_file($controller_template_file)) {
                include($controller_template_file);
            } else {
//               Tool类
                $rc = new \ReflectionClass(Tool::class);
                $tool_methods = $rc->getMethods(\ReflectionMethod::IS_PUBLIC);

                include($default_template_file);
            }
            $view = ob_get_clean();
            return $view;
        }
        return $html_content;
    }

    /**
     * 错误跳转页：渲染通用 404 模板
     *
     * @param string $url   跳转目标地址
     * @param string $msg   提示消息
     * @param int    $wait  停留秒数
     * @return string 渲染后的错误页 HTML
     */
    public function errorPage($url, $msg, $wait)
    {
        ob_start();
        ob_implicit_flush(false);
        $Request = Request::instance();
        $default_template_file = sprintf('%sapp/index/view/404.php', APP_PATH);
//      导入模板
        include($default_template_file);
        $view = ob_get_clean();
        return $view;
    }
}
