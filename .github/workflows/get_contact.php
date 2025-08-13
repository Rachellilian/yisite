<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$contactFile = 'contact.json';

// 检查文件是否存在，不存在则创建并初始化默认数据
if (!file_exists($contactFile)) {
    $defaultData = [
        'contacts' => [
            [
                'address' => 'XX省XX市XX区XX路XX号科技园A栋8层',
                'phone' => '400-123-4567',
                'hours' => '工作日 9:00-18:00',
                'email1' => 'info@company.com',
                'email2' => 'sales@company.com',
                'wechat' => 'company123',
                'tiktok' => 'company123',
                'weibo' => 'company123'
            ]
        ],
        'image' => 'images/default-contact.jpg'
    ];
    file_put_contents($contactFile, json_encode($defaultData, JSON_PRETTY_PRINT));
}

// 读取并输出联系数据
$contactData = file_get_contents($contactFile);
echo $contactData;
?>