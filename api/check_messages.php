<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/json');

if (is_logged_in()) {
    $unreadCount = getUnreadCount($pdo, 'user', $_SESSION['user_id']);
    echo json_encode(['status' => 'ok', 'unread' => $unreadCount, 'role' => 'user']);
    exit;
}

if (is_admin()) {
    $unreadCount = getUnreadCount($pdo, 'admin');
    echo json_encode(['status' => 'ok', 'unread' => $unreadCount, 'role' => 'admin']);
    exit;
}

echo json_encode(['status' => 'error', 'message' => 'Not authenticated']);
exit;
