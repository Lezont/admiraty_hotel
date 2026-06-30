<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/includes/functions.php';

$error = null;
$success = null;
$resetLink = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $stmt = $pdo->prepare('SELECT id, name FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        $token = generateToken(64);
        $expiresAt = (new DateTime('+1 hour'))->format('Y-m-d H:i:s');

        $delete = $pdo->prepare('DELETE FROM password_resets WHERE user_id = ?');
        $delete->execute([$user['id']]);

        $insert = $pdo->prepare('INSERT INTO password_resets (user_id, token, expires_at, created_at) VALUES (?, ?, ?, NOW())');
        $insert->execute([$user['id'], $token, $expiresAt]);

        $resetLink = BASE_URL . 'reset_password.php?token=' . urlencode($token);
        $success = 'A password reset link has been generated. Use the link below to reset your password. It expires in one hour.';
    } else {
        $error = 'No account found with that email address.';
    }
}
?>
<?php include __DIR__ . '/includes/header.php'; ?>
<?php include __DIR__ . '/includes/navbar.php'; ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm p-4">
                <h3>Forgot Password</h3>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <button class="btn btn-gold">Send Reset Link</button>
                </form>

                <?php if (!empty($resetLink)): ?>
                    <div class="mt-4">
                        <p class="small text-muted mb-2">Reset URL:</p>
                        <a href="<?= htmlspecialchars($resetLink) ?>"><?= htmlspecialchars($resetLink) ?></a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>