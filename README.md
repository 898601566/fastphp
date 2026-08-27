# fastphp

一个基于 PHP 的轻量级 MVC 框架，同时也是一个个人工具站与 PHP 学习实验场。

框架核心仅由少量文件组成（`fastphp/` 目录），提供约定式路由、控制器/模型/视图分层、`.env` 配置加载、统一错误异常处理等基础能力；`app/` 与 `common/` 目录基于该框架承载了在线小工具、设计模式演示、算法练习等内容。

## 功能特性

- **约定式路由**：`/{模块}/{控制器}/{方法}` 结构自动解析，无需路由配置文件
- **斜杠参数**：URL 中 `/key/value` 形式的参数自动合并进 `$_GET`，并作为方法参数传入 action
- **MVC 分层**：控制器基类提供 `assign()/render()` 视图赋值渲染，模型提供链式查询
- **链式 ORM**：模型基于 `alex-lee/php-model`，支持 `where/whereOr/field/order/group/select/fetch/add/update/delete`，底层 PDO 预处理
- **原生 PHP 模板**：无模板引擎依赖，视图为纯 PHP 文件，自动套用布局模板
- **环境配置**：`.env` 文件管理数据库与应用配置（不提交版本控制）
- **统一异常处理**：中文错误码常量 + Monolog 日志（`storage/logs/app.log`）
- **CLI 支持**：`php index.php 模块 控制器 方法` 可脱离 Web 服务器调用
- **CORS 预检**：自动应答 OPTIONS 请求
- **JSON/HTML 双输出**：由 `.env` 中 `return_type` 控制

## 环境要求

| 依赖 | 版本 | 说明 |
| ------ | ------ | ------ |
| PHP | >= 7.1 | 需启用 PDO |
| MySQL | 5.7+ | 模型层数据库 |
| Composer | - | 依赖管理 |

可选扩展：`Swoole`（运行 `server/` 下示例）、`xdebug`（调试）、`xlswriter`（Excel 导出）、RabbitMQ 服务（MQ 示例）。

## 安装部署

### 1. 安装依赖

```bash
composer install
```

> composer.json 已配置阿里云镜像，中国大陆环境可直接使用。

### 2. 配置环境变量

复制 `.example.env` 为 `.env`，按实际环境修改：

```ini
#应用
[APP]
APP_DEBUG=true
RETURN_TYPE = 'html'
PROJECT_NAME =''
DEFAULT_MODULE = 'index'
DEFAULT_CONTROLLER = 'index'
DEFAULT_ACTION = 'index'

#数据库
[DATABASE]
TYPE = "mysql"
HOST = "127.0.0.1"
DBNAME = "fastphp"
USERNAME = "root"
PASSWORD = "your_password"
HOSTPORT = "3306"
CHARSET = "utf8mb4"
```

代码中通过 `env('app.default_module')`、`env('database.host')` 等访问（节名与键名转为小写点分格式）。

### 3. 启动

**方式一：PHP 内置服务器（开发）**

```bash
php -S 127.0.0.1:8080 index.php
```

**方式二：Apache**

将站点根目录指向项目根（或 `public/`），根目录自带 `.htaccess` 重写规则，将所有非真实文件的请求分发至 `index.php`。

**方式三：Swoole**

参考 `server/http_server.php` 示例（需安装 Swoole 扩展）。

### 4. 测试框架是否正常

访问 `http://127.0.0.1:8080/index/Itemt/index`，能输出视图或调试信息即部署成功（需先创建 `item` 数据表）。

## 目录结构

```
fastphp/
├── app/                     # 应用模块
│   └── index/               # index 模块
│       ├── controller/      # 控制器
│       ├── model/           # 模型
│       └── view/            # 视图（含 template.php 布局）
├── common/                  # 公共类库
│   ├── common.php           # 全局助手函数
│   ├── exception/           # 异常处理
│   ├── design_pattern/      # 23 种设计模式示例
│   ├── leetCode/            # 算法练习（LRU、令牌桶等）
│   └── RabbitMQ/            # RabbitMQ 示例
├── config/                  # 配置文件
├── fastphp/                 # 框架核心
│   ├── Fastphp.php          # 引导类
│   └── base/                # Controller/View/Request/Response/Config/Url
├── public/                  # Web 部署目录与静态资源（layui）
├── server/                  # Swoole 服务器示例
├── tests/                   # PHPUnit 测试
├── index.php                # 统一入口
└── .example.env             # 环境配置模板
```

## 核心用法

### 路由

```
http://host/index/Itemt/detail/id/5
              │     │     │     │   └─ 参数值（合并进 $_GET['id'] 并传入 detail($id)）
              │     │     │     └───── 参数名
              │     │     └─────────── action 方法
              │     └───────────────── 控制器（app/index/controller/Itemt.php）
              └─────────────────────── 模块（app/index/）
```

省略的部分依次回退到 `.env` 中的默认配置，默认首页为 `index/index/index`。

### 控制器

```php
<?php

namespace app\index\controller;

use app\index\model\Item;
use fastphp\base\Controller;

class Itemt extends Controller
{
    // 首页：查询列表并渲染视图
    public function index()
    {
        $items = (new Item())->field(["item_name", "id"])
                             ->order(['id DESC'])
                             ->select();
        $this->assign('title', '全部条目');
        $this->assign('items', $items);
        return $this->render();
    }

    // 详情：斜杠参数自动作为方法参数传入
    public function detail($id)
    {
        $item = (new Item())->where('id', '=', $id)->fetch();
        $this->assign('item', $item);
        return $this->render();
    }
}
```

### 模型

```php
<?php

namespace app\index\model;

use model\Model;

class Item extends Model
{
    // 不指定则默认为类名小写（item 表）
    public $table = 'item';

    public function search($keyword)
    {
        return static::where('item_name', "like", "%{$keyword}%")->select();
    }
}
```

### 视图

视图文件路径：`app/{模块}/view/{控制器小写}/{方法名}.php`。

```php
<!-- app/index/view/itemt/detail.php -->
<h1><?php echo $item['item_name']; ?></h1>
```

渲染结果自动包裹布局模板：优先使用 `view/{控制器}/template.php`，否则使用模块级 `view/template.php`（布局内通过 `$html_content` 输出视图内容）。

## CLI 用法

```bash
# 参数顺序：模块 控制器 方法
php index.php index Itemt index
```

## 测试

```bash
vendor/bin/phpunit
```

## 内置内容导航

| 控制器 | 内容 |
| -------- | ------ |
| `Tool` | 在线工具：正则表达式测试、URL 转 raw、建表语句/参数/数组解构、SQL 日志、限流算法（漏桶/令牌桶）、LRU 缓存演示等 |
| `DesignPattern` | 23 种 GoF 设计模式演示（源码在 `common/design_pattern/`） |
| `DefaultFunction` | PHP 原生函数实验（字符串/数组/排序/输出缓冲等） |
| `Itemt` | 框架 CRUD 示例（item 表增删改查） |
| `Page` | Elasticsearch 分页搜索示例 |
| `Bi` | 行情分析页面 |

## 相关项目

基于 Swoole 重构的版本：[fastswoole](https://github.com/898601566/fastswoole)
