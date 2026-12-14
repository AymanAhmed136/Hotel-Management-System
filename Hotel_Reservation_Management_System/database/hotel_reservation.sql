CREATE DATABASE IF NOT EXISTS hotel_reservation_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hotel_reservation_db;

CREATE TABLE customers (
    customer_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE admins (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE rooms (
    room_id INT AUTO_INCREMENT PRIMARY KEY,
    room_number VARCHAR(10) NOT NULL UNIQUE,
    room_type ENUM('Single','Double','Deluxe','Suite') NOT NULL,
    price_per_night DECIMAL(10,2) NOT NULL,
    capacity TINYINT UNSIGNED NOT NULL DEFAULT 2,
    description TEXT,
    status ENUM('Available','Maintenance') NOT NULL DEFAULT 'Available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CHECK (price_per_night >= 0),
    CHECK (capacity > 0)
) ENGINE=InnoDB;

CREATE TABLE reservations (
    reservation_id INT AUTO_INCREMENT PRIMARY KEY,
    customer_id INT NOT NULL,
    room_id INT NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    total_cost DECIMAL(10,2) NOT NULL,
    booking_status ENUM('Confirmed','Cancelled','Completed') NOT NULL DEFAULT 'Confirmed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_res_customer FOREIGN KEY (customer_id)
        REFERENCES customers(customer_id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_res_room FOREIGN KEY (room_id)
        REFERENCES rooms(room_id) ON UPDATE CASCADE ON DELETE RESTRICT,
    CHECK (check_out > check_in),
    CHECK (total_cost >= 0),
    INDEX idx_room_dates_status (room_id, check_in, check_out, booking_status),
    INDEX idx_customer (customer_id)
) ENGINE=InnoDB;

INSERT INTO rooms (room_number, room_type, price_per_night, capacity, description, status) VALUES
('101','Single',1800.00,1,'Comfortable single room with Wi-Fi.','Available'),
('102','Double',2800.00,2,'Double room suitable for two guests.','Available'),
('201','Deluxe',4200.00,3,'Spacious deluxe room with city view.','Available'),
('301','Suite',6500.00,4,'Premium suite with separate sitting area.','Available');

-- Demo admin: username admin, password password
-- Change this password after the first login.
INSERT INTO admins (username, password)
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
