<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name'] ?? '');
    $position = sanitize($_POST['position'] ?? 'Guest');
    $message = sanitize($_POST['message'] ?? '');
    $avatar = sanitize($_POST['avatar'] ?? '');

    if (empty($name) || empty($message)) {
        if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false || !empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
            echo json_encode(['status' => 'error', 'message' => 'Name and message are required.']);
            exit;
        }
        header('Location: ' . BASE_URL);
        exit;
    }

    $stmt = $pdo->prepare('INSERT INTO testimonials (name,position,message,avatar,created_at) VALUES (?,?,?,?,NOW())');
    $stmt->execute([$name, $position, $message, $avatar]);

    if (strpos($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json') !== false || !empty($_SERVER['HTTP_X_REQUESTED_WITH'])) {
        echo json_encode(['status' => 'ok', 'message' => 'Thank you for your review.']);
        exit;
    }

    header('Location: ' . BASE_URL);
    exit;
}

header('Location: ' . BASE_URL);
exit;
