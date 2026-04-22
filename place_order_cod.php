<?php
session_start();
require 'db.php';

// Check if user is logged in and cart isn't empty
if (!isset($_SESSION['user_id']) || !isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$name    = $_POST['name'];
$mobile  = $_POST['mobile'];
$address = $_POST['address'];
$total   = $_SESSION['pay_amount'];

// 1. Insert into 'orders' table
$stmt = $conn->prepare(
    "INSERT INTO orders (customer_name, mobile, address, total_amount, order_date, user_id, payment_type, payment_details, status) 
     VALUES (?, ?, ?, ?, NOW(), ?, 'COD', 'Cash on Delivery', 'Pending')"
);

$stmt->bind_param("sssis", $name, $mobile, $address, $total, $user_id);

if ($stmt->execute()) {
    // 2. Get the ID of the order we just created
    $order_id = $conn->insert_id;

    // 3. Loop through the cart and insert each item into 'order_items'
    // Your cart session looks like: [product_id => quantity]
    $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");

    foreach ($_SESSION['cart'] as $product_id => $quantity) {
        if (is_array($quantity)) {
            $quantity = $quantity['quantity'] ?? 1;
        }
        // Fetch the current price from the products table for safety
        $price_query = $conn->query("SELECT price FROM products WHERE id = $product_id");
        $product_data = $price_query->fetch_assoc();
        $current_price = $product_data['price'];

        // Bind and execute for each item
        $item_stmt->bind_param("iiid", $order_id, $product_id, $quantity, $current_price);
        $item_stmt->execute();
    }

    // 4. NOW clear the cart session after everything is saved
    unset($_SESSION['cart']);
    unset($_SESSION['pay_amount']);

    header("Location: orders.php?msg=success");
    exit;
} else {
    echo "Order failed: " . $conn->error;
}
?>