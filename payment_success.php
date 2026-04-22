<?php
session_start();
require 'db.php';

header('Content-Type: application/json');

// Get the JSON data sent from your Razorpay handler in checkout.php
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (!$data || !isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid Request or Empty Cart']);
    exit;
}

$user_id = $_SESSION['user_id'];
$customer_name = mysqli_real_escape_string($conn, $data['name']); 
$mobile  = mysqli_real_escape_string($conn, $data['mobile']);
$address = mysqli_real_escape_string($conn, $data['address']);
$payment_id = mysqli_real_escape_string($conn, $data['razorpay_payment_id']);
$total_amount = $_SESSION['pay_amount'];

// 1. Insert into 'orders' table using your actual column names
$order_query = "INSERT INTO orders (user_id, customer_name, mobile, address, total_amount, status, payment_details, payment_type) 
                VALUES ('$user_id', '$customer_name', '$mobile', '$address', '$total_amount', 'Completed', '$payment_id', 'Online')";

if (mysqli_query($conn, $order_query)) {
    $order_id = mysqli_insert_id($conn);

    // 2. Loop through the session cart and store each item in 'order_items'
    foreach ($_SESSION['cart'] as $p_id => $qty) {
        if (is_array($qty)) {
            $qty = $qty['quantity'] ?? 1;
        }
        // Fetch the current price from the products table for safety
        $res = $conn->query("SELECT price FROM products WHERE id = $p_id");
        $product = $res->fetch_assoc();
        $price = $product['price'];

        $item_query = "INSERT INTO order_items (order_id, product_id, quantity, price) 
                       VALUES ('$order_id', '$p_id', '$qty', '$price')";
        mysqli_query($conn, $item_query);
    }

    // 3. Clear the session cart after successful database entry
    unset($_SESSION['cart']);
    unset($_SESSION['pay_amount']);

    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Database Error: ' . mysqli_error($conn)]);
}
?>