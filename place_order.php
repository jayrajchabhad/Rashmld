<?php
session_start();
require 'db.php';

// LOGIN & CART CHECK
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) { header("Location: cart.php"); exit; }

$user_id = $_SESSION['user_id'];
$name = trim($_POST['name'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');
$address = trim($_POST['address'] ?? '');
$payment_type = trim($_POST['payment_type'] ?? 'COD');

// Payment details
$payment_details = '';
if ($payment_type==='UPI') {
    $upi_id = trim($_POST['upi_id'] ?? '');
    if (!$upi_id) die("Please enter UPI ID");
    $payment_details = "UPI ID: $upi_id";
} elseif($payment_type==='Card') {
    $card_name = trim($_POST['card_name'] ?? '');
    $card_number = trim($_POST['card_number'] ?? '');
    $card_expiry = trim($_POST['card_expiry'] ?? '');
    $card_cvv = trim($_POST['card_cvv'] ?? '');
    if(!$card_name || !$card_number || !$card_expiry || !$card_cvv) die("Fill all card details");
    $payment_details = "Card Name: $card_name, Last 4 digits: ".substr($card_number,-4);
} elseif($payment_type==='Net Banking') {
    $bank_name = trim($_POST['bank_name'] ?? '');
    $bank_user = trim($_POST['bank_user'] ?? '');
    if(!$bank_name || !$bank_user) die("Fill all bank details");
    $payment_details = "Bank: $bank_name, UserID: $bank_user";
}

// Calculate total
$total_price=0;
foreach($_SESSION['cart'] as $pid=>$qty){
    $stmt = $conn->prepare("SELECT price FROM products WHERE id=?");
    $stmt->bind_param("i",$pid);
    $stmt->execute();
    $res=$stmt->get_result();
    if($row=$res->fetch_assoc()) $total_price += $row['price']*$qty;
    $stmt->close();
}

// Insert order
$stmt=$conn->prepare("INSERT INTO orders (user_id,customer_name,mobile,address,total_amount,payment_type,payment_details,order_date) VALUES (?,?,?,?,?,?,?,NOW())");
$stmt->bind_param("isssdss",$user_id,$name,$mobile,$address,$total_price,$payment_type,$payment_details);
$stmt->execute();
$order_id = $stmt->insert_id;
$stmt->close();

// Insert order items
foreach($_SESSION['cart'] as $pid=>$qty){
    $stmt=$conn->prepare("SELECT price FROM products WHERE id=?");
    $stmt->bind_param("i",$pid);
    $stmt->execute();
    $res=$stmt->get_result();
    if($row=$res->fetch_assoc()){
        $price=$row['price'];
        $stmt_insert=$conn->prepare("INSERT INTO order_items (order_id,product_id,quantity,price) VALUES (?,?,?,?)");
        $stmt_insert->bind_param("iiid",$order_id,$pid,$qty,$price);
        $stmt_insert->execute();
        $stmt_insert->close();
    }
    $stmt->close();
}

// Clear cart
unset($_SESSION['cart']);

// Redirect to confirmation page
header("Location: order_confirmed.php?order_id=$order_id");
exit;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Order Confirmed - Rashmld Jewellery</title>
<style>
body { font-family: 'Poppins', sans-serif; background: #faf7f2; text-align: center; padding: 80px 20px;}
.box { background: #fff; padding: 50px 40px; max-width: 500px; margin: auto; border-radius: 15px; box-shadow: 0 18px 40px rgba(0,0,0,0.12);}
h2 { color: #081a2e; margin-bottom: 20px;}
p { font-size: 16px; margin: 8px 0;}
.payment-info { font-size: 14px; color: #555; margin-top: 15px; background: #f0ebd8; padding: 12px; border-radius: 10px;}
a { background: #d4af37; color: #111; font-weight: 600; padding: 12px 25px; border-radius: 30px; text-decoration: none; margin: 10px 5px; display: inline-block; transition: 0.3s;}
a:hover { background: #c9a230;}
</style>
</head>
<body>

<div class="box">
<h2>✅ Order Confirmed</h2>
<p>Thank you <b><?= htmlspecialchars($order['customer_name']) ?></b></p>
<p>Your order has been placed successfully.</p>
<p><b>Order ID:</b> <?= $order['id'] ?></p>
<p class="payment-info"><b>Payment Method:</b> <?= htmlspecialchars($order['payment_type']) ?><br>
<?= htmlspecialchars($order['payment_details']) ?></p>

<div>
<a href="view_order.php?id=<?= $order['id'] ?>">View Order</a>
<a href="my_orders.php">My Orders</a>
<a href="index.php">Continue Shopping</a>
</div>
</div>

</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Checkout - Rashmld Jewellery</title>
<style>
body { font-family: 'Poppins', sans-serif; background: #faf7f2; margin: 0; padding: 0;}
.container { width: 70%; margin: 30px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 8px 25px rgba(0,0,0,0.1);}
h2 { text-align: center; margin-bottom: 25px;}
table { width: 100%; border-collapse: collapse; margin-bottom: 25px;}
th, td { border: 1px solid #ccc; padding: 10px; text-align: center;}
th { background: #f0ebd8; }
input[type="text"], textarea, select { width: 100%; padding: 10px; margin: 6px 0; border-radius: 5px; border: 1px solid #ccc;}
.payment-fields { display: none; margin-top: 15px; background: #f0ebd8; padding: 15px; border-radius: 6px;}
button { width: 100%; padding: 12px; background: #d4af37; border: none; font-size: 16px; font-weight: bold; cursor: pointer; border-radius: 6px; margin-top: 10px;}
button:hover { background: #b8962e;}
</style>

<script>
function togglePaymentFields(type) {
    document.getElementById('upiFields').style.display = (type==='UPI') ? 'block' : 'none';
    document.getElementById('cardFields').style.display = (type==='Card') ? 'block' : 'none';
    document.getElementById('netFields').style.display = (type==='Net Banking') ? 'block' : 'none';
}
</script>
</head>
<body>

<div class="container">
<h2>Checkout</h2>

<h3>Order Summary</h3>
<table>
<tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr>
<?php foreach ($cart_items as $item): ?>
<tr>
<td><?= htmlspecialchars($item['name']) ?></td>
<td><?= $item['quantity'] ?></td>
<td>₹<?= number_format($item['price']) ?></td>
<td>₹<?= number_format($item['total']) ?></td>
</tr>
<?php endforeach; ?>
<tr>
<td colspan="3" style="text-align:right;"><b>Grand Total</b></td>
<td><b>₹<?= number_format($total_price) ?></b></td>
</tr>
</table>

<h3>Customer Details</h3>
<form method="post" action="place_order.php">
<input type="text" name="name" placeholder="Full Name" required>
<input type="text" name="mobile" placeholder="Mobile Number" required>
<textarea name="address" placeholder="Delivery Address" required></textarea>

<h3>Payment Method</h3>
<label><input type="radio" name="payment_type" value="COD" checked onclick="togglePaymentFields('COD')"> Cash on Delivery</label><br>
<label><input type="radio" name="payment_type" value="UPI" onclick="togglePaymentFields('UPI')"> UPI</label><br>
<label><input type="radio" name="payment_type" value="Card" onclick="togglePaymentFields('Card')"> Debit/Credit Card</label><br>
<label><input type="radio" name="payment_type" value="Net Banking" onclick="togglePaymentFields('Net Banking')"> Net Banking</label>

<!-- UPI Fields -->
<div class="payment-fields" id="upiFields">
<input type="text" name="upi_id" placeholder="UPI ID (example: yourname@bank)">
</div>

<!-- Card Fields -->
<div class="payment-fields" id="cardFields">
<input type="text" name="card_name" placeholder="Card Holder Name">
<input type="text" name="card_number" placeholder="Card Number">
<input type="text" name="card_expiry" placeholder="MM/YY">
<input type="text" name="card_cvv" placeholder="CVV">
</div>

<!-- Net Banking Fields -->
<div class="payment-fields" id="netFields">
<select name="bank_name">
<option value="">Select Bank</option>
<option value="HDFC">HDFC Bank</option>
<option value="ICICI">ICICI Bank</option>
<option value="SBI">State Bank of India</option>
<option value="Axis">Axis Bank</option>
</select>
<input type="text" name="bank_user" placeholder="User ID / Account Number">
</div>

<button type="submit">Confirm & Place Order</button>
</form>
</div>

</body>
</html>
