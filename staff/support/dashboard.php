<?php
require_once '../../includes/auth.php';
requireRole(['admin', 'support']);

// Support role's primary function is messaging
header("Location: ../../messaging/messages.php");
exit();
?>
