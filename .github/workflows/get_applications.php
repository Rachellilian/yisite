<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$applicationsFile = 'applications.json';

// 检查文件是否存在，不存在则创建并初始化示例应用案例
if (!file_exists($applicationsFile)) {
    $initialApplications = [
        [
            'id' => '1',
            'title' => '智能制造行业应用案例',
            'date' => date('Y-m-d'),
            'image' => 'images/default-application.jpg',
            'excerpt' => '我们为某大型制造企业提供的智能制造解决方案，显著提高了生产效率。',
            'content' => '这是智能制造行业应用案例的完整内容。详细描述了我们的解决方案如何帮助企业提高生产效率。'
        ]
    ];
    file_put_contents($applicationsFile, json_encode($initialApplications, JSON_PRETTY_PRINT));
}

// 读取应用案例数据
$applications = json_decode(file_get_contents($applicationsFile), true);

// 检查是否有ID参数
$id = isset($_GET['id']) ? $_GET['id'] : null;

if ($id) {
    // 返回单个应用案例
    $foundApplication = null;
    foreach ($applications as $application) {
        if ($application['id'] === $id) {
            $foundApplication = $application;
            break;
        }
    }
    
    if ($foundApplication) {
        echo json_encode($foundApplication);
    } else {
        http_response_code(404);
        echo json_encode(['error' => '应用案例未找到']);
    }
} else {
    // 返回所有应用案例
    echo json_encode($applications);
}
?>