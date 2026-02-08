<?php
session_start();
require_once '../controller/OrderController.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$orderController = new OrderController();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once '../controller/CartController.php';
    $cartController = new CartController();
    $cart = $cartController->getCart($_SESSION['user_id']);
    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    $order_id = $orderController->createOrder($_SESSION['user_id'], $cart, $total);
    $cartController->clearCart($_SESSION['user_id']); // Clear cart after order

    $order = $orderController->getOrderById($order_id);
    $order_items = $orderController->getOrderItems($order_id);
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Finalização - Loja de Instrumentos Musicais</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            color: #333;
        }
        .header {
            background-color: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
            position: relative;
        }
        .header h1 {
            margin: 0;
            font-size: 2.5em;
            font-family: 'Georgia', serif;
        }
        .back-link {
            position: absolute;
            top: 20px;
            left: 20px;
            background-color: #f39c12;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }
        .back-link:hover {
            background-color: #e67e22;
        }
        .logout {
            position: absolute;
            top: 20px;
            right: 20px;
            background-color: #e74c3c;
            color: white;
            padding: 10px 15px;
            text-decoration: none;
            border-radius: 5px;
        }
        .logout:hover {
            background-color: #c0392b;
        }
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        h1, h3 {
            color: #2c3e50;
        }
        .success {
            color: #27ae60;
            font-weight: bold;
        }
        .total {
            font-size: 1.2em;
            font-weight: bold;
            color: #e74c3c;
        }
        ul {
            list-style-type: none;
            padding: 0;
        }
        li {
            background-color: #ecf0f1;
            margin: 10px 0;
            padding: 10px;
            border-radius: 5px;
        }
        .checkout-btn {
            background-color: #27ae60;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1.2em;
            display: block;
            margin: 20px auto;
        }
        .checkout-btn:hover {
            background-color: #229954;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Finalização do Pedido</h1>
        <a href="inicio.php" class="back-link">Voltar ao Início</a>
        <a href="logout.php" class="logout">Sair</a>
    </div>
    <div class="container">
        <?php if (isset($order)): ?>
            <h1 class="success">Pedido Finalizado com Sucesso!</h1>
            <p>Pedido #<?php echo $order['id']; ?> realizado com sucesso!</p>
            <p class="total">Total: R$ <?php echo number_format($order['total'], 2, ',', '.'); ?></p>
            <h3>Itens do Pedido:</h3>
            <ul>
                <?php foreach ($order_items as $item): ?>
                    <li><?php echo htmlspecialchars($item['name']); ?> - Quantidade: <?php echo $item['quantity']; ?> - R$ <?php echo number_format($item['price'], 2, ',', '.'); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <h3>Confirmar Pedido</h3>
            <?php
            require_once '../controller/CartController.php';
            $cartController = new CartController();
            $cart = $cartController->getCart($_SESSION['user_id']);
            $total = array_sum(array_map(function($item) { return $item['price'] * $item['quantity']; }, $cart));
            ?>
            <p class="total">Total: R$ <?php echo number_format($total, 2, ',', '.'); ?></p>
            <form method="POST">
                <button type="submit" class="checkout-btn">Finalizar Compra</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
