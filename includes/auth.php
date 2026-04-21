<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';

// This file is meant to be included in protected pages
if (!isLoggedIn()) {
    header("Location: " . getBaseUrl() . "auth/login.php");
    exit();
}
?>
