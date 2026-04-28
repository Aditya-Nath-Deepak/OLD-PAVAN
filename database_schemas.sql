-- Problem 26: User database
CREATE DATABASE IF NOT EXISTS userdb;
USE userdb;
CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50), password VARCHAR(50));

-- Problem 27: Attendance database
CREATE DATABASE IF NOT EXISTS attendance;
USE attendance;
CREATE TABLE students (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), roll VARCHAR(50));
CREATE TABLE attendance (id INT AUTO_INCREMENT PRIMARY KEY, student_id INT, date DATE);

-- Problem 28: Agriculture shop database
CREATE DATABASE IF NOT EXISTS agrishop;
USE agrishop;
CREATE TABLE products (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), price DECIMAL(10,2), farmer VARCHAR(100));

-- Problem 29: Session management database
CREATE DATABASE IF NOT EXISTS sessions;
USE sessions;
CREATE TABLE active_sessions (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50), session_id VARCHAR(100), created_at DATETIME);

-- Problem 21, 23: Results database
CREATE DATABASE IF NOT EXISTS results;
USE results;
CREATE TABLE results (id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100), total DECIMAL(10,2));
