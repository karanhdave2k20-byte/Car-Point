<?php
session_start();
if (!isset($_SESSION['order_details'])) {
    header("location: billing-info.php");
    exit();
}

$order = $_SESSION['order_details'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Razorpay Checkout</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>
    <h2>Redirecting to payment...</h2>

    <form action="thankyou.php" method="POST" id="razorpay-form">
        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
        <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
        <input type="hidden" name="razorpay_signature" id="razorpay_signature">
    </form>

    <script>
        var options = {
            "key": "rzp_test_JABsIwuc9IIIci", // ONLY key ID
            "amount": "<?php echo $order['amount']; ?>",
            "currency": "<?php echo $order['currency']; ?>",
            "name": "Car Dealership",
            "description": "Car Purchase",
            "image": "https://example.com/your_logo.jpg",
            "order_id": "<?php echo $order['order_id']; ?>",
            "prefill": {
                "name": "<?php echo $order['name']; ?>",
                "email": "<?php echo $order['email']; ?>",
                "contact": "<?php echo $order['contact']; ?>"
            },
            "theme": {
                "color": "#3399cc"
            },
            "handler": function (response){
                document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
                document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
                document.getElementById('razorpay_signature').value = response.razorpay_signature;
                document.getElementById('razorpay-form').submit();
            }
        };

        var rzp = new Razorpay(options);
        rzp.open();
    </script>
</body>
</html>
