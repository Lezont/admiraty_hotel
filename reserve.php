<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$room_id = isset($_GET['room_id']) ? (int)$_GET['room_id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM rooms WHERE id = ?');
$stmt->execute([$room_id]);
$room = $stmt->fetch();

if (!$room) {
    header('Location: ' . BASE_URL);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $checkin = sanitize($_POST['checkin']);
    $checkout = sanitize($_POST['checkout']);
    $guests = (int)$_POST['guests'];
    $user_id = $_SESSION['user_id'] ?? null;

    if (!$user_id) {
        header('Location: ' . BASE_URL . 'login.php');
        exit;
    }

    // Basic validation and insert booking
    $stmt = $pdo->prepare('INSERT INTO bookings (user_id, room_id, checkin_date, checkout_date, guests, status, created_at) VALUES (?,?,?,?,?,"pending",NOW())');
    $stmt->execute([$user_id, $room_id, $checkin, $checkout, $guests]);
    $booking_id = $pdo->lastInsertId();
    header('Location: ' . BASE_URL . 'payment.php?booking_id=' . $booking_id);
    exit;
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<?php include __DIR__ . '/includes/navbar.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <h3>Reserve <?= htmlspecialchars($room['title']) ?></h3>
            <form method="post">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label>Check-in</label>
                        <input type="date" name="checkin" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label>Check-out</label>
                        <input type="date" name="checkout" class="form-control" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label>Guests</label>
                    <input type="number" name="guests" class="form-control" required min="1" value="1">
                </div>
                <button class="btn btn-gold">Proceed to Payment</button>
            </form>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm p-3">
                <h5 class="fw-bold">Booking Summary</h5>
                <p class="text-muted">Room: <?= htmlspecialchars($room['title']) ?></p>
                <p class="fw-bold">Price: <?= formatMoney($room['price']) ?> / night</p>
                <p class="fw-bold">Total: <span id="totalPrice"><?= formatMoney($room['price']) ?></span></p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
<script>
// calculate total price based on selected dates
 (function(){
     const checkin = document.querySelector('input[name="checkin"]');
     const checkout = document.querySelector('input[name="checkout"]');
     const totalEl = document.getElementById('totalPrice');
     const price = <?= (float)$room['price'] ?>;

     function updateTotal(){
         if(!checkin.value || !checkout.value) return;
         const d1 = new Date(checkin.value);
         const d2 = new Date(checkout.value);
         let nights = Math.ceil((d2 - d1)/(1000*60*60*24));
         nights = Math.max(1, nights);
         // format as XAF with number_format-like formatting
         totalEl.textContent = new Intl.NumberFormat(undefined, {style:'currency', currency:'XAF'}).format(price * nights);
     }

     checkin && checkin.addEventListener('change', updateTotal);
     checkout && checkout.addEventListener('change', updateTotal);
 })();
</script>