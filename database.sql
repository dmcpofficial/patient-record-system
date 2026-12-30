-- Patient Record Management System Database Schema
-- Compatible with MySQL 8.0+ / MariaDB 10.4+

CREATE DATABASE IF NOT EXISTS hospital_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE hospital_db;

-- Users table for staff authentication
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Doctors table
CREATE TABLE IF NOT EXISTS doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    specialization VARCHAR(100) NOT NULL DEFAULT 'General Medicine',
    status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_doctors_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Patients table
CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pid VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    city VARCHAR(50) NOT NULL,
    phone VARCHAR(25) DEFAULT NULL,
    doctor_id INT DEFAULT NULL,
    status ENUM('admitted', 'discharged') NOT NULL DEFAULT 'admitted',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_patients_status (status),
    INDEX idx_patients_name (name),
    INDEX idx_patients_doctor (doctor_id),
    CONSTRAINT fk_patients_doctor
        FOREIGN KEY (doctor_id) REFERENCES doctors(id)
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Default admin account (username: admin, password: password123)
-- Note: On first login, actions/login.php automatically upgrades this password to a bcrypt hash.
-- You can also create hashed admin accounts anytime via: php scripts/create_admin.php <user> <pass>
INSERT IGNORE INTO users (username, password)
VALUES ('admin', 'password123');

-- Sample doctors (safe to re-run only on an empty database)
INSERT INTO doctors (name, specialization, status)
SELECT * FROM (
    SELECT 'Dr. Nimal Perera' AS name, 'Cardiology' AS specialization, 'active' AS status
    UNION ALL SELECT 'Dr. Kavindi Silva', 'General Medicine', 'active'
    UNION ALL SELECT 'Dr. Ruwan Fernando', 'Pediatrics', 'active'
    UNION ALL SELECT 'Dr. Anushka Jayasinghe', 'Orthopedics', 'inactive'
) AS seed_doctors
WHERE NOT EXISTS (SELECT 1 FROM doctors LIMIT 1);

-- Sample patients (safe to re-run only on an empty database)
INSERT IGNORE INTO patients (pid, name, city, phone, doctor_id, status)
VALUES
    ('P-1001', 'Kasun Wijesinghe', 'Colombo', '+94 77 234 5678', 1, 'admitted'),
    ('P-1002', 'Nadeesha Kumari', 'Kandy', '+94 71 345 6789', 2, 'admitted'),
    ('P-1003', 'Tharindu Bandara', 'Galle', '+94 76 456 7890', 3, 'discharged'),
    ('P-1004', 'Dilani Senanayake', 'Negombo', '+94 70 567 8901', 2, 'admitted'),
    ('P-1005', 'Sahan Rathnayake', 'Matara', '+94 75 678 9012', 1, 'discharged');
