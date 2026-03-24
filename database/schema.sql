-- Forest Management System Database Schema

CREATE DATABASE IF NOT EXISTS forest_management;
USE forest_management;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Forests table
CREATE TABLE IF NOT EXISTS forests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    location VARCHAR(200) NOT NULL,
    area DECIMAL(10, 2) NOT NULL,
    description TEXT,
    image_path VARCHAR(255),
    status ENUM('active', 'protected', 'restricted') DEFAULT 'active',
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Reports table
CREATE TABLE IF NOT EXISTS reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    forest_id INT,
    title VARCHAR(200) NOT NULL,
    description TEXT NOT NULL,
    report_type ENUM('fire', 'illegal_logging', 'wildlife', 'pollution', 'other') NOT NULL,
    status ENUM('pending', 'in_progress', 'resolved') DEFAULT 'pending',
    location VARCHAR(200),
    image_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (forest_id) REFERENCES forests(id)
);

-- Activities table
CREATE TABLE IF NOT EXISTS activities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    forest_id INT NOT NULL,
    activity_type ENUM('planting', 'maintenance', 'inspection', 'harvesting') NOT NULL,
    description TEXT,
    performed_by INT,
    date_performed DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (forest_id) REFERENCES forests(id),
    FOREIGN KEY (performed_by) REFERENCES users(id)
);

-- Insert default admin user (password: admin123)
-- Password hash for "admin123" generated using password_hash()
INSERT INTO users (username, email, password, full_name, role) VALUES
('admin', 'admin@forest.com', '$2y$10$N9qo8uLOickgx2ZMRZoMyeIjZAgcfl7p92ldGxad68LJZdL17lhWy', 'Administrator', 'admin');

-- Insert sample forests
INSERT INTO forests (name, location, area, description, status, created_by) VALUES
('Green Valley Forest', 'Northern Region', 1500.50, 'A beautiful forest with diverse wildlife and vegetation.', 'active', 1),
('Mountain Pine Reserve', 'Eastern Highlands', 2300.75, 'Protected pine forest area with hiking trails.', 'protected', 1),
('Riverside Woods', 'Western Plains', 890.25, 'Forest along the river with rich biodiversity.', 'active', 1);

