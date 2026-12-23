CREATE DATABASE IF NOT EXISTS farmfresh_db;

USE farmfresh_db;

-- ========================================================
-- USERS
-- ========================================================
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(20) NOT NULL UNIQUE,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(30) NOT NULL,
    age TINYINT UNSIGNED NULL,
    gender VARCHAR(20) NULL,                 -- 'Male', 'Female' or 'Prefer not to say'
    purok VARCHAR(50) NULL,
    barangay VARCHAR(50) NULL,
    user_type VARCHAR(20) NOT NULL,          -- 'Customer' or 'Farmer'
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ========================================================
-- SECURITY: authentication questions, OTP, lockouts, IP block
-- ========================================================
CREATE TABLE IF NOT EXISTS user_security_answers (
    user_id INT NOT NULL,
    question_id INT NOT NULL,
    answer_hash VARCHAR(255) NOT NULL,
    PRIMARY KEY (user_id, question_id),
    CONSTRAINT fk_answers_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS password_resets (
    reset_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    otp_hash VARCHAR(255) NOT NULL,
    attempts INT NOT NULL DEFAULT 0,
    expires_at DATETIME NOT NULL,
    CONSTRAINT fk_resets_user FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS login_lock (
    lock_key VARCHAR(120) PRIMARY KEY,
    failed_count INT NOT NULL DEFAULT 0,
    locked_until DATETIME NULL
);

CREATE TABLE IF NOT EXISTS login_attempts (
    attempt_id INT AUTO_INCREMENT PRIMARY KEY,
    ip VARCHAR(45) NOT NULL,
    attempted_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_ip_time (ip, attempted_at)
);

-- ========================================================
-- PRODUCTS  (listed by Farmer accounts)
-- ========================================================
CREATE TABLE IF NOT EXISTS products (
    product_id INT AUTO_INCREMENT PRIMARY KEY,
    farmer_id INT NOT NULL,
    product_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL DEFAULT 'Other',
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    unit VARCHAR(20) NOT NULL DEFAULT 'kg',
    quantity_available INT NOT NULL DEFAULT 0,
    image_emoji VARCHAR(10) NOT NULL DEFAULT '🌾',
    status ENUM('active','inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_products_farmer FOREIGN KEY (farmer_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- ========================================================
-- ORDERS  (placed by Customer accounts)
-- ========================================================
CREATE TABLE IF NOT EXISTS orders (
    order_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
    delivery_address VARCHAR(255) NOT NULL,
    notes VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_customer FOREIGN KEY (customer_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- ========================================================
-- ORDER ITEMS  (one row per product within an order; status
-- is tracked per item so each farmer manages only the items
-- that belong to their own products)
-- ========================================================
CREATE TABLE IF NOT EXISTS order_items (
    order_item_id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NULL,
    farmer_id INT NOT NULL,
    product_name VARCHAR(100) NOT NULL,  -- snapshot, survives product edits/deletes
    quantity INT NOT NULL,
    price_each DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    status ENUM('pending','confirmed','fulfilled','cancelled') NOT NULL DEFAULT 'pending',
    CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE SET NULL,
    CONSTRAINT fk_items_farmer FOREIGN KEY (farmer_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- ========================================================
-- Sample products (optional - safe to delete)
-- ========================================================
-- INSERT INTO products (farmer_id, product_name, category, description, price, unit, quantity_available, image_emoji)
-- VALUES (1, 'Fresh Tomatoes', 'Vegetables', 'Vine-ripened tomatoes picked this morning.', 65.00, 'kg', 50, '🍅');
