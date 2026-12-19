CREATE DATABASE IF NOT EXISTS hoteldb CHARACTER SET utf8mb4;
USE hoteldb;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    room_pref VARCHAR(50) NOT NULL,
    role VARCHAR(10) NOT NULL DEFAULT 'user',
    remember_token VARCHAR(64) NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS rooms (
    id INT AUTO_INCREMENT PRIMARY KEY,
    number VARCHAR(10) NOT NULL UNIQUE,
    type VARCHAR(20) NOT NULL,
    price INT NOT NULL,
    capacity INT NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'available'
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bookings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    room_id INT NOT NULL,
    check_in DATE NOT NULL,
    check_out DATE NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (room_id) REFERENCES rooms(id)
) ENGINE=InnoDB;

INSERT IGNORE INTO rooms (number, type, price, capacity, status) VALUES
    ('101', 'standard', 120, 2, 'available'),
    ('102', 'standard', 120, 2, 'available'),
    ('103', 'standard', 120, 2, 'available'),
    ('201', 'deluxe', 220, 2, 'available'),
    ('202', 'deluxe', 220, 2, 'available'),
    ('301', 'family', 260, 4, 'available'),
    ('302', 'family', 260, 4, 'available'),
    ('501', 'penthouse', 400, 4, 'available');

INSERT IGNORE INTO users (name, email, password, room_pref, role) VALUES
    ('Admin', 'admin@gmail.com', '$2y$12$2U5MV/abLA2PFKbzVXAZJuAnC37oJgqR1HK1yWisbqsPO/F2WeqVe', 'standard', 'admin');
