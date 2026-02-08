<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    $product_id = $_POST['product_id'];

    require_once '../controller/CartController.php';
    $cartController = new CartController();

    if ($action == 'increase') {
        // Aumentar quantidade em 1
        $cart = $cartController->getCart($_SESSION['user_id']);
        $current_quantity = 0;
        foreach ($cart as $item) {
            if ($item['product_id'] == $product_id) {
                $current_quantity = $item['quantity'];
                break;
            }
        }
        $cartController->updateCart($_SESSION['user_id'], $product_id, $current_quantity + 1);
    } elseif ($action == 'decrease') {
        // Diminuir quantidade em 1, mas não abaixo de 1
        $cart = $cartController->getCart($_SESSION['user_id']);
        $current_quantity = 0;
        foreach ($cart as $item) {
            if ($item['product_id'] == $product_id) {
                $current_quantity = $item['quantity'];
                break;
            }
        }
        if ($current_quantity > 1) {
            $cartController->updateCart($_SESSION['user_id'], $product_id, $current_quantity - 1);
        }
    } elseif ($action == 'remove') {
        // Remover item do carrinho
        $cartController->removeFromCart($_SESSION['user_id'], $product_id);
    } elseif ($action == 'clear') {
        // Limpar todo o carrinho
        $cartController->clearCart($_SESSION['user_id']);
    }
}

header('Location: carrinho.php');
exit;
?>
