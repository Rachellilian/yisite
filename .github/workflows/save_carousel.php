<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// 检查管理员权限
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => '无访问权限']);
    exit;
}

$carouselFile = 'carousel.json';
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !is_array($data)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '无效的数据']);
    exit;
}

try {
    // 保存数据到文件
    file_put_contents($carouselFile, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    
    // 记录操作日志
    $logMessage = sprintf(
        "[%s] 管理员 %s 更新了轮播图数据，共 %d 项",
        date('Y-m-d H:i:s'),
        $_SESSION['admin_email'],
        count($data)
    );
    file_put_contents('admin_log.txt', $logMessage.PHP_EOL, FILE_APPEND);
    
    echo json_encode(['success' => true, 'message' => '轮播图更新成功']);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => '保存失败: ' . $e->getMessage()]);
}
?>