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
if (!isset($_FILES['media']) || empty($_FILES['media']['name'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '未接收到有效的媒体文件']);
    exit;
}

$file = $_FILES['media'];

// 检查上传错误
$uploadErrors = [
    UPLOAD_ERR_INI_SIZE => '文件大小超过服务器限制',
    UPLOAD_ERR_FORM_SIZE => '文件大小超过表单限制',
    UPLOAD_ERR_PARTIAL => '文件只有部分被上传',
    UPLOAD_ERR_NO_FILE => '没有文件被上传',
    UPLOAD_ERR_NO_TMP_DIR => '缺少临时文件夹',
    UPLOAD_ERR_CANT_WRITE => '写入文件失败',
    UPLOAD_ERR_EXTENSION => 'PHP扩展阻止了文件上传'
];

if ($file['error'] !== UPLOAD_ERR_OK) {
    $errorMessage = $uploadErrors[$file['error']] ?? '未知上传错误';
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => '文件上传错误: ' . $errorMessage]);
    exit;
}

// 检查文件类型
$allowedTypes = [
    'image/jpeg' => 'jpg',
    'image/png' => 'png',
    'image/gif' => 'gif',
    'video/mp4' => 'mp4',
    'video/webm' => 'webm',
    'video/ogg' => 'ogv'
];

$fileInfo = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($fileInfo, $file['tmp_name']);
finfo_close($fileInfo);

if (!array_key_exists($mimeType, $allowedTypes)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '不支持的文件类型: ' . $mimeType]);
    exit;
}

// 检查文件大小（限制为30MB）
$maxSize = 30 * 1024 * 1024;
if ($file['size'] > $maxSize) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '文件大小不能超过30MB']);
    exit;
}

// 创建媒体目录（如果不存在）
$targetDir = "media/";
if (!file_exists($targetDir)) {
    if (!mkdir($targetDir, 0755, true)) {
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => '无法创建媒体目录']);
        exit;
    }
}

// 生成唯一文件名
$fileExt = $allowedTypes[$mimeType];
$fileName = uniqid() . '_' . substr(md5(basename($file['name'])), 0, 8) . '.' . $fileExt;
$targetFile = $targetDir . $fileName;

// 防止目录遍历攻击
$targetFile = realpath($targetDir) . DIRECTORY_SEPARATOR . $fileName;
if (strpos($targetFile, realpath($targetDir)) !== 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '无效的文件路径']);
    exit;
}

// 移动文件到目标位置
if (move_uploaded_file($file['tmp_name'], $targetFile)) {
    // 记录操作日志
    $logMessage = sprintf(
        "[%s] 管理员 %s 上传了媒体文件: %s (%s, %s bytes)",
        date('Y-m-d H:i:s'),
        $_SESSION['admin_email'] ?? '未知管理员',
        $fileName,
        $mimeType,
        $file['size']
    );
    file_put_contents('admin_log.txt', $logMessage.PHP_EOL, FILE_APPEND);
    
    // 返回相对路径而不是绝对路径
    $relativePath = 'media/' . $fileName;
    
    echo json_encode([
        'success' => true, 
        'mediaUrl' => $relativePath,
        'message' => '媒体上传成功',
        'fileInfo' => [
            'name' => $fileName,
            'type' => $mimeType,
            'size' => $file['size']
        ]
    ]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => '文件保存失败，请检查目录权限']);
}
?>