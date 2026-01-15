<?php
// 包含公共函数文件
require_once '../includes/functions.php';

// 检查管理员是否已登录
checkAdminLogin();

$success = '';
$error = '';

// 处理编辑用户请求
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_user'])) {
    $id = (int)$_POST['id'];
    $username = $_POST['username'];
    $real_name = $_POST['real_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    
    if (empty($email)) {
        $error = '请输入邮箱';
    } else {
        // 检查邮箱是否已存在（排除当前用户）
        $sql = "SELECT * FROM users WHERE email = ? AND id != ?";
        $existingUser = fetchOne($sql, [$email, $id]);
        
        if ($existingUser) {
            $error = '邮箱已被其他用户使用';
        } else {
            // 更新用户信息
            $sql = "UPDATE users SET real_name = ?, email = ?, phone = ? WHERE id = ?";
            $result = update($sql, [$real_name, $email, $phone, $id]);
            
            if ($result > 0) {
                $success = '用户信息更新成功';
                // 记录日志
                logAdminAction($_SESSION['admin_id'], 'update_user', "更新了用户：{$username} 的信息");
            } else {
                $error = '用户信息更新失败';
            }
        }
    }
}

// 处理删除用户请求
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // 查询用户名，用于日志记录
    $sql = "SELECT username FROM users WHERE id = ?";
    $user = fetchOne($sql, [$id]);
    $username = $user['username'];
    
    // 删除用户
    $sql = "DELETE FROM users WHERE id = ?";
    $result = delete($sql, [$id]);
    
    if ($result > 0) {
        $success = '用户删除成功';
        // 记录日志
        logAdminAction($_SESSION['admin_id'], 'delete_user', "删除了用户：{$username}");
    } else {
        $error = '用户删除失败';
    }
}

// 获取用户列表
$usersSql = "SELECT * FROM users ORDER BY id DESC";
$users = fetchAll($usersSql);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>用户管理 - 图书网</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/script.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- 后台头部 -->
    <header class="admin-header">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h1><i class="fas fa-users"></i> 用户管理</h1>
                <div>
                    <span style="margin-right: 1rem;">欢迎，<?php echo $_SESSION['admin_username']; ?></span>
                    <a href="logout.php" class="btn btn-secondary">
                        <i class="fas fa-sign-out-alt"></i> 退出登录
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- 后台导航 -->
    <nav class="admin-nav">
        <div class="container">
            <ul>
                <li><a href="index.php"><i class="fas fa-home"></i> 首页</a></li>
                <li><a href="books.php"><i class="fas fa-book"></i> 图书管理</a></li>
                <li><a href="categories.php"><i class="fas fa-tags"></i> 分类管理</a></li>
                <li><a href="users.php" class="active"><i class="fas fa-users"></i> 用户管理</a></li>
                <li><a href="logs.php"><i class="fas fa-history"></i> 操作日志</a></li>
            </ul>
        </div>
    </nav>

    <!-- 主内容区域 -->
    <main class="container admin-content">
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
        
        <!-- 用户列表 -->
        <section class="admin-section">
            <h2 class="section-title"><i class="fas fa-list"></i> 用户列表</h2>
            <div style="overflow-x: auto;">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>用户名</th>
                            <th>真实姓名</th>
                            <th>邮箱</th>
                            <th>电话</th>
                            <th>注册时间</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $user) : ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><?php echo $user['username']; ?></td>
                                <td><?php echo $user['real_name'] ? $user['real_name'] : '-'; ?></td>
                                <td><?php echo $user['email']; ?></td>
                                <td><?php echo $user['phone'] ? $user['phone'] : '-'; ?></td>
                                <td><?php echo formatDate($user['register_time'], 'Y-m-d H:i:s'); ?></td>
                                <td>
                                    <button class="btn btn-primary edit-btn" style="padding: 0.3rem 0.75rem; font-size: 0.8rem; margin-right: 0.5rem;" 
                                            data-id="<?php echo $user['id']; ?>" 
                                            data-username="<?php echo $user['username']; ?>" 
                                            data-real_name="<?php echo $user['real_name']; ?>" 
                                            data-email="<?php echo $user['email']; ?>" 
                                            data-phone="<?php echo $user['phone']; ?>">
                                        <i class="fas fa-edit"></i> 编辑
                                    </button>
                                    <a href="?action=delete&id=<?php echo $user['id']; ?>" class="btn btn-danger" style="padding: 0.3rem 0.75rem; font-size: 0.8rem;" onclick="return confirm('确定要删除该用户吗？删除后不可恢复。');">
                                        <i class="fas fa-trash"></i> 删除
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- 编辑用户模态框 -->
        <div id="edit-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0, 0, 0, 0.5); z-index: 1000;">
            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); background-color: #fff; padding: 2rem; border-radius: 8px; width: 90%; max-width: 500px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
                    <h3><i class="fas fa-edit"></i> 编辑用户</h3>
                    <button id="close-modal" style="background: none; border: none; font-size: 1.5rem; cursor: pointer; color: #666;">&times;</button>
                </div>
                <form method="POST" action="">
                    <input type="hidden" id="edit-id" name="id">
                    <div class="form-group" style="margin-bottom: 1rem;">
                        <label for="edit-username">用户名</label>
                        <input type="text" id="edit-username" name="username" class="form-control" placeholder="请输入用户名" required readonly style="background-color: #f5f5f5; cursor: not-allowed;">
                    </div>
                    <div class="form-group" style="margin-bottom: 1rem;">
                        <label for="edit-real_name">真实姓名</label>
                        <input type="text" id="edit-real_name" name="real_name" class="form-control" placeholder="请输入真实姓名">
                    </div>
                    <div class="form-group" style="margin-bottom: 1rem;">
                        <label for="edit-email">邮箱</label>
                        <input type="email" id="edit-email" name="email" class="form-control" placeholder="请输入邮箱" required>
                    </div>
                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label for="edit-phone">电话</label>
                        <input type="tel" id="edit-phone" name="phone" class="form-control" placeholder="请输入电话号码">
                    </div>
                    <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                        <button type="button" id="cancel-edit" class="btn btn-secondary">取消</button>
                        <button type="submit" name="edit_user" class="btn btn-primary">保存修改</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            // 编辑用户功能
            document.addEventListener('DOMContentLoaded', function() {
                const editModal = document.getElementById('edit-modal');
                const closeModal = document.getElementById('close-modal');
                const cancelEdit = document.getElementById('cancel-edit');
                const editButtons = document.querySelectorAll('.edit-btn');
                const editId = document.getElementById('edit-id');
                const editUsername = document.getElementById('edit-username');
                const editRealName = document.getElementById('edit-real_name');
                const editEmail = document.getElementById('edit-email');
                const editPhone = document.getElementById('edit-phone');
                
                // 打开编辑模态框
                editButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const id = this.getAttribute('data-id');
                        const username = this.getAttribute('data-username');
                        const real_name = this.getAttribute('data-real_name');
                        const email = this.getAttribute('data-email');
                        const phone = this.getAttribute('data-phone');
                        
                        editId.value = id;
                        editUsername.value = username;
                        editRealName.value = real_name;
                        editEmail.value = email;
                        editPhone.value = phone;
                        editModal.style.display = 'block';
                    });
                });
                
                // 关闭编辑模态框
                function hideModal() {
                    editModal.style.display = 'none';
                }
                
                closeModal.addEventListener('click', hideModal);
                cancelEdit.addEventListener('click', hideModal);
                
                // 点击模态框外部关闭
                window.addEventListener('click', function(event) {
                    if (event.target === editModal) {
                        hideModal();
                    }
                });
            });
        </script>
    </main>

    <!-- 页脚 -->
    <footer>
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; 2026 图书网. 保留所有权利.</p>
            </div>
        </div>
    </footer>
</body>
</html>