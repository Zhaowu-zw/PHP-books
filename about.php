<?php
// 包含公共函数文件
require_once 'includes/functions.php';
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>关于我们 - 图书网</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .about-section {
            background-color: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        
        .about-section h2 {
            color: #2c3e50;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
            border-bottom: 2px solid #3498db;
            padding-bottom: 0.5rem;
        }
        
        .about-section p {
            margin-bottom: 1rem;
            line-height: 1.8;
            text-align: justify;
        }
        
        .about-section ul {
            margin-left: 2rem;
            margin-bottom: 1rem;
        }
        
        .about-section li {
            margin-bottom: 0.5rem;
        }
        
        .team-section {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .team-member {
            text-align: center;
            padding: 1.5rem;
            background-color: #f8f9fa;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .team-member:hover {
            transform: translateY(-5px);
        }
        
        .team-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 1rem;
        }
        
        .team-name {
            font-size: 1.2rem;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 0.5rem;
        }
        
        .team-role {
            color: #666;
            margin-bottom: 1rem;
        }
        
        .team-description {
            font-size: 0.9rem;
            line-height: 1.6;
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
                    <li><a href="about.php" class="active">关于我们</a></li>
                    <li><a href="contact.php">留言板</a></li>
                    <?php if (isLoggedIn()) : ?>
                        <li><a href="user/profile.php">个人中心</a></li>
                        <li><a href="user/logout.php">退出登录</a></li>
                    <?php else : ?>
                        <li><a href="login.php" class="nav-btn">登录</a></li>
                        <li><a href="register.php" class="nav-btn">注册</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </header>

    <!-- 主内容区域 -->
    <main class="container main-content">
        <h1>关于我们</h1>
        
        <!-- 网站宗旨 -->
        <section class="about-section">
            <h2><i class="fas fa-lightbulb"></i> 网站宗旨</h2>
            <p>图书网是一个致力于推广阅读文化、提供优质图书资源的在线平台。我们的使命是让每一个人都能轻松获取到自己喜爱的图书，享受阅读带来的乐趣和知识。</p>
            <p>我们相信，阅读是获取知识、拓宽视野、提升自我的重要途径。通过图书网，我们希望能够连接读者与图书，创造一个便捷、高效、愉悦的阅读体验。</p>
        </section>
        
        <!-- 网站特色 -->
        <section class="about-section">
            <h2><i class="fas fa-star"></i> 网站特色</h2>
            <ul>
                <li><strong>丰富的图书资源</strong>：我们拥有海量的图书资源，涵盖文学、历史、哲学、科学、技术等多个领域，满足不同读者的需求。</li>
                <li><strong>便捷的搜索功能</strong>：提供强大的搜索和筛选功能，帮助读者快速找到自己想要的图书。</li>
                <li><strong>个性化推荐</strong>：根据读者的阅读偏好和历史记录，推荐相关图书，让读者发现更多感兴趣的内容。</li>
                <li><strong>用户友好的界面</strong>：采用响应式设计，确保在不同设备上都能提供良好的浏览体验。</li>
                <li><strong>完善的社区功能</strong>：支持用户评论、收藏、借阅等功能，构建活跃的阅读社区。</li>
            </ul>
        </section>
        
        <!-- 团队介绍 -->
        <section class="about-section">
            <h2><i class="fas fa-users"></i> 团队介绍</h2>
            <div class="team-section">
                <div class="team-member">
                    <img src="https://picsum.photos/id/1005/120/120" alt="团队成员" class="team-avatar">
                    <h3 class="team-name">张三</h3>
                    <p class="team-role">创始人 & CEO</p>
                    <p class="team-description">拥有多年互联网行业经验，热爱阅读，致力于推动数字阅读的发展。</p>
                </div>
                <div class="team-member">
                    <img src="https://picsum.photos/id/1006/120/120" alt="团队成员" class="team-avatar">
                    <h3 class="team-name">李四</h3>
                    <p class="team-role">技术总监</p>
                    <p class="team-description">资深全栈开发工程师，负责网站的技术架构和开发工作。</p>
                </div>
                <div class="team-member">
                    <img src="https://picsum.photos/id/1009/120/120" alt="团队成员" class="team-avatar">
                    <h3 class="team-name">王五</h3>
                    <p class="team-role">内容总监</p>
                    <p class="team-description">资深编辑，负责图书内容的审核和管理工作。</p>
                </div>
                <div class="team-member">
                    <img src="https://picsum.photos/id/1008/120/120" alt="团队成员" class="team-avatar">
                    <h3 class="team-name">赵六</h3>
                    <p class="team-role">运营总监</p>
                    <p class="team-description">负责网站的运营和推广工作，致力于提升用户体验和网站影响力。</p>
                </div>
            </div>
        </section>
        
        <!-- 联系我们 -->
        <section class="about-section">
            <h2><i class="fas fa-envelope"></i> 联系我们</h2>
            <p>如果您对我们的网站有任何建议或意见，欢迎随时联系我们。</p>
            <ul>
                <li><strong>邮箱</strong>：info@booksite.com</li>
                <li><strong>电话</strong>：123-456-7890</li>
                <li><strong>地址</strong>：北京市朝阳区图书大厦</li>
                <li><strong>微信公众号</strong>：图书网</li>
                <li><strong>微博</strong>：@图书网</li>
            </ul>
        </section>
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