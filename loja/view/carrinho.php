<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once '../controller/CartController.php';
$cartController = new CartController();
$cart = $cartController->getCart($_SESSION['user_id']);
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Carrinho - Loja de Instrumentos Musicais</title>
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
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }
        .cart-item {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            margin: 15px 0;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .cart-item h3 {
            margin: 0;
            color: #2c3e50;
        }
        .cart-item p {
            margin: 5px 0;
        }
        .total {
            text-align: right;
            font-size: 1.5em;
            font-weight: bold;
            color: #e74c3c;
            margin-top: 20px;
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
        .empty-cart {
            text-align: center;
            font-size: 1.5em;
            color: #7f8c8d;
        }
        .btn-decrease, .btn-increase, .btn-remove {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 5px 10px;
            margin: 0 5px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 1em;
        }
        .btn-decrease:hover {
            background-color: #e74c3c;
        }
        .btn-increase:hover {
            background-color: #27ae60;
        }
        .btn-remove:hover {
            background-color: #95a5a6;
        }
        .btn-clear {
            background-color: #e74c3c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            margin-right: 10px;
        }
        .btn-clear:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Carrinho de Compras</h1>
        <a href="inicio.php" class="back-link">Voltar ao Início</a>
        <a href="login.php" class="logout">Sair</a>
    </div>
    <div class="container">
        <?php if (empty($cart)): ?>
            <p class="empty-cart">Seu carrinho está vazio.</p>
        <?php else: ?>
            <?php foreach ($cart as $item): ?>
                <div class="cart-item">
                    <div>
                        <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                        <p>Preço: R$ <?php echo number_format($item['price'], 2, ',', '.'); ?></p>
                        <p>Quantidade: <?php echo $item['quantity']; ?></p>
                    </div>
                    <div>
                        <p>Subtotal: R$ <?php echo number_format($item['price'] * $item['quantity'], 2, ',', '.'); ?></p>
                        <form method="POST" action="update_cart.php" style="display: inline;">
                            <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                            <input type="hidden" name="action" value="decrease">
                            <button type="submit" class="btn-decrease">-</button>
                        </form>
                        <form method="POST" action="update_cart.php" style="display: inline;">
                            <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                            <input type="hidden" name="action" value="increase">
                            <button type="submit" class="btn-increase">+</button>
                        </form>
                        <form method="POST" action="update_cart.php" style="display: inline;">
                            <input type="hidden" name="product_id" value="<?php echo $item['product_id']; ?>">
                            <input type="hidden" name="action" value="remove">
                            <button type="submit" class="btn-remove">Remover</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="total">
                Total: R$ <?php echo number_format($total, 2, ',', '.'); ?>
            </div>
            <form method="POST" action="update_cart.php" style="display: inline;">
                <input type="hidden" name="action" value="clear">
                <button type="submit" class="btn-clear">Esvaziar Carrinho</button>
            </form>
            <form method="POST" action="finalizacao.php">
                <button type="submit" class="checkout-btn">Finalizar Compra</button>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>
