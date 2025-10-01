<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Redirect authenticated users to dashboard
header('Location: dashboard.php');
exit();
?>
