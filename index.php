<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';
$page_alert = null;
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<?php include __DIR__ . '/includes/navbar.php'; ?>

<!-- Hero Slider -->
<section class="hero-slider py-5">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner rounded-4 shadow-lg">
            <div class="carousel-item active">
                <img src="https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=1600&q=80" class="d-block w-100" alt="Luxury hotel lobby">
                <div class="carousel-caption d-none d-md-block">
                    <h1 class="display-5 fw-bold">Welcome to Admiraty Hotel</h1>
                    <p class="lead">Experience luxury redefined. Book your stay with exclusive offers.</p>
                    <a href="#rooms" class="btn btn-gold btn-lg">Explore Rooms</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1600&q=80" class="d-block w-100" alt="Relaxing hotel suite">
                <div class="carousel-caption d-none d-md-block">
                    <h1 class="display-5 fw-bold">Relax in Style</h1>
                    <p class="lead">Unmatched comfort and serenity.</p>
                    <a href="#services" class="btn btn-gold btn-lg">Our Services</a>
                </div>
            </div>
            <div class="carousel-item">
                <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1600&q=80" class="d-block w-100" alt="Memorable hotel stay">
                <div class="carousel-caption d-none d-md-block">
                    <h1 class="display-5 fw-bold">Make Memories</h1>
                    <p class="lead">Moments worth cherishing.</p>
                    <a href="#contact" class="btn btn-gold btn-lg">Contact Us</a>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
</section>

<!-- Featured Rooms -->
<section id="rooms" class="py-5">
    <div class="container">
        <h2 class="fw-bold mb-4">Featured Rooms</h2>
        <div class="row">
            <?php foreach(availableRooms($pdo) as $room): ?>
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm h-100">
                        <img src="<?= $room['thumbnail'] ? BASE_URL . $room['thumbnail'] : 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=640&q=80' ?>" class="card-img-top" alt="<?= htmlspecialchars($room['title']) ?>">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($room['title']) ?></h5>
                            <p class="text-muted mb-2"><?= htmlspecialchars(substr($room['description'],0,120)) ?>...</p>
                            <p class="fw-bold mb-2"><?= formatMoney($room['price']) ?> / night</p>
                            <a href="<?= BASE_URL ?>room.php?id=<?= $room['id'] ?>" class="btn btn-outline-dark btn-sm">View</a>
                            <a href="<?= BASE_URL ?>reserve.php?room_id=<?= $room['id'] ?>" class="btn btn-gold btn-sm ms-2">Reserve</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- About & Services -->
<section id="about" class="py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="fw-bold">About Admiraty Hotel</h2>
                <p class="text-muted">Admiraty Hotel offers a unique blend of luxury, comfort, and impeccable service. Our rooms are designed to provide the optimal restful experience.</p>
                <ul class="list-unstyled">
                    <li><i class="fas fa-check-circle text-gold me-2"></i>Free Wi-Fi</li>
                    <li><i class="fas fa-check-circle text-gold me-2"></i>Airport transfer</li>
                    <li><i class="fas fa-check-circle text-gold me-2"></i>24/7 concierge</li>
                </ul>
            </div>
            <div class="col-md-6 text-center">
                <img src="https://images.unsplash.com/photo-1494526585095-c41746248156?auto=format&fit=crop&w=900&q=80" class="img-fluid rounded-4 shadow-sm" alt="About">
            </div>
        </div>
    </div>
</section>

<!-- Services -->
<section id="services" class="py-5">
    <div class="container">
        <h2 class="fw-bold mb-4">Our Services</h2>
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="service-card p-4 rounded-4 shadow-sm">
                    <i class="fas fa-utensils fa-2x text-gold mb-3"></i>
                    <h5>Fine Dining</h5>
                    <p class="text-muted small">World-class cuisine served in an elegant atmosphere.</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="service-card p-4 rounded-4 shadow-sm">
                    <i class="fas fa-spa fa-2x text-gold mb-3"></i>
                    <h5>Spa & Wellness</h5>
                    <p class="text-muted small">Relax and rejuvenate with professional treatments.</p>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="service-card p-4 rounded-4 shadow-sm">
                    <i class="fas fa-swimming-pool fa-2x text-gold mb-3"></i>
                    <h5>Swimming Pool</h5>
                    <p class="text-muted small">Indoor heated pool with private cabanas.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Reviews & Gallery -->
<section id="reviews" class="py-5 bg-light">
    <?php
    ensureReviewTables($pdo);
    $stmt = $pdo->query('SELECT r.*, u.name AS user_name FROM reviews r LEFT JOIN users u ON u.id = r.user_id WHERE r.parent_id IS NULL ORDER BY r.created_at DESC');
    $reviews = $stmt->fetchAll();
    $stmt = $pdo->query('SELECT r.*, u.name AS user_name FROM reviews r LEFT JOIN users u ON u.id = r.user_id WHERE r.parent_id IS NOT NULL ORDER BY r.created_at ASC');
    $replies = $stmt->fetchAll();
    $replyMap = [];
    foreach ($replies as $reply) {
        $replyMap[$reply['parent_id']][] = $reply;
    }
    $likedIds = [];
    if (!empty($_SESSION['user_id'])) {
        $stmt = $pdo->prepare('SELECT review_id FROM review_likes WHERE user_id = ?');
        $stmt->execute([$_SESSION['user_id']]);
        while ($row = $stmt->fetch()) {
            $likedIds[] = $row['review_id'];
        }
    }
    ?>
    <div class="container">
        <h2 class="fw-bold mb-4">Guest Reviews</h2>
        <?php if (empty($_SESSION['user_id'])): ?>
            <div class="alert alert-info">Please <a href="<?= BASE_URL ?>login.php">log in</a> to post, reply, or like reviews.</div>
        <?php endif; ?>

        <div class="mb-4">
            <form id="reviewForm" method="post" action="review_submit.php">
                <input type="hidden" name="parent_id" value="">
                <div class="row g-2">
                    <div class="col-12">
                        <textarea name="message" class="form-control" rows="3" placeholder="Share your experience" required></textarea>
                    </div>
                    <div class="col-md-3">
                        <button class="btn btn-gold" type="submit">Post Review</button>
                    </div>
                </div>
            </form>
        </div>

        <?php if (empty($reviews)): ?>
            <div class="alert alert-secondary">No reviews yet. Be the first to share your experience.</div>
        <?php endif; ?>

        <?php foreach ($reviews as $review): ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <strong><?= htmlspecialchars($review['user_name'] ?: 'Guest') ?></strong>
                            <div class="small text-muted"><?= date('Y-m-d H:i', strtotime($review['created_at'])) ?></div>
                        </div>
                        <button class="btn btn-sm btn-outline-primary review-like-btn<?= in_array($review['id'], $likedIds) ? ' liked' : '' ?>" type="button" data-review-id="<?= htmlspecialchars($review['id']) ?>">
                            <i class="fa fa-thumbs-up"></i> <span class="like-count"><?= htmlspecialchars($review['likes_count']) ?></span>
                        </button>
                    </div>
                    <p class="mt-3 mb-2"><?= nl2br(htmlspecialchars($review['message'])) ?></p>
                    <div>
                        <button class="btn btn-sm btn-link review-reply-toggle" type="button" data-review-id="<?= htmlspecialchars($review['id']) ?>">Reply</button>
                    </div>
                    <div class="reply-form-container mt-3" id="reply-form-<?= htmlspecialchars($review['id']) ?>" style="display:none;">
                        <form class="replyForm" method="post" action="review_submit.php">
                            <input type="hidden" name="parent_id" value="<?= htmlspecialchars($review['id']) ?>">
                            <div class="mb-2">
                                <textarea name="message" class="form-control" rows="2" placeholder="Write a reply" required></textarea>
                            </div>
                            <button class="btn btn-sm btn-gold">Submit Reply</button>
                        </form>
                    </div>
                    <?php if (!empty($replyMap[$review['id']])): ?>
                        <div class="mt-4 ps-4 border-start">
                            <?php foreach ($replyMap[$review['id']] as $reply): ?>
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong><?= htmlspecialchars($reply['user_name'] ?: 'Guest') ?></strong>
                                            <div class="small text-muted"><?= date('Y-m-d H:i', strtotime($reply['created_at'])) ?></div>
                                        </div>
                                        <button class="btn btn-sm btn-outline-primary review-like-btn<?= in_array($reply['id'], $likedIds) ? ' liked' : '' ?>" type="button" data-review-id="<?= htmlspecialchars($reply['id']) ?>">
                                            <i class="fa fa-thumbs-up"></i> <span class="like-count"><?= htmlspecialchars($reply['likes_count']) ?></span>
                                        </button>
                                    </div>
                                    <p class="mt-2 mb-0"><?= nl2br(htmlspecialchars($reply['message'])) ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>

        <h2 class="fw-bold mt-5 mb-4">Gallery</h2>
        <div class="row gx-2">
            <?php foreach(fetchGallery($pdo) as $g): ?>
                <div class="col-6 col-md-3 mb-2">
                    <img src="<?= $g['image_path'] ? BASE_URL . $g['image_path'] : 'https://images.unsplash.com/photo-1505693416388-ac5ce068fe85?auto=format&fit=crop&w=800&q=80' ?>" class="img-fluid rounded-3 shadow-sm" alt="gallery">
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Contact -->
<section id="contact" class="py-5">
    <div class="container">
        <h2 class="fw-bold mb-4">Contact Us</h2>
        <div class="row">
            <div class="col-md-6">
                <form id="contactForm" action="contact_submit.php" method="post">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea name="message" class="form-control" rows="5" required></textarea>
                    </div>
                    <button class="btn btn-gold">Send Message</button>
                </form>
            </div>
            <div class="col-md-6">
                <h5>Hotel Information</h5>
                <p class="text-muted">123 Luxury Lane, Paradise City</p>
                <div class="map-responsive">
                    <iframe src="https://www.google.com/maps/embed?..." width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
