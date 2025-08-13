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

// 检查是否有文件上传
if (!isset($_FILES['image'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '未接收到图片文件']);
    exit;
}

$file = $_FILES['image'];

// 检查上传错误
if ($file['error'] !== UPLOAD_ERR_OK) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => '文件上传错误: ' . $file['error']]);
    exit;
}

// 检查文件类型
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
if (!in_array($file['type'], $allowedTypes)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '仅支持JPEG、PNG和GIF格式的图片']);
    exit;
}

// 检查文件大小（限制为5MB）
$maxSize = 30 * 1024 * 1024; // 30MB
if ($file['size'] > $maxSize) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '图片大小不能超过30MB']);
    exit;
}

// 创建图片目录（如果不存在）
$targetDir = "images/";
if (!file_exists($targetDir)) {
    if (!mkdir($targetDir, 0755, true)) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => '无法创建图片目录']);
        exit;
    }
}

// 生成唯一文件名并防止目录遍历攻击
$fileName = uniqid() . '_' . basename(preg_replace("/[^a-zA-Z0-9\.]/", "_", $file['name']));
$targetFile = $targetDir . $fileName;

// 移动文件到目标位置
if (move_uploaded_file($file['tmp_name'], $targetFile)) {
    // 记录操作日志
    $logMessage = sprintf(
        "[%s] 管理员 %s 上传了图片: %s (%s)",
        date('Y-m-d H:i:s'),
        $_SESSION['admin_email'],
        $fileName,
        $file['type']
    );
    file_put_contents('admin_log.txt', $logMessage.PHP_EOL, FILE_APPEND);
    
    echo json_encode([
        'success' => true, 
        'imageUrl' => $targetFile,
        'message' => '图片上传成功'
    ]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => '文件保存失败']);
}
?>