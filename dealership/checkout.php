<?php
session_start();
require_once '../includes/dbOperations.php';
require '../vendor/razorpay/Razorpay.php';

use Razorpay\Api\Api;

$keyId = 'rzp_test_JABsIwuc9IIIci';
$keySecret = 'W63cccg9PnU7lhezQXArS3he';
$api = new Api($keyId, $keySecret);

if (isset($_POST['btnContinueToCheckout'])) {
    if (isset($_SESSION['Id'])) {
        $user_id = $_SESSION['Id'];

        $first_name = $_POST['firstname'];
        $last_name = $_POST['lastname'];
        $email = $_POST['email'];
        $contact = $_POST['contact'];
        $make = $_POST['make'];
        $model = $_POST['model'];
        $quantity = $_POST['quantity'];
        $total = $_POST['total'] * 100; // to paise
        $cart_id = $_SESSION['cartid'];

        try {
            $orderData = [
                'receipt' => 'order_' . uniqid(),
                'amount' => $total,
                'currency' => 'INR',
                'payment_capture' => 1
            ];

            $razorpayOrder = $api->order->create($orderData);
            $_SESSION['razorpay_order_id'] = $razorpayOrder['id'];

            // Save order and clear cart
            $db = new DbOperations();
            $db->deleteCartItem($cart_id);
            $db->addToOrders($user_id, $make, $model, $quantity, $total / 100);

            $_SESSION['order_details'] = [
                'order_id' => $razorpayOrder['id'],
                'amount' => $total,
                'currency' => 'INR',
                'name' => $first_name . ' ' . $last_name,
                'email' => $email,
                'contact' => $contact
            ];

            header("location: razorpay-checkout.php");
            exit();

        } catch (Exception $e) {
            echo "Error: " . $e->getMessage();
        }
    } else {
        header("Location: ../login/login-page.php");
    }
} else {
    header("Location: billing-info.php");
}
