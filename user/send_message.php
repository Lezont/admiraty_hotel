<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();

ensureMessagesTable($pdo);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'user/messages.php');
    exit;
}

$message = isset($_POST['message']) ? trim($_POST['message']) : '';
if ($message === '') {
    header('Location: ' . BASE_URL . 'user/messages.php');
    exit;
}

$stmt = $pdo->prepare('INSERT INTO messages (sender, sender_id, receiver, receiver_id, message) VALUES (?,?,?,?,?)');
$stmt->execute(['user', $_SESSION['user_id'], 'admin', null, $message]);

header('Location: ' . BASE_URL . 'user/messages.php');
exit;
