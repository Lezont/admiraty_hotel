<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $name = sanitize($_POST['name']);
    $pass = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || empty($name) || strlen($pass) < 6) {
        $error = 'Please provide valid name, email and password (min 6 chars).';
    } else {
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO admins (username,password,name,created_at) VALUES (?,?,?,NOW())');
        try {
            $stmt->execute([$email,$hash,$name]);
            header('Location: ' . BASE_URL . 'admin/dashboard.php');
            exit;
        } catch (PDOException $e) {
            $error = 'Failed to create admin: ' . $e->getMessage();
        }
    }
}

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container py-5">
    <h3>Create Admin</h3>
    <?php if (!empty($error)): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post">
        <div class="mb-3"><label>Name</label><input type="text" name="name" class="form-control" required></div>
        <div class="mb-3"><label>Email (will be username)</label><input type="email" name="email" class="form-control" required></div>
        <div class="mb-3"><label>Password</label><input type="password" name="password" class="form-control" required></div>
        <button class="btn btn-gold">Create Admin</button>
    </form>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
