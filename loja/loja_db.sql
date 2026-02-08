-- SQL script to create the loja_db database and tables for import into MySQL

-- Create the database
CREATE DATABASE IF NOT EXISTS loja_db;
USE loja_db;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'client') DEFAULT 'client' NOT NULL
);

-- Create products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    image VARCHAR(255)
);

-- Create orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total DECIMAL(10, 2) NOT NULL,
    status VARCHAR(50) DEFAULT 'pending'
);

-- Create order_items table
CREATE TABLE IF NOT EXISTS order_items (
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    PRIMARY KEY (order_id, product_id),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Create cart table
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Optional: Insert sample data for testing
INSERT INTO products (name, description, price, image) VALUES
('Guitarra Acústica', 'Guitarra acústica de alta qualidade, ideal para iniciantes e profissionais.', 1500.00, 'guitarra.jpg'),
('Piano Digital', 'Piano digital com 88 teclas, sons realistas e conectividade USB.', 2500.00, 'piano.jpg'),
('Bateria Eletrônica', 'Bateria eletrônica completa com pads sensíveis e sons variados.', 1800.00, 'bateria.jpg'),
('Violino', 'Violino clássico de madeira, perfeito para concertos e prática.', 1200.00, 'violino.jpg');

-- Insert admin user
INSERT INTO users (email, password) VALUES ('admin@hotmail.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- hashed for '123'
