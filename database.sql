-- Digital Freight Brokerage Database Schema for Nepal Market
-- Database: nepal_freight_db

CREATE DATABASE IF NOT EXISTS nepal_freight_db;
USE nepal_freight_db;

-- Users Table (Shippers and Drivers)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    phone VARCHAR(10) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('shipper', 'driver') NOT NULL,
    license_number VARCHAR(50) DEFAULT NULL,
    vehicle_type VARCHAR(50) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Loads Table (Freight postings)
CREATE TABLE IF NOT EXISTS loads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    shipper_id INT NOT NULL,
    load_type VARCHAR(100) NOT NULL,
    material VARCHAR(100) NOT NULL,
    origin VARCHAR(100) NOT NULL,
    destination VARCHAR(100) NOT NULL,
    route VARCHAR(255) NOT NULL,
    weight DECIMAL(10,2) NOT NULL,
    budget DECIMAL(10,2) NOT NULL,
    status ENUM('available', 'assigned', 'completed', 'cancelled') DEFAULT 'available',
    pickup_date DATE NOT NULL,
    delivery_date DATE DEFAULT NULL,
    description TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (shipper_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_shipper (shipper_id),
    INDEX idx_route (origin, destination)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Bids Table (Driver bids on loads)
CREATE TABLE IF NOT EXISTS bids (
    id INT AUTO_INCREMENT PRIMARY KEY,
    load_id INT NOT NULL,
    driver_id INT NOT NULL,
    bid_amount DECIMAL(10,2) NOT NULL,
    estimated_delivery_time INT NOT NULL COMMENT 'In hours',
    message TEXT DEFAULT NULL,
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (load_id) REFERENCES loads(id) ON DELETE CASCADE,
    FOREIGN KEY (driver_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_load (load_id),
    INDEX idx_driver (driver_id),
    INDEX idx_status (status),
    UNIQUE KEY unique_bid (load_id, driver_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert sample data for testing
INSERT INTO users (full_name, email, phone, password, role) VALUES
('Ram Prasad Sharma', 'ram.sharma@example.com', '9841234567', '12345678', 'shipper'),
('Hari Bahadur Tamang', 'hari.tamang@example.com', '9851234567', '123456789', 'driver');

-- Note: Default password for sample users is 'password123'
-- In production, always use proper password hashing with password_hash() function
