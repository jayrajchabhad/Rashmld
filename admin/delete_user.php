<?php
session_start();
require __DIR__ . '/../db.php'; 

// Check for Admin Session
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Check for User ID
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $user_id = intval($_GET['id']);

    // Prepared Statement for Safety
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    
    if ($stmt->execute()) {
        header("Location: users.php?status=deleted");
    } else {
        header("Location: users.php?status=error");
    }
    
    $stmt->close();
} else {
    header("Location: users.php");
}

$conn->close();
exit;