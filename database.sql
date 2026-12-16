CREATE DATABASE IF NOT EXISTS rittys_pilates;
USE rittys_pilates;

CREATE TABLE IF NOT EXISTS visits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    service VARCHAR(50) NOT NULL,
    notes TEXT,
    time_in DATETIME NOT NULL,
    time_out DATETIME NULL
);
