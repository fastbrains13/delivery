-- Migration: delivery-specific tables
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- Drivers (couriers)
CREATE TABLE drivers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(128) NOT NULL,
    phone VARCHAR(32) NOT NULL UNIQUE,
    vehicle_type_id INT NULL,
    status ENUM('available','busy','offline') DEFAULT 'offline',
    location_point POINT NULL,
    last_seen DATETIME NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_last_seen (last_seen)
) ENGINE=InnoDB;

-- Restaurants (if multi-restaurant)
CREATE TABLE restaurants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    address TEXT NULL,
    lat DECIMAL(10,6) NULL,
    lng DECIMAL(10,6) NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Delivery zones (polygon or simple radius)
CREATE TABLE delivery_zones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(128) NOT NULL,
    type ENUM('radius','polygon') DEFAULT 'radius',
    params TEXT NULL, -- json: {"radius":3000, "center": {lat,lng}} or polygon coords
    is_active TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Delivery fees per zone
CREATE TABLE delivery_fees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    zone_id INT NOT NULL,
    min_sum DECIMAL(12,2) DEFAULT 0,
    fee DECIMAL(12,2) DEFAULT 0,
    FOREIGN KEY (zone_id) REFERENCES delivery_zones(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Order assignments to drivers
CREATE TABLE order_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    driver_id INT NOT NULL,
    assigned_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    accepted_at DATETIME NULL,
    status ENUM('assigned','accepted','rejected','delivered','failed') DEFAULT 'assigned',
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (driver_id) REFERENCES drivers(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Order events / history (status changes)
CREATE TABLE order_events (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    event VARCHAR(64) NOT NULL,
    payload TEXT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Simple table-based queue for background jobs
CREATE TABLE queue_jobs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    topic VARCHAR(128) NOT NULL,
    payload TEXT NOT NULL,
    attempts INT DEFAULT 0,
    available_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    reserved_at DATETIME NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Vehicle types
CREATE TABLE vehicle_types (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(64) NOT NULL UNIQUE,
    title VARCHAR(128) NOT NULL
) ENGINE=InnoDB;

-- Schedules (work hours) for drivers/restaurants
CREATE TABLE schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    owner_type ENUM('driver','restaurant') NOT NULL,
    owner_id INT NOT NULL,
    weekday TINYINT NOT NULL, -- 0..6
    start_time TIME NOT NULL,
    end_time TIME NOT NULL
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;
