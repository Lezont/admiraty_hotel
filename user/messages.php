<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_login();

$user_id = $_SESSION['user_id'];

ensureMessagesTable($pdo);

// fetch last 50 messages between this user and admin
$stmt = $pdo->prepare("SELECT * FROM messages WHERE (sender = 'user' AND sender_id = ?) OR (receiver = 'user' AND receiver_id = ?) ORDER BY created_at DESC LIMIT 50");
$stmt->execute([$user_id, $user_id]);
$messages = array_reverse($stmt->fetchAll());

// mark unread messages sent to user as read
$mark = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE receiver = 'user' AND receiver_id = ? AND is_read = 0");
$mark->execute([$user_id]);

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container py-4">
    <h3>Messages</h3>
    <div class="card p-3">
        <div id="chatWindow" style="height:400px;overflow:auto;border:1px solid #eaeaea;padding:10px;">
            <?php foreach ($messages as $m): ?>
                <div style="margin-bottom:8px;">
                    <strong><?= htmlspecialchars($m['sender'] === 'user' ? 'You' : 'Admin') ?></strong>
                    <div><?= nl2br(htmlspecialchars($m['message'])) ?></div>
                    <small class="text-muted"><?= date('Y-m-d H:i', strtotime($m['created_at'])) ?></small>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="mt-3">
            <form id="sendMsgForm" method="post" action="<?= BASE_URL ?>user/send_message.php">
                <div class="input-group">
                    <input type="text" name="message" class="form-control" placeholder="Type your message..." required>
                    <button class="btn btn-primary">Send</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
