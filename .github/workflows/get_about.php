<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$aboutFile = 'about.json';

// 检查文件是否存在，不存在则创建并初始化默认数据
if (!file_exists($aboutFile)) {
    $initialData = [
        'content' => '我们是一家专注于智能科技产品研发与生产的高新技术企业，成立于2010年，总部位于XX市。多年来，我们始终坚持以技术创新为核心，为客户提供优质的产品和服务。',
        'mission' => '用科技创新改善人们的生活品质',
        'vision' => '成为行业领先的智能科技解决方案提供商',
        'values' => '创新、诚信、协作、卓越',
        'team' => [
            [
                'name' => '总经理',
                'position' => '创始人兼CEO',
                'image' => 'images/team/team1.jpg'
            ],
            [
                'name' => '总监',
                'position' => '技术总监',
                'image' => 'images/team/team2.jpg'
            ],
            [
                'name' => '经理',
                'position' => '市场总监',
                'image' => 'images/team/team3.jpg'
            ]
        ]
    ];
    file_put_contents($aboutFile, json_encode($initialData, JSON_PRETTY_PRINT));
}

// 读取并输出公司简介数据
$aboutData = file_get_contents($aboutFile);
echo $aboutData;
?>