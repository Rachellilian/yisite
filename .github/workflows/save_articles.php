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
$filePath = __DIR__ . '/articles.json';

try {
    // 检查文件是否可写
    if (file_exists($filePath) && !is_writable($filePath)) {
        throw new Exception('文件不可写，请检查权限');
    }

    // 验证文章数据格式
    foreach ($data as $article) {
        if (!isset($article['id']) || !isset($article['title']) || !isset($article['date'])) {
            throw new Exception('文章数据缺少必要字段');
        }
        
        // 确保 additionalImages 字段存在，如果没有则初始化为空数组
        if (!isset($article['additionalImages'])) {
            $article['additionalImages'] = [];
        }
    }

    // 保存到JSON文件
    $jsonContent = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    $result = file_put_contents($filePath, $jsonContent);
    
    if ($result === false) {
        throw new Exception('文件写入失败');
    }
    
    // 记录操作日志
    $logMessage = sprintf(
        "[%s] 管理员 %s 更新了文章数据，共 %d 篇文章",
        date('Y-m-d H:i:s'),
        $_SESSION['admin_email'],
        count($data)
    );
    file_put_contents('admin_log.txt', $logMessage.PHP_EOL, FILE_APPEND);
    
    echo json_encode([
        'success' => true,
        'message' => '文章保存成功',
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