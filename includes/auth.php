<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: /restaurant/login.php");
    exit();
}
?>