<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// admin check (ila kant lpage dyal admin user)
$current_page = basename($_SERVER['PHP_SELF']);
if (strpos($current_page, 'admin') !== false && (!isset($_SESSION['is_admin']) || !$_SESSION['is_admin'])) {
    header("Location: dashboard.php");
    exit;
}
?>