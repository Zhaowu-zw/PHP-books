<?php
// 包含公共函数文件
require_once '../includes/functions.php';

// 检查用户是否已登录，未登录则跳转到登录页
checkLogin();

// 获取当前用户信息
$user = getCurrentUser();

// 获取当前用户的借阅记录
$borrowRecordsSql = "SELECT br.*, b.title, b.author 
                    FROM borrow_records br 
                    LEFT JOIN books b ON br.book_id = b.id 
                    WHERE br.user_id = ? 
                    ORDER BY br.borrow_date DESC";
$borrowRecords = fetchAll($borrowRecordsSql, [$user['id']]);
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>借阅历史 - 图书网</title>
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
        <h1>借阅历史</h1>
        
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
                        <li><a href="collections.php"><i class="fas fa-heart"></i> 我的收藏</a></li>
                        <li><a href="borrow_history.php" class="active"><i class="fas fa-history"></i> 借阅记录</a></li>
                        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> 退出登录</a></li>
                    </ul>
                </div>
            </aside>
            
            <!-- 右侧内容 -->
            <div>
                <!-- 借阅历史 -->
                <section class="card">
                    <?php if (count($borrowRecords) > 0) : ?>
                        <div style="overflow-x: auto;">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>图书标题</th>
                                        <th>作者</th>
                                        <th>借阅日期</th>
                                        <th>归还日期</th>
                                        <th>状态</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($borrowRecords as $record) : ?>
                                        <tr>
                                            <td><?php echo $record['title']; ?></td>
                                            <td><?php echo $record['author']; ?></td>
                                            <td><?php echo formatDate($record['borrow_date']); ?></td>
                                            <td><?php echo $record['return_date'] ? formatDate($record['return_date']) : '未归还'; ?></td>
                                            <td>
                                                <?php if ($record['status'] == 'borrowed') : ?>
                                                    <span style="color: #3498db; font-weight: bold;">借阅中</span>
                                                <?php elseif ($record['status'] == 'returned') : ?>
                                                    <span style="color: #2ecc71; font-weight: bold;">已归还</span>
                                                <?php elseif ($record['status'] == 'overdue') : ?>
                                                    <span style="color: #e74c3c; font-weight: bold;">逾期</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else : ?>
                        <div style="text-align: center; padding: 3rem;">
                            <i class="fas fa-book-open" style="font-size: 4rem; color: #ddd; margin-bottom: 1rem;"></i>
                            <p style="font-size: 1.2rem; color: #666;">您还没有借阅记录</p>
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