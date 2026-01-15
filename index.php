<?php
// 包含公共函数文件
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>图书主题网站</title>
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
                    <li><a href="index.php" class="active">首页</a></li>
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
        <!-- 轮播图 -->
        <section class="carousel">
            <div class="carousel-item active">
                <img src="https://picsum.photos/id/1068/1200/400" alt="图书推荐">
                <div class="carousel-caption">
                    <h2>欢迎来到图书网</h2>
                    <p>发现更多精彩图书，开启知识之旅</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://picsum.photos/id/1074/1200/400" alt="阅读时光">
                <div class="carousel-caption">
                    <h2>阅读时光</h2>
                    <p>在阅读中寻找灵感，在知识中成长</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://picsum.photos/id/1059/1200/400" alt="新书推荐">
                <div class="carousel-caption">
                    <h2>新书推荐</h2>
                    <p>最新上架图书，抢先阅读</p>
                </div>
            </div>
        </section>

        <!-- 内容网格 -->
        <div class="content-grid">
            <!-- 热门图书 -->
            <section class="books-section">
                <h2 class="section-title">热门图书</h2>
                <div class="books-grid">
                    <?php
                    // 获取热门图书
                    $hotBooks = getHotBooks(8);
                    foreach ($hotBooks as $book) :
                    ?>
                        <div class="book-item">
                            <img src="<?php echo $book['cover']; ?>" alt="<?php echo $book['title']; ?>" class="book-cover">
                            <div class="book-info">
                                <a href="book_detail.php?id=<?php echo $book['id']; ?>" class="book-title"><?php echo $book['title']; ?></a>
                                <p class="book-author">作者：<?php echo $book['author']; ?></p>
                                <p class="book-date">出版日期：<?php echo formatDate($book['publish_date']); ?></p>
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.5rem;">
                                    <span style="font-size: 0.8rem; color: #e74c3c;">
                                        <i class="fas fa-heart"></i> <?php echo $book['collect_count']; ?> 人收藏
                                    </span>
                                    <button class="favorite-btn" 
                                            data-book-id="<?php echo $book['id']; ?>" 
                                            data-user-id="<?php echo isLoggedIn() ? $_SESSION['user_id'] : ''; ?>">
                                        <i class="fas fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div style="text-align: center; margin-top: 1.5rem;">
                    <a href="book_list.php" class="btn btn-primary">查看更多图书</a>
                </div>
            </section>

            <!-- 公告模块 -->
            <aside>
                <section class="announcements">
                    <h2 class="section-title">网站公告</h2>
                    <div class="announcement-item">
                        <a href="#" class="announcement-title">网站全新上线</a>
                        <p class="announcement-date">2026-01-15</p>
                    </div>
                    <div class="announcement-item">
                        <a href="#" class="announcement-title">春节阅读活动</a>
                        <p class="announcement-date">2026-01-10</p>
                    </div>
                    <div class="announcement-item">
                        <a href="#" class="announcement-title">新增图书分类</a>
                        <p class="announcement-date">2026-01-05</p>
                    </div>
                    <div class="announcement-item">
                        <a href="#" class="announcement-title">用户系统升级</a>
                        <p class="announcement-date">2026-01-01</p>
                    </div>
                </section>

                <!-- 分类导航 -->
                <section class="announcements" style="margin-top: 2rem;">
                    <h2 class="section-title">图书分类</h2>
                    <ul style="list-style: none;">
                        <?php
                        $categories = getCategories();
                        foreach ($categories as $category) :
                        ?>
                            <li style="margin-bottom: 0.8rem;">
                                <a href="book_list.php?category=<?php echo $category['id']; ?>">
                                    <i class="fas fa-book"></i> <?php echo $category['name']; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            </aside>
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