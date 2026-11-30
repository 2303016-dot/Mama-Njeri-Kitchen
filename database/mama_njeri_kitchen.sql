-- Mama Njeri's Kitchen database
-- Import this file in phpMyAdmin (http://localhost/phpmyadmin) using the Import tab.

CREATE DATABASE IF NOT EXISTS mama_njeri_kitchen
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE mama_njeri_kitchen;

CREATE TABLE IF NOT EXISTS reservations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  reservation_date DATE NOT NULL,
  guests INT NOT NULL,
  meal VARCHAR(50) DEFAULT NULL,
  special_requests TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
