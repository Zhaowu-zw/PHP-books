<?php
// 包含公共函数文件
require_once '../includes/functions.php';

// 记录退出日志
if (isAdmin()) {
    logAdminAction($_SESSION['admin_id'], 'logout', '管理员退出登录');
}

// 销毁会话
session_destroy();

// 跳转到前台首页
header('Location: ../index.php');
exit;