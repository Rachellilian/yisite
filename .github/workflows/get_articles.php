<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$articlesFile = 'articles.json';

// 检查文件是否存在，不存在则创建并初始化示例文章
if (!file_exists($articlesFile)) {
    $initialArticles = [
        [
            'id' => '1',
            'title' => '欢迎来到我们的文章中心',
            'date' => date('Y-m-d'),
            'image' => 'images/default-news.jpg',
            'additionalImages' => [], // 添加空数组作为默认值
            'excerpt' => '这是我们的第一篇文章，欢迎阅读。',
            'content' => '这是文章的完整内容。在这里您可以详细描述您的新闻或文章内容。'
        ]
    ];
    file_put_contents($articlesFile, json_encode($initialArticles, JSON_PRETTY_PRINT));
}

// 读取并输出文章数据
$articles = file_get_contents($articlesFile);
echo $articles;
?>