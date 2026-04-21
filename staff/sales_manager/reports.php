<?php
require_once '../../includes/auth.php';
requireRole(['admin', 'sales_manager']);
header("Location: dashboard.php");
exit();
?>
