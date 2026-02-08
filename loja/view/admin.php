<?php
session_start();
require_once '../controller/AdminController.php';

$adminController = new AdminController();

// Handle login
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    if ($adminController->login($email, $password)) {
        $_SESSION['admin_logged_in'] = true;
    } else {
        $loginError = "Credenciais inválidas.";
    }
}

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

// Handle actions
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['update_user'])) {
        $adminController->updateUser($_POST['user_id'], $_POST['email']);
    } elseif (isset($_POST['delete_user'])) {
        $adminController->deleteUser($_POST['user_id']);
    } elseif (isset($_POST['add_product'])) {
        $adminController->addProduct($_POST['name'], $_POST['description'], $_POST['price'], $_POST['image'] ?? '');
    } elseif (isset($_POST['update_product'])) {
        $adminController->updateProduct($_POST['product_id'], $_POST['name'], $_POST['description'], $_POST['price'], $_POST['image'] ?? '');
    } elseif (isset($_POST['delete_product'])) {
        $adminController->deleteProduct($_POST['product_id']);
    }
}

$usersWithCarts = $adminController->getUsersWithCarts();
$products = $adminController->getAllProducts();
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Painel Admin</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        .header {
            background-color: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
            position: relative;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 2.5em;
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
            margin: 0 auto;
        }
        h2 {
            color: #2c3e50;
            border-bottom: 2px solid #3498db;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .section {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .user-card, .product-card {
            border: 1px solid #ddd;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #fafafa;
        }
        .user-card h3, .product-card h3 {
            margin-top: 0;
            color: #2c3e50;
        }
        form {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input[type="text"], input[type="email"], input[type="number"], textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        textarea {
            height: 80px;
            resize: vertical;
        }
        button {
            background-color: #27ae60;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 4px;
            cursor: pointer;
            margin-right: 10px;
        }
        button:hover {
            background-color: #229954;
        }
        .delete-btn {
            background-color: #e74c3c;
        }
        .delete-btn:hover {
            background-color: #c0392b;
        }
        ul {
            list-style-type: none;
            padding: 0;
        }
        li {
            background-color: #ecf0f1;
            padding: 8px;
            margin-bottom: 5px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Painel Administrativo</h1>
        <a href="?logout=1" class="logout">Logout</a>
    </div>
    <div class="container">
        <div class="section">
            <h2>Usuários e Carrinhos</h2>
            <?php foreach ($usersWithCarts as $userCart): ?>
                <div class="user-card">
                    <h3>Usuário: <?php echo htmlspecialchars($userCart['user']['email']); ?></h3>
                    <form method="POST">
                        <input type="hidden" name="user_id" value="<?php echo $userCart['user']['id']; ?>">
                        <label>Email: <input type="email" name="email" value="<?php echo htmlspecialchars($userCart['user']['email']); ?>" required></label>
                        <button type="submit" name="update_user">Atualizar</button>
                        <button type="submit" name="delete_user" class="delete-btn" onclick="return confirm('Tem certeza?')">Deletar</button>
                    </form>
                    <h4>Carrinho:</h4>
                    <ul>
                        <?php foreach ($userCart['cart'] as $item): ?>
                            <li><?php echo htmlspecialchars($item['name']); ?> - Quantidade: <?php echo $item['quantity']; ?> - Preço: R$<?php echo $item['price']; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="section">
            <h2>Produtos da Loja</h2>
            <form method="POST" enctype="multipart/form-data">
                <label>Nome: <input type="text" name="name" required></label>
                <label>Descrição: <textarea name="description"></textarea></label>
                <label>Preço: <input type="number" step="0.01" name="price" required></label>
                <label>Imagem: <input type="file" name="image" accept="image/*"></label>
                <button type="submit" name="add_product">Adicionar Produto</button>
            </form>

            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                        <input type="hidden" name="old_image" value="<?php echo htmlspecialchars($product['image']); ?>">
                        <label>Nome: <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>" required></label>
                        <label>Descrição: <textarea name="description"><?php echo htmlspecialchars($product['description']); ?></textarea></label>
                        <label>Preço: <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required></label>
                        <label>Imagem: <input type="file" name="image" accept="image/*"></label>
                        <?php if (!empty($product['image'])): ?>
                            <p>Imagem atual: <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="Imagem do produto" style="max-width: 100px;"></p>
                        <?php endif; ?>
                        <button type="submit" name="update_product">Atualizar</button>
                        <button type="submit" name="delete_product" class="delete-btn" onclick="return confirm('Tem certeza?')">Deletar</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php
    if (isset($_GET['logout'])) {
        session_destroy();
        header('Location: login.php');
        exit;
    }
    ?>
</body>
</html>
