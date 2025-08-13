<?php
session_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'functions.php';

$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'login':
            handleLogin();
            break;
        case 'logout':
            handleLogout();
            break;
        case 'check':
            checkAuth();
            break;
        default:
            throw new Exception('无效的操作');
    }
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}

function handleLogin() {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($data['email']) || !isset($data['password'])) {
        throw new Exception('邮箱和密码不能为空');
    }
    
    $accounts = json_decode(file_get_contents('admin_accounts.json'), true);
    $account = null;
    
    foreach ($accounts as $a) {
        if ($a['email'] === $data['email']) {
            $account = $a;
            break;
        }
    }
    
    if (!$account || !password_verify($data['password'], $account['password_hash'])) {
        throw new Exception('邮箱或密码错误');
    }
    
    $_SESSION['admin_logged_in'] = true;
    $_SESSION['admin_email'] = $account['email'];
    $_SESSION['admin_role'] = $account['role'];
    
    echo json_encode(['success' => true, 'message' => '登录成功']);
}

function handleLogout() {
    session_destroy();
    echo json_encode(['success' => true, 'message' => '已退出登录']);
}

function checkAuth() {
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        throw new Exception('未登录');
    }
    
    echo json_encode([
        'success' => true,
        'email' => $_SESSION['admin_email'],
        'role' => $_SESSION['admin_role']
    ]);
}
?>