<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
require_login();

ensureReviewTables($pdo);

$message = trim($_POST['message'] ?? '');
$parent_id = isset($_POST['parent_id']) && is_numeric($_POST['parent_id']) ? (int)$_POST['parent_id'] : null;

if ($message === '') {
    header('Location: ' . BASE_URL);
    exit;
}

$username = getUserById($pdo, $_SESSION['user_id'])['name'] ?? 'Guest';

$stmt = $pdo->prepare('INSERT INTO reviews (user_id, username, message, parent_id, created_at) VALUES (?,?,?,?,NOW())');
$stmt->execute([$_SESSION['user_id'], $username, $message, $parent_id]);

header('Location: ' . BASE_URL . '#reviews');
exit;
