-- TMS Database Setup Script
-- Run this in phpMyAdmin or MySQL CLI to create the database and tables

CREATE DATABASE IF NOT EXISTS tms_db;
USE tms_db;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    mobile VARCHAR(20)
);

-- Admins table
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Tasks table
CREATE TABLE IF NOT EXISTS tasks (
    tid INT AUTO_INCREMENT PRIMARY KEY,
    uid INT NOT NULL,
    description TEXT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    status VARCHAR(50) DEFAULT 'Not Started',
    FOREIGN KEY (uid) REFERENCES users(id) ON DELETE CASCADE
);

-- Leaves table
CREATE TABLE IF NOT EXISTS leaves (
    lid INT AUTO_INCREMENT PRIMARY KEY,
    uid INT NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    action VARCHAR(100) DEFAULT NULL,
    FOREIGN KEY (uid) REFERENCES users(id) ON DELETE CASCADE
);

-- NOTE: After running this SQL, run setup_admin.php ONCE in your browser to create the admin account.
-- Then DELETE setup_admin.php for security.
