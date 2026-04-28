CREATE DATABASE IF NOT EXISTS complaints;
USE complaints;
CREATE TABLE users (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50), password VARCHAR(50), role VARCHAR(20));
CREATE TABLE complaints (id INT AUTO_INCREMENT PRIMARY KEY, student VARCHAR(50), complaint TEXT);
INSERT INTO users VALUES (1, 'student1', 'pass', 'student'), (2, 'admin', 'admin', 'admin');
