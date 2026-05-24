<?php
session_start();

$page = $_GET['page'] ?? 'menu';

if (!isset($_SESSION['user'])) {
    include "login.php";
} else {
    if ($page == 'dashboard') include "user/dashboard.php";
    if ($page == 'menu')      include "user/menu.php";
    if ($page == 'cart')      include "user/cart.php";
    if ($page == 'checkout')  include "user/checkout.php";
    if ($page == 'orders')    include "user/orders.php";
}
?>