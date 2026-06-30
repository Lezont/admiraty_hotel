<?php
require_once __DIR__ . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $email = sanitize($_POST['email']);
    $message = sanitize($_POST['message']);

    $stmt = $pdo->prepare('INSERT INTO contact_messages (name,email,message,created_at) VALUES (?,?,?,NOW())');
    $stmt->execute([$name,$email,$message]);
    echo json_encode(['status' => 'ok', 'message' => 'Message received.']);
    exit;
}
header('Location: ' . BASE_URL);
exit;
?>