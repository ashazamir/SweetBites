-- SweetBites COMPLETE database (parts 1, 2 and 3 together). Import this one if unsure.
CREATE DATABASE IF NOT EXISTS sweetbites_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sweetbites_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Upgrades an older users table that has no role column.
ALTER TABLE users ADD COLUMN IF NOT EXISTS role VARCHAR(10) NOT NULL DEFAULT 'user';

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(255),
    price DECIMAL(8,2) NOT NULL,
    category VARCHAR(20) NOT NULL,
    image VARCHAR(100)
);

INSERT IGNORE INTO products (name, description, price, category, image) VALUES
('Chocolate & Strawberry Doughnut','Soft doughnut with chocolate and strawberry toppings.',6,'Desserts','doughnut.jpg'),
('Assorted Desserts','A delightful selection of sweet treats.',20,'Desserts','desserts.jpg'),
('Chocolate Cake','Rich chocolate cake for chocolate lovers.',18,'Cakes','chocolate-cake.jpg'),
('Carrot Cake','Moist carrot cake with creamy frosting.',18,'Cakes','carrot-cake.jpg'),
('Berry Cake','Delicious cake topped with fresh berries.',20,'Cakes','berry-cake.jpg'),
('Ice Cream','A creamy and refreshing frozen treat.',12,'Desserts','ice-cream.jpg'),
('Mango Smoothie','A refreshing mango drink.',15,'Drinks','mango-smoothie.jpg'),
('Strawberry Lemonade','A fruity drink with strawberry and lemon flavours.',16,'Drinks','strawberry-lemonade.jpg'),
('Fresh Tea','A warm and comforting cup of tea.',15,'Drinks','tea.jpg');

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message VARCHAR(1000) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- To make an account the shop admin, register first, then run:
-- UPDATE users SET role = 'admin' WHERE email = 'your@email.com';
