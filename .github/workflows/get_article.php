<?php
header('Content-Type: application/json');

// 允许跨域请求（如果需要）
header('Access-Control-Allow-Origin: *');

// 获取文章ID
$articleId = $_GET['id'] ?? '';

if (empty($articleId)) {
    http_response_code(400);
    echo json_encode(['error' => '文章ID不能为空']);
    exit;
}

// 模拟从数据库获取文章数据
$articles = json_decode(file_get_contents('articles.json'), true) ?? [];

$foundArticle = null;
foreach ($articles as $article) {
    if ($article['id'] === $articleId) {
        $foundArticle = $article;
        break;
    }
}

if ($foundArticle) {
    echo json_encode($foundArticle);
} else {
    http_response_code(404);
    echo json_encode(['error' => '文章未找到']);
}