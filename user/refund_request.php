<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();

// create refund_requests table if missing
$pdo->exec("CREATE TABLE IF NOT EXISTS refund_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  payment_id INT DEFAULT NULL,
  booking_id INT DEFAULT NULL,
  reference VARCHAR(150),
  phone VARCHAR(100),
  reason TEXT,
  status VARCHAR(50) DEFAULT 'requested',
  created_at DATETIME,
  FOREIGN KEY (payment_id) REFERENCES payments(id) ON DELETE SET NULL,
  FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE SET NULL
) ENGINE=InnoDB;");

$user_id = $_SESSION['user_id'];
$message = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reference = sanitize($_POST['reference'] ?? '');
    $phone = sanitize($_POST['phone'] ?? '');
    $reason = sanitize($_POST['reason'] ?? '');

    if (empty($reference) && empty($reason)) {
        $message = 'Please provide a payment reference or a reason for refund.';
    } else {
        // try to find payment by reference
        $payment_id = null;
        $booking_id = null;
        if (!empty($reference)) {
            $stmt = $pdo->prepare('SELECT id, booking_id FROM payments WHERE reference = ? LIMIT 1');
            $stmt->execute([$reference]);
            $p = $stmt->fetch();
            if ($p) {
                $payment_id = $p['id'];
                $booking_id = $p['booking_id'];
            }
        }

        $stmt = $pdo->prepare('INSERT INTO refund_requests (user_id, payment_id, booking_id, reference, phone, reason, status, created_at) VALUES (?,?,?,?,?,?,"requested",NOW())');
        $stmt->execute([$user_id, $payment_id, $booking_id, $reference, $phone, $reason]);
        $message = 'Your refund request has been submitted. The admin will review and contact you.';
    }
}

$stmt = $pdo->prepare('SELECT * FROM refund_requests WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user_id]);
$requests = $stmt->fetchAll();
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container py-5">
    <h3>Request a Refund</h3>
    <?php if ($message): ?>
        <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <form method="post" class="mb-4">
        <div class="mb-3">
            <label class="form-label">Payment Reference (from receipt)</label>
            <input type="text" name="reference" class="form-control" placeholder="Enter payment reference">
        </div>
        <div class="mb-3">
            <label class="form-label">Phone for refund</label>
            <input type="text" name="phone" class="form-control" placeholder="e.g. +2376...">
        </div>
        <div class="mb-3">
            <label class="form-label">Reason for refund</label>
            <textarea name="reason" class="form-control" rows="4" required></textarea>
        </div>
        <button class="btn btn-gold">Submit Refund Request</button>
    </form>

    <h5>Your Requests</h5>
    <?php if (empty($requests)): ?>
        <div class="alert alert-secondary">No refund requests yet.</div>
    <?php else: ?>
        <div class="list-group">
            <?php foreach($requests as $r): ?>
                <div class="list-group-item">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong>#<?= htmlspecialchars($r['id']) ?></strong> — <?= htmlspecialchars($r['reference'] ?: 'No reference') ?>
                            <div class="small text-muted"><?= htmlspecialchars($r['created_at']) ?></div>
                        </div>
                        <div>
                            <span class="badge bg-secondary"><?= htmlspecialchars(ucfirst($r['status'])) ?></span>
                        </div>
                    </div>
                    <div class="mt-2 small">Reason: <?= nl2br(htmlspecialchars($r['reason'])) ?></div>
                    <?php if (!empty($r['phone'])): ?><div class="small">Phone: <?= htmlspecialchars($r['phone']) ?></div><?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
