<?php
require_once '../includes/auth.php';
requireRole(['admin', 'support']);
header("Location: ../messaging/messages.php");
exit();
?>
