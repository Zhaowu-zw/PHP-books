<?php
// 包含公共函数文件
require_once '../includes/functions.php';

// 检查管理员是否已登录
checkAdminLogin();

// 获取图书ID
$bookId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$bookId) {
    die("无效的图书ID");
}

// 查询图书信息
$bookSql = "SELECT title FROM books WHERE id = ?";
$book = fetchOne($bookSql, [$bookId]);

if (!$book) {
    die("图书不存在");
}

// 执行删除操作
$sql = "DELETE FROM books WHERE id = ?";
$result = delete($sql, [$bookId]);

if ($result > 0) {
    // 删除成功，记录日志
    logAdminAction($_SESSION['admin_id'], 'delete_book', "删除了图书：{$book['title']}");
    
    // 跳转到图书列表页
    header('Location: books.php?success=删除图书成功');
    exit;
} else {
    // 删除失败
    header('Location: books.php?error=删除图书失败');
    exit;
}