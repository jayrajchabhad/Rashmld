<?php
session_start();

// Login check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Cart check
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Select Payment Method</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f0e6;
        }
        .container {
            width: 55%;
            margin: 70px auto;
            background: #fff;
            padding: 30px;
            border-radius: 8px;
        }
        h2 {
            text-align: center;
            margin-bottom: 25px;
        }
        .payment-box {
            border: 1px solid #ccc;
            padding: 15px;
            margin-bottom: 15px;
            border-radius: 6px;
        }
        .card-fields {
            margin-top: 15px;
            display: none;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin: 6px 0;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #d4af37;
            border: none;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            border-radius: 6px;
        }
        button:hover {
            background: #b8962e;
        }
    </style>

    <script>
        function showCardFields() {
            document.getElementById("cardFields").style.display = "block";
        }
        function hideCardFields() {
            document.getElementById("cardFields").style.display = "none";
        }
    </script>
</head>
<body>

<div class="container">
    <h2>Select Payment Method</h2>

    <form method="post" action="place_order.php">

        <!-- COD -->
        <div class="payment-box">
            <input type="radio" name="payment_type" value="COD" checked onclick="hideCardFields()">
            <strong>Cash on Delivery (COD)</strong><br>
            Pay when product is delivered.
        </div>

        <!-- UPI -->
        <div class="payment-box">
            <input type="radio" name="payment_type" value="UPI" onclick="hideCardFields()">
            <strong>UPI Payment</strong><br>
            Google Pay / PhonePe / Paytm
        </div>

        <!-- Card -->
        <div class="payment-box">
            <input type="radio" name="payment_type" value="CARD" onclick="showCardFields()">
            <strong>Debit / Credit Card</strong>

            <div class="card-fields" id="cardFields">
                <input type="text" name="card_name" placeholder="Card Holder Name">
                <input type="text" name="card_number" placeholder="Card Number">
                <input type="text" name="expiry" placeholder="MM/YY">
                <input type="text" name="cvv" placeholder="CVV">
            </div>
        </div>

        <button type="submit">Confirm & Place Order</button>
    </form>
</div>

</body>
</html>
