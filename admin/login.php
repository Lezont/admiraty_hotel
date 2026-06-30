<?php
require_once __DIR__ . '/../config/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user = sanitize($_POST['username']);
    $pass = $_POST['password'];
    $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = ? LIMIT 1');
    $stmt->execute([$user]);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify($pass, $admin['password'])) {
        // generate one-time code and require 2FA
        $code = str_pad((string)random_int(100000,999999),6,'0',STR_PAD_LEFT);
        $expires = date('Y-m-d H:i:s', time() + 300); // 5 minutes
        $pdo->prepare("CREATE TABLE IF NOT EXISTS admin_2fa (
            id INT AUTO_INCREMENT PRIMARY KEY,
            admin_id INT NOT NULL,
            code VARCHAR(16) NOT NULL,
            expires_at DATETIME NOT NULL,
            created_at DATETIME,
            FOREIGN KEY (admin_id) REFERENCES admins(id) ON DELETE CASCADE
        ) ENGINE=InnoDB;")->execute();
        $stmt = $pdo->prepare('INSERT INTO admin_2fa (admin_id, code, expires_at, created_at) VALUES (?,?,?,NOW())');
        $stmt->execute([$admin['id'],$code,$expires]);
        // store temp id and redirect to 2fa page
        $_SESSION['temp_admin_id'] = $admin['id'];
        header('Location: ' . BASE_URL . 'admin/2fa.php');
        exit;
    }

    $error = 'Invalid login';
}
?>
<?php include __DIR__ . '/../includes/header.php'; ?>
<?php include __DIR__ . '/../includes/navbar.php'; ?>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-body p-4">
                    <h3>Admin Login</h3>
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    <form method="post">
                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button class="btn btn-gold">Login</button>
                    </form>
                    <p class="small text-muted mt-3">Default admin credentials: <strong>admin / admin123</strong></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>