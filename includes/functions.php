<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function hasRole($roles) {
    if (!isLoggedIn()) return false;
    if (is_array($roles)) {
        return in_array($_SESSION['role'], $roles);
    }
    return $_SESSION['role'] === $roles;
}

function requireRole($roles) {
    if (!hasRole($roles)) {
        header("Location: ../auth/login.php");
        exit();
    }
}

function formatPrice($price) {
    return "KSh " . number_format($price, 0, '.', ',');
}

function getUnreadMessagesCount($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM messages WHERE receiver_id = ? AND is_read = 0");
    $stmt->execute([$user_id]);
    return $stmt->fetchColumn();
}

function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function getBaseUrl() {
    return "http://" . $_SERVER['HTTP_HOST'] . "/hayven_motors/";
}

function redirect($path) {
    header("Location: " . getBaseUrl() . $path);
    exit();
}
?>
