<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$booking_id = isset($_GET['booking_id']) ? (int)$_GET['booking_id'] : 0;
$stmt = $pdo->prepare('SELECT b.*, r.title, r.price FROM bookings b JOIN rooms r ON r.id = b.room_id WHERE b.id = ? LIMIT 1');
$stmt->execute([$booking_id]);
$booking = $stmt->fetch();
if (!$booking) {
    header('Location: ' . BASE_URL);
    exit;
}

// calculate nights and total amount for display
$checkin = new DateTime($booking['checkin_date']);
$checkout = new DateTime($booking['checkout_date']);
$nights = max(1, $checkout->diff($checkin)->days);
$amount = $booking['price'] * $nights;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $method = sanitize($_POST['method']);
    $reference = 'MM' . time() . rand(100,999);
    // create pending payment record; admin must confirm to mark completed
    $stmt = $pdo->prepare('INSERT INTO payments (booking_id, method, amount, reference, status, created_at) VALUES (?,?,?,?,"pending",NOW())');
    $stmt->execute([$booking_id, $method, $amount, $reference]);
    $payment_id = $pdo->lastInsertId();

    // leave payment and booking as pending until admin confirms
    header('Location: ' . BASE_URL . 'receipt.php?payment_id=' . $payment_id);
    exit;
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<?php include __DIR__ . '/includes/navbar.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-6">
            <h3>Payment</h3>
            <p class="text-muted">Booking for: <?= htmlspecialchars($booking['title']) ?></p>
            <p class="fw-bold">Amount: <?= formatMoney($amount) ?> <span class="small text-muted">(<?= $nights ?> night<?= $nights>1?'s':'' ?>)</span></p>
            <form method="post">
                <div class="mb-3">
                    <label>Select Mobile Money</label>
                    <select name="method" class="form-control">
                        <option value="mtn">MTN Mobile Money</option>
                        <option value="orange">Orange Money</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label>Phone Number</label>
                    <input type="text" name="phone" class="form-control" required>
                </div>
                <button class="btn btn-gold">Pay Now</button>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>