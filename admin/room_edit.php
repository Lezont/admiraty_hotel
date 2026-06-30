<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare('SELECT * FROM rooms WHERE id = ? LIMIT 1');
$stmt->execute([$id]);
$room = $stmt->fetch();
if (!$room) {
    header('Location: ' . BASE_URL . 'admin/rooms.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $price = (float)$_POST['price'];
    $category = sanitize($_POST['category']);
    $availability = isset($_POST['availability']) ? 1 : 0;

    // Handle new thumbnail
    $thumbnailPath = $room['thumbnail'];
    if (!empty($_FILES['thumbnail']['name'])) {
        $allowed = ['image/jpeg','image/png','image/webp'];
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES['thumbnail']['tmp_name']);
        finfo_close($finfo);
        if (!in_array($mime, $allowed)) {
            $error = 'Invalid image type.';
        } elseif ($_FILES['thumbnail']['size'] > 2 * 1024 * 1024) {
            $error = 'File too large (max 2MB)';
        } else {
            $ext = pathinfo($_FILES['thumbnail']['name'], PATHINFO_EXTENSION);
            $newName = 'uploads/rooms/' . time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
            if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], __DIR__ . '/../' . $newName)) {
                // delete old
                if ($room['thumbnail'] && file_exists(__DIR__ . '/../' . $room['thumbnail'])) {
                    @unlink(__DIR__ . '/../' . $room['thumbnail']);
                }
                $thumbnailPath = $newName;
            } else {
                $error = 'Failed to move uploaded file.';
            }
        }
    }

    if (empty($error)) {
        $stmt = $pdo->prepare('UPDATE rooms SET title=?,description=?,thumbnail=?,price=?,availability=?,category=?,updated_at=NOW() WHERE id=?');
        $stmt->execute([$title,$description,$thumbnailPath,$price,$availability,$category,$id]);
        // insert into room_images
        if ($thumbnailPath) {
            $stmt = $pdo->prepare('INSERT INTO room_images (room_id,image_path,created_at) VALUES (?,?,NOW())');
            $stmt->execute([$id,$thumbnailPath]);
        }
        flash('success','Room updated');
        header('Location: ' . BASE_URL . 'admin/rooms.php');
        exit;
    }
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container py-5">
    <h3>Edit Room</h3>
    <div class="card p-4 shadow-sm">
        <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
        <form method="post" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" required value="<?= htmlspecialchars($room['title']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="5"><?= htmlspecialchars($room['description']) ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">Category</label>
                <input type="text" name="category" class="form-control" value="<?= htmlspecialchars($room['category']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Price (XAF)</label>
                <input type="number" step="0.01" name="price" class="form-control" required value="<?= htmlspecialchars($room['price']) ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Current Thumbnail</label><br>
                <img src="<?= $room['thumbnail'] ? BASE_URL . $room['thumbnail'] : 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=640&q=80' ?>" width="180" class="rounded-2 mb-2" alt="thumb">
                <input type="file" name="thumbnail" accept="image/*" class="form-control">
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" name="availability" class="form-check-input" id="avail" <?= $room['availability'] ? 'checked' : '' ?> >
                <label class="form-check-label" for="avail">Available</label>
            </div>
            <button class="btn btn-gold">Save Changes</button>
            <a href="<?= BASE_URL ?>admin/rooms.php" class="btn btn-link">Back</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
