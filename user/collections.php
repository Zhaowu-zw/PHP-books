<?php
// 包含公共函数文件
require_once '../includes/functions.php';

// 检查用户是否已登录，未登录则跳转到登录页
checkLogin();

// 获取当前用户信息
$user = getCurrentUser();

// 处理取消收藏请求
if (isset($_GET['action']) && $_GET['action'] === 'uncollect' && isset($_GET['book_id'])) {
    $bookId = (int)$_GET['book_id'];
    
    $sql = "DELETE FROM collections WHERE user_id = ? AND book_id = ?";
    $result = delete($sql, [$user['id'], $bookId]);
    
    if ($result > 0) {
        $success = '取消收藏成功';
    } else {
        $error = '取消收藏失败';
    }
}

// 获取当前用户的收藏图书
$collectionsSql = "SELECT b.*, c.name as category_name, col.created_at as collect_time 
                  FROM collections col 
                  LEFT JOIN books b ON col.book_id = b.id 
                  LEFT JOIN categories c ON b.category_id = c.id 
                  WHERE col.user_id = ? 
                  ORDER BY col.created_at DESC";
$collections = fetchAll($collectionsSql, [$user['id']]);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>我的收藏 - 图书网</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/script.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- 导航栏 -->
    <header class="navbar">
        <div class="container">
            <div class="navbar-container">
                <a href="../index.php" class="logo">📚 图书网</a>
                <button class="menu-toggle" onclick="toggleMenu()">
                    <i class="fas fa-bars"></i>
                </button>
                <ul class="navbar-nav">
                    <li><a href="../index.php">首页</a></li>
                    <li><a href="../book_list.php">图书列表</a></li>
                    <li><a href="../about.php">关于我们</a></li>
                    <li><a href="../contact.php">留言板</a></li>
                    <li><a href="profile.php">个人中心</a></li>
                    <li><a href="logout.php">退出登录</a></li>
                </ul>
            </div>
        </div>
    </header>

    <!-- 主内容区域 -->
    <main class="container main-content">
        <h1>我的收藏</h1>
        
        <!-- 成功提示 -->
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
        
        <!-- 个人中心内容 -->
        <div class="user-profile">
            <!-- 左侧导航 -->
            <aside>
                <div class="card">
                    <div style="text-align: center; margin-bottom: 1.5rem;">
                        <img src="<?php echo $user['avatar'] ? $user['avatar'] : 'https://picsum.photos/id/1005/150/150'; ?>" alt="用户头像" class="user-avatar">
                        <h3 style="margin-top: 1rem;"><?php echo getUserDisplayName($user); ?></h3>
                        <p style="color: #666;"><?php echo $user['email']; ?></p>
                    </div>
                    
                    <ul class="user-nav">
                        <li><a href="profile.php"><i class="fas fa-user"></i> 个人信息</a></li>
                        <li><a href="collections.php" class="active"><i class="fas fa-heart"></i> 我的收藏</a></li>
                        <li><a href="borrow_history.php"><i class="fas fa-history"></i> 借阅记录</a></li>
                        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> 退出登录</a></li>
                    </ul>
                </div>
            </aside>
            
            <!-- 右侧内容 -->
            <div>
                <!-- 我的收藏 -->
                <section class="card">
                    <?php if (count($collections) > 0) : ?>
                        <div class="books-grid">
                            <?php foreach ($collections as $book) : ?>
                                <div class="book-item">
                                    <img src="<?php echo $book['cover']; ?>" alt="<?php echo $book['title']; ?>" class="book-cover">
                                    <div class="book-info">
                                        <a href="../book_detail.php?id=<?php echo $book['id']; ?>" class="book-title"><?php echo $book['title']; ?></a>
                                        <p class="book-author">作者：<?php echo $book['author']; ?></p>
                                        <p class="book-date">收藏日期：<?php echo formatDate($book['collect_time']); ?></p>
                                        <div style="display: flex; gap: 0.5rem; margin-top: 0.5rem;">
                                            <button class="favorite-btn active" 
                                                    id="collect-btn-<?php echo $book['id']; ?>"
                                                    data-book-id="<?php echo $book['id']; ?>" 
                                                    data-user-id="<?php echo $user['id']; ?>">
                                                <i class="fas fa-heart"></i>
                                            </button>
                                            <a href="?action=uncollect&book_id=<?php echo $book['id']; ?>" class="btn btn-danger" style="padding: 0.3rem 0.75rem; font-size: 0.8rem;">
                                                <i class="fas fa-times"></i> 取消收藏
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else : ?>
                        <div style="text-align: center; padding: 3rem;">
                            <i class="fas fa-heart-broken" style="font-size: 4rem; color: #ddd; margin-bottom: 1rem;"></i>
                            <p style="font-size: 1.2rem; color: #666;">您还没有收藏任何图书</p>
                            <a href="../book_list.php" class="btn btn-primary" style="margin-top: 1rem;">去收藏图书</a>
                        </div>
                    <?php endif; ?>
                </section>
            </div>
        </div>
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
                        <li><a href="../index.php">首页</a></li>
                        <li><a href="../book_list.php">图书列表</a></li>
                        <li><a href="../about.php">关于我们</a></li>
                        <li><a href="../contact.php">留言板</a></li>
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