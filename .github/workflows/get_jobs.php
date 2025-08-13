<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

$jobsFile = 'jobs.json';

// 检查文件是否存在，不存在则创建并初始化空数组
if (!file_exists($jobsFile)) {
    file_put_contents($jobsFile, json_encode([], JSON_PRETTY_PRINT));
}

// 读取并输出职位数据
$jobs = file_get_contents($jobsFile);
echo $jobs;
?>