<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../db/db.php';

// Basic admin protection — change 'admin' to your actual admin username
if (!isset($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    header("Location: /restaurant/login.php");
    exit();
}

// Handle status update
if (isset($_POST['update_status'])) {
    $order_id  = (int)$_POST['order_id'];
    $new_status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE orders SET status='$new_status' WHERE id=$order_id");
    header("Location: /restaurant/admin/orders.php");
    exit();
}

// Fetch all orders newest first
$result = mysqli_query($conn, "SELECT * FROM orders ORDER BY created_at DESC");
$total_revenue_res = mysqli_query($conn, "SELECT SUM(total) as revenue FROM orders WHERE status='paid'");
$revenue_row = mysqli_fetch_assoc($total_revenue_res);
$total_revenue = $revenue_row['revenue'] ?? 0;

$total_orders = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Orders – Admin</title>
    <link rel="stylesheet" href="/restaurant/assets/css/style.css">
    <style>
        .admin-wrap {
            max-width: 960px;
            margin: 30px auto;
            padding: 0 16px;
        }
        .admin-wrap h2 {
            color: #e23744;
            margin-bottom: 20px;
            font-size: 26px;
        }
        .stats {
            display: flex;
            gap: 16px;
            margin-bottom: 28px;
            flex-wrap: wrap;
        }
        .stat-box {
            background: white;
            border-radius: 12px;
            padding: 20px 28px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            flex: 1;
            min-width: 160px;
            text-align: center;
        }
        .stat-box .stat-val {
            font-size: 32px;
            font-weight: bold;
            color: #e23744;
        }
        .stat-box .stat-label {
            font-size: 13px;
            color: #999;
            margin-top: 4px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }
        th {
            background: #e23744;
            color: white;
            padding: 14px 16px;
            text-align: left;
            font-size: 14px;
        }
        td {
            padding: 13px 16px;
            font-size: 14px;
            border-bottom: 1px solid #f5f5f5;
            vertical-align: middle;
        }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: #fafafa; }
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: capitalize;
        }
        .badge-paid      { background: #d4edda; color: #155724; }
        .badge-pending   { background: #fff3cd; color: #856404; }
        .badge-cancelled { background: #f8d7da; color: #721c24; }
        .status-form select {
            padding: 5px 8px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
        }
        .status-form button {
            padding: 5px 12px;
            background: #e23744;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 13px;
            cursor: pointer;
            margin-left: 6px;
        }
        .items-cell {
            max-width: 220px;
            color: #555;
            font-size: 13px;
        }
        .nav-admin {
            text-align: center;
            padding: 12px;
            background: white;
            border-bottom: 2px solid #f0f0f0;
            margin-bottom: 0;
        }
        .nav-admin a {
            margin: 0 12px;
            text-decoration: none;
            color: #e23744;
            font-weight: bold;
            font-size: 15px;
        }
    </style>
</head>
<body>

<header>🛠️ Admin – All Orders</header>

<div class="nav-admin">
    <a href="/restaurant/admin/orders.php">📋 Orders</a>
    <a href="/restaurant/admin/add_food.php">➕ Add Food</a>
    <a href="/restaurant/index.php?page=menu">🍽️ Menu</a>
    <a href="/restaurant/logout.php">Logout</a>
</div>

<div class="admin-wrap">
    <h2>📋 Order Management</h2>

    <!-- Stats -->
    <div class="stats">
        <div class="stat-box">
            <div class="stat-val"><?php echo $total_orders; ?></div>
            <div class="stat-label">Total Orders</div>
        </div>
        <div class="stat-box">
            <div class="stat-val">₹<?php echo number_format($total_revenue, 2); ?></div>
            <div class="stat-label">Total Revenue (Paid)</div>
        </div>
    </div>

    <!-- Orders Table -->
    <?php if ($total_orders > 0): ?>
    <table>
        <thead>
            <tr>
                <th>#ID</th>
                <th>Customer</th>
                <th>Items</th>
                <th>Total</th>
                <th>Status</th>
                <th>Date</th>
                <th>Update</th>
            </tr>
        </thead>
        <tbody>
        <?php
        // Reset result pointer
        mysqli_data_seek($result, 0);
        while ($order = mysqli_fetch_assoc($result)):

            // Resolve item IDs to names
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

            $status = strtolower($order['status']);
            $badge_class = "badge-$status";
        ?>
            <tr>
                <td><strong>#<?php echo $order['id']; ?></strong></td>
                <td><?php echo htmlspecialchars($order['user']); ?></td>
                <td class="items-cell"><?php echo htmlspecialchars($items_display); ?></td>
                <td><strong>₹<?php echo number_format($order['total'], 2); ?></strong></td>
                <td>
                    <span class="badge <?php echo $badge_class; ?>">
                        <?php echo htmlspecialchars($order['status']); ?>
                    </span>
                </td>
                <td><?php echo date("d M Y, h:i A", strtotime($order['created_at'])); ?></td>
                <td>
                    <form method="POST" class="status-form" style="display:flex; align-items:center;">
                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                        <select name="status">
                            <option value="pending"   <?php if($order['status']=='pending')   echo 'selected'; ?>>Pending</option>
                            <option value="paid"      <?php if($order['status']=='paid')      echo 'selected'; ?>>Paid</option>
                            <option value="preparing" <?php if($order['status']=='preparing') echo 'selected'; ?>>Preparing</option>
                            <option value="delivered" <?php if($order['status']=='delivered') echo 'selected'; ?>>Delivered</option>
                            <option value="cancelled" <?php if($order['status']=='cancelled') echo 'selected'; ?>>Cancelled</option>
                        </select>
                        <button type="submit" name="update_status">✔</button>
                    </form>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <?php else: ?>
        <p style="text-align:center; color:#999; font-size:18px; padding:40px;">No orders yet.</p>
    <?php endif; ?>
</div>

</body>
</html>