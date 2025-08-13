<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');

// 确保请求方法是POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => '仅支持POST请求']);
    exit;
}

// 获取原始POST数据
$jsonData = file_get_contents('php://input');

// 解码JSON数据
$data = json_decode($jsonData, true);

// 检查JSON解码是否成功
if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode([
        'success' => false, 
        'message' => '无效的JSON数据: '.json_last_error_msg()
    ]);
    exit;
}

// 验证数据格式
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '数据格式不正确，应为数组']);
    exit;
}

// 使用绝对路径
$filePath = __DIR__ . '/admin_accounts.json';

try {
    // 检查文件是否可写
    if (file_exists($filePath) && !is_writable($filePath)) {
        throw new Exception('文件不可写，请检查权限');
    }

    // 保存到JSON文件
    $jsonContent = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    $result = file_put_contents($filePath, $jsonContent);
    
    if ($result === false) {
        throw new Exception('文件写入失败');
    }
    
    echo json_encode([
        'success' => true,
        'message' => '管理员账号保存成功',
        'savedCount' => count($data)
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => '保存失败: ' . $e->getMessage()
    ]);
}
?>