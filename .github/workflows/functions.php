<?php
function isAdminLoggedIn() {
    session_start();
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function verifyAdminAccess() {
    if (!isAdminLoggedIn()) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => '无访问权限']);
        exit;
    }
}
?>