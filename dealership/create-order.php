<?php
require('vendor/autoload.php'); // Razorpay SDK
use Razorpay\Api\Api;
session_start();

// Razorpay API keys (LIVE for real UPI scan)
$keyId = 'rzp_test_JABsIwuc9IIIci';       // Replace with your LIVE Key ID
$keySecret = 'W63cccg9PnU7lhezQXArS3he';  // Replace with your LIVE Key Secret

$api = new Api($keyId, $keySecret);

// Your order details
$amount = 50000; // ₹500.00 in paise
$currency = 'INR';

$orderData = [
    'receipt' => uniqid('rcpt_'),
    'amount' => $amount,
    'currency' => $currency,
    'payment_capture' => 1
];

$order = $api->order->create($orderData);

// Save to session to use in checkout
$_SESSION['order_details'] = [
    'order_id' => $order['id'],
    'amount' => $amount,
    'currency' => $currency,
    'name' => 'Shubham', // or get from user input
    'email' => 'shubham@example.com',
    'contact' => '9876543210'
];

header("Location: razorpay-checkout.php");
exit();
