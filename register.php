<?php
// 包含公共函数文件
require_once './includes/functions.php';

// 检查用户是否已登录，已登录则跳转到个人中心
if (isLoggedIn()) {
    header('Location: profile.php');
    exit;
}

$errors = [];

// 处理注册请求
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 获取表单数据
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    
    // 验证表单数据
    if (empty($username)) {
        $errors[] = '请输入用户名';
    } else {
        // 检查用户名是否已存在
        $sql = "SELECT * FROM users WHERE username = ?";
        $user = fetchOne($sql, [$username]);
        if ($user) {
            $errors[] = '用户名已存在';
        }
    }
    
    if (empty($email)) {
        $errors[] = '请输入邮箱';
    } else {
        // 检查邮箱格式是否正确
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = '邮箱格式不正确';
        } else {
            // 检查邮箱是否已存在
            $sql = "SELECT * FROM users WHERE email = ?";
            $user = fetchOne($sql, [$email]);
            if ($user) {
                $errors[] = '邮箱已存在';
            }
        }
    }
    
    if (empty($password)) {
        $errors[] = '请输入密码';
    } elseif (strlen($password) < 6) {
        $errors[] = '密码长度不能少于6位';
    }
    
    if (empty($confirmPassword)) {
        $errors[] = '请确认密码';
    } elseif ($password !== $confirmPassword) {
        $errors[] = '两次输入的密码不一致';
    }
    
    // 如果没有错误，注册用户
    if (empty($errors)) {
        // 加密密码
        $hashedPassword = encryptPassword($password);
        
        // 插入用户数据
        $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
        $result = insert($sql, [$username, $email, $hashedPassword]);
        
        if ($result) {
            // 注册成功，跳转到登录页面
            header('Location: login.php?success=注册成功，请登录');
            exit;
        } else {
            $errors[] = '注册失败，请重试';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>用户注册 - 图书网</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .register-container {
            max-width: 400px;
            margin: 5rem auto;
            padding: 2rem;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .register-title {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 2rem;
            font-size: 1.8rem;
        }
        
        .register-form {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }
        
        .form-group {
            margin-bottom: 0;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #2c3e50;
            font-weight: bold;
        }
        
        .register-btn {
            width: 100%;
            padding: 0.75rem;
            font-size: 1rem;
        }
        
        .login-link {
            text-align: center;
            margin-top: 1.5rem;
        }
        
        .login-link a {
            color: #3498db;
            text-decoration: none;
        }
        
        .login-link a:hover {
            text-decoration: underline;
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
                    <li><a href="login.php" class="nav-btn">登录</a></li>
                    <li><a href="register.php" class="nav-btn active">注册</a></li>
                </ul>
            </div>
        </div>
    </header>

    <div class="register-container">
        <h1 class="register-title">
            <i class="fas fa-user-plus"></i> 用户注册
        </h1>
        
        <!-- 错误提示 -->
        <?php if (!empty($errors)) : ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error) : ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
        
        <form class="register-form" method="POST" action="">
            <div class="form-group">
                <label for="username">
                    <i class="fas fa-user"></i> 用户名
                </label>
                <input type="text" id="username" name="username" class="form-control" placeholder="请输入用户名" value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="email">
                    <i class="fas fa-envelope"></i> 邮箱
                </label>
                <input type="email" id="email" name="email" class="form-control" placeholder="请输入邮箱" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="password">
                    <i class="fas fa-lock"></i> 密码
                </label>
                <div style="position: relative;">
                    <input type="password" id="password" name="password" class="form-control" placeholder="请输入密码" style="padding-right: 3rem;">
                    <button type="button" id="toggle-password" class="btn" style="position: absolute; right: 0; top: 0; height: 100%; padding: 0 1rem; background: transparent; border: none; cursor: pointer;">
                        <i class="fas fa-eye-slash" id="password-icon"></i>
                    </button>
                </div>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">
                    <i class="fas fa-lock"></i> 确认密码
                </label>
                <div style="position: relative;">
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" placeholder="请确认密码" style="padding-right: 3rem;">
                    <button type="button" id="toggle-confirm-password" class="btn" style="position: absolute; right: 0; top: 0; height: 100%; padding: 0 1rem; background: transparent; border: none; cursor: pointer;">
                        <i class="fas fa-eye-slash" id="confirm-password-icon"></i>
                    </button>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary register-btn">
                <i class="fas fa-user-plus"></i> 注册
            </button>
        </form>
        
        <div class="login-link">
            <p>已有账号？<a href="login.php">立即登录</a></p>
        </div>
    </div>
    
    <script>
        // 密码明密文切换功能
        document.addEventListener('DOMContentLoaded', function() {
            // 密码输入框切换
            const passwordInput = document.getElementById('password');
            const togglePasswordButton = document.getElementById('toggle-password');
            const passwordIcon = document.getElementById('password-icon');
            
            togglePasswordButton.addEventListener('click', function() {
                togglePasswordVisibility(passwordInput, passwordIcon);
            });
            
            // 确认密码输入框切换
            const confirmPasswordInput = document.getElementById('confirm_password');
            const toggleConfirmPasswordButton = document.getElementById('toggle-confirm-password');
            const confirmPasswordIcon = document.getElementById('confirm-password-icon');
            
            toggleConfirmPasswordButton.addEventListener('click', function() {
                togglePasswordVisibility(confirmPasswordInput, confirmPasswordIcon);
            });
            
            // 密码明密文切换函数
            function togglePasswordVisibility(inputElement, iconElement) {
                const type = inputElement.getAttribute('type') === 'password' ? 'text' : 'password';
                inputElement.setAttribute('type', type);
                
                if (type === 'password') {
                    iconElement.classList.remove('fa-eye');
                    iconElement.classList.add('fa-eye-slash');
                } else {
                    iconElement.classList.remove('fa-eye-slash');
                    iconElement.classList.add('fa-eye');
                }
            }
        });
    </script>
</body>
</html>