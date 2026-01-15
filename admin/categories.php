<?php
// 包含公共函数文件
require_once '../includes/functions.php';

// 检查管理员是否已登录
checkAdminLogin();

$success = '';
$error = '';

// 处理添加分类请求
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_category'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    
    if (empty($name)) {
        $error = '请输入分类名称';
    } else {
        // 检查分类名称是否已存在
        $sql = "SELECT * FROM categories WHERE name = ?";
        $category = fetchOne($sql, [$name]);
        
        if ($category) {
            $error = '分类名称已存在';
        } else {
            // 添加分类
            $sql = "INSERT INTO categories (name, description) VALUES (?, ?)";
            $result = insert($sql, [$name, $description]);
            
            if ($result) {
                $success = '分类添加成功';
                // 记录日志
                logAdminAction($_SESSION['admin_id'], 'add_category', "添加了分类：{$name}");
            } else {
                $error = '分类添加失败';
            }
        }
    }
}

// 处理编辑分类请求
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_category'])) {
    $id = (int)$_POST['id'];
    $name = $_POST['name'];
    $description = $_POST['description'];
    
    if (empty($name)) {
        $error = '请输入分类名称';
    } else {
        // 检查分类名称是否已存在（排除当前分类）
        $sql = "SELECT * FROM categories WHERE name = ? AND id != ?";
        $category = fetchOne($sql, [$name, $id]);
        
        if ($category) {
            $error = '分类名称已存在';
        } else {
            // 更新分类
            $sql = "UPDATE categories SET name = ?, description = ? WHERE id = ?";
            $result = update($sql, [$name, $description, $id]);
            
            if ($result > 0) {
                $success = '分类更新成功';
                // 记录日志
                logAdminAction($_SESSION['admin_id'], 'update_category', "更新了分类：{$name}");
            } else {
                $error = '分类更新失败';
            }
        }
    }
}

// 处理删除分类请求
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    // 查询分类名称，用于日志记录
    $sql = "SELECT name FROM categories WHERE id = ?";
    $category = fetchOne($sql, [$id]);
    $categoryName = $category['name'];
    
    // 删除分类
    $sql = "DELETE FROM categories WHERE id = ?";
    $result = delete($sql, [$id]);
    
    if ($result > 0) {
        $success = '分类删除成功';
        // 记录日志
        logAdminAction($_SESSION['admin_id'], 'delete_category', "删除了分类：{$categoryName}");
    } else {
        $error = '分类删除失败';
    }
}

// 获取分类列表
$categories = getCategories();
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>分类管理 - 图书网</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/script.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- 后台头部 -->
    <header class="admin-header">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h1><i class="fas fa-tags"></i> 分类管理</h1>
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
                <li><a href="categories.php" class="active"><i class="fas fa-tags"></i> 分类管理</a></li>
                <li><a href="users.php"><i class="fas fa-users"></i> 用户管理</a></li>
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
        
        <!-- 添加分类表单 -->
        <section class="admin-section">
            <h2 class="section-title"><i class="fas fa-plus"></i> 添加分类</h2>
            <form method="POST" action="" class="category-form">
                <div class="form-group">
                    <label for="name">分类名称</label>
                    <input type="text" id="name" name="name" class="form-control" placeholder="请输入分类名称" required>
                </div>
                <div class="form-group">
                    <label for="description">分类描述</label>
                    <textarea id="description" name="description" class="form-control" placeholder="请输入分类描述" rows="1"></textarea>
                </div>
                <div class="btn-container">
                    <button type="submit" name="add_category" class="btn btn-primary">
                        <i class="fas fa-save"></i> 添加分类
                    </button>
                </div>
            </form>
        </section>
        
        <!-- 分类列表 -->
        <section class="admin-section mt-2">
            <h2 class="section-title"><i class="fas fa-list"></i> 分类列表</h2>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>分类名称</th>
                            <th>分类描述</th>
                            <th>排序</th>
                            <th>操作</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($categories) > 0) : ?>
                            <?php foreach ($categories as $category) : ?>
                                <tr>
                                    <td><?php echo $category['id']; ?></td>
                                    <td><?php echo $category['name']; ?></td>
                                    <td><?php echo $category['description']; ?></td>
                                    <td><?php echo $category['sort']; ?></td>
                                    <td>
                                        <div class="table-actions">
                                            <button class="btn btn-primary btn-sm edit-btn" 
                                                    data-id="<?php echo $category['id']; ?>" 
                                                    data-name="<?php echo $category['name']; ?>" 
                                                    data-description="<?php echo $category['description']; ?>">
                                                <i class="fas fa-edit"></i> 编辑
                                            </button>
                                            <a href="?action=delete&id=<?php echo $category['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('确定要删除该分类吗？删除后该分类下的所有图书也会被删除。');">
                                                <i class="fas fa-trash"></i> 删除
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="5" class="text-center empty-state">
                                    <i class="fas fa-tags"></i>
                                    <p>暂无分类数据</p>
                                    <p>点击上方"添加分类"按钮创建第一个分类</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- 编辑分类模态框 -->
        <div id="edit-modal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title"><i class="fas fa-edit"></i> 编辑分类</h3>
                    <button id="close-modal" class="close-modal">&times;</button>
                </div>
                <form method="POST" action="">
                    <div class="modal-body">
                        <input type="hidden" id="edit-id" name="id">
                        <div class="form-group">
                            <label for="edit-name">分类名称</label>
                            <input type="text" id="edit-name" name="name" class="form-control" placeholder="请输入分类名称" required>
                        </div>
                        <div class="form-group">
                            <label for="edit-description">分类描述</label>
                            <textarea id="edit-description" name="description" class="form-control" placeholder="请输入分类描述" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" id="cancel-edit" class="btn btn-secondary">取消</button>
                        <button type="submit" name="edit_category" class="btn btn-primary">保存修改</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            // 编辑分类功能
            document.addEventListener('DOMContentLoaded', function() {
                const editModal = document.getElementById('edit-modal');
                const closeModal = document.getElementById('close-modal');
                const cancelEdit = document.getElementById('cancel-edit');
                const editButtons = document.querySelectorAll('.edit-btn');
                const editId = document.getElementById('edit-id');
                const editName = document.getElementById('edit-name');
                const editDescription = document.getElementById('edit-description');
                
                // 打开编辑模态框
                editButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const id = this.getAttribute('data-id');
                        const name = this.getAttribute('data-name');
                        const description = this.getAttribute('data-description');
                        
                        editId.value = id;
                        editName.value = name;
                        editDescription.value = description;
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