<?php
require_once '../../includes/auth.php';
requireRole('buyer');
header("Location: ../../index.php");
exit();
?>
