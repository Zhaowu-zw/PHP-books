<?php
// 包含公共函数文件
require_once 'includes/functions.php';

$success = '';
$error = '';

// 处理密码重置请求
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newPassword = $_POST['new_password'];
    
    if (!empty($newPassword)) {
        // 生成新的密码哈希值
        $hashedPassword = encryptPassword($newPassword);
        
        // 更新管理员密码
        $sql = "UPDATE admins SET password = ? WHERE id = 1";
        $result = update($sql, [$hashedPassword]);
        
        if ($result > 0) {
            $success = '管理员密码重置成功！';
        } else {
            $error = '密码重置失败，请重试。';
        }
    } else {
        $error = '请输入新密码。';
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>重置管理员密码 - 图书网</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .reset-container {
            max-width: 400px;
            margin: 5rem auto;
            padding: 2rem;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .reset-title {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 2rem;
            font-size: 1.8rem;
        }
        
        .reset-form {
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
        
        .reset-btn {
            width: 100%;
            padding: 0.75rem;
            font-size: 1rem;
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <h1 class="reset-title">
            <i class="fas fa-key"></i> 重置管理员密码
        </h1>
        
        <!-- 成功提示 -->
        <?php if ($success) : ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <!-- 错误提示 -->
        <?php if ($error) : ?>
            <div class="alert alert-danger">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <form class="reset-form" method="POST" action="">
            <div class="form-group">
                <label for="new_password">
                    <i class="fas fa-lock"></i> 新密码
                </label>
                <input type="password" id="new_password" name="new_password" class="form-control" placeholder="请输入新密码" required>
            </div>
            
            <button type="submit" class="btn btn-primary reset-btn">
                <i class="fas fa-save"></i> 重置密码
            </button>
        </form>
        
        <div style="text-align: center; margin-top: 1.5rem;">
            <a href="admin/login.php" class="btn btn-secondary">
                <i class="fas fa-sign-in-alt"></i> 前往登录
            </a>
        </div>
    </div>
</body>
</html>