-- Registration System - Main SQL

CREATE DATABASE IF NOT EXISTS registration_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE registration_system;

-- Tabla de usuarios
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  last_name VARCHAR(100) NOT NULL,
  ci VARCHAR(20) NOT NULL,
  email VARCHAR(150) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','operator') NOT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  last_login_at DATETIME NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uq_users_email (email),
  UNIQUE KEY uq_users_ci (ci),
  KEY ix_users_role_status (role, status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (name, last_name, ci, email, password, role, status)
VALUES ('System', 'Admin', '00000000', 'admin@example.com',
        '$2y$10$3tQEH7CiwoIA0F4f5Spfa.zm5CooE65EDFu.hrlH55Ko2IeMY9DW6',
        'admin', 'active')
ON DUPLICATE KEY UPDATE email = email;

