CREATE DATABASE IF NOT EXISTS event_registration
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE event_registration;

CREATE TABLE IF NOT EXISTS registered (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    id_number VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(254) NOT NULL,
    seats INT NOT NULL,
    id_card VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS credentials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    id_number VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL DEFAULT 'student'
);

-- Admin account. Login: Student ID = admin, password = admin
INSERT IGNORE INTO credentials (name, id_number, password, role)
VALUES ('admin', 'admin', '$2y$10$Hp9ODMo3vPFmVicMaxwQieYXVdZnl5l1kzYVXtutbDVZMRUaAT8vS', 'admin');
