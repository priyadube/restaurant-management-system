<?php
// session already started in index.php if included via index
// but this file can also be accessed directly, so check and start if needed
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: /restaurant/login.php");
    exit();
}

$user = mysqli_real_escape_string($conn, $_SESSION['user']);
$result = mysqli_query($conn, "SELECT * FROM orders WHERE user='$user' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Orders – Restaurant</title>
    <link rel="stylesheet" href="/restaurant/assets/css/style.css">
    <style>
        .orders-wrap {
            max-width: 800px;
            margin: 30px auto;
            padding: 0 16px;
        }
        .orders-wrap h2 {
            color: #e23744;
            margin-bottom: 20px;
            font-size: 26px;
        }
        .order-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            padding: 20px 24px;
            margin-bottom: 18px;
        }
        .order-card .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .order-card .order-id {
            font-size: 13px;
            color: #999;
        }
        .order-card .order-status {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            text-transform: capitalize;
        }
        .status-paid     { background: #d4edda; color: #155724; }
        .status-pending  { background: #fff3cd; color: #856404; }
        .status-cancelled{ background: #f8d7da; color: #721c24; }
        .order-card .order-items {
            color: #555;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .order-card .order-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #f0f0f0;
            padding-top: 10px;
        }
        .order-card .order-total {
            font-size: 20px;
            font-weight: bold;
            color: #e23744;
        }
        .order-card .order-date {
            font-size: 13px;
            color: #aaa;
        }
        .empty-msg {
            text-align: center;
            padding: 60px 20px;
            color: #999;
            font-size: 18px;
        }
        .empty-msg a {
            color: #e23744;
            font-weight: bold;
            text-decoration: none;
        }
    </style>
</head>
<body>

<header>📋 My Orders</header>

<div class="nav">
    <a href="/restaurant/index.php?page=menu">Menu</a>
    <a href="/restaurant/user/cart.php">🛒 Cart</a>
    <a href="/restaurant/user/orders.php">📋 My Orders</a>
    <a href="/restaurant/logout.php">Logout</a>
</div>

<div class="orders-wrap">
    <h2>Hello, <?php echo htmlspecialchars($_SESSION['user']); ?> 👋</h2>

    <?php if (mysqli_num_rows($result) > 0): ?>
        <?php while ($order = mysqli_fetch_assoc($result)):

            // Get item names from food IDs stored in order
            $item_ids = explode(",", $order['items']);
            $item_names = [];
            foreach ($item_ids as $fid) {
                $fid = (int)trim($fid);
                if ($fid > 0) {
                    $fres = mysqli_query($conn, "SELECT name FROM food WHERE id=$fid");
                    $frow = mysqli_fetch_assoc($fres);
                    if ($frow) $item_names[] = $frow['name'];
                }
            }
            $items_display = count($item_names) > 0 ? implode(", ", $item_names) : "—";

            // Status badge class
            $status = strtolower($order['status']);
            $status_class = "status-$status";
        ?>
        <div class="order-card">
            <div class="order-header">
                <span class="order-id">Order #<?php echo $order['id']; ?></span>
                <span class="order-status <?php echo $status_class; ?>">
                    <?php echo htmlspecialchars($order['status']); ?>
                </span>
            </div>
            <div class="order-items">
                🍽️ <?php echo htmlspecialchars($items_display); ?>
            </div>
            <div class="order-footer">
                <span class="order-total">₹<?php echo number_format($order['total'], 2); ?></span>
                <span class="order-date">
                    <?php echo date("d M Y, h:i A", strtotime($order['created_at'])); ?>
                </span>
            </div>
        </div>
        <?php endwhile; ?>

    <?php else: ?>
        <div class="empty-msg">
            🛒 You haven't placed any orders yet.<br><br>
            <a href="/restaurant/index.php?page=menu">Browse our menu →</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>