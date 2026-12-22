-- SweetBites part 3: contact form (contact_messages table)
CREATE DATABASE IF NOT EXISTS sweetbites_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sweetbites_db;

CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message VARCHAR(1000) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
