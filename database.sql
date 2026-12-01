CREATE DATABASE IF NOT EXISTS daily_report_db;
USE daily_report_db;

DROP TABLE IF EXISTS daily_reports;

CREATE TABLE daily_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    employee_id VARCHAR(50) NOT NULL,
    project_id VARCHAR(50) NOT NULL,
    activity_name VARCHAR(120) NOT NULL,
    particular TEXT NOT NULL,
    work_percent DECIMAL(5,2) NOT NULL,
    date_from DATETIME NOT NULL,
    date_to DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);