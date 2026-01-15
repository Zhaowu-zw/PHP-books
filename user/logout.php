<?php
// 包含公共函数文件
require_once '../includes/functions.php';

// 销毁会话
session_destroy();

// 跳转到登录页面
header('Location: ../index.php');
exit;