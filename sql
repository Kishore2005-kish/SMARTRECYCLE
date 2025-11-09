-- DROP EXISTING DB (optional)
DROP DATABASE IF EXISTS smart_recycle;
CREATE DATABASE smart_recycle;
USE smart_recycle;

-- USERS TABLE
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) UNIQUE NOT NULL,
    phone VARCHAR(15),
    password VARCHAR(255) NOT NULL,
    uid VARCHAR(50) UNIQUE NOT NULL,
    total_points INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ADMIN TABLE
CREATE TABLE admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- TRASH CATEGORIES TABLE
CREATE TABLE trash_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    points_per_kg INT NOT NULL DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1
);

-- SUBMISSIONS TABLE (USER TRASH HISTORY)
CREATE TABLE submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    category_id INT NOT NULL,
    weight_kg DECIMAL(10,2) NOT NULL,
    points_awarded INT NOT NULL,
    admin_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES trash_categories(id),
    FOREIGN KEY (admin_id) REFERENCES admin(id)
);

-- REDEEM REQUESTS TABLE (optional but future-proof)
CREATE TABLE redeem_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    points_used INT NOT NULL,
    reward VARCHAR(100),
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- DEFAULT ADMIN ACCOUNT
INSERT INTO admin (username, password)
VALUES ('admin', 'admin123');  -- plain text password since you're not hashing

-- DEFAULT TRASH CATEGORIES
INSERT INTO trash_categories (name, points_per_kg) VALUES
('Plastic', 5),
('Paper', 3),
('Metal', 8),
('Glass', 4),
('E-waste', 10);

