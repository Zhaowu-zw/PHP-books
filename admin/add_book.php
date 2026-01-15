<?php
// 包含公共函数文件
require_once '../includes/functions.php';

// 检查管理员是否已登录
checkAdminLogin();

// 获取分类列表
$categories = getCategories();

$errors = [];

// 处理表单提交
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 获取表单数据
    $title = $_POST['title'];
    $author = $_POST['author'];
    $categoryId = $_POST['category_id'];
    $cover = $_POST['cover'];
    $content = $_POST['content'];
    $publishDate = $_POST['publish_date'];
    
    // 验证表单数据
    if (empty($title)) {
        $errors[] = '请输入图书标题';
    }
    
    if (empty($author)) {
        $errors[] = '请输入作者姓名';
    }
    
    if (empty($categoryId)) {
        $errors[] = '请选择图书分类';
    }
    
    if (empty($content)) {
        $errors[] = '请输入图书内容';
    }
    
    if (empty($publishDate)) {
        $errors[] = '请输入出版日期';
    }
    
    // 如果没有错误，添加图书
    if (empty($errors)) {
        $sql = "INSERT INTO books (title, author, category_id, cover, content, publish_date) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $result = insert($sql, [$title, $author, $categoryId, $cover, $content, $publishDate]);
        
        if ($result) {
            // 添加成功，记录日志
            logAdminAction($_SESSION['admin_id'], 'add_book', "添加了图书：{$title}");
            
            // 跳转到图书列表页
            header('Location: books.php?success=添加图书成功');
            exit;
        } else {
            $errors[] = '添加图书失败';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>添加图书 - 后台管理系统</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>
<body>
    <!-- 后台头部 -->
    <header class="admin-header">
        <div class="container">
            <div class="admin-header-content">
                <h1><i class="fas fa-plus"></i> 添加图书</h1>
                <div>
                    <span class="admin-welcome">欢迎，<?php echo $_SESSION['admin_username']; ?></span>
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
                <li><a href="books.php" class="active"><i class="fas fa-book"></i> 图书管理</a></li>
                <li><a href="categories.php"><i class="fas fa-tags"></i> 分类管理</a></li>
                <li><a href="users.php"><i class="fas fa-users"></i> 用户管理</a></li>
                <li><a href="logs.php"><i class="fas fa-history"></i> 操作日志</a></li>
            </ul>
        </div>
    </nav>

    <!-- 主内容区域 -->
    <main class="container admin-content">
        <!-- 操作按钮 -->
        <div class="mb-1-5">
            <a href="books.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> 返回图书列表
            </a>
        </div>
        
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
        
        <!-- 添加图书表单 -->
        <div class="admin-section form-container">
            <form method="POST" action="">
                <div class="form-group">
                    <label for="title">图书标题</label>
                    <input type="text" id="title" name="title" class="form-control" placeholder="请输入图书标题" value="<?php echo isset($_POST['title']) ? htmlspecialchars($_POST['title']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="author">作者姓名</label>
                    <input type="text" id="author" name="author" class="form-control" placeholder="请输入作者姓名" value="<?php echo isset($_POST['author']) ? htmlspecialchars($_POST['author']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="category_id">图书分类</label>
                    <select id="category_id" name="category_id" class="form-control">
                        <option value="">请选择分类</option>
                        <?php foreach ($categories as $category) : ?>
                            <option value="<?php echo $category['id']; ?>" <?php echo isset($_POST['category_id']) && $_POST['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                                <?php echo $category['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="cover">封面图片URL</label>
                    <input type="text" id="cover" name="cover" class="form-control" placeholder="请输入封面图片URL" value="<?php echo isset($_POST['cover']) ? htmlspecialchars($_POST['cover']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="publish_date">出版日期</label>
                    <input type="date" id="publish_date" name="publish_date" class="form-control" value="<?php echo isset($_POST['publish_date']) ? $_POST['publish_date'] : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="content">图书内容</label>
                    <textarea id="content" name="content" class="form-control" placeholder="请输入图书内容"><?php echo isset($_POST['content']) ? htmlspecialchars($_POST['content']) : ''; ?></textarea>
                </div>
                
                <div class="flex-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> 保存图书
                    </button>
                    <a href="books.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> 取消
                    </a>
                </div>
            </form>
        </div>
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