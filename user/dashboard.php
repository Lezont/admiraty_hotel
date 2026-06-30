<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();

$user = getUserById($pdo, $_SESSION['user_id']);
$bookings = $pdo->prepare('SELECT b.*, r.title, r.price FROM bookings b JOIN rooms r ON r.id = b.room_id WHERE b.user_id = ? ORDER BY b.created_at DESC');
$bookings->execute([$_SESSION['user_id']]);
$bookings = $bookings->fetchAll();
    $bookingCount = count($bookings);
    $pendingCount = 0;
    $confirmedCount = 0;
    $cancelledCount = 0;
    $totalSpent = 0;
    foreach ($bookings as $booking) {
        $checkin = new DateTime($booking['checkin_date']);
        $checkout = new DateTime($booking['checkout_date']);
        $nights = max(1, $checkout->diff($checkin)->days);
        $totalSpent += $booking['price'] * $nights;
        switch ($booking['status']) {
            case 'pending':
                $pendingCount++;
                break;
            case 'confirmed':
                $confirmedCount++;
                break;
            case 'cancelled':
                $cancelledCount++;
                break;
        }
    }
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container py-5">
    <h3>Welcome, <?= htmlspecialchars($user['name']) ?></h3>
    <div class="mb-3">
        <a href="bookings.php" class="btn btn-outline-dark btn-sm me-2">My Bookings</a>
        <a href="profile.php" class="btn btn-outline-dark btn-sm me-2">My Profile</a>
        <a href="../index.php" class="btn btn-gold btn-sm">Browse Rooms</a>
    </div>
    <div class="row mt-4">
        <div class="col-md-3 mb-3">
            <div class="card p-3 shadow-sm h-100">
                <h6 class="text-muted">Total Bookings</h6>
                <h3 class="fw-bold"><?= $bookingCount ?></h3>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card p-3 shadow-sm h-100">
                <h6 class="text-muted">Confirmed</h6>
                <h3 class="fw-bold text-success"><?= $confirmedCount ?></h3>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card p-3 shadow-sm h-100">
                <h6 class="text-muted">Pending</h6>
                <h3 class="fw-bold text-warning"><?= $pendingCount ?></h3>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card p-3 shadow-sm h-100">
                <h6 class="text-muted">Total Spent</h6>
                <h3 class="fw-bold"><?= formatMoney($totalSpent) ?></h3>
            </div>
        </div>
    </div>
    <div class="row mt-4">
        <div class="col-md-8">
            <h5>My Bookings</h5>
            <?php if (empty($bookings)): ?>
                <div class="alert alert-info">You have no bookings yet. Browse rooms and reserve your next stay.</div>
            <?php endif; ?>
            <?php foreach($bookings as $b): ?>
                <div class="card p-3 mb-2 shadow-sm">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong><?= htmlspecialchars($b['title']) ?></strong>
                            <div class="small text-muted"><?= htmlspecialchars($b['checkin_date']) ?> to <?= htmlspecialchars($b['checkout_date']) ?></div>
                            <div class="small text-muted">Guests: <?= htmlspecialchars($b['guests']) ?> · <?= formatMoney(max(1, (new DateTime($b['checkout_date']))->diff(new DateTime($b['checkin_date']))->days) * $b['price']) ?></div>
                        </div>
                        <div>
                            <span class="badge bg-info text-dark"><?= htmlspecialchars($b['status']) ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h5>Profile</h5>
                <p><?= htmlspecialchars($user['email']) ?></p>
                <p><?= htmlspecialchars($user['phone']) ?></p>
                <a href="profile.php" class="btn btn-outline-dark btn-sm">Edit Profile</a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>