<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';

// Expect session temp_admin_id set by login.php
if (empty($_SESSION['temp_admin_id'])) {
    header('Location: ' . BASE_URL . 'admin/login.php');
    exit;
}

$admin_id = (int)$_SESSION['temp_admin_id'];

// ensure admin_2fa table exists
$pdo->exec("CREATE TABLE IF NOT EXISTS admin_2fa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    admin_id INT NOT NULL,
    code VARCHAR(16) NOT NULL,
    expires_at DATETIME NOT NULL,
    created_at DATETIME,
    FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE CASCADE
) ENGINE=InnoDB;");

// fetch latest code for display (for demo only)
$stmt = $pdo->prepare('SELECT code, expires_at FROM admin_2fa WHERE admin_id = ? ORDER BY id DESC LIMIT 1');
$stmt->execute([$admin_id]);
$last = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = sanitize($_POST['code'] ?? '');
    $stmt = $pdo->prepare('SELECT * FROM admin_2fa WHERE admin_id = ? AND code = ? ORDER BY id DESC LIMIT 1');
    $stmt->execute([$admin_id, $code]);
    $row = $stmt->fetch();
    if ($row && strtotime($row['expires_at']) >= time()) {
        // success
        $stmt = $pdo->prepare('SELECT * FROM admins WHERE id = ? LIMIT 1');
        $stmt->execute([$admin_id]);
        $admin = $stmt->fetch();
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_name'] = $admin['name'];
        unset($_SESSION['temp_admin_id']);
        // remove used code
        $pdo->prepare('DELETE FROM admin_2fa WHERE id = ?')->execute([$row['id']]);
        header('Location: ' . BASE_URL . 'admin/dashboard.php');
        exit;
    }
    $error = 'Invalid or expired code';
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm p-4">
                <h4>Two-step verification</h4>
                <p class="small text-muted">Enter the one-time code sent to your device. (In this demo the code is shown below.)</p>
                <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
                <form method="post">
                    <div class="mb-3">
                        <label>Code</label>
                        <input type="text" name="code" class="form-control" required>
                    </div>
                    <button class="btn btn-gold">Verify</button>
                </form>
                <?php if ($last): ?>
                    <div class="mt-3 small text-muted">Demo code: <strong><?= htmlspecialchars($last['code']) ?></strong> (expires <?= htmlspecialchars($last['expires_at']) ?>)</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
