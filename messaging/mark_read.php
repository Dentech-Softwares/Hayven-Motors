<?php
require_once '../includes/auth.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ? AND receiver_id = ?");
    $stmt->execute([$id, $_SESSION['user_id']]);
}

header("Location: messages.php");
exit();
?>
