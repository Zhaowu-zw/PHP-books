# 图书管理系统 - 项目说明文档

## 1. 功能简介

### 1.1 系统概述
图书管理系统是一个基于PHP+MySQL开发的Web应用，旨在提供一个功能完整、操作便捷的图书资源管理平台。系统分为前台用户界面和后台管理界面两大部分，支持图书浏览、搜索、收藏、用户管理、图书管理、分类管理等核心功能。

### 1.2 核心功能模块

#### 1.2.1 前台用户功能
- **首页展示**：响应式设计，包含轮播图、热门图书推荐、分类导航等
- **图书列表**：支持按分类浏览、关键词搜索、分页展示
- **图书详情**：展示图书详细信息，包括封面、作者、出版社、简介等
- **用户注册/登录**：支持邮箱注册，安全密码验证
- **个人中心**：用户信息管理、收藏图书管理
- **图书收藏**：用户可收藏感兴趣的图书，方便后续查看

#### 1.2.2 后台管理功能
- **管理员登录**：安全的管理员身份验证
- **图书管理**：图书的增删改查操作，支持批量导入（预留）
- **分类管理**：图书分类的创建、编辑、删除
- **用户管理**：查看、编辑、删除用户信息
- **操作日志**：记录管理员的操作行为，便于审计和追踪

### 1.3 系统特性
- **响应式设计**：适配不同设备屏幕尺寸
- **安全可靠**：采用PDO预处理语句，防止SQL注入
- **密码加密**：使用bcrypt算法进行密码哈希存储
- **模块化开发**：代码结构清晰，便于维护和扩展
- **友好的用户界面**：简洁直观的操作界面，良好的用户体验

## 2. 开发环境

### 2.1 操作系统
- Windows 10/11

### 2.2 开发工具
- PHPStudy Pro：集成开发环境
- Visual Studio Code：代码编辑器
- Navicat Premium：数据库管理工具

### 2.3 编程语言及版本
- PHP 7.4+
- MySQL 5.7+
- HTML5
- CSS3
- JavaScript (ES6+)

### 2.4 依赖库及框架
- **前端库**：
  - Font Awesome 6.0.0：图标库
  - 原生JavaScript：无额外框架依赖
- **后端库**：
  - PDO（PHP Data Objects）：数据库操作
  - session：用户会话管理

## 3. 站点结构及设计思路

### 3.1 目录结构
```
wzh/
├── admin/                # 后台管理页面
│   ├── categories.php    # 分类管理
│   ├── index.php         # 后台首页
│   ├── login.php         # 管理员登录
│   ├── logout.php        # 管理员登出
│   ├── logs.php          # 操作日志
│   └── users.php         # 用户管理
├── css/                  # 样式文件
│   └── style.css         # 主样式表
├── includes/             # 公共文件
│   ├── db.php            # 数据库连接
│   └── functions.php     # 公共函数
├── js/                   # JavaScript文件
│   └── script.js         # 公共脚本
├── user/                 # 前台用户页面
│   ├── login.php         # 用户登录
│   ├── profile.php       # 个人中心
│   └── register.php      # 用户注册
├── index.php             # 网站首页
├── book_detail.php       # 图书详情页
├── book_list.php         # 图书列表页
└── README.md             # 项目说明文档
```

### 3.2 模块划分

#### 3.2.1 数据访问层（DAL）
- `db.php`：负责数据库连接和基础操作，使用PDO实现
- 提供了统一的数据库访问接口，确保数据操作的安全性和一致性

#### 3.2.2 业务逻辑层（BLL）
- `functions.php`：包含系统核心业务逻辑
- 实现了用户认证、密码验证、日志记录、分页等通用功能
- 为不同页面提供统一的业务逻辑支持

#### 3.2.3 表现层（UI）
- 基于HTML+CSS+JavaScript实现
- 采用模块化设计，页面结构清晰
- 响应式布局，适配不同设备

### 3.3 设计思路

#### 3.3.1 架构设计
- **MVC模式**：虽然未严格按照MVC框架实现，但采用了类似的分层思想
- **模块化开发**：各功能模块独立，便于维护和扩展
- **代码复用**：公共功能抽象为函数，减少重复代码

#### 3.3.2 安全设计
- **SQL注入防护**：使用PDO预处理语句，参数化查询
- **密码安全**：bcrypt哈希存储，防止明文泄露
- **会话管理**：安全的会话处理，防止会话劫持
- **权限控制**：管理员和普通用户权限分离

#### 3.3.3 用户体验设计
- **直观的界面**：简洁明了的操作界面，降低学习成本
- **响应式设计**：适配不同设备，提供一致的体验
- **即时反馈**：操作结果即时提示，增强用户信心
- **流畅的交互**：减少页面刷新，使用JavaScript增强交互体验

## 4. 数据库表结构设计

### 4.1 数据库概览
系统使用MySQL数据库，包含以下核心表：
- `users`：存储用户信息
- `admins`：存储管理员信息
- `books`：存储图书信息
- `categories`：存储图书分类
- `collections`：存储用户收藏的图书
- `logs`：存储管理员操作日志

### 4.2 详细表结构

#### 4.2.1 `users` 表（用户表）
| 字段名 | 数据类型 | 约束条件 | 描述 |
|--------|----------|----------|------|
| `id` | `INT` | `PRIMARY KEY AUTO_INCREMENT` | 用户ID |
| `username` | `VARCHAR(50)` | `UNIQUE NOT NULL` | 用户名 |
| `email` | `VARCHAR(100)` | `UNIQUE NOT NULL` | 邮箱 |
| `password` | `VARCHAR(255)` | `NOT NULL` | 密码哈希 |
| `real_name` | `VARCHAR(50)` | | 真实姓名 |
| `phone` | `VARCHAR(20)` | | 电话号码 |
| `created_at` | `TIMESTAMP` | `DEFAULT CURRENT_TIMESTAMP` | 创建时间 |

#### 4.2.2 `admins` 表（管理员表）
| 字段名 | 数据类型 | 约束条件 | 描述 |
|--------|----------|----------|------|
| `id` | `INT` | `PRIMARY KEY AUTO_INCREMENT` | 管理员ID |
| `username` | `VARCHAR(50)` | `UNIQUE NOT NULL` | 用户名 |
| `password` | `VARCHAR(255)` | `NOT NULL` | 密码哈希 |
| `created_at` | `TIMESTAMP` | `DEFAULT CURRENT_TIMESTAMP` | 创建时间 |

#### 4.2.3 `books` 表（图书表）
| 字段名 | 数据类型 | 约束条件 | 描述 |
|--------|----------|----------|------|
| `id` | `INT` | `PRIMARY KEY AUTO_INCREMENT` | 图书ID |
| `title` | `VARCHAR(200)` | `NOT NULL` | 书名 |
| `author` | `VARCHAR(100)` | `NOT NULL` | 作者 |
| `publisher` | `VARCHAR(100)` | | 出版社 |
| `publish_date` | `DATE` | | 出版日期 |
| `isbn` | `VARCHAR(20)` | | ISBN号 |
| `category_id` | `INT` | `FOREIGN KEY REFERENCES categories(id)` | 分类ID |
| `cover` | `VARCHAR(255)` | | 封面图片路径 |
| `description` | `TEXT` | | 图书简介 |
| `created_at` | `TIMESTAMP` | `DEFAULT CURRENT_TIMESTAMP` | 创建时间 |

#### 4.2.4 `categories` 表（分类表）
| 字段名 | 数据类型 | 约束条件 | 描述 |
|--------|----------|----------|------|
| `id` | `INT` | `PRIMARY KEY AUTO_INCREMENT` | 分类ID |
| `name` | `VARCHAR(50)` | `UNIQUE NOT NULL` | 分类名称 |
| `description` | `TEXT` | | 分类描述 |
| `created_at` | `TIMESTAMP` | `DEFAULT CURRENT_TIMESTAMP` | 创建时间 |

#### 4.2.5 `collections` 表（收藏表）
| 字段名 | 数据类型 | 约束条件 | 描述 |
|--------|----------|----------|------|
| `id` | `INT` | `PRIMARY KEY AUTO_INCREMENT` | 收藏ID |
| `user_id` | `INT` | `FOREIGN KEY REFERENCES users(id)` | 用户ID |
| `book_id` | `INT` | `FOREIGN KEY REFERENCES books(id)` | 图书ID |
| `created_at` | `TIMESTAMP` | `DEFAULT CURRENT_TIMESTAMP` | 收藏时间 |
| `UNIQUE KEY` | | `(user_id, book_id)` | 确保用户不会重复收藏同一本书 |

#### 4.2.6 `logs` 表（日志表）
| 字段名 | 数据类型 | 约束条件 | 描述 |
|--------|----------|----------|------|
| `id` | `INT` | `PRIMARY KEY AUTO_INCREMENT` | 日志ID |
| `admin_id` | `INT` | `FOREIGN KEY REFERENCES admins(id)` | 管理员ID |
| `action` | `VARCHAR(50)` | `NOT NULL` | 操作类型 |
| `description` | `TEXT` | `NOT NULL` | 操作描述 |
| `created_at` | `TIMESTAMP` | `DEFAULT CURRENT_TIMESTAMP` | 操作时间 |

## 5. PHP关键代码

### 5.1 数据库连接（db.php）
```php
<?php
// 数据库配置信息
$host = 'localhost';
$dbname = 'library';
$username = 'root';
$password = 'root';

try {
    // 创建PDO实例
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    // 设置PDO错误模式为异常
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // 设置默认获取模式为关联数组
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    // 数据库连接失败处理
    die("数据库连接失败: " . $e->getMessage());
}
?>
```

### 5.2 用户认证功能（functions.php）
```php
<?php
// 验证用户密码
function verifyPassword($password, $hashedPassword) {
    return password_verify($password, $hashedPassword);
}

// 检查用户是否已登录
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// 检查管理员是否已登录
function isAdmin() {
    return isset($_SESSION['admin_id']);
}

// 检查管理员登录状态，未登录则跳转
function checkAdminLogin() {
    if (!isAdmin()) {
        header('Location: login.php');
        exit;
    }
}
?>
```

### 5.3 管理员操作日志记录（functions.php）
```php
<?php
// 记录管理员操作日志
function logAdminAction($adminId, $action, $description) {
    global $pdo;
    $sql = "INSERT INTO logs (admin_id, action, description) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$adminId, $action, $description]);
}
?>
```

### 5.4 分页功能（functions.php）
```php
<?php
// 生成分页信息
function getPagination($totalItems, $pageSize, $currentPage) {
    $totalPages = ceil($totalItems / $pageSize);
    $offset = ($currentPage - 1) * $pageSize;
    
    return [
        'totalItems' => $totalItems,
        'totalPages' => $totalPages,
        'currentPage' => $currentPage,
        'pageSize' => $pageSize,
        'offset' => $offset
    ];
}
?>
```

### 5.5 密码明密文切换功能（登录页面）
```javascript
document.addEventListener('DOMContentLoaded', function() {
    const passwordInput = document.getElementById('password');
    const toggleButton = document.getElementById('toggle-password');
    const passwordIcon = document.getElementById('password-icon');
    
    toggleButton.addEventListener('click', function() {
        // 切换密码可见性
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        
        // 切换图标
        if (type === 'password') {
            passwordIcon.classList.remove('fa-eye');
            passwordIcon.classList.add('fa-eye-slash');
        } else {
            passwordIcon.classList.remove('fa-eye-slash');
            passwordIcon.classList.add('fa-eye');
        }
    });
});
```

## 6. 未解决的问题或设计展望

### 6.1 未解决的问题
1. **图书批量导入功能**：尚未实现从Excel或CSV文件批量导入图书的功能
2. **图书封面上传**：当前图书封面路径需要手动填写，缺乏上传功能
3. **用户借阅功能**：系统尚未实现图书借阅、归还的完整流程
4. **搜索功能优化**：当前搜索仅支持简单关键词匹配，缺乏高级搜索功能
5. **权限细分**：管理员权限未进行细分，所有管理员拥有相同的操作权限

### 6.2 设计展望

#### 6.2.1 功能扩展
- **图书借阅系统**：完整的借阅、归还、逾期提醒功能
- **图书推荐系统**：基于用户兴趣和借阅历史的智能推荐
- **在线阅读功能**：支持部分图书的在线预览或阅读
- **评论和评分系统**：允许用户对图书进行评论和评分
- **通知系统**：重要操作和活动的邮件或站内通知

#### 6.2.2 技术优化
- **前端框架引入**：考虑引入Vue.js或React等现代前端框架，提升用户体验
- **API接口开发**：提供RESTful API接口，支持移动端或第三方应用集成
- **缓存机制**：引入Redis缓存，提高系统响应速度
- **搜索引擎**：集成Elasticsearch，优化图书搜索功能
- **数据库优化**：合理设计索引，优化查询性能

#### 6.2.3 性能与安全
- **负载均衡**：支持多服务器部署，实现负载均衡
- **CDN加速**：静态资源使用CDN加速，提高访问速度
- **定期备份**：自动定期备份数据库，确保数据安全
- **安全审计**：加强安全审计，定期进行漏洞扫描和安全评估

#### 6.2.4 用户体验优化
- **个性化首页**：根据用户兴趣和历史行为展示个性化内容
- **无障碍设计**：优化页面结构，支持屏幕阅读器等辅助工具
- **多语言支持**：添加中英文切换功能，支持国际化
- **移动端适配**：进一步优化移动端体验，考虑开发原生App

## 7. 系统部署与使用

### 7.1 环境要求
- PHP 7.4+
- MySQL 5.7+
- Web服务器（Apache/Nginx）

### 7.2 部署步骤
1. 克隆或下载项目文件到Web服务器根目录
2. 创建MySQL数据库，导入数据库结构（可手动创建表结构）
3. 修改 `includes/db.php` 文件中的数据库连接配置
4. 创建管理员账号（可通过直接插入数据库或预留的初始化脚本）
5. 确保 `uploads` 目录（如果有）具有写入权限
6. 访问网站首页，开始使用

### 7.3 初始管理员账号
- 用户名：admin
- 密码：admin123（建议首次登录后修改）

## 8. 联系方式

如有问题或建议，欢迎联系：
- 开发团队：图书管理系统开发组
- 邮箱：admin@library.com
- 版本：v1.0.0
- 更新日期：2026-01-15

---

**版权所有 © 2026 图书管理系统. 保留所有权利.**
