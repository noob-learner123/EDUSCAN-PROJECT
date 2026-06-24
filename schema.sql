-- ============================================================
-- EduScan Face Attendance System — MySQL Schema
-- Import this via phpMyAdmin or: mysql -u root -p eduscan < schema.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS eduscan CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE eduscan;

-- Students table
CREATE TABLE IF NOT EXISTS students (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    sid        VARCHAR(10)  NOT NULL UNIQUE COMMENT '5-digit student ID e.g. S10042',
    name       VARCHAR(120) NOT NULL,
    age        TINYINT      DEFAULT 0,
    gender     ENUM('Male','Female','Other') NOT NULL,
    course     ENUM('CSIT','BIT','BSC')      NOT NULL,
    semester   TINYINT      NOT NULL COMMENT '1-8',
    email      VARCHAR(120) DEFAULT '',
    phone      VARCHAR(20)  DEFAULT '',
    city       VARCHAR(60)  DEFAULT '',
    street     VARCHAR(100) DEFAULT '',
    country    VARCHAR(60)  DEFAULT 'Nepal',
    photo      VARCHAR(120) DEFAULT '' COMMENT 'filename in uploads/faces/',
    created_at DATETIME     DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Attendance days / sessions
CREATE TABLE IF NOT EXISTS days (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    day_number  INT         NOT NULL COMMENT 'Sequential 1,2,3…',
    date        DATE        NOT NULL,
    col_name    VARCHAR(50) NOT NULL UNIQUE COMMENT 'e.g. day_20250420_1',
    active      TINYINT(1)  DEFAULT 0 COMMENT '1 = current session',
    created_at  DATETIME    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Attendance records
CREATE TABLE IF NOT EXISTS attendance (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    sid        VARCHAR(10) NOT NULL,
    day_id     INT         NOT NULL,
    col_name   VARCHAR(50) NOT NULL,
    scanned_at DATETIME    NOT NULL COMMENT 'Timestamp of face scan',
    UNIQUE KEY uq_sid_day (sid, day_id),
    FOREIGN KEY (day_id) REFERENCES days(id) ON DELETE CASCADE,
    INDEX idx_sid      (sid),
    INDEX idx_day_id   (day_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample data (optional — remove in production)
INSERT IGNORE INTO students (sid,name,age,gender,course,semester,email,phone,city,country,photo)
VALUES
('S10001','Ram Bahadur Sharma',21,'Male','CSIT',3,'ram@example.com','9841234567','Kathmandu','Nepal',''),
('S10002','Sita Kumari Thapa',20,'Female','CSIT',3,'sita@example.com','9807654321','Lalitpur','Nepal',''),
('S10003','Hari Prasad Acharya',22,'Male','BIT',5,'hari@example.com','9865432109','Bhaktapur','Nepal',''),
('S10004','Gita Devi Poudel',19,'Female','BSC',1,'gita@example.com','9812345678','Pokhara','Nepal',''),
('S10005','Bikash Raj Karki',23,'Male','CSIT',7,'bikash@example.com','9854321987','Kathmandu','Nepal','');

-- Start Day 1
INSERT IGNORE INTO days (day_number,date,col_name,active)
VALUES (1, CURDATE(), CONCAT('day_',DATE_FORMAT(CURDATE(),'%Y%m%d'),'_1'), 1);
