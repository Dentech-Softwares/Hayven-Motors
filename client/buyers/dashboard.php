<?php
require_once '../../includes/auth.php';
requireRole('buyer');

$buyer_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("
    SELECT m.*, c.title as car_title, c.car_code, c.id as car_id, u.name as seller_name
    FROM messages m
    JOIN cars c ON m.car_id = c.id
    JOIN users u ON m.receiver_id = u.id
    WHERE m.sender_id = ?
    ORDER BY m.created_at DESC
");
$stmt->execute([$buyer_id]);
$enquiries = $stmt->fetchAll();

require_once '../../includes/header.php';
?>

<div class="container" style="margin-top: 2rem;">
    <h2 style="margin-bottom: 2rem;">My Enquiries</h2>

    <div class="card" style="padding: 1.5rem;">
        <?php foreach ($enquiries as $enq): ?>
            <div style="border-bottom: 1px solid var(--border); padding: 1.5rem 0; display: flex; flex-direction: column; gap: 0.5rem;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                    <div>
                        <span style="font-weight: 700; color: var(--primary);"><?php echo $enq['car_title']; ?> (<?php echo $enq['car_code']; ?>)</span>
                        <div style="font-size: 0.85rem; color: var(--text-light); margin-top: 0.25rem;">
                            Seller: <?php echo $enq['seller_name']; ?>
                        </div>
                    </div>
                    <div style="text-align: right;">
                        <span style="font-size: 0.8rem; color: var(--text-light);"><?php echo date('M d, H:i', strtotime($enq['created_at'])); ?></span>
                    </div>
                </div>
                <div style="margin-top: 0.5rem; font-size: 0.95rem; background: var(--bg); padding: 1rem; border-radius: 0.5rem;">
                    <strong>My message:</strong><br>
                    <?php echo nl2br($enq['message']); ?>
                </div>
                <div style="margin-top: 0.5rem; display: flex; gap: 1rem; align-items: center;">
                    <a href="../../car_details.php?id=<?php echo $enq['car_id']; ?>" class="btn btn-outline" style="padding: 0.4rem 0.75rem; font-size: 0.8rem;">View Car</a>
                    <a href="../../messaging/messages.php" class="btn btn-primary" style="padding: 0.4rem 0.75rem; font-size: 0.8rem;">View Inbox</a>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($enquiries)): ?>
            <div style="padding: 3rem; text-align: center; color: var(--text-light);">
                <i class="fas fa-envelope-open" style="font-size: 3rem; color: var(--border); margin-bottom: 1rem;"></i>
                <p>You haven't sent any enquiries yet.</p>
                <a href="../../index.php" class="btn btn-primary" style="margin-top: 1rem;">Browse Cars</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>
