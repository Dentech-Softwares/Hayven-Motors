<?php
require_once '../../includes/auth.php';
requireRole('seller');
header("Location: ../../staff/inventory_manager/add_car.php");
exit();
?>
