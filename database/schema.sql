-- Anisha Uniform Center - Database Schema
-- Import this file in phpMyAdmin (XAMPP) to create the database

CREATE DATABASE IF NOT EXISTS anisha_uniform_center;
USE anisha_uniform_center;

-- ==========================
-- USERS (customers + admin)
-- ==========================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20),
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default admin account (password: admin123 -- CHANGE AFTER FIRST LOGIN)
-- Password hash generated with PHP password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO users (name, email, phone, password, role) VALUES
('Anisha Admin', 'admin@anishauniform.com', '03000000000', '$2y$10$92IXUNpkjO0rOQ5byMi.YeIuoXZLmnHT2xnQDcvhCkXi9V3xNqvXO', 'admin');
-- NOTE: the hash above is a placeholder. Run generate_admin_password.php (included) to
-- create a real hash for your chosen password, then update this row.

-- ==========================
-- PRODUCTS (uniform designs)
-- ==========================
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    category VARCHAR(80) NOT NULL, -- e.g. School, College, Office, Sports
    description TEXT,
    fabric VARCHAR(100),
    price DECIMAL(10,2) NOT NULL,
    sizes VARCHAR(150) NOT NULL DEFAULT 'S,M,L,XL', -- comma separated
    image VARCHAR(255) DEFAULT 'default-uniform.jpg',
    stock_status ENUM('in_stock', 'made_to_order', 'out_of_stock') DEFAULT 'made_to_order',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==========================
-- ORDERS
-- ==========================
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cod', 'bank_transfer') DEFAULT 'cod',
    status ENUM('pending', 'confirmed', 'stitching', 'out_for_delivery', 'delivered', 'cancelled') DEFAULT 'pending',
    delivery_name VARCHAR(100) NOT NULL,
    delivery_phone VARCHAR(20) NOT NULL,
    delivery_address TEXT NOT NULL,
    delivery_city VARCHAR(80) DEFAULT 'Karachi',
    delivery_rider_name VARCHAR(100),
    delivery_notes TEXT,
    order_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- ==========================
-- ORDER ITEMS
-- ==========================
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    size VARCHAR(10) NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    unit_price DECIMAL(10,2) NOT NULL,
    custom_notes VARCHAR(255),
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- ==========================
-- AI DESIGN REQUESTS
-- ==========================
CREATE TABLE ai_design_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    school_or_business_name VARCHAR(150),
    uniform_type VARCHAR(80),
    preferred_colors VARCHAR(150),
    style_notes TEXT,
    ai_suggestion TEXT,
    status ENUM('new', 'reviewed', 'converted_to_order') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Sample products so the catalog isn't empty on first run
INSERT INTO products (name, category, description, fabric, price, sizes, stock_status) VALUES
('Classic School Shirt & Trouser Set', 'School', 'Standard school uniform set, durable everyday fabric, available in solid colors.', 'Cotton Blend', 1800.00, 'S,M,L,XL,XXL', 'made_to_order'),
('Summer Sports Kit', 'Sports', 'Lightweight breathable sports uniform for PT and games day.', 'Polyester Dri-fit', 2200.00, 'S,M,L,XL', 'made_to_order'),
('Office Formal Shirt', 'Office', 'Corporate formal shirt, tailored fit, available with company logo embroidery.', 'Cotton', 2500.00, 'S,M,L,XL,XXL', 'made_to_order'),
('College Blazer', 'College', 'Premium blazer with badge embroidery option.', 'Wool Blend', 4500.00, 'S,M,L,XL', 'made_to_order');
