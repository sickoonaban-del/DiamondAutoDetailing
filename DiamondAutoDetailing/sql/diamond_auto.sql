-- ============================================
-- Diamond Auto Detailing - Database Schema
-- Import this in phpMyAdmin or run in MySQL
-- ============================================

CREATE DATABASE IF NOT EXISTS diamond_auto_detailing;
USE diamond_auto_detailing;

-- USERS TABLE
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- SERVICES TABLE
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(50) NOT NULL,  -- 'car' or 'motorcycle'
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    is_popular TINYINT(1) DEFAULT 0
);

-- CART TABLE
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    service_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

-- APPOINTMENTS TABLE
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    address TEXT NOT NULL,
    notes TEXT,
    payment_method VARCHAR(50) DEFAULT 'cash',
    total_amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(30) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- APPOINTMENT ITEMS TABLE
CREATE TABLE IF NOT EXISTS appointment_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT NOT NULL,
    service_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE CASCADE
);

-- ============================================
-- SEED: Insert Services
-- ============================================
INSERT INTO services (category, name, description, price, is_popular) VALUES
-- Car Services
('car', 'Exterior Wash', 'Complete exterior cleaning and shine.', 299.00, 0),
('car', 'Interior Detailing', 'Deep cleaning for seats and dashboard.', 499.00, 1),
('car', 'Full Car Detailing', 'Interior and exterior detailing package.', 799.00, 1),
('car', 'Engine Bay Cleaning', 'Safe cleaning for engine components.', 599.00, 0),
('car', 'Paint Protection', 'Premium coating that protects your paint.', 1299.00, 1),
('car', 'Headlight Restoration', 'Restore cloudy headlights to crystal clarity.', 399.00, 0),
('car', 'Wax and Polish', 'Professional wax for a mirror shine.', 549.00, 0),
('car', 'Odor Removal', 'Remove unwanted smells inside your car.', 349.00, 0),
-- Motorcycle Services
('motorcycle', 'Motorcycle Exterior Wash', 'Thorough wash for motorcycles and scooters.', 199.00, 0),
('motorcycle', 'Motorcycle Chain Cleaning', 'Clean and lubricate your bike\'s chain for smooth riding.', 149.00, 0),
('motorcycle', 'Helmet Cleaning', 'Sanitize and clean helmets and visors.', 99.00, 0),
('motorcycle', 'Motorcycle Engine Detailing', 'Safe and effective cleaning for motorcycle engines.', 399.00, 1),
('motorcycle', 'Paint Touch-Up', 'Repair scratches and restore bike paint.', 499.00, 0),
('motorcycle', 'Wheel & Rim Cleaning', 'Deep clean tires and rims for a polished look.', 249.00, 0),
('motorcycle', 'Leather Seat Care', 'Condition and clean motorcycle leather seats.', 299.00, 0),
('motorcycle', 'Motorcycle Odor Removal', 'Eliminate unpleasant odors from helmets and storage areas.', 199.00, 0);
