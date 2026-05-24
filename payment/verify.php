<?php
session_start();
require_once __DIR__ . '/../db/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: /restaurant/login.php");
    exit();
}

$user  = $_SESSION['user'];
$total = $_SESSION['last_total'] ?? 0;
$items = implode(",", $_SESSION['cart'] ?? []);

$user_esc  = mysqli_real_escape_string($conn, $user);
$items_esc = mysqli_real_escape_string($conn, $items);

mysqli_query($conn, "INSERT INTO orders(user, items, total, status) 
                     VALUES('$user_esc', '$items_esc', '$total', 'paid')");

// Clear the cart after successful payment
unset($_SESSION['cart']);
unset($_SESSION['last_total']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Success – Restaurant</title>
    <link rel="stylesheet" href="/restaurant/assets/css/style.css">
    <style>
        .success-wrap {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8f8f8;
        }
        .success-box {
            background: white;
            padding: 50px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.12);
            text-align: center;
            max-width: 400px;
        }
        .success-box .icon { font-size: 60px; }
        .success-box h2 { color: #27ae60; margin: 16px 0 8px; }
        .success-box a {
            display: inline-block;
            margin-top: 20px;
            background: #e23744;
            color: white;
            padding: 12px 28px;
            border-radius: 8px;
            text-decoration: none;
        }
    </style>
</head>
<body>
<div class="success-wrap">
    <div class="success-box">
        <div class="icon">✅</div>
        <h2>Payment Successful!</h2>
        <p>Thank you, <strong><?php echo htmlspecialchars($user); ?></strong>!</p>
        <p>Your order of <strong>₹<?php echo $total; ?></strong> has been placed.</p>
        <a href="/restaurant/index.php?page=menu">Back to Menu</a>
    </div>
</div>
</body>
</html>