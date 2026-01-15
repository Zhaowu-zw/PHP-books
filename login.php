<?php
// 统一登录页面，支持普通用户和管理员登录
require_once 'includes/functions.php';

// 检查用户或管理员是否已登录
if (isLoggedIn()) {
    header('Location: user/profile.php');
    exit;
}

if (isAdmin()) {
    header('Location: admin/index.php');
    exit;
}

$error = '';
$success = '';

// 处理登录请求
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $identity = $_POST['identity']; // 'user' 或 'admin'
    
    // 表单验证
    if (empty($username)) {
        $error = '请输入用户名';
    } elseif (empty($password)) {
        $error = '请输入密码';
    } else {
        try {
            if ($identity === 'user') {
                // 普通用户登录逻辑
                $sql = "SELECT * FROM users WHERE username = ? OR email = ?";
                $user = fetchOne($sql, [$username, $username]);
                
                if ($user && verifyPassword($password, $user['password'])) {
                    // 登录成功，设置用户会话
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    
                    // 跳转到用户个人中心
                    header('Location: user/profile.php');
                    exit;
                } else {
                    $error = '用户名或密码错误';
                }
            } elseif ($identity === 'admin') {
                // 管理员登录逻辑
                $sql = "SELECT * FROM admin WHERE admin_name = ?";
                $admin = fetchOne($sql, [$username]);
                
                if ($admin && verifyPassword($password, $admin['password'])) {
                    // 登录成功，设置管理员会话
                    $_SESSION['admin_id'] = $admin['admin_id'];
                    $_SESSION['admin_username'] = $admin['admin_name'];
                    
                    // 跳转到管理员后台
                    header('Location: admin/index.php');
                    exit;
                } else {
                    $error = '管理员用户名或密码错误';
                }
            } else {
                $error = '无效的身份类型';
            }
        } catch (Exception $e) {
            $error = '登录失败，请稍后重试';
        }
    }
} else {
    // 检查URL参数中的成功消息
    if (isset($_GET['success'])) {
        $success = $_GET['success'];
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>统一登录 - 图书网</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* 基础样式重置 */
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f7fa;
            color: #2c3e50;
            line-height: 1.6;
        }
        
        /* 登录容器 */
        .login-container {
            max-width: 450px;
            margin: 5rem auto;
            padding: 2rem;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        /* 响应式设计 */
        @media (max-width: 768px) {
            .login-container {
                margin: 2rem 1rem;
                padding: 1.5rem;
            }
        }
        
        /* 标题样式 */
        .login-title {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 2rem;
            font-size: 2rem;
            font-weight: 700;
        }
        
        .login-title i {
            color: #3498db;
            margin-right: 0.5rem;
        }
        
        /* 提示消息 */
        .message {
            padding: 0.75rem 1rem;
            border-radius: 6px;
            margin-bottom: 1.5rem;
            text-align: center;
            font-weight: 500;
        }
        
        .success-message {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        /* 表单样式 */
        .login-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        
        /* 身份选择 */
        .identity-selector {
            display: flex;
            justify-content: center;
            gap: 2rem;
            margin-bottom: 1rem;
            padding: 1rem;
            background-color: #f8f9fa;
            border-radius: 8px;
        }
        
        .identity-option {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            transition: all 0.3s ease;
        }
        
        .identity-option:hover {
            background-color: #e9ecef;
        }
        
        .identity-option input[type="radio"] {
            accent-color: #3498db;
            width: 18px;
            height: 18px;
        }
        
        .identity-option label {
            font-weight: 500;
            cursor: pointer;
            color: #495057;
        }
        
        /* 表单组 */
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }
        
        .form-group label {
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.95rem;
        }
        
        /* 输入框样式 */
        .form-control {
            padding: 0.75rem 1rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #fff;
        }
        
        .form-control:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        /* 密码输入框容器 */
        .password-container {
            position: relative;
            display: flex;
            align-items: center;
        }
        
        .password-container .form-control {
            padding-right: 3.5rem;
            width: 100%;
        }
        
        /* 密码切换按钮 */
        .toggle-password {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            padding: 0 1rem;
            background: transparent;
            border: none;
            cursor: pointer;
            color: #6c757d;
            font-size: 1.1rem;
            transition: color 0.3s ease;
        }
        
        .toggle-password:hover {
            color: #343a40;
        }
        
        /* 登录按钮 */
        .login-btn {
            padding: 0.875rem;
            font-size: 1.1rem;
            font-weight: 600;
            color: #fff;
            background-color: #3498db;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .login-btn:hover {
            background-color: #2980b9;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }
        
        .login-btn:active {
            transform: translateY(0);
        }
        
        /* 注册链接 */
        .register-link {
            text-align: center;
            margin-top: 1.5rem;
            color: #6c757d;
        }
        
        .register-link a {
            color: #3498db;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        .register-link a:hover {
            color: #2980b9;
            text-decoration: underline;
        }
        
        /* 加载状态 */
        .login-btn.loading {
            position: relative;
            pointer-events: none;
            opacity: 0.7;
        }
        
        .login-btn.loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-top: 2px solid #fff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- 导航栏 -->
    <header class="navbar">
        <div class="container">
            <div class="navbar-container">
                <a href="index.php" class="logo">📚 图书网</a>
                <button class="menu-toggle" onclick="toggleMenu()">
                    <i class="fas fa-bars"></i>
                </button>
                <ul class="navbar-nav">
                    <li><a href="index.php">首页</a></li>
                    <li><a href="book_list.php">图书列表</a></li>
                    <li><a href="about.php">关于我们</a></li>
                    <li><a href="contact.php">留言板</a></li>
                    <li><a href="login.php" class="nav-btn active">登录</a></li>
                    <li><a href="register.php" class="nav-btn">注册</a></li>
                </ul>
            </div>
        </div>
    </header>

    <div class="login-container">
        <h1 class="login-title">
            <i class="fas fa-sign-in-alt"></i> 图书网登录
        </h1>
        
        <!-- 成功提示 -->
        <?php if ($success) : ?>
            <div class="message success-message">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <!-- 错误提示 -->
        <?php if ($error) : ?>
            <div class="message error-message">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form class="login-form" method="POST" action="" id="login-form">
            <!-- 身份选择 -->
            <div class="identity-selector">
                <div class="identity-option">
                    <input type="radio" id="identity-user" name="identity" value="user" checked>
                    <label for="identity-user"><i class="fas fa-user"></i> 普通用户</label>
                </div>
                <div class="identity-option">
                    <input type="radio" id="identity-admin" name="identity" value="admin">
                    <label for="identity-admin"><i class="fas fa-shield-alt"></i> 管理员</label>
                </div>
            </div>
            
            <!-- 用户名/邮箱输入 -->
            <div class="form-group">
                <label for="username">
                    <i class="fas fa-user"></i> 用户名/邮箱
                </label>
                <input type="text" id="username" name="username" class="form-control" 
                       placeholder="请输入用户名或邮箱" 
                       value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>
            
            <!-- 密码输入 -->
            <div class="form-group">
                <label for="password">
                    <i class="fas fa-lock"></i> 密码
                </label>
                <div class="password-container">
                    <input type="password" id="password" name="password" class="form-control" placeholder="请输入密码">
                    <button type="button" class="toggle-password" id="toggle-password">
                        <i class="fas fa-eye-slash" id="password-icon"></i>
                    </button>
                </div>
            </div>
            
            <!-- 登录按钮 -->
            <button type="submit" class="login-btn" id="login-btn">
                <i class="fas fa-sign-in-alt"></i> 登录
            </button>
        </form>
        
        <!-- 注册链接 -->
        <div class="register-link">
            <p>没有账号？<a href="register.php">立即注册</a></p>
        </div>
    </div>
    
    <script>
        // 密码明密文切换功能
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('toggle-password');
            const passwordIcon = document.getElementById('password-icon');
            const loginForm = document.getElementById('login-form');
            const loginBtn = document.getElementById('login-btn');
            
            // 密码切换功能
            toggleButton.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                if (type === 'password') {
                    passwordIcon.classList.remove('fa-eye');
                    passwordIcon.classList.add('fa-eye-slash');
                } else {
                    passwordIcon.classList.remove('fa-eye-slash');
                    passwordIcon.classList.add('fa-eye');
                }
            });
            
            // 表单提交时显示加载状态
            loginForm.addEventListener('submit', function() {
                loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> 登录中...';
                loginBtn.disabled = true;
            });
            
            // 表单验证
            loginForm.addEventListener('input', function(e) {
                const target = e.target;
                if (target.value.trim()) {
                    target.style.borderColor = '#e9ecef';
                }
            });
        });
    </script>
</body>
</html>