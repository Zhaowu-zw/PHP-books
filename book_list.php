<?php
// 包含公共函数文件
require_once 'includes/functions.php';

// 获取分类列表
$categories = getCategories();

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
$booksSql = "SELECT b.*, c.name as category_name, 
                   COUNT(col.id) as collect_count 
            FROM books b 
            LEFT JOIN categories c ON b.category_id = c.id 
            LEFT JOIN collections col ON b.id = col.book_id 
            {$where} 
            GROUP BY b.id 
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
    <title>图书列表 - 图书网</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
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
                    <li><a href="book_list.php" class="active">图书列表</a></li>
                    <li><a href="about.php">关于我们</a></li>
                    <li><a href="contact.php">留言板</a></li>
                    <?php if (isLoggedIn()) : ?>
                        <li><a href="user/profile.php">个人中心</a></li>
                        <li><a href="user/logout.php">退出登录</a></li>
                    <?php else : ?>
                        <li><a href="login.php" class="nav-link">登录</a></li>
                        <li><a href="register.php" class="nav-link nav-btn">注册</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </header>

    <!-- 主内容区域 -->
    <main class="container main-content">
        <h1>图书列表</h1>
        
        <!-- 搜索和筛选功能 -->
        <section class="card">
            <div class="search-box">
                <input type="text" id="search-input" placeholder="搜索图书标题、作者或内容..." value="<?php echo htmlspecialchars($search); ?>">
                <button id="search-btn"><i class="fas fa-search"></i> 搜索</button>
            </div>
            
            <div class="filters">
                <div class="filter-item">
                    <label for="category-filter">分类筛选：</label>
                    <select id="category-filter" onchange="filterByCategory(this.value)">
                        <option value="">全部分类</option>
                        <?php foreach ($categories as $category) : ?>
                            <option value="<?php echo $category['id']; ?>" <?php echo $categoryId == $category['id'] ? 'selected' : ''; ?>>
                                <?php echo $category['name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <?php if ($search || $categoryId) : ?>
                    <a href="book_list.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> 清除筛选
                    </a>
                <?php endif; ?>
            </div>
        </section>
        
        <!-- 图书列表 -->
        <section class="books-section">
            <div class="books-grid">
                <?php if (count($books) > 0) : ?>
                    <?php foreach ($books as $book) : ?>
                        <div class="book-item">
                            <img src="<?php echo $book['cover']; ?>" alt="<?php echo $book['title']; ?>" class="book-cover">
                            <div class="book-info">
                                <a href="book_detail.php?id=<?php echo $book['id']; ?>" class="book-title"><?php echo $book['title']; ?></a>
                                <p class="book-author">作者：<?php echo $book['author']; ?></p>
                                <p class="book-date">出版日期：<?php echo formatDate($book['publish_date']); ?></p>
                                <p class="book-date" style="font-size: 0.8rem; color: #3498db; margin-bottom: 0.5rem;">
                                    分类：<?php echo $book['category_name']; ?>
                                </p>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.5rem;">
                                    <span style="font-size: 0.8rem; color: #e74c3c;">
                                        <i class="fas fa-heart"></i> <?php echo $book['collect_count']; ?> 人收藏
                                    </span>
                                    <button class="favorite-btn <?php echo isLoggedIn() && isBookCollected($book['id'], $_SESSION['user_id']) ? 'active' : ''; ?>" 
                                            id="collect-btn-<?php echo $book['id']; ?>"
                                            data-book-id="<?php echo $book['id']; ?>" 
                                            data-user-id="<?php echo isLoggedIn() ? $_SESSION['user_id'] : ''; ?>">
                                        <i class="fas fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else : ?>
                    <div style="grid-column: 1 / -1; text-align: center; padding: 3rem;">
                        <i class="fas fa-book-open" style="font-size: 4rem; color: #ddd; margin-bottom: 1rem;"></i>
                        <p style="font-size: 1.2rem; color: #666;">没有找到匹配的图书</p>
                    </div>
                <?php endif; ?>
            </div>
        </section>
        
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
    </main>

    <!-- 页脚 -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>关于我们</h3>
                    <p>我们致力于提供优质的图书资源，让阅读成为一种生活方式。</p>
                </div>
                <div class="footer-section">
                    <h3>快速链接</h3>
                    <ul>
                        <li><a href="index.php">首页</a></li>
                        <li><a href="book_list.php">图书列表</a></li>
                        <li><a href="about.php">关于我们</a></li>
                        <li><a href="contact.php">留言板</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>联系方式</h3>
                    <ul>
                        <li><i class="fas fa-envelope"></i> info@booksite.com</li>
                        <li><i class="fas fa-phone"></i> 123-456-7890</li>
                        <li><i class="fas fa-map-marker-alt"></i> 北京市朝阳区图书大厦</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 图书网. 保留所有权利.</p>
            </div>
        </div>
    </footer>
</body>
</html>