<?php
session_start();

// Use the keys you provided
$keyId = "rzp_test_FUijwPsI1t6dUR";
$keySecret = "jRnoTlr33KFYLVmWfEf1zNvq";

// Ensure there is an amount to pay
$pay_amount = isset($_SESSION['pay_amount']) ? $_SESSION['pay_amount'] : 0;
$amount = $pay_amount * 100; // Razorpay expects paise

$data = [
  "amount"   => $amount,
  "currency" => "INR",
  "receipt"  => "ORD" . rand(1000, 9999)
];

$ch = curl_init("https://api.razorpay.com/v1/orders");
curl_setopt($ch, CURLOPT_USERPWD, $keyId . ":" . $keySecret);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);

// --- FIX FOR LOCALHOST SSL ISSUES ---
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    // Return error as JSON so JS can catch it
    echo json_encode(['error' => curl_error($ch)]);
} else {
    echo $response;
}

curl_close($ch);