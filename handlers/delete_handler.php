<?php
session_start();

$productId = $_GET['id'];

if (isset($_SESSION['cart'][$productId])) {
    unset($_SESSION['cart'][$productId]);
}

header("Location: ../cart.php");
exit;


