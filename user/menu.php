<?php
// session already started in index.php
require_once __DIR__ . '/../db/db.php';

if (!isset($_SESSION['user'])) {
    header("Location: /restaurant/login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM food");
if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Menu – Restaurant</title>
    <link rel="stylesheet" href="/restaurant/assets/css/style.css">
</head>
<body>

<header>🍽️ Restaurant Menu</header>

<div class="nav">
    <a href="/restaurant/index.php?page=menu">Menu</a>
    <a href="/restaurant/index.php?page=cart">🛒 Cart</a>
    <a href="/restaurant/logout.php">Logout</a>
</div>

<div class="container">
<?php while ($row = mysqli_fetch_assoc($result)) : ?>
    <div class="card">
        <h3><?php echo htmlspecialchars($row['name']); ?></h3>
        <p>₹<?php echo htmlspecialchars($row['price']); ?></p>
        <form method="POST" action="/restaurant/user/cart.php">
            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
            <button type="submit">Add to Cart</button>
        </form>
    </div>
<?php endwhile; ?>
</div>

</body>
</html>