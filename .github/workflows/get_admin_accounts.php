<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$accountsFile = 'admin_accounts.json';

// 检查文件是否存在，不存在则创建并初始化空数组
if (!file_exists($accountsFile)) {
    file_put_contents($accountsFile, json_encode([], JSON_PRETTY_PRINT));
}

// 读取并输出管理员账号数据
$accounts = file_get_contents($accountsFile);
echo $accounts;
?>