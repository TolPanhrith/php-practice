CREATE DATABASE php_ajax_image;

USE php_ajax_image;

CREATE TABLE products(
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(250) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    description TEXT NULL,
    image VARCHAR(250) NULL,
    create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
