<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    if ($id) {
        // delete images
        $stmt = $pdo->prepare('SELECT thumbnail FROM rooms WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $r = $stmt->fetch();
        if ($r && $r['thumbnail'] && file_exists(__DIR__ . '/../' . $r['thumbnail'])) {
            @unlink(__DIR__ . '/../' . $r['thumbnail']);
        }
        // delete room images
        $stmt = $pdo->prepare('SELECT image_path FROM room_images WHERE room_id = ?');
        $stmt->execute([$id]);
        $imgs = $stmt->fetchAll();
        foreach($imgs as $im) {
            if ($im['image_path'] && file_exists(__DIR__ . '/../' . $im['image_path'])) {
                @unlink(__DIR__ . '/../' . $im['image_path']);
            }
        }
        // delete room (cascade will remove room_images)
        $stmt = $pdo->prepare('DELETE FROM rooms WHERE id = ?');
        $stmt->execute([$id]);
        flash('success','Room deleted');
    }
}
header('Location: ' . BASE_URL . 'admin/rooms.php');
exit;
?>
