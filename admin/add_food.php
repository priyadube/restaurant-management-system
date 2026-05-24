<?php
session_start();
require_once __DIR__ . '/../db/db.php';

$msg = "";

if (isset($_POST['add'])) {
    $name  = mysqli_real_escape_string($conn, $_POST['name']);
    $price = (float)$_POST['price'];

    if (mysqli_query($conn, "INSERT INTO food(name, price) VALUES('$name', '$price')")) {
        $msg = "✅ Food item added successfully!";
    } else {
        $msg = "❌ Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Food – Admin</title>
    <link rel="stylesheet" href="/restaurant/assets/css/style.css">
    <style>
        .admin-wrap {
            max-width: 500px;
            margin: 60px auto;
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        }
        .admin-wrap h2 { color: #e23744; margin-bottom: 20px; }
        .admin-wrap input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
            box-sizing: border-box;
        }
        .admin-wrap button {
            width: 100%;
            padding: 12px;
            background: #e23744;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        .msg { margin-top: 14px; font-size: 15px; }
    </style>
</head>
<body>
<div class="admin-wrap">
    <h2>🍔 Add Food Item</h2>
    <form method="POST">
        <input type="text"   name="name"  placeholder="Food Name"  required>
        <input type="number" name="price" placeholder="Price (₹)"  required min="1">
        <button type="submit" name="add">Add Food</button>
    </form>
    <?php if ($msg): ?>
        <p class="msg"><?php echo $msg; ?></p>
    <?php endif; ?>
    <br>
    <a href="/restaurant/index.php?page=menu" style="color:#e23744;">← View Menu</a>
</div>
</body>
</html>