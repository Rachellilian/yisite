<?php
// 开启会话并设置响应头
session_start();
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// 检查管理员是否登录
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => '无访问权限，请先登录']);
    exit;
}

// 只允许POST请求
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => '仅支持POST请求']);
    exit;
}

// 获取POST原始数据
$jsonData = file_get_contents('php://input');
$productData = json_decode($jsonData, true);

// 检查JSON是否解析成功
if ($productData === null) {
    http_response_code(400);
    echo json_encode([
        'success' => false, 
        'message' => '无效的JSON数据: '.json_last_error_msg()
    ]);
    exit;
}

// 产品数据文件路径
$filePath = __DIR__ . '/products.json';

try {
    // 检查文件是否可写
    if (file_exists($filePath)) {
        if (!is_writable($filePath)) {
            throw new Exception('文件不可写，请检查权限');
        }
    } else {
        // 如果文件不存在，尝试创建
        if (!file_put_contents($filePath, '[]')) {
            throw new Exception('无法创建产品数据文件');
        }
    }

    // 读取现有产品或初始化空数组
    $existingProducts = file_exists($filePath) ? json_decode(file_get_contents($filePath), true) : [];
    if ($existingProducts === null) {
        $existingProducts = [];
    }

    // 确保产品数据是数组
    if (!isset($productData['id'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => '产品数据格式不正确']);
        exit;
    }

    // 查找产品是否存在
    $found = false;
    foreach ($existingProducts as &$existingProduct) {
        if ($existingProduct['id'] === $productData['id']) {
            // 更新现有产品
            $existingProduct = array_merge($existingProduct, $productData);
            $found = true;
            break;
        }
    }

    // 如果没找到，添加新产品
    if (!$found) {
        // 确保新产品有所有必要字段
        $newProduct = [
            'id' => $productData['id'],
            'title' => $productData['title'] ?? '',
            'description' => $productData['description'] ?? '',
            'specs' => $productData['specs'] ?? [],
            'features' => $productData['features'] ?? [],
            'mainMedia' => $productData['mainMedia'] ?? '',
            'additionalMedia' => $productData['additionalMedia'] ?? [],
            'date' => $productData['date'] ?? date('Y-m-d'),
            'featured' => $productData['featured'] ?? false
        ];
        $existingProducts[] = $newProduct;
    }

    // 保存到JSON文件
    $jsonContent = json_encode($existingProducts, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    $result = file_put_contents($filePath, $jsonContent);
    
    if ($result === false) {
        throw new Exception('文件写入失败');
    }
    
    // 记录操作日志
    $action = $found ? '更新' : '添加';
    $logMessage = sprintf(
        "[%s] 管理员 %s %s 了产品: %s",
        date('Y-m-d H:i:s'),
        $_SESSION['admin_email'],
        $action,
        $productData['title']
    );
    file_put_contents('admin_log.txt', $logMessage.PHP_EOL, FILE_APPEND);
    
    // 返回成功响应
    echo json_encode([
        'success' => true,
        'message' => '产品保存成功',
        'data' => $productData
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => '保存失败: ' . $e->getMessage()
    ]);
}
?>