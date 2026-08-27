# CLAUDE.md

本文件为 Claude Code 在此代码库中工作时提供指导。

## 项目概述

fastphp 是一个轻量级自研 PHP MVC 框架，同时承载一个个人工具站与 PHP 学习实验场（设计模式演示、算法练习、在线小工具等）。项目为单人维护的实验性质代码库，代码风格偏旧式 PHP（无严格类型声明、大量中文注释）。

- 语言：PHP 7.1+（PHPUnit 7 依赖下限；代码使用了 `: void` 返回类型）
- 依赖管理：Composer（配置了阿里云镜像）
- 无数据库迁移系统，MySQL 表结构手动维护
- 未使用模板引擎，视图为原生 PHP 模板

## 常用命令

```bash
# 安装依赖（vendor/ 不在版本控制中，克隆后必须先安装）
composer install

# 启动开发服务器（根目录 index.php 为入口）
php -S 127.0.0.1:8080 index.php

# 运行测试（PHPUnit 7）
vendor/bin/phpunit

# CLI 模式运行（参数顺序：模块 控制器 方法）
php index.php index Itemt index
```

运行前置条件：

1. 复制 `.example.env` 为 `.env` 并填写数据库连接（`.env` 不提交）
2. `storage/logs/` 目录在运行时自动生成（Monolog 异常日志写入 `storage/logs/app.log`）

## 架构

### 目录结构

```
fastphp/
├── app/                     # 应用模块（按模块分目录）
│   └── index/               # index 模块
│       ├── controller/      # 控制器（Tool、Itemt、Page、Bi、DesignPattern 等）
│       ├── model/           # 模型（继承 vendor 中 model\Model）
│       └── view/            # 原生 PHP 视图
│           ├── template.php # 模块级布局模板
│           └── 404.php      # 错误页
├── common/                  # 公共类库（psr-4: common\）
│   ├── common.php           # 全局函数（the_print/dump/halt/url 等）
│   ├── exception/           # 异常处理体系
│   ├── design_pattern/      # 23 种 GoF 设计模式示例（含中文说明与图示）
│   ├── leetCode/            # 算法练习（LRU、令牌桶、漏桶等）
│   ├── RabbitMQ/            # RabbitMQ 收发示例
│   └── traits/              # InstanceTrait 副本
├── config/                  # Config 类加载的配置（regular_expression.php 等）
├── fastphp/                 # 框架核心（psr-4: fastphp\）
│   ├── Fastphp.php          # 框架引导类：autoload/.env/错误处理/路由分发
│   └── base/                # Controller、View、Request、Response、Config、Url、InstanceTrait
├── public/                  # Web 部署目录（入口 + 静态资源 layui）
├── server/                  # Swoole 服务器示例（http/tcp/ws）
├── tests/                   # PHPUnit 测试
├── index.php                # Web/CLI 统一入口
└── .example.env             # 环境配置模板（INI 分节格式）
```

### 请求生命周期

入口 `index.php` → `new fastphp\Fastphp()`（构造期完成：composer autoload、加载 `common/common.php`、通过 `EnvHelper` 加载 `.env`、设置错误报告级别、初始化 `PODOOBJ` 数据库配置、注册 `ErrorHandler`/`ExceptionHandler`）→ `run()` → `route()`：

1. `Request::instance()->init()` 解析 URL，拆出 module/controller/action
2. 依次校验模块目录、控制器类、方法可调用性，失败则抛 `SystemException` 中文常量异常
3. 实例化控制器 `new $controller($controller_name, $action_name)`
4. `call_user_func_array([$dispatch, $action], $request->get)` 调用方法（URL 斜杠参数作为方法参数传入）
5. 返回值交给 `Response::instance()->$return_type($view)` 输出（`return_type` 由 `.env` 的 `app.return_type` 决定，已实现 html/json）

### 路由规则

纯约定式路由，无路由配置文件：

```
/{module}/{controller}/{action}/{key1}/{value1}/{key2}/{value2}...
```

- 斜杠参数成对解析后合并进 `$_GET`，同时作为 action 方法参数传入
- 默认路由取 `.env` 中 `app.default_module/default_controller/default_action`（默认 `index/index/index`）
- URL 中的 controller 部分直接拼进类名 `app\{module}\controller\{controller}`，因此控制器文件名与 URL 写法必须一致（项目中大小写混用：`Itemt.php`、`index.php`、`DefaultFunction.php` 均存在，新增控制器时保持与 URL 访问路径一致即可）

### 关键机制

| 机制 | 说明 |
| ------ | ------ |
| 单例 | `fastphp\base\InstanceTrait` 提供 `::instance()`；Request/Response/View/Config/Url 均为单例 |
| 视图 | `View::render()` 渲染 `app/{module}/view/{controller小写}/{action}.php`，外层套布局：优先控制器级 `view/{controller}/template.php`，否则模块级 `view/template.php` |
| 控制器 | 基类提供 `assign()/render()/sendJson()/sendHtml()/json()/html()`；action 返回值即响应内容 |
| 配置 | `.env`（INI 分节，如 `[APP]`/`[DATABASE]`）经 `env('app.xxx')` 访问；`Config::instance()->load('regular_expression')` 加载 `config/` 下 PHP 文件，支持点分层级 |
| 模型 | 继承 `alex-lee/php-model` 的 `model\Model`，链式 API：`where/whereOr/field/order/group/select/fetch/add/update/delete/getLastSql`，PDO 由 `model\PDOOBJ` 全局配置 |
| 异常 | `common\exception\BaseException::throwException()`；错误码用中文常量定义（如 `SystemException::模块不存在`），这是项目既有风格，沿用 |
| 全局函数 | `common/common.php`：`the_print/dump/halt/sdump/url/array_merge_plus/explode_double` 等；另有 vendor 中 `alex-lee/php-helper` 提供的 `sdump` 等 |
| CORS | `Request::initMiddle()` 自动应答 OPTIONS 预检请求 |
| CLI | `run($argc, $argv)` 支持命令行调用，`$argv[1..3]` 依次为模块/控制器/方法 |

## 代码规范（沿用项目既有约定）

- 命名空间遵循 composer.json 的 psr-4 映射：`app\` → `app/`、`common\` → `common/`、`fastphp\` → `fastphp/`
- 类名大驼峰；控制器文件名与 URL 访问名一致（历史原因大小写混用，新增时优先大驼峰）
- 注释一律使用中文，注释风格为 `//` 行注释与 `/** */` 块注释混用
- 项目未使用 `declare(strict_types=1)`、未使用类型属性，修改既有文件时保持一致，不主动添加
- 错误码沿用中文常量风格（`SystemException::xxx不存在 => ['msg' => ..., 'code' => 100xx]`）
- 数据库操作放在 Model 中，通过链式查询构造，控制器不直接写 SQL

## 注意事项

- `vendor/` 缺失时任何代码都无法运行（`model\Model`、`Helper\*` 均来自 `alex-lee/php-model`、`alex-lee/php-helper` 两个包）
- `phpunit/phpunit` 声明在 `require` 而非 `require-dev` 中，这是历史遗留，不要顺手移动（会改变 lock）
- `.gitignore` 忽略了 `.env`、`storage/logs/*`、`config/app.php`、`config/database.php`、`runtime`、`.phpunit.result.cache`、`vendor/` 等；`composer.lock` 必须保持提交
- `Response::html()/json()` 内部 `echo + exit`，调用后直接终止；控制器中的 `sendJson` 等同理
- `tests/autoload.php` 是简陋的自定义自动加载（仅按类名找文件），测试覆盖极少（仅 StackTest）
- 部分控制器代码含调试语句（`sdump`、`xdebug_debug_zval`、`throw`），为实验现场，非生产代码
- `server/` 下 Swoole 示例依赖 Swoole 扩展，与主流程相互独立
