<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_admin();

ensureMessagesTable($pdo);
// fetch latest 100 messages
$stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC LIMIT 100");
$messages = array_reverse($stmt->fetchAll());

include __DIR__ . '/../includes/header.php';
include __DIR__ . '/../includes/navbar.php';
?>
<div class="container py-4">
    <h3>Admin Messages</h3>
    <div class="card p-3">
        <div id="chatWindow" style="height:500px;overflow:auto;border:1px solid #eaeaea;padding:10px;">
            <?php foreach ($messages as $m): ?>
                <div style="margin-bottom:8px;">
                    <strong><?= htmlspecialchars(ucfirst($m['sender'])) ?><?= $m['sender_id'] ? ' (ID: '.htmlspecialchars($m['sender_id']).')' : '' ?></strong>
                    <div><?= nl2br(htmlspecialchars($m['message'])) ?></div>
                    <small class="text-muted"><?= date('Y-m-d H:i', strtotime($m['created_at'])) ?></small>
                    <?php if ($m['receiver'] === 'user' && !$m['is_read']): ?>
                        <form method="post" style="display:inline-block;margin-left:10px;" action="<?= BASE_URL ?>admin/mark_read.php">
                            <input type="hidden" name="message_id" value="<?= htmlspecialchars($m['id']) ?>">
                            <button class="btn btn-sm btn-outline-success">Mark Read</button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="mt-3">
            <form id="adminSendForm" method="post" action="<?= BASE_URL ?>admin/send_message.php">
                <div class="input-group">
                    <input type="text" name="message" class="form-control" placeholder="Type a message to users..." required>
                    <button class="btn btn-primary">Send</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
