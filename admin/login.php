<?php
session_start();

// Automatically set admin session
$_SESSION['admin'] = "admin@example.com";

// Redirect directly to dashboard
header("Location: dashboard.php");
exit();
?>