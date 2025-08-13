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

// 检查是否有文件上传
if (!isset($_FILES['image'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '没有上传文件']);
    exit;
}

$uploadedFile = $_FILES['image'];

// 检查上传错误
if ($uploadedFile['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '文件上传错误: ' . $uploadedFile['error']]);
    exit;
}

// 验证文件类型
$allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
if (!in_array($uploadedFile['type'], $allowedTypes)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '只允许上传JPEG, PNG, GIF或WEBP格式的图片']);
    exit;
}

// 验证文件大小 (限制为5MB)
$maxSize = 5 * 1024 * 1024; // 5MB
if ($uploadedFile['size'] > $maxSize) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '图片大小不能超过5MB']);
    exit;
}

// 创建上传目录(如果不存在)
$uploadDir = 'uploads/contact_images/';
if (!file_exists($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// 生成唯一文件名
$fileExtension = pathinfo($uploadedFile['name'], PATHINFO_EXTENSION);
$fileName = 'contact_' . uniqid() . '.' . $fileExtension;
$filePath = $uploadDir . $fileName;

// 移动上传的文件
if (!move_uploaded_file($uploadedFile['tmp_name'], $filePath)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => '文件移动失败']);
    exit;
}

// 记录操作日志
$logMessage = sprintf(
    "[%s] 管理员 %s 上传了联系图片: %s",
    date('Y-m-d H:i:s'),
    $_SESSION['admin_email'],
    $fileName
);
file_put_contents('admin_log.txt', $logMessage.PHP_EOL, FILE_APPEND);

// 返回成功响应
echo json_encode([
    'success' => true,
    'message' => '图片上传成功',
    'imageUrl' => $filePath
]);
?>