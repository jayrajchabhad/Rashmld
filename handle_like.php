<?php
session_start();
require 'db.php';

if (isset($_SESSION['user_id']) && isset($_POST['product_id'])) {
    $uid = $_SESSION['user_id'];
    $pid = (int)$_POST['product_id'];

    // Check if already liked
    $check = $conn->prepare("SELECT id FROM likes WHERE user_id = ? AND product_id = ?");
    $check->bind_param("ii", $uid, $pid);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        // Unlike it
        $stmt = $conn->prepare("DELETE FROM likes WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $uid, $pid);
        $stmt->execute();
        echo json_encode(['status' => 'success', 'action' => 'unliked']);
    } else {
        // Like it
        $stmt = $conn->prepare("INSERT INTO likes (user_id, product_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $uid, $pid);
        $stmt->execute();
        echo json_encode(['status' => 'success', 'action' => 'liked']);
    }
}
?>