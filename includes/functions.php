<?php
// 包含数据库连接文件
require_once 'db.php';

// 开启会话
session_start();

// 用户认证函数
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['admin_id']);
}

// 检查用户是否已登录，未登录则跳转到登录页
function checkLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// 检查管理员是否已登录，未登录则跳转到管理员登录页
function checkAdminLogin() {
    if (!isAdmin()) {
        header('Location: admin/login.php');
        exit;
    }
}

// 密码加密函数
function encryptPassword($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// 密码验证函数
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// 分页函数
function getPagination($totalItems, $pageSize = 10, $currentPage = 1) {
    $totalPages = ceil($totalItems / $pageSize);
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $pageSize;
    
    return [
        'totalItems' => $totalItems,
        'totalPages' => $totalPages,
        'currentPage' => $currentPage,
        'pageSize' => $pageSize,
        'offset' => $offset
    ];
}

// 时间格式化函数
function formatDate($date, $format = 'Y-m-d') {
    if ($date === null) {
        return '';
    }
    return date($format, strtotime($date));
}

// 获取当前用户信息
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    $sql = "SELECT * FROM users WHERE id = ?";
    return fetchOne($sql, [$_SESSION['user_id']]);
}

// 获取分类列表
function getCategories() {
    $sql = "SELECT * FROM categories ORDER BY id ASC";
    return fetchAll($sql);
}

// 获取热门图书
function getHotBooks($limit = 5) {
    $sql = "SELECT b.*, c.name as category_name, 
                   COUNT(col.id) as collect_count 
            FROM books b 
            LEFT JOIN categories c ON b.category_id = c.id 
            LEFT JOIN collections col ON b.id = col.book_id 
            GROUP BY b.id 
            ORDER BY b.id DESC LIMIT ?";
    return fetchAll($sql, [$limit]);
}

// 获取相关图书
function getRelatedBooks($categoryId, $currentBookId, $limit = 5) {
    $sql = "SELECT b.*, c.name as category_name, 
                   COUNT(col.id) as collect_count 
            FROM books b 
            LEFT JOIN categories c ON b.category_id = c.id 
            LEFT JOIN collections col ON b.id = col.book_id 
            WHERE b.category_id = ? AND b.id != ? 
            GROUP BY b.id 
            ORDER BY b.id DESC LIMIT ?";
    return fetchAll($sql, [$categoryId, $currentBookId, $limit]);
}

// 检查图书是否已收藏
function isBookCollected($bookId, $userId) {
    $sql = "SELECT * FROM collections WHERE user_id = ? AND book_id = ?";
    return fetchOne($sql, [$userId, $bookId]) !== false;
}

// 获取用户显示名称，优先使用real_name，其次使用username
function getUserDisplayName($user) {
    return !empty($user['real_name']) ? $user['real_name'] : $user['username'];
}

// 记录管理员操作日志
function logAdminAction($adminId, $action, $description) {
    $ipAddress = getClientIP();
    $sql = "INSERT INTO logs (admin_id, action, description, ip_address) VALUES (?, ?, ?, ?)";
    insert($sql, [$adminId, $action, $description, $ipAddress]);
}

// 获取客户端IP地址
function getClientIP() {
    if (isset($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        return $_SERVER['HTTP_X_FORWARDED_FOR'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}

// 生成随机字符串
function generateRandomString($length = 10) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $randomString = '';
    
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, strlen($characters) - 1)];
    }
    
    return $randomString;
}

// 重定向函数
function redirect($url) {
    header('Location: ' . $url);
    exit;
}

// 显示消息函数
function showMessage($message, $type = 'info') {
    $_SESSION['message'] = [$message, $type];
}

// 获取并清除消息
function getMessage() {
    if (isset($_SESSION['message'])) {
        $message = $_SESSION['message'];
        unset($_SESSION['message']);
        return $message;
    }
    return null;
}
?>