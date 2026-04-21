<?php
require_once '../../includes/auth.php';
requireRole('seller');
header("Location: dashboard.php");
exit();
?>
