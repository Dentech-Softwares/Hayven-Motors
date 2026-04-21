<?php
require_once '../../includes/auth.php';
requireRole(['admin', 'inventory_manager']);
header("Location: dashboard.php");
exit();
?>
