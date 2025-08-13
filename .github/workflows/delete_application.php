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

// 确保请求方法是DELETE
if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => '仅支持DELETE请求']);
    exit;
}

// 获取要删除的应用案例ID
$id = isset($_GET['id']) ? $_GET['id'] : null;
if (!$id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '未指定应用案例ID']);
    exit;
}

// 使用绝对路径
$filePath = __DIR__ . '/applications.json';

try {
    // 读取现有应用案例
    $applications = file_exists($filePath) ? json_decode(file_get_contents($filePath), true) : [];
    if ($applications === null) {
        $applications = [];
    }

    // 查找并删除指定ID的应用案例
    $newApplications = array_filter($applications, function($app) use ($id) {
        return $app['id'] !== $id;
    });

    // 重新索引数组
    $newApplications = array_values($newApplications);

    // 保存到JSON文件
    $jsonContent = json_encode($newApplications, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    $result = file_put_contents($filePath, $jsonContent);
    
    if ($result === false) {
        throw new Exception('文件写入失败');
    }
    
    // 记录操作日志
    $logMessage = sprintf(
        "[%s] 管理员 %s 删除了应用案例: %s",
        date('Y-m-d H:i:s'),
        $_SESSION['admin_email'],
        $id
    );
    file_put_contents('admin_log.txt', $logMessage.PHP_EOL, FILE_APPEND);
    
    echo json_encode([
        'success' => true,
        'message' => '应用案例删除成功'
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => '删除失败: ' . $e->getMessage()
    ]);
}
?>