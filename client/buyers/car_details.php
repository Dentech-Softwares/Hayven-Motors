<?php
require_once '../../includes/auth.php';
requireRole('buyer');
if (isset($_GET['id'])) {
    header("Location: ../../car_details.php?id=" . $_GET['id']);
} else {
    header("Location: ../../index.php");
}
exit();
?>
