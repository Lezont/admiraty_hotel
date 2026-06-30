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

if ($payment_id <= 0 || $booking_id <= 0) {
    header('Location: ' . BASE_URL . 'admin/bookings.php');
    exit;
}

try {
    $pdo->exec('ALTER TABLE payments ADD COLUMN approved_by INT NULL');
} catch (PDOException $e) {
    // ignore if column already exists or cannot be added
}

$stmt = $pdo->prepare('UPDATE payments SET status = "completed", approved_by = ? WHERE id = ?');
$stmt->execute([$_SESSION['admin_id'], $payment_id]);

$stmt = $pdo->prepare('UPDATE bookings SET status = "confirmed" WHERE id = ?');
$stmt->execute([$booking_id]);

// ensure the approval audit table exists before writing history
$pdo->exec("CREATE TABLE IF NOT EXISTS payment_approvals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    payment_id INT NOT NULL,
    admin_id INT NOT NULL,
    created_at DATETIME,
    FOREIGN KEY (payment_id) REFERENCES payments(id) ON DELETE CASCADE,
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE CASCADE
) ENGINE=InnoDB;");

try {
    $stmt = $pdo->prepare('INSERT INTO payment_approvals (payment_id, admin_id, created_at) VALUES (?,?,NOW())');
    $stmt->execute([$payment_id, $_SESSION['admin_id']]);
} catch (PDOException $e) {
    // If audit insert fails, continue so the confirmation still succeeds.
}

header('Location: ' . BASE_URL . 'admin/bookings.php');
exit;
