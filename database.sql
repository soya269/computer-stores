CREATE DATABASE IF NOT EXISTS computer_store;
USE computer_store;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT IGNORE INTO admins (username, password)
VALUES ('admin', 'admin123');

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    brand VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    image VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    is_viral TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_product (name, brand, price)
);

INSERT IGNORE INTO products (name, brand, price, image, description, stock, is_viral) VALUES
('Gaming Laptop', 'ASUS', 1200.00, 'uploads/gaming-laptop.jpg', 'High performance gaming laptop for gaming, design and study. Includes 2 years official warranty covering manufacturing defects and hardware service support.', 10, 1),
('Office Desktop PC', 'Dell', 750.00, 'uploads/desktop-pc.jpg', 'Reliable office desktop PC for business, home and student work. Includes 1 year official warranty covering motherboard, processor and hardware defects.', 15, 1),
('Mechanical Keyboard', 'Logitech', 85.00, 'uploads/keyboard.jpg', 'Mechanical RGB keyboard with comfortable keys and durable design. Includes 1 year warranty covering switch and hardware manufacturing defects.', 30, 1),
('Gaming Mouse', 'Razer', 45.00, 'uploads/gaming-mouse.jpg', 'Comfortable and responsive gaming mouse for daily use and competitive play. Includes 1 year warranty covering hardware and sensor defects.', 25, 1),
('24 Inch Monitor', 'Samsung', 180.00, 'uploads/monitor.jpg', '24 inch Full HD monitor with clear display and modern design. Includes 2 years warranty covering panel and hardware manufacturing defects.', 20, 0),
('SSD 1TB', 'Kingston', 95.00, 'uploads/ssd-1tb.jpg', 'Fast 1TB SSD for better speed, storage and system performance. Includes 3 years limited warranty covering manufacturing defects under normal usage.', 40, 0);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    address TEXT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_order_items_order
        FOREIGN KEY (order_id) REFERENCES orders(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_order_items_product
        FOREIGN KEY (product_id) REFERENCES products(id)
        ON DELETE CASCADE
);