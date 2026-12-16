CREATE DATABASE student_db;
USE student_db;
CREATE TABLE students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reg_no VARCHAR(20) UNIQUE,
    fullname VARCHAR(100),
    gender VARCHAR(10),
    department VARCHAR(50),
    email VARCHAR(100),
    password VARCHAR(255)
);