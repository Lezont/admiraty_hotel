<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$revenueSummary = $pdo->query('SELECT COALESCE(SUM(amount), 0) AS total_revenue FROM payments WHERE status = "completed"')->fetchColumn();
$pendingCount = $pdo->query('SELECT COUNT(*) FROM payments WHERE status = "pending"')->fetchColumn();

$stmt = $pdo->query('SELECT b.*, u.name AS user_name, u.email AS user_email, r.title AS room_title, r.price AS room_price,
    (SELECT status FROM payments WHERE booking_id = b.id ORDER BY id DESC LIMIT 1) AS payment_status,
    (SELECT id FROM payments WHERE booking_id = b.id ORDER BY id DESC LIMIT 1) AS payment_id,
    (SELECT amount FROM payments WHERE booking_id = b.id ORDER BY id DESC LIMIT 1) AS payment_amount,
    (SELECT method FROM payments WHERE booking_id = b.id ORDER BY id DESC LIMIT 1) AS payment_method,
    (SELECT reference FROM payments WHERE booking_id = b.id ORDER BY id DESC LIMIT 1) AS payment_reference,
    (SELECT created_at FROM payments WHERE booking_id = b.id ORDER BY id DESC LIMIT 1) AS payment_created_at
 FROM bookings b
 JOIN users u ON u.id = b.user_id
 JOIN rooms r ON r.id = b.room_id
 ORDER BY b.created_at DESC');
$bookings = $stmt->fetchAll();
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container py-5">
    <h3>Manage Bookings</h3>
    <div class="mb-3">
        <a href="dashboard.php" class="btn btn-outline-dark btn-sm">Back to Dashboard</a>
    </div>
    <div class="row mb-4">
        <div class="col-md-4 mb-2">
            <div class="card p-3 shadow-sm h-100">
                <h6 class="mb-2">Total Revenue</h6>
                <h4 class="fw-bold mb-0"><?= formatMoney($revenueSummary) ?></h4>
                <small class="text-muted">Confirmed payments</small>
            </div>
        </div>
        <div class="col-md-4 mb-2">
            <div class="card p-3 shadow-sm h-100">
                <h6 class="mb-2">Pending Transactions</h6>
                <h4 class="fw-bold mb-0"><?= htmlspecialchars($pendingCount) ?></h4>
                <small class="text-muted">Awaiting confirmation</small>
            </div>
        </div>
        <div class="col-md-4 mb-2">
            <div class="card p-3 shadow-sm h-100">
                <h6 class="mb-2">Transaction Revenue</h6>
                <p class="mb-0 text-muted">Use the table below to confirm payment, review transaction method, and record revenue for bookings.</p>
            </div>
        </div>
    </div>

    <?php if (empty($bookings)): ?>
        <div class="alert alert-info">No bookings found.</div>
    <?php else: ?>
        <div class="card p-3 shadow-sm">
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User</th>
                            <th>Room</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Guests</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Payment</th>
                            <th>Action</th>
                            <th>Booked On</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($bookings as $booking):
                            $checkin = DateTime::createFromFormat('Y-m-d', $booking['checkin_date']);
                            $checkout = DateTime::createFromFormat('Y-m-d', $booking['checkout_date']);
                            if (!$checkin) {
                                $checkin = new DateTime();
                            }
                            if (!$checkout) {
                                $checkout = clone $checkin;
                                $checkout->modify('+1 day');
                            }
                            $nights = max(1, $checkout->diff($checkin)->days);
                            $total = $booking['room_price'] * $nights;
                            $approverName = null;
                            if (!empty($booking['payment_id'])) {
                                $approvedById = null;
                                try {
                                    $pstmt = $pdo->prepare('SELECT approved_by FROM payments WHERE id = ? LIMIT 1');
                                    $pstmt->execute([$booking['payment_id']]);
                                    $prow = $pstmt->fetch();
                                    if ($prow && !empty($prow['approved_by'])) {
                                        $approvedById = $prow['approved_by'];
                                    }
                                } catch (PDOException $e) {
                                    // If approved_by column is missing, ignore and continue.
                                    $approvedById = null;
                                }

                                if (!empty($approvedById)) {
                                    try {
                                        $ap = $pdo->prepare('SELECT name FROM admins WHERE id = ? LIMIT 1');
                                        $ap->execute([$approvedById]);
                                        $a = $ap->fetch();
                                        $approverName = $a['name'] ?? null;
                                    } catch (PDOException $e) {
                                        $approverName = null;
                                    }
                                }
                            }
                        ?>
                        <tr>
                            <td><?= htmlspecialchars($booking['id']) ?></td>
                            <td><?= htmlspecialchars($booking['user_name']) ?> <br><small class="text-muted"><?= htmlspecialchars($booking['user_email']) ?></small></td>
                            <td><?= htmlspecialchars($booking['room_title']) ?></td>
                            <td><?= htmlspecialchars($booking['checkin_date']) ?></td>
                            <td><?= htmlspecialchars($booking['checkout_date']) ?></td>
                            <td><?= htmlspecialchars($booking['guests']) ?></td>
                            <td><?= formatMoney($total) ?></td>
                            <td><span class="badge <?= badgeStatus($booking['status']) ?>"><?= htmlspecialchars(ucfirst($booking['status'])) ?></span></td>
                            <td>
                                <?php if (!empty($booking['payment_status'])): ?>
                                    <div><strong><?= htmlspecialchars(ucfirst($booking['payment_status'])) ?></strong></div>
                                    <div class="small text-muted"><?= htmlspecialchars($booking['payment_method'] ?? 'unknown method') ?></div>
                                    <div class="small text-muted">Ref: <?= htmlspecialchars($booking['payment_reference'] ?? 'N/A') ?></div>
                                    <div class="small text-muted">Amount: <?= formatMoney($booking['payment_amount'] ?? 0) ?></div>
                                <?php else: ?>
                                    <span class="text-muted">No payment record</span>
                                <?php endif; ?>
                                <?php if (!empty($approverName)): ?>
                                    <div class="small text-muted">Approved by: <?= htmlspecialchars($approverName) ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (($booking['payment_status'] ?? '') === 'pending' && !empty($booking['payment_id'])): ?>
                                    <form method="post" action="<?= BASE_URL ?>admin/confirm_payment.php" style="display:inline-block">
                                        <input type="hidden" name="payment_id" value="<?= htmlspecialchars($booking['payment_id']) ?>">
                                        <input type="hidden" name="booking_id" value="<?= htmlspecialchars($booking['id']) ?>">
                                        <button class="btn btn-sm btn-success" onclick="return confirm('Confirm payment and booking?')">Confirm</button>
                                    </form>
                                    <button class="btn btn-sm btn-danger ms-1" onclick="rejectPayment('<?= htmlspecialchars($booking['payment_id']) ?>','<?= htmlspecialchars($booking['id']) ?>')">Reject & Refund</button>
                                <?php elseif (($booking['payment_status'] ?? '') === 'completed'): ?>
                                    <span class="text-success">Completed</span>
                                <?php elseif (($booking['payment_status'] ?? '') === 'rejected'): ?>
                                    <span class="text-danger">Rejected</span>
                                <?php else: ?>
                                    <span class="text-muted">No action</span>
                                <?php endif; ?>
                            </td>
                            <td><?= date('Y-m-d', strtotime($booking['created_at'])) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
<form id="refundForm" method="post" action="<?= BASE_URL ?>admin/reject_payment.php" style="display:none">
    <input type="hidden" id="refund_payment_id" name="payment_id">
    <input type="hidden" id="refund_booking_id" name="booking_id">
    <input type="hidden" id="refund_phone" name="refund_phone">
</form>
<script>
function rejectPayment(paymentId, bookingId){
    var phone = prompt('Enter refund phone number (including country code):');
    if(phone === null) return; // cancelled
    document.getElementById('refund_payment_id').value = paymentId;
    document.getElementById('refund_booking_id').value = bookingId;
    document.getElementById('refund_phone').value = phone;
    document.getElementById('refundForm').submit();
}
</script>
