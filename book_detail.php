<?php
// 包含公共函数文件
require_once 'includes/functions.php';

// 获取图书ID
$bookId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$bookId) {
    die("无效的图书ID");
}

// 查询图书详情
$bookSql = "SELECT b.*, c.name as category_name, 
                   COUNT(col.id) as collect_count 
            FROM books b 
            LEFT JOIN categories c ON b.category_id = c.id 
            LEFT JOIN collections col ON b.id = col.book_id 
            WHERE b.id = ? 
            GROUP BY b.id";
$book = fetchOne($bookSql, [$bookId]);

if (!$book) {
    die("图书不存在");
}

// 查询相关图书
$relatedBooks = getRelatedBooks($book['category_id'], $book['id'], 5);

// 检查是否已收藏
$isCollected = isLoggedIn() ? isBookCollected($bookId, $_SESSION['user_id']) : false;
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $book['title']; ?> - 图书网</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* 图书内容样式 */
        .book-content {
            line-height: 1.8;
            margin-top: 2rem;
        }
        
        .book-content p {
            margin-bottom: 1rem;
            text-align: justify;
        }
        
        .book-content h2 {
            color: #2c3e50;
            margin-top: 2rem;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }
        
        .book-content h3 {
            color: #34495e;
            margin-top: 1.5rem;
            margin-bottom: 0.8rem;
            font-size: 1.1rem;
        }
        
        .book-content ul,
        .book-content ol {
            margin-left: 2rem;
            margin-bottom: 1rem;
        }
        
        .book-content li {
            margin-bottom: 0.5rem;
        }
        
        .book-content blockquote {
            border-left: 4px solid #3498db;
            padding-left: 1rem;
            margin: 1rem 0;
            color: #666;
            font-style: italic;
        }
        
        /* 图书信息样式 */
        .book-meta {
            background-color: #f8f9fa;
            padding: 1rem;
            border-radius: 4px;
            margin-bottom: 1.5rem;
        }
        
        .book-meta-item {
            margin-bottom: 0.5rem;
        }
        
        .book-meta-label {
            font-weight: bold;
            color: #2c3e50;
            margin-right: 0.5rem;
        }
        
        /* 收藏按钮样式 */
        .collect-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
        }
        
        .collect-btn.active {
            background-color: #e74c3c;
        }
        
        .collect-btn.active:hover {
            background-color: #c0392b;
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
        <!-- 图书详情 -->
        <section class="card">
            <div class="book-detail">
                <!-- 图书封面 -->
                <div>
                    <img src="<?php echo $book['cover']; ?>" alt="<?php echo $book['title']; ?>" class="book-detail-cover">
                    <div style="margin-top: 1.5rem; text-align: center;">
                        <button class="btn collect-btn <?php echo $isCollected ? 'active' : ''; ?>" 
                                id="collect-btn-<?php echo $book['id']; ?>"
                                data-book-id="<?php echo $book['id']; ?>" 
                                data-user-id="<?php echo isLoggedIn() ? $_SESSION['user_id'] : ''; ?>">
                            <i class="fas fa-heart"></i>
                            <?php echo $isCollected ? '已收藏' : '收藏图书'; ?>
                        </button>
                    </div>
                </div>
                
                <!-- 图书信息 -->
                <div>
                    <h1><?php echo $book['title']; ?></h1>
                    
                    <div class="book-meta">
                        <div class="book-meta-item">
                            <span class="book-meta-label">作者：</span>
                            <span><?php echo $book['author']; ?></span>
                        </div>
                        <div class="book-meta-item">
                            <span class="book-meta-label">分类：</span>
                            <span><a href="book_list.php?category=<?php echo $book['category_id']; ?>" style="color: #3498db; text-decoration: none;"><?php echo $book['category_name']; ?></a></span>
                        </div>
                        <div class="book-meta-item">
                            <span class="book-meta-label">出版日期：</span>
                            <span><?php echo formatDate($book['publish_date']); ?></span>
                        </div>
                        <div class="book-meta-item">
                            <span class="book-meta-label">添加日期：</span>
                            <span><?php echo formatDate($book['created_at']); ?></span>
                        </div>
                        <div class="book-meta-item">
                            <span class="book-meta-label">图书编号：</span>
                            <span><?php echo $book['id']; ?></span>
                        </div>
                        <div class="book-meta-item">
                            <span class="book-meta-label">收藏人数：</span>
                            <span style="color: #e74c3c; font-weight: bold;">
                                <i class="fas fa-heart"></i> <?php echo $book['collect_count']; ?> 人收藏
                            </span>
                        </div>
                    </div>
                    
                    <!-- 图书内容 -->
                    <div class="book-content">
                        <?php echo nl2br(htmlspecialchars($book['content'])); ?>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- 相关图书推荐 -->
        <?php if (count($relatedBooks) > 0) : ?>
            <section class="card related-books">
                <h2 class="section-title">相关图书推荐</h2>
                <div class="books-grid">
                    <?php foreach ($relatedBooks as $relatedBook) : ?>
                        <div class="book-item">
                            <img src="<?php echo $relatedBook['cover']; ?>" alt="<?php echo $relatedBook['title']; ?>" class="book-cover">
                            <div class="book-info">
                                <a href="book_detail.php?id=<?php echo $relatedBook['id']; ?>" class="book-title"><?php echo $relatedBook['title']; ?></a>
                                <p class="book-author">作者：<?php echo $relatedBook['author']; ?></p>
                                <p class="book-date">出版日期：<?php echo formatDate($relatedBook['publish_date']); ?></p>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.5rem;">
                                    <span style="font-size: 0.8rem; color: #e74c3c;">
                                        <i class="fas fa-heart"></i> <?php echo $relatedBook['collect_count']; ?> 人收藏
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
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