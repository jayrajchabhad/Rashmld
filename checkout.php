
<?php

session_start();

require 'db.php';



// --- FETCH THEME SETTINGS ---

$theme_query = "SELECT * FROM site_settings WHERE id=1";

$theme_result = mysqli_query($conn, $theme_query);

$theme = mysqli_fetch_assoc($theme_result);



$primary = $theme['primary_color'] ?? '#b08a2e';

$secondary = $theme['secondary_color'] ?? '#1a2a40';



if (!isset($_SESSION['user_id'])) {

header("Location: login.php");

exit;

}



if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {

header("Location: cart.php");

exit;

}



$cart_products = [];

$total_price = 0;



$ids = implode(',', array_keys($_SESSION['cart']));

$result = $conn->query("SELECT * FROM products WHERE id IN ($ids)");



while ($row = $result->fetch_assoc()) {

$qty = $_SESSION['cart'][$row['id']];
if (is_array($qty)) {
    $qty = $qty['quantity'] ?? 1;
    $_SESSION['cart'][$row['id']] = $qty;
}

$row['qty'] = $qty;

$row['subtotal'] = $row['price'] * $qty;

$total_price += $row['subtotal'];

$cart_products[] = $row;

}



$_SESSION['pay_amount'] = $total_price;

?>



<!DOCTYPE html>

<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Checkout | Rashmld Jewellery</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Lato:wght@400;700&display=swap" rel="stylesheet">



<style>

:root {

--brand-primary: <?php echo $primary; ?>;

--brand-secondary: <?php echo $secondary; ?>;

}



body { background-color: #fcfbf7; font-family: 'Lato', sans-serif; }

.checkout-container { margin-top: 50px; margin-bottom: 50px; }


/* Order Summary Card */

.card { border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.05); border-radius: 8px; }

.card-header { border-bottom: 1px solid #eee; }

.card-header h5 { font-family: 'Playfair Display', serif; color: var(--brand-secondary); }


.product-img { width: 60px; height: 60px; object-fit: cover; border-radius: 5px; border: 1px solid #eee; }


.sticky-md-top { top: 100px !important; }



/* Form Styling */

h4 { font-family: 'Playfair Display', serif; color: var(--brand-secondary); font-weight: 600; }

.form-label { font-weight: 700; font-size: 14px; color: var(--brand-secondary); }

.form-control:focus { border-color: var(--brand-primary); box-shadow: 0 0 0 0.25rem rgba(176, 138, 46, 0.1); }



.error { color: #dc3545; font-size: 13px; display: block; margin-top: 3px; font-weight: 600; }



/* Button Styling - Using Primary Color */

.btn-brand {

background-color: var(--brand-primary) !important;

color: white !important;

border: none;

padding: 15px;

font-weight: 700;

text-transform: uppercase;

letter-spacing: 1px;

transition: 0.3s;

}

.btn-brand:hover {

background-color: var(--brand-secondary) !important;

transform: translateY(-2px);

}



/* Radio Styling */

.form-check-input:checked {

background-color: var(--brand-primary);

border-color: var(--brand-primary);

}


.text-primary-theme { color: var(--brand-primary); }

</style>

</head>



<?php include 'header.php'; ?>



<body>



<div class="container checkout-container">

<div class="row g-5">



<div class="col-md-5 col-lg-4 order-md-last">

<div class="card sticky-md-top">

<div class="card-header bg-white py-3">

<h5 class="mb-0">Order Summary</h5>

</div>

<div class="card-body">

<ul class="list-group list-group-flush mb-3">

<?php foreach($cart_products as $p): ?>

<li class="list-group-item d-flex justify-content-between lh-sm px-0">

<div class="d-flex">

<img src="images/<?= htmlspecialchars($p['image']); ?>" class="product-img me-3">

<div>

<h6 class="my-0" style="color: var(--brand-secondary);"><?= $p['name']; ?></h6>

<small class="text-muted">Qty: <?= $p['qty']; ?></small>

</div>

</div>

<span class="text-muted">₹<?= number_format($p['subtotal']); ?></span>

</li>

<?php endforeach; ?>


<li class="list-group-item d-flex justify-content-between bg-light px-2 mt-2">

<strong style="color: var(--brand-secondary);">Total (INR)</strong>

<strong class="fs-5 text-primary-theme">₹<?= number_format($total_price); ?></strong>

</li>

</ul>

<small class="text-muted"><i class="fa fa-lock me-1"></i> Secure SSL encrypted payment</small>

</div>

</div>

</div>



<div class="col-md-7 col-lg-8">

<h4 class="mb-4">Delivery Details</h4>


<div class="row g-3">

<div class="col-12">

<label class="form-label">Full Name</label>

<input type="text" class="form-control" id="name" placeholder="Enter your full name" required>

<span class="error" id="nameError"></span>

</div>



<div class="col-12">

<label class="form-label">Mobile Number</label>

<input type="text" class="form-control" id="mobile" placeholder="10-digit mobile number" required>

<span class="error" id="mobileError"></span>

</div>



<div class="col-12">

<label class="form-label">Delivery Address</label>

<textarea class="form-control" id="address" rows="3" placeholder="Street address, Pincode, City" required></textarea>

<span class="error" id="addressError"></span>

</div>

</div>



<hr class="my-4">



<h4 class="mb-3">Payment Method</h4>

<div class="my-3">

<div class="form-check">

<input id="credit" name="pay" type="radio" class="form-check-input" checked onclick="togglePay('COD')">

<label class="form-check-label" for="credit">Cash on Delivery (COD)</label>

</div>

<div class="form-check">

<input id="debit" name="pay" type="radio" class="form-check-input" onclick="togglePay('ONLINE')">

<label class="form-check-label" for="debit">Pay Online (Razorpay)</label>

</div>

</div>

<span class="error" id="payError"></span>



<hr class="my-4">



<form action="place_order_cod.php" method="POST" id="codForm">

<input type="hidden" name="name" id="cod_name">

<input type="hidden" name="mobile" id="cod_mobile">

<input type="hidden" name="address" id="cod_address">

<button class="w-100 btn btn-brand btn-lg" id="codBtn" type="submit">Place Order (COD)</button>

</form>



<button class="w-100 btn btn-brand btn-lg" id="rzpBtn" style="display: none;">Pay with Razorpay</button>

</div>

</div>

</div>



<script>

function togglePay(type){
    document.getElementById("codBtn").style.display = (type==='COD')?'block':'none';
    document.getElementById("rzpBtn").style.display = (type==='ONLINE')?'block':'none';
}



document.getElementById("codBtn").onclick = function(){

document.getElementById("cod_name").value = document.getElementById("name").value;

document.getElementById("cod_mobile").value = document.getElementById("mobile").value;

document.getElementById("cod_address").value = document.getElementById("address").value;

};



function saveCustomer(){

return fetch("save_customer.php",{

method:"POST",

headers:{'Content-Type':'application/json'},

body:JSON.stringify({

name: document.getElementById("name").value,

mobile: document.getElementById("mobile").value,

address: document.getElementById("address").value

})

});

}


document.getElementById("rzpBtn").onclick = function(e) {
    if (!validateForm()) return;

    // Optional: save customer to DB separately if you want
    saveCustomer();

    fetch("razorpay_create_order.php")
        .then(res => res.json())
        .then(data => {
            if (data.error) {
                alert("Order Error: " + data.error);
                return;
            }

            var options = {
                "key": "rzp_test_FUijwPsI1t6dUR", 
                "amount": data.amount,
                "currency": "INR",
                "name": "Rashmld Jewellery",
                "description": "Purchase Description",
                "order_id": data.id, 
                "handler": function (response) {
                    // FIX: Sending payment details AND customer details to the success page
                    fetch("payment_success.php", {
                        method: "POST",
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_order_id: response.razorpay_order_id,
                            razorpay_signature: response.razorpay_signature,
                            // Added customer data so PHP can save the order
                            name: document.getElementById("name").value,
                            mobile: document.getElementById("mobile").value,
                            address: document.getElementById("address").value
                        })
                    })
                    .then(res => res.json())
                    .then(resData => {
                        if(resData.status === 'success') {
                            window.location = "orders.php";
                        } else {
                            // This will show if the 'Unknown Column' error still exists
                            alert("Database Error: " + resData.message);
                        }
                    });
                },
                "prefill": {
                    "name": document.getElementById("name").value,
                    "contact": document.getElementById("mobile").value
                },
                "theme": { "color": "<?php echo $primary; ?>" }
            };
            var rzp1 = new Razorpay(options);
            rzp1.on('payment.failed', function (response){
                alert("Payment Failed: " + response.error.description);
            });
            rzp1.open();
        })
        .catch(err => {
            console.error(err);
            alert("Error connecting to server.");
        });
};
$(document).ready(function(){

$("#codBtn, #rzpBtn").click(function(e){

let valid = true;

let name = $("#name").val().trim();

let mobile = $("#mobile").val().trim();

let address = $("#address").val().trim();

let payment = $("input[name='pay']:checked").length;



$(".error").text("");



if(name === "" || name.length < 3){

$("#nameError").text("Enter a valid name (min 3 chars)");

valid = false;

}



if(mobile === "" || !/^[0-9]{10}$/.test(mobile)){

$("#mobileError").text("Enter a valid 10-digit mobile number");

valid = false;

}



if(address === "" || address.length < 15){

$("#addressError").text("Enter full delivery address (min 15 chars)");

valid = false;

}



if(payment === 0){

$("#payError").text("Please choose a payment method");

valid = false;

}



if(!valid){

e.preventDefault();

} else {

$("#cod_name").val(name);

$("#cod_mobile").val(mobile);

$("#cod_address").val(address);

}

});

});
document.getElementById("rzpBtn").onclick = function(e) {
    if (!validateForm()) return;

    // Optional: save customer to DB separately if you want
    saveCustomer();

    fetch("razorpay_create_order.php")
        .then(res => res.json())
        .then(data => {
            if (data.error) {
                alert("Order Error: " + data.error);
                return;
            }

            var options = {
                "key": "rzp_test_FUijwPsI1t6dUR", 
                "amount": data.amount,
                "currency": "INR",
                "name": "Rashmld Jewellery",
                "description": "Purchase Description",
                "order_id": data.id, 
                "handler": function (response) {
                    // FIX: Sending payment details AND customer details to the success page
                    fetch("payment_success.php", {
                        method: "POST",
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            razorpay_payment_id: response.razorpay_payment_id,
                            razorpay_order_id: response.razorpay_order_id,
                            razorpay_signature: response.razorpay_signature,
                            // Added customer data so PHP can save the order
                            name: document.getElementById("name").value,
                            mobile: document.getElementById("mobile").value,
                            address: document.getElementById("address").value
                        })
                    })
                    .then(res => res.json())
                    .then(resData => {
                        if(resData.status === 'success') {
                            window.location = "orders.php";
                        } else {
                            // This will show if the 'Unknown Column' error still exists
                            alert("Database Error: " + resData.message);
                        }
                    });
                },
                "prefill": {
                    "name": document.getElementById("name").value,
                    "contact": document.getElementById("mobile").value
                },
                "theme": { "color": "<?php echo $primary; ?>" }
            };
            var rzp1 = new Razorpay(options);
            rzp1.on('payment.failed', function (response){
                alert("Payment Failed: " + response.error.description);
            });
            rzp1.open();
        })
        .catch(err => {
            console.error(err);
            alert("Error connecting to server.");
        });
};

// Helper function to consolidate validation

function validateForm() {
    let name = $("#name").val().trim();
    let mobile = $("#mobile").val().trim();
    let address = $("#address").val().trim();
    
    if(name.length < 3 || !/^[0-9]{10}$/.test(mobile) || address.length < 15) {
        alert("Please fill delivery details correctly.");
        return false;
    }
    return true;
}

</script>



<?php include 'footer.php'; ?>

</body>

</html>

