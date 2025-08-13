<?php
// 开启会话并设置响应头
session_start();
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// 检查用户是否已登录
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403); // 禁止访问
    echo json_encode(['success' => false, 'message' => '无访问权限，请先登录']);
    exit;
}

// 确保请求方法是DELETE
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => '仅支持DELETE请求']);
    exit;
}

// 获取产品ID
$productId = $_GET['id'] ?? '';
if (empty($productId)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '产品ID不能为空']);
    exit;
}

// 使用绝对路径
$filePath = __DIR__ . '/products.json';

try {
    // 检查文件是否可写
    if (!file_exists($filePath) || !is_writable($filePath)) {
        throw new Exception('文件不可写，请检查权限');
    }

    // 读取现有产品
    $products = json_decode(file_get_contents($filePath), true);
    
    // 查找产品索引
    $index = array_search($productId, array_column($products, 'id'));
    
    if ($index === false) {
        throw new Exception('产品未找到');
    }
    
    // 获取产品信息用于日志
    $product = $products[$index];
    
    // 删除产品
    array_splice($products, $index, 1);
    
    // 保存到JSON文件
    $jsonContent = json_encode($products, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    $result = file_put_contents($filePath, $jsonContent);
    
    if ($result === false) {
        throw new Exception('文件写入失败');
    }
    
    // 记录操作日志
    $logMessage = sprintf(
        "[%s] 管理员 %s 删除了产品: %s",
        date('Y-m-d H:i:s'),
        $_SESSION['admin_email'],
        $product['title']
    );
    file_put_contents('admin_log.txt', $logMessage.PHP_EOL, FILE_APPEND);
    
    echo json_encode([
        'success' => true,
        'message' => '产品删除成功'
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => '删除失败: ' . $e->getMessage()
    ]);
}
?>