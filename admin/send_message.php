<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

ensureMessagesTable($pdo);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'admin/messages.php');
    exit;
}

$message = isset($_POST['message']) ? trim($_POST['message']) : '';
if ($message === '') {
    header('Location: ' . BASE_URL . 'admin/messages.php');
    exit;
}

$stmt = $pdo->prepare('INSERT INTO messages (sender, sender_id, receiver, receiver_id, message) VALUES (?,?,?,?,?)');
$stmt->execute(['admin', $_SESSION['admin_id'] ?? null, 'user', null, $message]);

header('Location: ' . BASE_URL . 'admin/messages.php');
exit;
