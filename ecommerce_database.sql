-- 电商网站数据库创建脚本
-- 数据库名称: ecommerce_db

-- 创建数据库
CREATE DATABASE IF NOT EXISTS ecommerce_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 使用数据库
USE ecommerce_db;

-- 1. 用户表 (users)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    role ENUM('admin', 'customer') DEFAULT 'customer',
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. 类别表 (categories)
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) UNIQUE NOT NULL
);

-- 3. 产品表 (products)
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock INT DEFAULT 0,
    image_URL VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- 4. 用户令牌表 (user_tokens) - 用于记住登录状态
CREATE TABLE IF NOT EXISTS user_tokens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    selector VARCHAR(12) NOT NULL,
    hashed_validator VARCHAR(64) NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 5. 密码重置表 (password_resets) - 用于密码重置功能
CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    selector VARCHAR(12) NOT NULL,
    hashed_token VARCHAR(64) NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 插入默认管理员用户 (密码为 'admin123' 的哈希值)
INSERT INTO users (name, email, password, role) VALUES 
('Admin User', 'admin@example.com', '$2y$10$4JiG8rR3zQV5xT8W9b6QkeuEZbN.EOaE2g.9j9p7J8Q6V6z5b4a2u', 'admin');

-- 插入一些示例类别
INSERT INTO categories (name) VALUES 
('Electronics'),
('Clothing'),
('Books'),
('Home & Kitchen'),
('Sports & Outdoors');

-- 插入一些示例产品
INSERT INTO products (category_id, name, description, price, stock, image_URL) VALUES 
(1, 'Smartphone XYZ', 'Latest smartphone with advanced features', 699.99, 50, 'uploads/products/smartphone.jpg'),
(2, 'Casual T-Shirt', 'Comfortable cotton t-shirt', 19.99, 100, 'uploads/products/tshirt.jpg'),
(3, 'Programming Book', 'Learn programming from scratch', 39.99, 30, 'uploads/products/book.jpg'),
(4, 'Coffee Maker', 'Automatic coffee maker for your kitchen', 89.99, 25, 'uploads/products/coffee_maker.jpg'),
(5, 'Running Shoes', 'Lightweight running shoes for athletes', 79.99, 40, 'uploads/products/shoes.jpg');