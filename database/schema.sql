-- database/schema.sql -- Online Nail Salon Booking System
CREATE DATABASE IF NOT EXISTS nail_salon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nail_salon;

-- Drop in reverse order so the script can be re-run safely
DROP TABLE IF EXISTS appointments;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS technicians;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    user_id       INT AUTO_INCREMENT PRIMARY KEY,
    username      VARCHAR(50)  NOT NULL UNIQUE,
    email         VARCHAR(100) NOT NULL UNIQUE,
    phone         VARCHAR(20),
    password_hash VARCHAR(255) NOT NULL,
    role          ENUM('client','admin') NOT NULL DEFAULT 'client',
    created_at    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE technicians (
    tech_id        INT AUTO_INCREMENT PRIMARY KEY,
    full_name      VARCHAR(100) NOT NULL,
    phone          VARCHAR(20),
    specialization VARCHAR(100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE services (
    service_id       INT AUTO_INCREMENT PRIMARY KEY,
    name             VARCHAR(100)  NOT NULL,
    price            DECIMAL(10,2) NOT NULL,
    duration_minutes INT           NOT NULL,
    CONSTRAINT chk_service_price    CHECK (price >= 0),
    CONSTRAINT chk_service_duration CHECK (duration_minutes > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE appointments (
    appointment_id   INT AUTO_INCREMENT PRIMARY KEY,
    user_id          INT          NOT NULL,   -- the account that made the booking
    client_name      VARCHAR(100) NOT NULL,   -- person receiving the service
    client_phone     VARCHAR(20)  NOT NULL,
    tech_id          INT          NOT NULL,
    service_id       INT          NOT NULL,
    appointment_time DATETIME     NOT NULL,
    status           ENUM('pending','confirmed','completed','cancelled') NOT NULL DEFAULT 'pending',
    created_at       TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_app_user    FOREIGN KEY (user_id)    REFERENCES users(user_id),
    CONSTRAINT fk_app_tech    FOREIGN KEY (tech_id)    REFERENCES technicians(tech_id),
    CONSTRAINT fk_app_service FOREIGN KEY (service_id) REFERENCES services(service_id),
    INDEX idx_app_tech_time (tech_id, appointment_time),
    INDEX idx_app_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
