-- Create database
CREATE DATABASE IF NOT EXISTS papertrail;
USE papertrail;

-- Create users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(64) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(16) NOT NULL
);

-- Insert admin user with bcrypt hash of 'fIVuh78o5Gfeh5S'
-- This is a precomputed bcrypt hash for the password 'fIVuh78o5Gfeh5S'
INSERT INTO users (username, password_hash, role) VALUES 
('admin', '$2y$10$kCRHm8woNk585OYFoC82geLwIIHA5Ripku31vC2myXwwaWp3UPz4G', 'admin');

-- Insert user with MD5 hash of 'lausurpadora'
-- MD5('lausurpadora') = 2a724b1624ce93c6858193831a67d46d
INSERT INTO users (username, password_hash, role) VALUES 
('user', '2a724b1624ce93c6858193831a67d46d', 'user');

-- Create database user for the application
CREATE USER IF NOT EXISTS 'papertrail'@'%' IDENTIFIED BY 'papertrail_db_pass';
GRANT ALL PRIVILEGES ON papertrail.* TO 'papertrail'@'%';
FLUSH PRIVILEGES;
