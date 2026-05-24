<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: /restaurant/login.php");
    exit();
}

require_once __DIR__ . '/../payment/config.php';

$amount = isset($_POST['amount']) ? (float)$_POST['amount'] : 0;
$_SESSION['last_total'] = $amount;
$amount_paise = $amount * 100; // Razorpay uses paise
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment – Restaurant</title>
    <link rel="stylesheet" href="/restaurant/assets/css/style.css">
    <style>
        .pay-wrap {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f8f8;
        }
        .pay-box {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
            text-align: center;
            max-width: 380px;
            width: 100%;
        }
        .pay-box h2 { color: #e23744; }
        .pay-box .amount { font-size: 32px; font-weight: bold; margin: 16px 0; }
        #payBtn {
            background: #e23744;
            color: white;
            border: none;
            padding: 14px 32px;
            border-radius: 8px;
            font-size: 18px;
            cursor: pointer;
            width: 100%;
        }
        #payBtn:hover { background: #c0303d; }
    </style>
</head>
<body>
<div class="pay-wrap">
    <div class="pay-box">
        <h2>💳 Complete Payment</h2>
        <p>Order Total:</p>
        <div class="amount">₹<?php echo $amount; ?></div>

        <form id="paymentForm" method="POST" action="/restaurant/payment/verify.php">
            <input type="hidden" name="razorpay_payment_id" id="payment_id">
            <input type="hidden" name="razorpay_order_id"   id="order_id">
            <input type="hidden" name="razorpay_signature"  id="signature">
        </form>

        <button id="payBtn">Pay Now ₹<?php echo $amount; ?></button>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
var options = {
    key:         "<?php echo KEY_ID; ?>",
    amount:      "<?php echo $amount_paise; ?>",
    currency:    "INR",
    name:        "Restaurant System",
    description: "Food Payment",
    handler: function (response) {
        document.getElementById('payment_id').value = response.razorpay_payment_id;
        document.getElementById('order_id').value   = response.razorpay_order_id   || '';
        document.getElementById('signature').value  = response.razorpay_signature  || '';
        document.getElementById('paymentForm').submit();
    },
    prefill: {
        name: "<?php echo htmlspecialchars($_SESSION['user']); ?>"
    },
    theme: { color: "#e23744" }
};

document.getElementById('payBtn').onclick = function(e) {
    e.preventDefault();
    var rzp = new Razorpay(options);
    rzp.open();
};
</script>
</body>
</html>
