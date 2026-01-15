<?php
// 包含公共函数文件
require_once 'includes/functions.php';

// 获取热门图书
$hotBooks = getHotBooks(8);

// 获取图书分类
$categories = getCategories();

// 引入HTML模板
include 'index.html';
?>