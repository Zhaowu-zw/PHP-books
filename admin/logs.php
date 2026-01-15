<?php
// 包含公共函数文件
require_once '../includes/functions.php';

// 检查管理员是否已登录
checkAdminLogin();

// 获取分页信息
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$pageSize = 20;

// 获取总记录数
$countSql = "SELECT COUNT(*) as total FROM logs";
$totalResult = fetchOne($countSql);
$totalItems = $totalResult['total'];

// 获取分页信息
$pagination = getPagination($totalItems, $pageSize, $page);

// 获取日志列表
$logsSql = "SELECT l.*, a.admin_name FROM logs l 
            LEFT JOIN admin a ON l.admin_id = a.admin_id 
            ORDER BY l.created_at DESC 
            LIMIT ? OFFSET ?";
$logs = fetchAll($logsSql, [$pageSize, $pagination['offset']]);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>操作日志 - 图书网</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/script.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- 后台头部 -->
    <header class="admin-header">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h1><i class="fas fa-history"></i> 操作日志</h1>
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
                <li><a href="users.php"><i class="fas fa-users"></i> 用户管理</a></li>
                <li><a href="logs.php" class="active"><i class="fas fa-history"></i> 操作日志</a></li>
            </ul>
        </div>
    </nav>

    <!-- 主内容区域 -->
    <main class="container admin-content">
        <!-- 日志列表 -->
        <section class="admin-section">
            <h2 class="section-title"><i class="fas fa-list"></i> 操作日志列表</h2>
            <div style="overflow-x: auto;">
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
                                <td colspan="5" style="text-align: center;">暂无操作日志</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- 分页功能 -->
            <?php if ($pagination['totalPages'] > 1) : ?>
                <div class="pagination">
                    <ul>
                        <?php if ($pagination['currentPage'] > 1) : ?>
                            <li><a href="?<?php echo http_build_query(array_merge($_GET, ['page' => 1])); ?>">首页</a></li>
                            <li><a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $pagination['currentPage'] - 1])); ?>">上一页</a></li>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $pagination['currentPage'] - 2); $i <= min($pagination['totalPages'], $pagination['currentPage'] + 2); $i++) : ?>
                            <li class="<?php echo $i == $pagination['currentPage'] ? 'active' : ''; ?>">
                                <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $i])); ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($pagination['currentPage'] < $pagination['totalPages']) : ?>
                            <li><a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $pagination['currentPage'] + 1])); ?>">下一页</a></li>
                            <li><a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $pagination['totalPages']])); ?>">末页</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
                <div style="text-align: center; margin-top: 1rem; color: #666;">
                    共 <?php echo $pagination['totalItems']; ?> 条记录，第 <?php echo $pagination['currentPage']; ?> / <?php echo $pagination['totalPages']; ?> 页
                </div>
            <?php endif; ?>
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