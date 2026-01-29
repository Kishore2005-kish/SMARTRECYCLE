-- =====================================================
-- Smart Incentive Recycle Tracker - Database Schema
-- Clean | Normalized | Practical
-- =====================================================

CREATE DATABASE IF NOT EXISTS recycle_tracker;
USE recycle_tracker;

-- =====================================================
-- 1. USERS
-- =====================================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(120) UNIQUE NOT NULL,
    phone VARCHAR(15) UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user','admin') DEFAULT 'user',
    total_points INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- =====================================================
-- 2. WASTE TYPES (static categories)
-- =====================================================
CREATE TABLE waste_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    points_per_kg INT NOT NULL
);

-- sample categories
INSERT INTO waste_types (name, points_per_kg) VALUES
('Plastic', 10),
('Paper', 5),
('Metal', 15),
('Glass', 8),
('E-Waste', 20);


-- =====================================================
-- 3. COLLECTION CENTERS
-- =====================================================
CREATE TABLE centers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    center_name VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,
    contact VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- =====================================================
-- 4. WASTE SUBMISSIONS
-- =====================================================
CREATE TABLE submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    waste_type_id INT NOT NULL,
    center_id INT NOT NULL,
    weight_kg DECIMAL(6,2) NOT NULL,
    points_earned INT NOT NULL,
    status ENUM('pending','approved','rejected') DEFAULT 'pending',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (waste_type_id) REFERENCES waste_types(id),
    FOREIGN KEY (center_id) REFERENCES centers(id)
);


-- =====================================================
-- 5. REWARDS (what users can redeem)
-- =====================================================
CREATE TABLE rewards (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reward_name VARCHAR(120) NOT NULL,
    description TEXT,
    points_required INT NOT NULL,
    stock INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


-- =====================================================
-- 6. REDEMPTIONS
-- =====================================================
CREATE TABLE redemptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    reward_id INT NOT NULL,
    points_used INT NOT NULL,
    status ENUM('processing','completed','cancelled') DEFAULT 'processing',
    redeemed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (reward_id) REFERENCES rewards(id)
);


-- =====================================================
-- 7. POINTS HISTORY (audit log)
-- =====================================================
CREATE TABLE points_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    change_points INT,
    reason VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);


-- =====================================================
-- INDEXES (performance)
-- =====================================================
CREATE INDEX idx_user_submissions ON submissions(user_id);
CREATE INDEX idx_submission_status ON submissions(status);
CREATE INDEX idx_redemption_user ON redemptions(user_id);
