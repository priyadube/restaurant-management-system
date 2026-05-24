<?php
session_start();
require_once __DIR__ . '/../db/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: /restaurant/login.php");
    exit();
}

// Add item to cart
if (isset($_POST['id'])) {
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }
    $_SESSION['cart'][] = $_POST['id'];
    header("Location: /restaurant/login.php");
// and
    header("Location: /restaurant/user/cart.php");
    exit();
}

$total = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cart – Restaurant</title>
    <link rel="stylesheet" href="/restaurant/assets/css/style.css">
</head>
<body>

<header>🛒 Your Cart</header>

<div class="nav">
    <a href="/restaurant/index.php?page=menu">Menu</a>
    <a href="/restaurant/user/cart.php">🛒 Cart</a>
    <a href="/restaurant/logout.php">Logout</a>
</div>

<div class="container" style="flex-direction:column; align-items:center;">

<?php
if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0):
    foreach ($_SESSION['cart'] as $id):
        $res = mysqli_query($conn, "SELECT * FROM food WHERE id=" . (int)$id);
        $row = mysqli_fetch_assoc($res);
        if ($row):
            $total += $row['price'];
?>
    <div class="card" style="width:400px;">
        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
        <p>₹<?php echo htmlspecialchars($row['price']); ?></p>
    </div>
<?php
        endif;
    endforeach;
else:
    echo "<p style='text-align:center; font-size:18px;'>🛒 Your cart is empty. <a href='/restaurant/index.php?page=menu'>Browse Menu</a></p>";
endif;
?>

</div>

<?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
<div style="text-align:center; padding:20px;">
    <h2>Total: ₹<?php echo $total; ?></h2>
    <form action="/restaurant/payment/pay.php" method="POST">
        <input type="hidden" name="amount" value="<?php echo $total; ?>">
        <button class="pay-btn">Proceed to Pay</button>
    </form>
    <br>
    <a href="/restaurant/user/clear_cart.php" style="color:red;">🗑️ Clear Cart</a>
</div>
<?php endif; ?>

</body>
</html>

