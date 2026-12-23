CREATE DATABASE IF NOT EXISTS student_registration
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE student_registration;

CREATE TABLE IF NOT EXISTS students (
    id INT(11) NOT NULL AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    student_id VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    dob DATE NOT NULL,
    gender VARCHAR(10) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    country VARCHAR(50) NOT NULL,
    department VARCHAR(50) NOT NULL,
    photo VARCHAR(255) DEFAULT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL DEFAULT 'student',
    PRIMARY KEY (id),
    KEY student_id (student_id),
    KEY email (email)
);