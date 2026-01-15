<?php
// 包含公共函数文件
require_once '../includes/functions.php';

// 检查用户是否已登录，未登录则跳转到登录页
checkLogin();

// 获取当前用户信息
$user = getCurrentUser();

// 获取当前用户的收藏图书
$collectionsSql = "SELECT b.*, c.name as category_name, col.created_at as collect_time 
                  FROM collections col 
                  LEFT JOIN books b ON col.book_id = b.id 
                  LEFT JOIN categories c ON b.category_id = c.id 
                  WHERE col.user_id = ? 
                  ORDER BY col.created_at DESC";
$collections = fetchAll($collectionsSql, [$user['id']]);

// 获取当前用户的借阅记录
$borrowRecordsSql = "SELECT br.*, b.title, b.author 
                    FROM borrow_records br 
                    LEFT JOIN books b ON br.book_id = b.id 
                    WHERE br.user_id = ? 
                    ORDER BY br.borrow_date DESC";
$borrowRecords = fetchAll($borrowRecordsSql, [$user['id']]);

$success = '';

// 处理用户信息更新
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $realName = $_POST['real_name'];
    $phone = $_POST['phone'];
    $avatar = $_POST['avatar'];
    
    // 更新用户信息
    $sql = "UPDATE users SET real_name = ?, phone = ?, avatar = ? WHERE id = ?";
    $result = update($sql, [$realName, $phone, $avatar, $user['id']]);
    
    if ($result > 0) {
        $success = '用户信息更新成功';
        // 重新获取用户信息
        $user = getCurrentUser();
    } else {
        $error = '用户信息更新失败';
    }
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>个人中心 - 图书网</title>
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
                    <li><a href="profile.php" class="active">个人中心</a></li>
                    <li><a href="logout.php">退出登录</a></li>
                </ul>
            </div>
        </div>
    </header>

    <!-- 主内容区域 -->
    <main class="container main-content">
        <h1>个人中心</h1>
        
        <!-- 成功提示 -->
        <?php if ($success) : ?>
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
                        <li><a href="profile.php" class="active"><i class="fas fa-user"></i> 个人信息</a></li>
                        <li><a href="collections.php"><i class="fas fa-heart"></i> 我的收藏</a></li>
                        <li><a href="borrow_history.php"><i class="fas fa-history"></i> 借阅记录</a></li>
                        <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> 退出登录</a></li>
                    </ul>
                </div>
            </aside>
            
            <!-- 右侧内容 -->
            <div>
                <!-- 个人信息编辑 -->
                <section class="card">
                    <h2 class="section-title"><i class="fas fa-user-edit"></i> 个人信息</h2>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="username">用户名</label>
                            <input type="text" id="username" name="username" class="form-control" value="<?php echo $user['username']; ?>" disabled>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">邮箱</label>
                            <input type="email" id="email" name="email" class="form-control" value="<?php echo $user['email']; ?>" disabled>
                        </div>
                        
                        <div class="form-group">
                            <label for="real_name">真实姓名</label>
                            <input type="text" id="real_name" name="real_name" class="form-control" value="<?php echo $user['real_name']; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">联系电话</label>
                            <input type="tel" id="phone" name="phone" class="form-control" value="<?php echo $user['phone']; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="avatar">头像URL</label>
                            <input type="text" id="avatar" name="avatar" class="form-control" value="<?php echo $user['avatar']; ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="created_at">注册时间</label>
                            <input type="text" id="created_at" name="created_at" class="form-control" value="<?php echo formatDate($user['register_time'], 'Y-m-d H:i:s'); ?>" disabled>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> 保存修改
                        </button>
                    </form>
                </section>
                
                <!-- 我的收藏 -->
                <section class="card" style="margin-top: 2rem;">
                    <h2 class="section-title"><i class="fas fa-heart"></i> 我的收藏</h2>
                    <?php if (count($collections) > 0) : ?>
                        <div class="books-grid">
                            <?php foreach ($collections as $book) : ?>
                                <div class="book-item">
                                    <img src="<?php echo $book['cover']; ?>" alt="<?php echo $book['title']; ?>" class="book-cover">
                                    <div class="book-info">
                                        <a href="../book_detail.php?id=<?php echo $book['id']; ?>" class="book-title"><?php echo $book['title']; ?></a>
                                        <p class="book-author">作者：<?php echo $book['author']; ?></p>
                                        <p class="book-date">收藏日期：<?php echo formatDate($book['collect_time']); ?></p>
                                        <button class="favorite-btn active" 
                                                id="collect-btn-<?php echo $book['id']; ?>"
                                                data-book-id="<?php echo $book['id']; ?>" 
                                                data-user-id="<?php echo $user['id']; ?>">
                                            <i class="fas fa-heart"></i>
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div style="text-align: center; margin-top: 1.5rem;">
                            <a href="collections.php" class="btn btn-primary">查看全部收藏</a>
                        </div>
                    <?php else : ?>
                        <div style="text-align: center; padding: 3rem;">
                            <i class="fas fa-heart-broken" style="font-size: 4rem; color: #ddd; margin-bottom: 1rem;"></i>
                            <p style="font-size: 1.2rem; color: #666;">您还没有收藏任何图书</p>
                            <a href="../book_list.php" class="btn btn-primary" style="margin-top: 1rem;">去收藏图书</a>
                        </div>
                    <?php endif; ?>
                </section>
                
                <!-- 借阅历史 -->
                <section class="card" style="margin-top: 2rem;">
                    <h2 class="section-title"><i class="fas fa-history"></i> 借阅历史</h2>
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
                        <div style="text-align: center; margin-top: 1.5rem;">
                            <a href="borrow_history.php" class="btn btn-primary">查看全部借阅记录</a>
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