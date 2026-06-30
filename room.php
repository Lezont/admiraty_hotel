<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM rooms WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$room = $stmt->fetch();
if (!$room) {
    header('Location: ' . BASE_URL);
    exit;
}

$images = [];
$stmt = $pdo->prepare('SELECT * FROM room_images WHERE room_id = ?');
$stmt->execute([$id]);
$images = $stmt->fetchAll();
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<?php include __DIR__ . '/includes/navbar.php'; ?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-7">
            <div id="roomGallery" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                        <div class="carousel-item active">
                        <img src="<?= $room['thumbnail'] ? BASE_URL . $room['thumbnail'] : 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=1200&q=80' ?>" class="d-block w-100 rounded-4" alt="room">
                    </div>
                    <?php foreach($images as $img): ?>
                        <div class="carousel-item">
                            <img src="<?= BASE_URL . $img['image_path'] ?>" class="d-block w-100 rounded-4" alt="room">
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#roomGallery" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#roomGallery" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>
        <div class="col-md-5">
            <h2 class="fw-bold"><?= htmlspecialchars($room['title']) ?></h2>
            <p class="text-muted"><?= nl2br(htmlspecialchars($room['description'])) ?></p>
            <p class="fw-bold">Price: <?= formatMoney($room['price']) ?> / night</p>
            <p>Availability: <?= $room['availability'] ? '<span class="badge bg-success">Available</span>' : '<span class="badge bg-danger">Booked</span>' ?></p>
            <a href="reserve.php?room_id=<?= $room['id'] ?>" class="btn btn-gold">Reserve Now</a>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>