-- SweetBites part 2: menu and product management (products table)
CREATE DATABASE IF NOT EXISTS sweetbites_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sweetbites_db;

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

