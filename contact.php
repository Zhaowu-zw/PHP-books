<?php
// 包含公共函数文件
require_once 'includes/functions.php';

$success = '';
$error = '';

// 处理留言提交
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['content'])) {
    // 检查用户是否登录
    if (!isLoggedIn()) {
        $error = '请先登录后再留言';
    } else {
        $content = $_POST['content'];
        $userId = $_SESSION['user_id'];
        
        // 插入留言
        $sql = "INSERT INTO messages (user_id, content) VALUES (?, ?)";
        $result = insert($sql, [$userId, $content]);
        
        if ($result) {
            $success = '留言成功';
        } else {
            $error = '留言失败，请重试';
        }
    }
}

// 处理管理员回复
if (isAdmin() && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reply_content']) && isset($_POST['message_id'])) {
    $replyContent = $_POST['reply_content'];
    $messageId = (int)$_POST['message_id'];
    $adminId = $_SESSION['admin_id'];
    
    // 插入留言回复
    $sql = "INSERT INTO message_replies (message_id, user_id, content) VALUES (?, ?, ?)";
    $result = insert($sql, [$messageId, $adminId, $replyContent]);
    
    if ($result) {
        $success = '回复成功';
        // 记录日志
        logAdminAction($adminId, 'reply_message', "回复了ID为 {$messageId} 的留言");
    } else {
        $error = '回复失败，请重试';
    }
}

// 获取留言列表，包含回复数量
$messagesSql = "SELECT m.*, u.username, u.real_name, 
                (SELECT COUNT(*) FROM message_replies WHERE message_id = m.id AND status = 'active') as reply_count 
                FROM messages m 
                LEFT JOIN users u ON m.user_id = u.id 
                WHERE m.status = 'active'
                ORDER BY m.created_at DESC";
$messages = fetchAll($messagesSql);

// 获取所有留言的回复
$messageIds = array_column($messages, 'id');
$replies = [];
if (!empty($messageIds)) {
    $placeholders = implode(',', array_fill(0, count($messageIds), '?'));
    $repliesSql = "SELECT mr.*, u.username, u.real_name 
                   FROM message_replies mr 
                   LEFT JOIN users u ON mr.user_id = u.id 
                   WHERE mr.message_id IN ({$placeholders}) AND mr.status = 'active'
                   ORDER BY mr.created_at ASC";
    $replies = fetchAll($repliesSql, $messageIds);
    
    // 将回复按留言ID分组
    $repliesByMessageId = [];
    foreach ($replies as $reply) {
        $repliesByMessageId[$reply['message_id']][] = $reply;
    }
    $replies = $repliesByMessageId;
}
?>
<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>留言板 - 图书网</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/script.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .message-form {
            background-color: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
        }
        
        .message-list {
            background-color: #fff;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        
        .message-item {
            background-color: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            border-left: 4px solid #3498db;
        }
        
        .message-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .message-author {
            font-weight: bold;
            color: #2c3e50;
            font-size: 1.1rem;
        }
        
        .message-time {
            font-size: 0.8rem;
            color: #999;
        }
        
        .message-content {
            margin-bottom: 1rem;
            line-height: 1.6;
        }
        
        .message-reply {
            margin-top: 1rem;
            padding: 1rem;
            background-color: #fff;
            border-radius: 4px;
            border-left: 4px solid #2ecc71;
        }
        
        .reply-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .reply-author {
            font-weight: bold;
            color: #27ae60;
        }
        
        .reply-form {
            margin-top: 1rem;
            padding: 1rem;
            background-color: #fff;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        
        .reply-form textarea {
            width: 100%;
            min-height: 100px;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            resize: vertical;
            margin-bottom: 1rem;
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
                    <li><a href="contact.php" class="active">留言板</a></li>
                    <?php if (isLoggedIn()) : ?>
                        <li><a href="user/profile.php">个人中心</a></li>
                        <li><a href="user/logout.php">退出登录</a></li>
                    <?php else : ?>
                        <li><a href="login.php" class="nav-link">登录</a></li>
                        <li><a href="register.php" class="nav-link nav-btn">注册</a></li>
                    <?php endif; ?>
                    <?php if (isAdmin()) : ?>
                        <li><a href="admin/index.php">后台管理</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </header>

    <!-- 主内容区域 -->
    <main class="container main-content">
        <h1>留言板</h1>
        
        <!-- 成功提示 -->
        <?php if ($success) : ?>
            <div class="alert alert-success">
                <?php echo $success; ?>
            </div>
        <?php endif; ?>
        
        <!-- 错误提示 -->
        <?php if ($error) : ?>
            <div class="alert alert-danger">
                <?php echo $error; ?>
            </div>
        <?php endif; ?>
        
        <!-- 留言表单 -->
        <section class="message-form">
            <h2 class="section-title"><i class="fas fa-comment"></i> 发表留言</h2>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="content">留言内容</label>
                    <textarea id="content" name="content" class="form-control" placeholder="请输入留言内容" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> 提交留言
                </button>
            </form>
        </section>
        
        <!-- 留言列表 -->
        <section class="message-list">
            <h2 class="section-title"><i class="fas fa-comments"></i> 留言列表</h2>
            
            <?php if (count($messages) > 0) : ?>
                <?php foreach ($messages as $message) : ?>
                    <div class="message-item">
                        <div class="message-header">
                            <div class="message-author"><?php echo getUserDisplayName($message); ?></div>
                            <div class="message-time"><?php echo formatDate($message['created_at'], 'Y-m-d H:i:s'); ?></div>
                        </div>
                        <div class="message-content"><?php echo nl2br(htmlspecialchars($message['content'])); ?></div>
                        
                        <!-- 留言回复列表 -->
                        <?php if (isset($replies[$message['id']]) && count($replies[$message['id']]) > 0) : ?>
                            <div class="message-replies">
                                <?php foreach ($replies[$message['id']] as $reply) : ?>
                                    <div class="message-reply">
                                        <div class="reply-header">
                                            <div class="reply-author">
                                                <?php if ($reply['user_id'] == $message['user_id']) : ?>
                                                    <?php echo getUserDisplayName($reply); ?>
                                                <?php else : ?>
                                                    <span style="color: #27ae60; font-weight: bold;">管理员</span>
                                                <?php endif; ?>
                                            </div>
                                            <div class="message-time"><?php echo formatDate($reply['created_at'], 'Y-m-d H:i:s'); ?></div>
                                        </div>
                                        <div class="message-content"><?php echo nl2br(htmlspecialchars($reply['content'])); ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- 回复表单 -->
                        <?php if (isLoggedIn()) : ?>
                            <div class="reply-form">
                                <form method="POST" action="">
                                    <input type="hidden" name="message_id" value="<?php echo $message['id']; ?>">
                                    <div class="form-group">
                                        <label for="reply_content">回复内容</label>
                                        <textarea id="reply_content" name="reply_content" class="form-control" placeholder="请输入回复内容" required></textarea>
                                    </div>
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-reply"></i> 回复留言
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div style="text-align: center; padding: 3rem;">
                    <i class="fas fa-comment-slash" style="font-size: 4rem; color: #ddd; margin-bottom: 1rem;"></i>
                    <p style="font-size: 1.2rem; color: #666;">还没有留言，快来发表第一条留言吧！</p>
                </div>
            <?php endif; ?>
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