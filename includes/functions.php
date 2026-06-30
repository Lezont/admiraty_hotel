<?php
require_once __DIR__ . '/../config/config.php';

function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function validatePhone($phone) {
    return preg_match('/^[0-9 +]{7,20}$/', $phone);
}

function redirect($url) {
    header('Location: ' . BASE_URL . $url);
    exit;
}

function generateToken($length = 64) {
    return bin2hex(random_bytes((int) ($length / 2)));
}

function badgeStatus($status) {
    $map = [
        'pending' => 'badge bg-warning',
        'confirmed' => 'badge bg-success',
        'cancelled' => 'badge bg-danger',
        'paid' => 'badge bg-primary',
    ];
    return $map[$status] ?? 'badge bg-secondary';
}

function countTable($pdo, $table) {
    $stmt = $pdo->query("SELECT COUNT(*) AS total FROM $table");
    return $stmt->fetchColumn();
}

function formatMoney($amount) {
    return 'XAF ' . number_format($amount, 2);
}

function ensureReviewTables($pdo) {
    $pdo->exec("CREATE TABLE IF NOT EXISTS reviews (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT DEFAULT NULL,
        username VARCHAR(150) DEFAULT NULL,
        message TEXT NOT NULL,
        parent_id INT DEFAULT NULL,
        likes_count INT DEFAULT 0,
        created_at DATETIME,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
        FOREIGN KEY (parent_id) REFERENCES reviews(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;");

    $pdo->exec("CREATE TABLE IF NOT EXISTS review_likes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        review_id INT NOT NULL,
        user_id INT NOT NULL,
        created_at DATETIME,
        UNIQUE KEY review_user_unique (review_id, user_id),
        FOREIGN KEY (review_id) REFERENCES reviews(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;");
}

function availableRooms($pdo) {
    $stmt = $pdo->query('SELECT * FROM rooms WHERE availability = 1 ORDER BY created_at DESC');
    return $stmt->fetchAll();
}

function fetchTestimonials($pdo) {
    $stmt = $pdo->query('SELECT * FROM testimonials ORDER BY id DESC LIMIT 6');
    return $stmt->fetchAll();
}

function fetchGallery($pdo) {
    $stmt = $pdo->query('SELECT image_path FROM room_images ORDER BY id DESC LIMIT 8');
    return $stmt->fetchAll();
}

function ensureMessagesTable($pdo) {
    $pdo->exec("CREATE TABLE IF NOT EXISTS messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        sender VARCHAR(50) NOT NULL,
        sender_id INT DEFAULT NULL,
        receiver VARCHAR(50) NOT NULL,
        receiver_id INT DEFAULT NULL,
        message TEXT NOT NULL,
        is_read TINYINT(1) DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;");
}

function getUnreadCount($pdo, $role = 'user', $id = null) {
    try {
        if ($role === 'user' && $id) {
            $stmt = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE receiver = 'user' AND receiver_id = ? AND is_read = 0");
            $stmt->execute([$id]);
            return (int) $stmt->fetchColumn();
        }
        if ($role === 'admin') {
            $stmt = $pdo->query("SELECT COUNT(*) FROM messages WHERE receiver = 'admin' AND is_read = 0");
            return (int) $stmt->fetchColumn();
        }
    } catch (PDOException $e) {
        // Table missing or other DB error, return zero to avoid breaking pages
        return 0;
    }
    return 0;
}
?>