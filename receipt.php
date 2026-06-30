<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$payment_id = isset($_GET['payment_id']) ? (int)$_GET['payment_id'] : 0;
$stmt = $pdo->prepare('SELECT p.*, b.*, r.title FROM payments p JOIN bookings b ON b.id = p.booking_id JOIN rooms r ON r.id = b.room_id WHERE p.id = ? LIMIT 1');
$stmt->execute([$payment_id]);
$pay = $stmt->fetch();
if (!$pay) {
    header('Location: ' . BASE_URL);
    exit;
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<?php include __DIR__ . '/includes/navbar.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card p-4 shadow-sm">
                <div class="text-center mb-4">
                    <img src="<?= BASE_URL ?>assets/images/logo.png" alt="Admiraty Hotel" class="receipt-logo">
                </div>
                <h3 class="fw-bold">Payment Receipt</h3>
                <p class="text-muted">Reference: <strong><?= htmlspecialchars($pay['reference']) ?></strong></p>
                <p>Amount: <?= formatMoney($pay['amount']) ?></p>
                <p>Status: <?= htmlspecialchars($pay['status']) ?></p>
                <p>Booking: <?= htmlspecialchars($pay['title']) ?></p>
                <a class="btn btn-primary" href="javascript:window.print()">Print Receipt</a>
                <a class="btn btn-gold ms-2" href="<?= BASE_URL ?>user/bookings.php">My Bookings</a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>