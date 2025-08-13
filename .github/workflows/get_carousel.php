<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$carouselFile = 'carousel.json';

// 如果文件不存在，创建一个空数组
if (!file_exists($carouselFile)) {
    file_put_contents($carouselFile, '[]');
}

// 读取并返回轮播图数据
$carouselData = json_decode(file_get_contents($carouselFile), true);

// 确保返回的是数组
if (!is_array($carouselData)) {
    $carouselData = [];
}

echo json_encode($carouselData);
?>