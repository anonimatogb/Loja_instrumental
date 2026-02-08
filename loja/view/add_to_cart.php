<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = $_POST['product_id'];
    $quantity = $_POST['quantity'];

    require_once '../controller/CartController.php';
    $cartController = new CartController();
    $cartController->addToCart($_SESSION['user_id'], $product_id, $quantity);
}

header('Location: inicio.php');
exit;
?>
