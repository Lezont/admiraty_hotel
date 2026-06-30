<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

ensureMessagesTable($pdo);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'admin/messages.php');
    exit;
}

$message_id = isset($_POST['message_id']) ? (int)$_POST['message_id'] : 0;
if ($message_id <= 0) {
    header('Location: ' . BASE_URL . 'admin/messages.php');
    exit;
}

$stmt = $pdo->prepare('UPDATE messages SET is_read = 1 WHERE id = ?');
$stmt->execute([$message_id]);

header('Location: ' . BASE_URL . 'admin/messages.php');
exit;
