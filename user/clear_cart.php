<?php
session_start();
unset($_SESSION['cart']);
header("Location: /restaurant/user/cart.php");
exit();
?>
