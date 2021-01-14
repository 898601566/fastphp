<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>layout 后台大布局 - Layui</title>
  <!-- 最新版本的 Bootstrap 核心 CSS 文件 -->
  <link rel="stylesheet" href="http://www.layuicdn.com/layui/css/layui.css">
  <link rel="stylesheet" href="/static/zhengze/global.css">
  <link rel="stylesheet" href="/static/zhengze/sapce.css">

  <script src="http://cdn.bootcss.com/jquery/3.4.1/jquery.js"></script>
  <script src="/static/template-web/template-web.js"></script>
  <script src="http://www.layuicdn.com/layui/layui.js"></script>

</head>
<body class="layui-layout-body">

<div class="layui-layout layui-layout-admin">
  <div class="layui-header">
    <div class="layui-logo">FASTPHP <a href="<?php echo url('index/index') ?>">首页</a></div>
  </div>

  <div class="layui-side layui-bg-black">
    <div class="layui-side-scroll">
      <!-- 左侧导航区域（可配合layui已有的垂直导航） -->
      <ul class="layui-nav layui-nav-tree" lay-filter="test">
        <dd class="layui-nav-item">
          <a href="javascript:void();">设计模式</a>
          <dl class="layui-nav-child">
            <dd>
              <a href="javascript:void();">创建型模式-单工厂建原抽</a>
              <dl class="layui-nav-child">
                <dd><a href='<?php echo url('mode/singleton/index') ?>'>单例</a></dd>
                <dd><a href='<?php echo url('mode/factory_method/index') ?>'>工厂方法</a></dd>
                <dd><a href='<?php echo url('mode/builder/index') ?>'>建造者</a></dd>
                <dd><a href='<?php echo url('mode/prototype/index') ?>'>原型</a></dd>
                <dd><a href='<?php echo url('mode/abstract_factory/index') ?>'>抽象工厂</a></dd>
              </dl>
            </dd>
            <dd>
              <a href="javascript:void();">结构型模式-代修桥适合享元门</a>
              <dl class="layui-nav-child">
                <dd><a href='<?php echo url('mode/adapter/index') ?>'>适配器</a></dd>
                <dd><a href='<?php echo url('mode/bridge/index') ?>'>桥接</a></dd>
                <dd><a href='<?php echo url('mode/composite/index') ?>'>合成</a></dd>
                <dd><a href='<?php echo url('mode/decorator/index') ?>'>修饰</a></dd>
                <dd><a href='<?php echo url('mode/facade/index') ?>'>门面</a></dd>
                <dd><a href='<?php echo url('mode/flyweight/index') ?>'>享元</a></dd>
                <dd><a href='<?php echo url('mode/proxy/index') ?>'>代理</a></dd>
              </dl>
            </dd>
            <dd>
              <a href="javascript:void();">行为型模式-策模访叠被,责观命中状翻</a>
              <dl class="layui-nav-child">
                <dd><a href='<?php echo url('mode/responsibility_chain/index') ?>'>责任链</a></dd>
                <dd><a href='<?php echo url('mode/command/index') ?>'>命令</a></dd>
                <dd><a href='<?php echo url('mode/interpreter/index') ?>'>翻译者</a></dd>
                <dd><a href='<?php echo url('mode/iteration/index') ?>'>迭代</a></dd>
                <dd><a href='<?php echo url('mode/mediator/index') ?>'>中介者</a></dd>
                <dd><a href='<?php echo url('mode/memento/index') ?>'>备忘录</a></dd>
                <dd><a href='<?php echo url('mode/observer/index') ?>'>观察者</a></dd>
                <dd><a href='<?php echo url('mode/state/index') ?>'>状态</a></dd>
                <dd><a href='<?php echo url('mode/strategy/index') ?>'>策略</a></dd>
                <dd><a href='<?php echo url('mode/template_method/index') ?>'>模板</a></dd>
                <dd><a href='<?php echo url('mode/visitor/index') ?>'>访问者</a></dd>
              </dl>
            </dd>
          </dl>
          </li>
          <li class="layui-nav-item">
            <a href="javascript:void();">工具</a>
            <dl class="layui-nav-child">
              <dd><a href='<?php echo url('index/tool/urlToRaw') ?>'>urlToRaw</a></dd>
              <dd><a href='<?php echo url('index/tool/tableToArray') ?>'>tableToArray</a></dd>
            </dl>
          </li>
          <li class="layui-nav-item">
            <a href="javascript:void();">解决方案</a>
            <dl class="layui-nav-child">
              <dd><a href="">移动模块</a></dd>
              <dd><a href="">后台模版</a></dd>
              <dd><a href="">电商平台</a></dd>
            </dl>
          </li>
        </dd>
      </ul>
    </div>
  </div>

  <div class="layui-body">

    <div style="padding: 15px;" class="layui-container"><?php echo $html_content ?? '' ?></div>
  </div>

  <div class="layui-footer">
    <!-- 底部固定区域 -->
    © layui.com - 底部固定区域
  </div>
</div>

<script>
  //JavaScript代码区域
  $(function () {
    layui.use(['form', 'element', 'laydate'], function () {
      var form = layui.form;
      var layer = layui.layer;
      var element = layui.element;
      var laydate = layui.laydate;
    });
  });
</script>
</body>
</html>
