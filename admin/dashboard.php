<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$totalUsers = countTable($pdo,'users');
$totalBookings = countTable($pdo,'bookings');
$totalPayments = countTable($pdo,'payments');
$availableRooms = $pdo->query('SELECT COUNT(*) FROM rooms WHERE availability = 1')->fetchColumn();

$revenue = $pdo->query('SELECT COALESCE(SUM(amount),0) FROM payments WHERE status = "completed"')->fetchColumn();

?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container py-5">
    <h3>Admin Dashboard</h3>
    <div class="row mt-4">
        <div class="col-md-3 mb-3">
            <div class="card p-3 shadow-sm">
                <h6>Total Users</h6>
                <h3 class="fw-bold"><?= $totalUsers ?></h3>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card p-3 shadow-sm">
                <h6>Total Bookings</h6>
                <h3 class="fw-bold"><?= $totalBookings ?></h3>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card p-3 shadow-sm">
                <h6>Total Payments</h6>
                <h3 class="fw-bold"><?= $totalPayments ?></h3>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card p-3 shadow-sm">
                <h6>Available Rooms</h6>
                <h3 class="fw-bold"><?= $availableRooms ?></h3>
            </div>
        </div>
    </div>
    <div class="row mt-3">
        <div class="col-md-8">
            <div class="card p-3 shadow-sm">
                <h5>Revenue</h5>
                <h2 class="fw-bold"><?= formatMoney($revenue) ?></h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h5>Quick Actions</h5>
                <a href="rooms.php" class="btn btn-outline-dark btn-sm mb-2">Manage Rooms</a>
                <a href="bookings.php" class="btn btn-outline-dark btn-sm mb-2">Manage Bookings</a>
                <a href="make_admin.php" class="btn btn-outline-dark btn-sm mb-2">Create Admin</a>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>