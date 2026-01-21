<?php
require __DIR__ . '/../vendor/autoload.php'; // Composer autoloader
use Razorpay\Api\Api;
session_start();

// Razorpay credentials
$keyId = 'rzp_test_JABsIwuc9IIIci';
$keySecret = 'W63cccg9PnU7lhezQXArS3he';

$api = new Api($keyId, $keySecret);

// Get POST data
$payment_id = $_POST['razorpay_payment_id'] ?? '';
$order_id = $_POST['razorpay_order_id'] ?? '';
$signature = $_POST['razorpay_signature'] ?? '';

// Get car name from session
$car_name = $_SESSION['purchased_car_name'] ?? 'Selected Car';

try {
    // Manually generate the signature using the order ID, payment ID, and secret key
    $generated_signature = hash_hmac('sha256', $order_id . "|" . $payment_id, $keySecret);

    // Compare the signature passed by Razorpay with the generated signature
    if ($signature !== $generated_signature) {
        throw new Exception('Invalid signature passed');
    }

    // ✅ Payment successful
    $payment = $api->payment->fetch($payment_id);
    $amount = $payment->amount / 100; // Convert paise to INR
    $email = $payment->email ?? 'Not Provided';
    $contact = $payment->contact ?? 'Not Provided';
    $created_at = date('d M Y, h:i A', $payment->created_at);
    ?>

    <!DOCTYPE html>
    <html>
    <head>
        <title>Invoice - Payment Success</title>
        <style>
            body {
                font-family: 'Segoe UI', sans-serif;
                background: #f5f5f5;
                margin: 0;
                padding: 20px;
            }

            .invoice-box {
                background: #fff;
                max-width: 700px;
                margin: auto;
                padding: 30px;
                border: 1px solid #eee;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                border-radius: 10px;
            }

            .invoice-box h2 {
                color: green;
                text-align: center;
                margin-bottom: 20px;
            }

            .invoice-details {
                margin-bottom: 20px;
            }

            .invoice-details p {
                margin: 5px 0;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }

            table th, table td {
                border: 1px solid #ddd;
                padding: 10px;
                text-align: left;
            }

            table th {
                background-color: #f0f0f0;
            }

            .btn-container {
                text-align: center;
                margin-top: 30px;
            }

            .btn {
                padding: 10px 20px;
                background: #007bff;
                color: #fff;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                margin: 0 10px;
                text-decoration: none;
            }

            .btn:hover {
                background: #0056b3;
            }

            @media print {
                .btn-container {
                    display: none;
                }
                body {
                    background: #fff;
                }
            }
        </style>
    </head>
    <body>
        <div class="invoice-box" id="invoice">
            <h2>✅ Payment Successful</h2>
            <div class="invoice-details">
                <p><strong>Payment ID:</strong> <?= $payment_id ?></p>
                <p><strong>Order ID:</strong> <?= $order_id ?></p>
                <p><strong>Email:</strong> <?= $email ?></p>
                <p><strong>Contact:</strong> <?= $contact ?></p>
                <p><strong>Date:</strong> <?= $created_at ?></p>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Car</th>
                        <th>Qty</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><?= htmlspecialchars($car_name) ?></td>
                        <td>1</td>
                        <td>₹<?= number_format($amount, 2) ?></td>
                        <td>₹<?= number_format($amount, 2) ?></td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" style="text-align: right;">Total</th>
                        <th>₹<?= number_format($amount, 2) ?></th>
                    </tr>
                </tfoot>
            </table>

            <div class="btn-container">
                <button onclick="window.print()" class="btn">🖨️ Print / Download</button>
                <a href="../user/index.php" class="btn">🔙 Go Back</a>
            </div>
        </div>
    </body>
    </html>

    <?php
} catch (Exception $e) {
    echo "<h2 style='color: red;'>❌ Payment Failed</h2>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
}
?>
