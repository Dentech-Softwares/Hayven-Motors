<?php
require_once '../includes/auth.php';

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'];

// If Admin or Support, they can see ALL messages
if (hasRole(['admin', 'support'])) {
    $stmt = $pdo->prepare("
        SELECT m.*, 
               s.name as sender_name, r.name as receiver_name,
               c.title as car_title, c.car_code
        FROM messages m
        JOIN users s ON m.sender_id = s.id
        JOIN users r ON m.receiver_id = r.id
        LEFT JOIN cars c ON m.car_id = c.id
        ORDER BY m.created_at DESC
    ");
    $stmt->execute();
} else {
    // Other roles see only their messages (sent or received)
    $stmt = $pdo->prepare("
        SELECT m.*, 
               s.name as sender_name, r.name as receiver_name,
               c.title as car_title, c.car_code
        FROM messages m
        JOIN users s ON m.sender_id = s.id
        JOIN users r ON m.receiver_id = r.id
        LEFT JOIN cars c ON m.car_id = c.id
        WHERE m.sender_id = ? OR m.receiver_id = ?
        ORDER BY m.created_at DESC
    ");
    $stmt->execute([$user_id, $user_id]);
}

$messages = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="container" style="margin-top: 2rem;">
    <h2 style="margin-bottom: 2rem;">Messages</h2>

    <div class="card" style="padding: 1.5rem;">
        <?php foreach ($messages as $msg): ?>
            <?php 
                $is_mine = ($msg['sender_id'] == $user_id);
                $is_unread = (!$msg['is_read'] && $msg['receiver_id'] == $user_id);
            ?>
            <div style="border-bottom: 1px solid var(--border); padding: 1.5rem 0; display: flex; flex-direction: column; gap: 0.5rem; <?php if ($is_unread) echo 'background-color: #f0f7ff; margin-left: -1.5rem; margin-right: -1.5rem; padding-left: 1.5rem; padding-right: 1.5rem;'; ?>">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <span style="font-weight: 700;"><?php echo $msg['sender_name']; ?></span> 
                        <span style="color: var(--text-light); font-size: 0.85rem;">to <?php echo $msg['receiver_name']; ?></span>
                        <?php if ($msg['car_title']): ?>
                            <div style="font-size: 0.85rem; color: var(--primary); margin-top: 0.25rem;">
                                Re: <?php echo $msg['car_title']; ?> (<?php echo $msg['car_code']; ?>)
                            </div>
                        <?php endif; ?>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-size: 0.8rem; color: var(--text-light);"><?php echo date('M d, H:i', strtotime($msg['created_at'])); ?></span>
                        <?php if ($is_unread): ?>
                            <span class="badge badge-danger" style="display: block; margin-top: 0.25rem;">Unread</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div style="margin-top: 0.5rem; font-size: 0.95rem;">
                    <?php echo nl2br($msg['message']); ?>
                </div>
                <div style="margin-top: 0.5rem; display: flex; gap: 1rem; align-items: center;">
                    <?php if (!$is_mine): ?>
                        <a href="reply.php?to=<?php echo $msg['sender_id']; ?>&car=<?php echo $msg['car_id']; ?>" class="btn btn-primary" style="padding: 0.4rem 0.75rem; font-size: 0.8rem;">Reply</a>
                        <?php if ($is_unread): ?>
                            <a href="mark_read.php?id=<?php echo $msg['id']; ?>" class="btn btn-outline" style="padding: 0.4rem 0.75rem; font-size: 0.8rem;">Mark Read</a>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($messages)): ?>
            <div style="padding: 3rem; text-align: center; color: var(--text-light);">No messages found.</div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
