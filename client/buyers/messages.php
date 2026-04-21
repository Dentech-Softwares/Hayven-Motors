<?php
require_once '../../includes/auth.php';
requireRole(['buyer', 'seller']);
header("Location: ../../messaging/messages.php");
exit();
?>
