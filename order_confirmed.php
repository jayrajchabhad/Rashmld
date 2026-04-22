<?php
session_start();
require 'db.php';
if(!isset($_GET['order_id'])) die("Order not found");
$order_id=intval($_GET['order_id']);
$order_res=$conn->query("SELECT * FROM orders WHERE id=$order_id");
if($order_res->num_rows==0) die("Order not found");
$order=$order_res->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Confirmed - Rashmld Jewellery</title>
<style>
body{font-family:Poppins,sans-serif;background:#faf7f2;text-align:center;padding:80px 20px;}
.box{background:#fff;padding:50px 40px;max-width:500px;margin:auto;border-radius:15px;box-shadow:0 18px 40px rgba(0,0,0,0.12);}
h2{color:#081a2e;margin-bottom:20px;}
p{font-size:16px;margin:8px 0;}
.payment-info{font-size:14px;color:#555;margin-top:15px;background:#f0ebd8;padding:12px;border-radius:10px;}
a{background:#d4af37;color:#111;font-weight:600;padding:12px 25px;border-radius:30px;text-decoration:none;margin:10px 5px;display:inline-block;transition:0.3s;}
a:hover{background:#c9a230;}
</style>
</head>
<body>

<div class="box">
<h2>✅ Order Confirmed</h2>
<p>Thank you <b><?=htmlspecialchars($order['customer_name'])?></b></p>
<p>Your order has been placed successfully.</p>
<p><b>Order ID:</b> <?=$order['id']?></p>
<p class="payment-info"><b>Payment Method:</b> <?=htmlspecialchars($order['payment_type'])?><br>
<?=htmlspecialchars($order['payment_details'])?></p>

<div>
<a href="view_order.php?id=<?=$order['id']?>">View Order</a>
<a href="my_orders.php">My Orders</a>
<a href="index.php">Continue Shopping</a>
</div>
</div>

</body>
</html>
