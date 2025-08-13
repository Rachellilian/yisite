<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// 错误报告设置
ini_set('display_errors', 0);
error_reporting(E_ALL);

// 设置时区
date_default_timezone_set('Asia/Shanghai');

// 引入PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

// 允许的请求方法
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => '仅支持POST请求']);
    exit;
}

// 获取POST数据
$json = file_get_contents('php://input');
$data = json_decode($json, true);

// 检查JSON解码是否成功
if ($data === null && json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400);
    echo json_encode([
        'success' => false, 
        'message' => '无效的JSON数据: '.json_last_error_msg()
    ]);
    exit;
}

// 验证必填字段
$requiredFields = ['name', 'email', 'phone', 'subject', 'message'];
foreach ($requiredFields as $field) {
    if (empty($data[$field])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => '请填写所有必填字段']);
        exit;
    }
}

// 验证邮箱格式
if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '请输入有效的邮箱地址']);
    exit;
}

// 验证电话号码格式
if (!preg_match('/^[\d\s\-+]+$/', $data['phone'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => '请输入有效的电话号码']);
    exit;
}

try {
    // 创建PHPMailer实例
    $mail = new PHPMailer(true);
    
    // SMTP配置 - 替换为您的SMTP服务器信息
    $mail->isSMTP();
    $mail->Host = 'smtp.example.com';       // SMTP服务器地址
    $mail->SMTPAuth = true;
    $mail->Username = 'your-email@example.com';  // SMTP用户名
    $mail->Password = 'your-password';           // SMTP密码
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // 加密方式
    $mail->Port = 587;                          // SMTP端口
    
    // 设置发件人和收件人
    $mail->setFrom('noreply@yourdomain.com', '网站留言系统');
    $mail->addAddress('2330502753@qq.com');     // 收件人邮箱
    
    // 设置回复地址为留言者的邮箱
    $mail->addReplyTo($data['email'], $data['name']);
    
    // 邮件内容
    $mail->isHTML(true);
    $mail->Subject = '新留言咨询: ' . htmlspecialchars($data['subject']);
    
    $mail->Body = "
    <html>
    <head>
        <title>新留言咨询</title>
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            h2 { color: #1e88e5; }
            p { margin: 10px 0; }
            strong { font-weight: bold; }
        </style>
    </head>
    <body>
        <h2>您收到了一条新的留言咨询</h2>
        <p><strong>姓名：</strong> " . htmlspecialchars($data['name']) . "</p>
        <p><strong>公司：</strong> " . htmlspecialchars($data['company'] ?? '未提供') . "</p>
        <p><strong>电话：</strong> " . htmlspecialchars($data['phone']) . "</p>
        <p><strong>邮箱：</strong> " . htmlspecialchars($data['email']) . "</p>
        <p><strong>主题：</strong> " . htmlspecialchars($data['subject']) . "</p>
        <p><strong>留言内容：</strong></p>
        <p>" . nl2br(htmlspecialchars($data['message'])) . "</p>
        <p><small>此邮件由网站留言系统自动发送，时间：" . date('Y-m-d H:i:s') . "</small></p>
    </body>
    </html>
    ";
    
    // 发送邮件
    $mail->send();
    
    // 保存留言记录到文件
    $logData = [
        'time' => date('Y-m-d H:i:s'),
        'ip' => $_SERVER['REMOTE_ADDR'],
        'data' => $data
    ];
    file_put_contents('contact_messages.log', json_encode($logData) . PHP_EOL, FILE_APPEND);
    
    echo json_encode([
        'success' => true, 
        'message' => '留言提交成功！我们会尽快与您联系。'
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false, 
        'message' => '发送留言失败: ' . $e->getMessage()
    ]);
}
?>