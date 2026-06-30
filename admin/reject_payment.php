<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . 'admin/bookings.php');
    exit;
}

$payment_id = isset($_POST['payment_id']) ? (int)$_POST['payment_id'] : 0;
$booking_id = isset($_POST['booking_id']) ? (int)$_POST['booking_id'] : 0;
$refund_phone = isset($_POST['refund_phone']) ? sanitize($_POST['refund_phone']) : null;

if ($payment_id <= 0 || $booking_id <= 0) {
    header('Location: ' . BASE_URL . 'admin/bookings.php');
    exit;
}

// record refund request
$stmt = $pdo->prepare('INSERT INTO refunds (payment_id, booking_id, phone, admin_id, requested_at) VALUES (?,?,?,?,NOW())');
$stmt->execute([$payment_id, $booking_id, $refund_phone, $_SESSION['admin_id'] ?? null]);

// mark payment rejected and booking cancelled
$stmt = $pdo->prepare('UPDATE payments SET status = "rejected" WHERE id = ?');
$stmt->execute([$payment_id]);

$stmt = $pdo->prepare('UPDATE bookings SET status = "cancelled" WHERE id = ?');
$stmt->execute([$booking_id]);

header('Location: ' . BASE_URL . 'admin/bookings.php');
exit;
