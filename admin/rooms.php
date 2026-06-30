<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$rooms = $pdo->query('SELECT * FROM rooms ORDER BY created_at DESC')->fetchAll();
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Manage Rooms</h3>
        <a href="<?= BASE_URL ?>admin/room_add.php" class="btn btn-gold">Add New Room</a>
    </div>
    <div class="card p-3 shadow-sm">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Thumbnail</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Available</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($rooms as $r): ?>
                    <tr>
                        <td><?= $r['id'] ?></td>
                        <td><img src="<?= $r['thumbnail'] ? BASE_URL . $r['thumbnail'] : 'https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?auto=format&fit=crop&w=640&q=80' ?>" width="80" height="50" style="object-fit:cover;border-radius:6px"></td>
                        <td><?= htmlspecialchars($r['title']) ?></td>
                        <td><?= htmlspecialchars($r['category']) ?></td>
                        <td><?= formatMoney($r['price']) ?></td>
                        <td><?= $r['availability'] ? '<span class="badge bg-success">Yes</span>' : '<span class="badge bg-danger">No</span>' ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>admin/room_edit.php?id=<?= $r['id'] ?>" class="btn btn-sm btn-outline-dark">Edit</a>
                            <form action="<?= BASE_URL ?>admin/room_delete.php" method="post" style="display:inline-block" onsubmit="return confirm('Delete this room?');">
                                <input type="hidden" name="id" value="<?= $r['id'] ?>">
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
