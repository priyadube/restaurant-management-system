<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: /restaurant/login.php");
    exit();
}

$user = mysqli_real_escape_string($conn, $_SESSION['user']);

// Total orders by this user
$orders_res   = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE user='$user'");
$orders_row   = mysqli_fetch_assoc($orders_res);
$total_orders = $orders_row['total'];

// Total spent by this user
$spent_res  = mysqli_query($conn, "SELECT SUM(total) as spent FROM orders WHERE user='$user' AND status='paid'");
$spent_row  = mysqli_fetch_assoc($spent_res);
$total_spent = $spent_row['spent'] ?? 0;

// Last 3 recent orders
$recent_res = mysqli_query($conn, "SELECT * FROM orders WHERE user='$user' ORDER BY id DESC LIMIT 3");

// Cart count
$cart_count = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard – Restaurant</title>
    <link rel="stylesheet" href="/restaurant/assets/css/style.css">
    <style>
        .dash-wrap {
            max-width: 860px;
            margin: 30px auto;
            padding: 0 16px;
        }
        .welcome {
            font-size: 24px;
            font-weight: bold;
            color: #333;
            margin-bottom: 24px;
        }
        .welcome span { color: #e23744; }

        /* Stat Cards */
        .stats {
            display: flex;
            gap: 16px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 24px 28px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            flex: 1;
            min-width: 160px;
            text-align: center;
            transition: transform 0.2s;
        }
        .stat-card:hover { transform: translateY(-3px); }
        .stat-card .icon { font-size: 30px; margin-bottom: 8px; }
        .stat-card .val  { font-size: 30px; font-weight: bold; color: #e23744; }
        .stat-card .lbl  { font-size: 13px; color: #999; margin-top: 4px; }

        /* Quick Links */
        .quick-links {
            display: flex;
            gap: 14px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }
        .quick-links a {
            flex: 1;
            min-width: 140px;
            background: #e23744;
            color: white;
            text-decoration: none;
            text-align: center;
            padding: 14px 10px;
            border-radius: 10px;
            font-weight: bold;
            font-size: 15px;
            transition: background 0.2s, transform 0.2s;
        }
        .quick-links a:hover {
            background: #c0303d;
            transform: translateY(-2px);
        }
        .quick-links a.outline {
            background: white;
            color: #e23744;
            border: 2px solid #e23744;
        }
        .quick-links a.outline:hover {
            background: #fdf0f1;
        }

        /* Recent Orders */
        .section-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 14px;
        }
        .order-row {
            background: white;
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }
        .order-row .order-info { font-size: 14px; color: #555; }
        .order-row .order-info strong { color: #222; display: block; margin-bottom: 3px; }
        .order-row .order-total { font-size: 20px; font-weight: bold; color: #e23744; }
        .badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
        }
        .badge-paid      { background: #d4edda; color: #155724; }
        .badge-pending   { background: #fff3cd; color: #856404; }
        .badge-preparing { background: #cce5ff; color: #004085; }
        .badge-delivered { background: #d4edda; color: #155724; }
        .badge-cancelled { background: #f8d7da; color: #721c24; }

        .no-orders {
            text-align: center;
            padding: 30px;
            color: #bbb;
            font-size: 16px;
            background: white;
            border-radius: 10px;
        }
        .view-all {
            display: inline-block;
            margin-top: 10px;
            color: #e23744;
            font-weight: bold;
            text-decoration: none;
            font-size: 14px;
        }
    </style>
</head>
<body>

<header>🍽️ Restaurant</header>

<div class="nav">
    <a href="/restaurant/index.php?page=dashboard">🏠 Dashboard</a>
    <a href="/restaurant/index.php?page=menu">Menu</a>
    <a href="/restaurant/user/cart.php">🛒 Cart <?php if($cart_count > 0) echo "($cart_count)"; ?></a>
    <a href="/restaurant/index.php?page=orders">📋 My Orders</a>
    <a href="/restaurant/logout.php">Logout</a>
</div>

<div class="dash-wrap">

    <!-- Welcome -->
    <div class="welcome">
        👋 Welcome back, <span><?php echo htmlspecialchars($_SESSION['user']); ?></span>!
    </div>

    <!-- Stats -->
    <div class="stats">
        <div class="stat-card">
            <div class="icon">📦</div>
            <div class="val"><?php echo $total_orders; ?></div>
            <div class="lbl">Total Orders</div>
        </div>
        <div class="stat-card">
            <div class="icon">💰</div>
            <div class="val">₹<?php echo number_format($total_spent, 0); ?></div>
            <div class="lbl">Total Spent</div>
        </div>
        <div class="stat-card">
            <div class="icon">🛒</div>
            <div class="val"><?php echo $cart_count; ?></div>
            <div class="lbl">Items in Cart</div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="quick-links">
        <a href="/restaurant/index.php?page=menu">🍽️ Browse Menu</a>
        <a href="/restaurant/user/cart.php">🛒 View Cart</a>
        <a href="/restaurant/index.php?page=orders" class="outline">📋 All My Orders</a>
        <a href="/restaurant/logout.php" class="outline">🚪 Logout</a>
    </div>

    <!-- Recent Orders -->
    <div class="section-title">🕐 Recent Orders</div>

    <?php if (mysqli_num_rows($recent_res) > 0): ?>
        <?php while ($order = mysqli_fetch_assoc($recent_res)):
            // Resolve item names
            $item_ids   = explode(",", $order['items']);
            $item_names = [];
            foreach ($item_ids as $fid) {
                $fid = (int)trim($fid);
                if ($fid > 0) {
                    $fr = mysqli_query($conn, "SELECT name FROM food WHERE id=$fid");
                    $fw = mysqli_fetch_assoc($fr);
                    if ($fw) $item_names[] = $fw['name'];
                }
            }
            $items_display = count($item_names) > 0 ? implode(", ", $item_names) : "—";
            $status = strtolower($order['status']);
        ?>
        <div class="order-row">
            <div class="order-info">
                <strong>Order #<?php echo $order['id']; ?></strong>
                <?php echo htmlspecialchars($items_display); ?><br>
                <small style="color:#bbb;">Order #<?php echo $order['id']; ?></small>
            </div>
            <div style="display:flex; align-items:center; gap:14px;">
                <span class="badge badge-<?php echo $status; ?>">
                    <?php echo htmlspecialchars($order['status']); ?>
                </span>
                <span class="order-total">₹<?php echo number_format($order['total'], 2); ?></span>
            </div>
        </div>
        <?php endwhile; ?>
        <a href="/restaurant/index.php?page=orders" class="view-all">View all orders →</a>

    <?php else: ?>
        <div class="no-orders">
            You haven't placed any orders yet.<br>
            <a href="/restaurant/index.php?page=menu" style="color:#e23744; font-weight:bold;">Order something delicious →</a>
        </div>
    <?php endif; ?>

</div>
</body>
</html>