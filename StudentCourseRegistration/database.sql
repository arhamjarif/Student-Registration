
CREATE DATABASE IF NOT EXISTS student_course_registration
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE student_course_registration;


CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(254) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    department VARCHAR(20) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'student'
);

CREATE TABLE IF NOT EXISTS courses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    course_code VARCHAR(20) NOT NULL UNIQUE,
    course_name VARCHAR(100) NOT NULL,
    department VARCHAR(20) NOT NULL,
    credit INT NOT NULL DEFAULT 3,
    available_seats INT NOT NULL DEFAULT 30,
    status VARCHAR(20) NOT NULL DEFAULT 'Available'
);

CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    course_id INT NOT NULL,
    semester VARCHAR(30) NOT NULL,
    section VARCHAR(10) NOT NULL,
    class_type VARCHAR(20) NOT NULL,

    FOREIGN KEY (student_id)
    REFERENCES students(id)
    ON DELETE CASCADE,

    FOREIGN KEY (course_id)
    REFERENCES courses(id)
    ON DELETE CASCADE,

    UNIQUE (student_id, course_id, semester)
);


INSERT IGNORE INTO courses
(course_code, course_name, department, credit, available_seats)
VALUES
('CSE311', 'Database Management System', 'CSE', 3, 30),
('CSE320', 'Operating Systems', 'CSE', 3, 25),
('CSE411', 'Web Technologies', 'CSE', 3, 30),
('MAT212', 'Mathematics II', 'CSE', 3, 20),
('CSE221', 'Object Oriented Programming', 'CSE', 3, 25),
('EEE201', 'Electrical Circuits', 'EEE', 3, 20);
