CREATE DATABASE IF NOT EXISTS daily_report_db;
USE daily_report_db;

CREATE TABLE IF NOT EXISTS daily_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id VARCHAR(50) NOT NULL,
    employee_name VARCHAR(120) NOT NULL,
    project_name VARCHAR(120) NOT NULL,
    activity_name VARCHAR(120) NOT NULL,
    particular TEXT NOT NULL,
    work_percent DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    date_from DATE NOT NULL,
    date_to DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

