<?php
// 包含公共函数文件
require_once '../includes/functions.php';

// 检查是否为POST请求
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die(json_encode(['success' => false, 'message' => '非法请求']));
}

// 检查用户是否登录
if (!isLoggedIn()) {
    die(json_encode(['success' => false, 'message' => '请先登录']));
}

// 获取请求参数
$bookId = isset($_POST['book_id']) ? (int)$_POST['book_id'] : 0;
$action = isset($_POST['action']) ? $_POST['action'] : '';

// 验证参数
if (!$bookId || !in_array($action, ['add', 'remove'])) {
    die(json_encode(['success' => false, 'message' => '参数错误']));
}

$userId = $_SESSION['user_id'];

if ($action === 'add') {
    // 添加收藏
    $sql = "INSERT IGNORE INTO collections (user_id, book_id) VALUES (?, ?)";
    $result = insert($sql, [$userId, $bookId]);
    
    if ($result) {
        die(json_encode(['success' => true, 'message' => '收藏成功']));
    } else {
        die(json_encode(['success' => false, 'message' => '收藏失败，可能已收藏']));
    }
} else {
    // 取消收藏
    $sql = "DELETE FROM collections WHERE user_id = ? AND book_id = ?";
    $result = delete($sql, [$userId, $bookId]);
    
    if ($result > 0) {
        die(json_encode(['success' => true, 'message' => '取消收藏成功']));
    } else {
        die(json_encode(['success' => false, 'message' => '取消收藏失败']));
    }
}