<?php
require_once 'config/db.php';

try {
    // Create database if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS loja_db");
    $pdo->exec("USE loja_db");

    // Drop tables in reverse order to avoid foreign key constraints
    $pdo->exec("DROP TABLE IF EXISTS cart");
    $pdo->exec("DROP TABLE IF EXISTS order_items");
    $pdo->exec("DROP TABLE IF EXISTS orders");
    $pdo->exec("DROP TABLE IF EXISTS products");
    $pdo->exec("DROP TABLE IF EXISTS users");

    // Create users table
    $pdo->exec("CREATE TABLE users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('admin', 'client') DEFAULT 'client' NOT NULL
    )");

    // Create products table
    $pdo->exec("CREATE TABLE products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        price DECIMAL(10, 2) NOT NULL,
        image VARCHAR(255)
    )");

    // Create orders table
    $pdo->exec("CREATE TABLE orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        total DECIMAL(10, 2) NOT NULL,
        status VARCHAR(50) DEFAULT 'pending'
    )");

    // Create order_items table
    $pdo->exec("CREATE TABLE order_items (
        order_id INT NOT NULL,
        product_id INT NOT NULL,
        quantity INT NOT NULL,
        price DECIMAL(10, 2) NOT NULL,
        PRIMARY KEY (order_id, product_id),
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    )");

    // Create cart table
    $pdo->exec("CREATE TABLE cart (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        product_id INT NOT NULL,
        quantity INT NOT NULL,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    )");

    // Insert sample data
    $pdo->exec("INSERT INTO products (name, description, price, image) VALUES
    ('Guitarra Acústica', 'Guitarra acústica de alta qualidade, ideal para iniciantes e profissionais.', 1500.00, 'guitarra.jpg'),
    ('Piano Digital', 'Piano digital com 88 teclas, sons realistas e conectividade USB.', 2500.00, 'piano.jpg'),
    ('Bateria Eletrônica', 'Bateria eletrônica completa com pads sensíveis e sons variados.', 1800.00, 'bateria.jpg'),
    ('Violino', 'Violino clássico de madeira, perfeito para concertos e prática.', 1200.00, 'violino.jpg')");

    // Insert admin user
    $hashed = password_hash('123', PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, ?)");
    $stmt->execute(['admin@hotmail.com', $hashed, 'admin']);

    echo "Database setup completed successfully!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
