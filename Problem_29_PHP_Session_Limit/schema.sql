CREATE DATABASE IF NOT EXISTS sessions;
USE sessions;
CREATE TABLE active_sessions (id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50), session_id VARCHAR(100), created_at DATETIME);
