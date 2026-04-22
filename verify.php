<?php
session_start();
require "db.php";

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // 1. Check if the token exists and the user is still inactive
    $stmt = $conn->prepare("SELECT id FROM users WHERE verification_token = ? AND status = 'inactive' LIMIT 1");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // 2. Token is valid! Update status to 'active' and clear the token
        $update = $conn->prepare("UPDATE users SET status = 'active', verification_token = NULL WHERE verification_token = ?");
        $update->bind_param("s", $token);
        
        if ($update->execute()) {
            echo "<script>
                alert('Account activated successfully! You can now login.');
                window.location='login.php';
            </script>";
        } else {
            echo "<h2>Error during activation. Please try again later.</h2>";
        }
    } else {
        // 3. Token doesn't exist or account is already active
        echo "<h2>Invalid or expired activation link.</h2>
              <p><a href='login.php'>Go to Login</a></p>";
    }
} else {
    // Redirect if they try to access verify.php without a token
    header("Location: login.php");
    exit();
}
?>