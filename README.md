

# HybridPHP Application

基于 HybridPHP 框架构建的高性能异步 PHP 应用。

## 环境要求

- PHP 8.1+
- MySQL 8.0+ 或 PostgreSQL 13+
- Redis 6.0+
- Composer 2.0+

**必需 PHP 扩展**：json, openssl, pcntl, posix, sockets, pdo_mysql

## 安装

```bash
# 创建新项目
composer create-project hybridphp/skeleton my-app

# 进入项目目录
cd my-app

# 配置环境变量
cp .env.example .env
# 编辑 .env 文件设置数据库等配置

# 生成应用密钥
php bin/hybrid key:generate

# 运行数据库迁移
php bin/hybrid migrate

# 启动服务器
php bootstrap.php
```

## 快速开始

### 启动开发服务器

```bash
php bootstrap.php
# 或
php bin/hybrid serve
```

访问 http://localhost:8080

### 常用命令

```bash
# 服务器管理
php bin/hybrid serve              # 启动开发服务器
php bin/hybrid serve --port=9000  # 自定义端口

# 数据库
php bin/hybrid migrate            # 运行迁移
php bin/hybrid migrate:rollback   # 回滚迁移
php bin/hybrid migrate:status     # 迁移状态
php bin/hybrid seed               # 数据填充

# 代码生成
php bin/hybrid make:controller UserController
php bin/hybrid make:model User
php bin/hybrid make:middleware AuthMiddleware
php bin/hybrid make:migration create_users_table

# 缓存
php bin/hybrid cache:clear        # 清除缓存

# 健康检查
php bin/hybrid health:check       # 检查应用健康状态
```

## 项目结构

```
my-app/
├── app/                    # 应用代码
│   ├── Controllers/        # 控制器
│   │   └── Api/            # API 控制器
│   ├── Models/             # 数据模型
│   ├── Middleware/         # 自定义中间件
│   └── Services/           # 业务逻辑
├── config/                 # 配置文件
│   ├── app.php             # 应用配置
│   ├── database.php        # 数据库配置
│   ├── auth.php            # 认证配置
│   └── cache.php           # 缓存配置
├── database/               # 数据库相关
│   ├── migrations/         # 迁移文件
│   └── seeds/              # 数据填充
├── routes/                 # 路由定义
│   ├── web.php             # Web 路由
│   └── api.php             # API 路由
├── storage/                # 存储目录
│   ├── logs/               # 日志文件
│   └── cache/              # 缓存文件
├── tests/                  # 测试代码
├── .env                    # 环境配置
├── bootstrap.php           # 应用入口
└── composer.json
```

## 创建控制器

```php
<?php
// app/Controllers/PostController.php

namespace App\Controllers;

use Amp\Future;
use HybridPHP\Core\Http\Request;
use HybridPHP\Core\Http\Response;
use function Amp\async;

class PostController
{
    public function index(Request $request): Future
    {
        return async(function () {
            // 异步数据库查询
            $posts = Post::query()->get()->await();
            
            return Response::json([
                'data' => $posts,
            ]);
        });
    }
}
```

## 定义路由

```php
<?php
// routes/web.php

use HybridPHP\Core\Routing\RouterFacade as Router;
use App\Controllers\PostController;

Router::get('/posts', [PostController::class, 'index']);
Router::post('/posts', [PostController::class, 'store']);
Router::get('/posts/{id}', [PostController::class, 'show']);
```

## 创建模型

```php
<?php
// app/Models/Post.php

namespace App\Models;

use HybridPHP\Core\Database\ORM\ActiveRecord;

class Post extends ActiveRecord
{
    protected string $table = 'posts';
    protected array $fillable = ['title', 'content', 'user_id'];
    
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
```

## 文档

- [新手入门指南](https://github.com/hybridphp/framework/blob/main/docs/guide/GETTING_STARTED.md)
- [架构设计](https://github.com/hybridphp/framework/blob/main/docs/architecture/OVERVIEW.md)
- [数据库 ORM](https://github.com/hybridphp/framework/blob/main/docs/components/DATABASE.md)
- [认证授权](https://github.com/hybridphp/framework/blob/main/docs/components/AUTH.md)
- [缓存系统](https://github.com/hybridphp/framework/blob/main/docs/components/CACHE.md)
- [WebSocket](https://github.com/hybridphp/framework/blob/main/docs/advanced/WEBSOCKET.md)

## 许可证

MIT License
