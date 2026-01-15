<?php
// 包含公共函数文件
require_once '../includes/functions.php';

// 检查管理员是否已登录
checkAdminLogin();

// 获取分类列表
$categories = getCategories();

// 处理批量操作
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['bulk_action'])) {
    $action = $_POST['bulk_action'];
    $ids = isset($_POST['ids']) ? $_POST['ids'] : [];
    
    if (empty($ids)) {
        $error = '请选择要操作的图书';
    } else {
        if ($action === 'delete') {
            // 批量删除图书
            $placeholders = implode(',', array_fill(0, count($ids), '?'));
            $sql = "DELETE FROM books WHERE id IN ($placeholders)";
            $result = delete($sql, $ids);
            
            if ($result > 0) {
                $success = "成功删除了 {$result} 本图书";
                // 记录日志
                logAdminAction($_SESSION['admin_id'], 'batch_delete_books', "批量删除了 {$result} 本图书");
            } else {
                $error = '删除失败';
            }
        }
    }
}

// 获取搜索条件
$search = isset($_GET['search']) ? $_GET['search'] : '';
$categoryId = isset($_GET['category']) ? $_GET['category'] : '';
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$pageSize = 10;

// 构建查询条件
$whereClause = [];
$params = [];

if ($search) {
    $whereClause[] = "(title LIKE ? OR author LIKE ? OR content LIKE ?)";
    $searchParam = "%{$search}%";
    $params[] = $searchParam;
    $params[] = $searchParam;
    $params[] = $searchParam;
}

if ($categoryId) {
    $whereClause[] = "category_id = ?";
    $params[] = $categoryId;
}

$where = $whereClause ? "WHERE " . implode(" AND ", $whereClause) : "";

// 获取总记录数
$countSql = "SELECT COUNT(*) as total FROM books {$where}";
$totalResult = fetchOne($countSql, $params);
$totalItems = $totalResult['total'];

// 获取分页信息
$pagination = getPagination($totalItems, $pageSize, $page);

// 获取图书列表
$booksSql = "SELECT b.*, c.name as category_name FROM books b 
            LEFT JOIN categories c ON b.category_id = c.id 
            {$where} 
            ORDER BY b.created_at DESC 
            LIMIT ? OFFSET ?";
$params[] = $pageSize;
$params[] = $pagination['offset'];
$books = fetchAll($booksSql, $params);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>图书管理 - 后台管理系统</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- 后台头部 -->
    <header class="admin-header">
        <div class="container">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h1><i class="fas fa-book"></i> 图书管理</h1>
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
                <li><a href="books.php" class="active"><i class="fas fa-book"></i> 图书管理</a></li>
                <li><a href="categories.php"><i class="fas fa-tags"></i> 分类管理</a></li>
                <li><a href="users.php"><i class="fas fa-users"></i> 用户管理</a></li>
                <li><a href="logs.php"><i class="fas fa-history"></i> 操作日志</a></li>
            </ul>
        </div>
    </nav>

    <!-- 主内容区域 -->
    <main class="container admin-content">
        <!-- 操作按钮和搜索 -->
        <div class="admin-actions">
            <a href="add_book.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> 添加图书
            </a>
            
            <form method="GET" class="search-filter-form">
                <input type="text" name="search" placeholder="搜索图书..." value="<?php echo htmlspecialchars($search); ?>" class="form-control search-input">
                <select name="category" class="form-control category-select">
                    <option value="">全部分类</option>
                    <?php foreach ($categories as $category) : ?>
                        <option value="<?php echo $category['id']; ?>" <?php echo $categoryId == $category['id'] ? 'selected' : ''; ?>>
                            <?php echo $category['name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn btn-primary search-btn">
                    <i class="fas fa-search"></i> 搜索
                </button>
            </form>
        </div>
        
        <!-- 消息提示 -->
        <?php if (isset($success)) : ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)) : ?>
            <div class="alert alert-danger">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <!-- 图书列表 -->
        <div class="admin-section">
            <form method="POST" action="">
                <!-- 批量操作 -->
                <div class="bulk-actions">
                    <input type="checkbox" id="select-all" onchange="selectAll()">
                    <label for="select-all">全选</label>
                    
                    <select name="bulk_action" class="form-control form-control-auto">
                        <option value="">批量操作</option>
                        <option value="delete">删除选中</option>
                    </select>
                    
                    <button type="submit" class="btn btn-danger" onclick="return confirm('确定要执行批量操作吗？');">
                        <i class="fas fa-execution"></i> 执行
                    </button>
                </div>
                
                <div class="table-container">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><input type="checkbox" id="select-all-hidden"></th>
                                <th>ID</th>
                                <th>封面</th>
                                <th>标题</th>
                                <th>作者</th>
                                <th>分类</th>
                                <th>出版日期</th>
                                <th>添加日期</th>
                                <th>操作</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (count($books) > 0) : ?>
                                <?php foreach ($books as $book) : ?>
                                    <tr>
                                        <td><input type="checkbox" name="ids[]" value="<?php echo $book['id']; ?>" class="item-checkbox"></td>
                                        <td><?php echo $book['id']; ?></td>
                                        <td>
                                            <img src="<?php echo $book['cover']; ?>" alt="<?php echo $book['title']; ?>" class="book-cover-small">
                                        </td>
                                        <td><?php echo $book['title']; ?></td>
                                        <td><?php echo $book['author']; ?></td>
                                        <td><?php echo $book['category_name']; ?></td>
                                        <td><?php echo formatDate($book['publish_date']); ?></td>
                                        <td><?php echo formatDate($book['created_at'], 'Y-m-d H:i:s'); ?></td>
                                        <td>
                                            <a href="edit_book.php?id=<?php echo $book['id']; ?>" class="btn btn-primary btn-sm" style="margin-right: 0.5rem;">
                                                <i class="fas fa-edit"></i> 编辑
                                            </a>
                                            <a href="delete_book.php?id=<?php echo $book['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('确定要删除这本书吗？');">
                                                <i class="fas fa-trash"></i> 删除
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="9" class="text-center">没有找到匹配的图书</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </form>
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
            <div class="pagination-info">
                共 <?php echo $pagination['totalItems']; ?> 条记录，第 <?php echo $pagination['currentPage']; ?> / <?php echo $pagination['totalPages']; ?> 页
            </div>
        <?php endif; ?>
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