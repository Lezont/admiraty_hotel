<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

ensureReviewTables($pdo);

if (empty($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Please log in to like reviews.']);
    exit;
}

$review_id = isset($_POST['review_id']) ? (int)$_POST['review_id'] : 0;
if ($review_id <= 0) {
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode(['status' => 'error', 'message' => 'Invalid review']);
    exit;
}

$stmt = $pdo->prepare('SELECT id FROM review_likes WHERE review_id = ? AND user_id = ? LIMIT 1');
$stmt->execute([$review_id, $_SESSION['user_id']]);
$existing = $stmt->fetch();

if ($existing) {
    $pdo->prepare('DELETE FROM review_likes WHERE id = ?')->execute([$existing['id']]);
    $pdo->prepare('UPDATE reviews SET likes_count = GREATEST(likes_count - 1, 0) WHERE id = ?')->execute([$review_id]);
    $liked = false;
} else {
    $pdo->prepare('INSERT INTO review_likes (review_id, user_id, created_at) VALUES (?,?,NOW())')->execute([$review_id, $_SESSION['user_id']]);
    $pdo->prepare('UPDATE reviews SET likes_count = likes_count + 1 WHERE id = ?')->execute([$review_id]);
    $liked = true;
}

$stmt = $pdo->prepare('SELECT likes_count FROM reviews WHERE id = ? LIMIT 1');
$stmt->execute([$review_id]);
$review = $stmt->fetch();

header('Content-Type: application/json');
echo json_encode(['status' => 'ok', 'liked' => $liked, 'likes_count' => $review['likes_count'] ?? 0]);
exit;
