<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();

$stmt = $pdo->prepare('SELECT b.*, r.title, r.price FROM bookings b JOIN rooms r ON r.id = b.room_id WHERE b.user_id = ? ORDER BY b.created_at DESC');
$stmt->execute([$_SESSION['user_id']]);
$bookings = $stmt->fetchAll();
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container py-5">
    <h3>My Bookings</h3>
    <div class="mb-3">
        <a href="dashboard.php" class="btn btn-outline-dark btn-sm me-2">Back to Dashboard</a>
        <a href="profile.php" class="btn btn-outline-dark btn-sm">Profile</a>
    </div>

    <?php if (empty($bookings)): ?>
        <div class="alert alert-info">You have no bookings yet. Visit our rooms page to reserve your next stay.</div>
    <?php endif; ?>

    <?php foreach ($bookings as $booking): ?>
        <?php
            $checkin = new DateTime($booking['checkin_date']);
            $checkout = new DateTime($booking['checkout_date']);
            $nights = max(1, $checkout->diff($checkin)->days);
            $total = $booking['price'] * $nights;
        ?>
        <div class="card p-3 mb-3 shadow-sm">
            <div class="d-flex justify-content-between flex-wrap align-items-center">
                <div>
                    <h5 class="mb-1"><?= htmlspecialchars($booking['title']) ?></h5>
                    <p class="mb-1 small text-muted"><?= htmlspecialchars($booking['checkin_date']) ?> to <?= htmlspecialchars($booking['checkout_date']) ?></p>
                    <p class="mb-0 small text-muted">Guests: <?= htmlspecialchars($booking['guests']) ?> · <?= formatMoney($total) ?></p>
                </div>
                <div class="text-end">
                    <span class="badge <?= badgeStatus($booking['status']) ?>"><?= htmlspecialchars(ucfirst($booking['status'])) ?></span>
                    <div class="small text-muted mt-2">Booked on <?= date('Y-m-d', strtotime($booking['created_at'])) ?></div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>