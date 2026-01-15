<?php
// 包含公共函数文件
require_once '../includes/functions.php';

// 检查管理员是否已登录
checkAdminLogin();

// 获取统计信息
$totalBooksSql = "SELECT COUNT(*) as total FROM books";
$totalBooks = fetchOne($totalBooksSql)['total'];

$totalUsersSql = "SELECT COUNT(*) as total FROM users";
$totalUsers = fetchOne($totalUsersSql)['total'];

$totalCategoriesSql = "SELECT COUNT(*) as total FROM categories";
$totalCategories = fetchOne($totalCategoriesSql)['total'];

$totalCollectionsSql = "SELECT COUNT(*) as total FROM collections";
$totalCollections = fetchOne($totalCollectionsSql)['total'];

// 获取最近的操作日志
$logsSql = "SELECT l.*, a.admin_name FROM logs l 
            LEFT JOIN admin a ON l.admin_id = a.admin_id 
            ORDER BY l.created_at DESC LIMIT 10";
$logs = fetchAll($logsSql);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>后台管理 - 图书网</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

</head>
<body>
    <!-- 后台头部 -->
    <header class="admin-header">
        <div class="container">
            <div class="admin-header-content">
                <h1><i class="fas fa-tachometer-alt"></i> 后台管理系统</h1>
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
                <li><a href="books.php"><i class="fas fa-book"></i> 图书管理</a></li>
                <li><a href="categories.php"><i class="fas fa-tags"></i> 分类管理</a></li>
                <li><a href="users.php"><i class="fas fa-users"></i> 用户管理</a></li>
                <li><a href="logs.php"><i class="fas fa-history"></i> 操作日志</a></li>
            </ul>
        </div>
    </nav>

    <!-- 主内容区域 -->
    <main class="container admin-content">
        <!-- 统计卡片 -->
        <div class="stat-grid">
            <div class="stat-card">
                <div class="stat-icon stat-icon-primary">
                    <i class="fas fa-book"></i>
                </div>
                <div class="stat-value"><?php echo $totalBooks; ?></div>
                <div class="stat-label">图书总数</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-icon-secondary">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-value"><?php echo $totalUsers; ?></div>
                <div class="stat-label">用户总数</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-icon-warning">
                    <i class="fas fa-tags"></i>
                </div>
                <div class="stat-value"><?php echo $totalCategories; ?></div>
                <div class="stat-label">分类总数</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon stat-icon-danger">
                    <i class="fas fa-heart"></i>
                </div>
                <div class="stat-value"><?php echo $totalCollections; ?></div>
                <div class="stat-label">收藏总数</div>
            </div>
        </div>
        
        <!-- 最近操作日志 -->
        <section class="admin-section">
            <h2><i class="fas fa-history"></i> 最近操作日志</h2>
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>管理员</th>
                            <th>操作</th>
                            <th>描述</th>
                            <th>操作时间</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($logs) > 0) : ?>
                            <?php foreach ($logs as $log) : ?>
                                <tr>
                                    <td><?php echo $log['id']; ?></td>
                                    <td><?php echo $log['admin_name']; ?></td>
                                    <td><?php echo $log['action']; ?></td>
                                    <td><?php echo $log['description']; ?></td>
                                    <td><?php echo formatDate($log['created_at'], 'Y-m-d H:i:s'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="5" class="text-center">暂无操作日志</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="text-right">
                <a href="logs.php" class="btn btn-secondary">查看全部日志</a>
            </div>
        </section>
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