<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// 获取查询参数
$productId = $_GET['id'] ?? null;
$featuredOnly = isset($_GET['featured']) && $_GET['featured'] === 'true';

// 产品数据文件路径
$productsFile = 'products.json';

// 检查文件是否存在
if (!file_exists($productsFile)) {
    http_response_code(404);
    echo json_encode(['error' => '产品数据文件不存在']);
    exit;
}

// 读取产品数据
$products = json_decode(file_get_contents($productsFile), true);
if ($products === null) {
    http_response_code(500);
    echo json_encode(['error' => '无法解析产品数据']);
    exit;
}

// 如果指定了ID，返回单个产品
if ($productId !== null) {
    $foundProduct = null;
    foreach ($products as $product) {
        if ($product['id'] === $productId) {
            $foundProduct = $product;
            break;
        }
    }

    if ($foundProduct) {
        echo json_encode($foundProduct);
    } else {
        http_response_code(404);
        echo json_encode(['error' => '产品未找到']);
    }
} else {
    // 如果请求精选产品，则过滤
    if ($featuredOnly) {
        $filteredProducts = array_filter($products, function($product) {
            return isset($product['featured']) && $product['featured'] === true;
        });
        echo json_encode(array_values($filteredProducts));
    } else {
        // 返回所有产品
        echo json_encode($products);
    }
}
?>