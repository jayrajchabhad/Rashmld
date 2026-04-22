<?php
session_start();
require 'db.php';

// Login check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: my_orders.php");
    exit;
}

$user_id  = $_SESSION['user_id'];
$order_id = intval($_GET['id']);

// Check order belongs to user & not already cancelled
$result = $conn->query("
    SELECT * FROM orders 
    WHERE id = '$order_id' 
    AND user_id = '$user_id'
    AND status != 'Cancelled'
");

if ($result->num_rows == 1) {

    // Cancel order
    $conn->query("
        UPDATE orders 
        SET status = 'Cancelled' 
        WHERE id = '$order_id'
    ");

    header("Location: orders.php?cancel=success");
    exit;

} else {
    header("Location: orders.php?cancel=error");
    exit;
}
