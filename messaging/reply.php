<?php
require_once '../includes/auth.php';

$to_user_id = (int)$_GET['to'];
$car_id = isset($_GET['car']) ? (int)$_GET['car'] : null;

// Get receiver details
$stmt = $pdo->prepare("SELECT name FROM users WHERE id = ?");
$stmt->execute([$to_user_id]);
$receiver = $stmt->fetch();

if (!$receiver) redirect('messaging/messages.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = sanitizeInput($_POST['message']);
    $sender_id = $_SESSION['user_id'];

    if (!empty($message)) {
        $stmt = $pdo->prepare("INSERT INTO messages (sender_id, receiver_id, car_id, message) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$sender_id, $to_user_id, $car_id, $message])) {
            header("Location: messages.php?success=replied");
            exit();
        }
    }
}

require_once '../includes/header.php';
?>

<div class="container" style="max-width: 600px; margin-top: 4rem;">
    <div class="card" style="padding: 2rem;">
        <h2 style="margin-bottom: 2rem;">Reply to <?php echo $receiver['name']; ?></h2>
        
        <form method="POST" action="">
            <div style="margin-bottom: 1.5rem;">
                <label style="display: block; margin-bottom: 0.5rem; font-weight: 500;">Your Message</label>
                <textarea name="message" rows="6" required style="width: 100%; padding: 0.75rem; border: 1px solid var(--border); border-radius: 0.5rem;"></textarea>
            </div>
            <div style="display: flex; gap: 1rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center; padding: 0.75rem;">Send Reply</button>
                <a href="messages.php" class="btn btn-outline" style="flex: 1; justify-content: center; padding: 0.75rem;">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
