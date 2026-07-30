CREATE DATABASE IF NOT EXISTS ojt_records CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ojt_records;

DROP TABLE IF EXISTS evaluations;
DROP TABLE IF EXISTS documents;
DROP TABLE IF EXISTS journals;
DROP TABLE IF EXISTS dtr_records;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id VARCHAR(50) UNIQUE NULL,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','student') NOT NULL DEFAULT 'student',
    course VARCHAR(150) DEFAULT '',
    year_level VARCHAR(50) DEFAULT '',
    contact_number VARCHAR(50) DEFAULT '',
    company_name VARCHAR(200) DEFAULT '',
    supervisor_name VARCHAR(150) DEFAULT '',
    required_hours DECIMAL(10,2) NOT NULL DEFAULT 486.00,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE dtr_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    record_date DATE NOT NULL,
    time_in TIME NOT NULL,
    time_out TIME NOT NULL,
    break_hours DECIMAL(5,2) NOT NULL DEFAULT 1.00,
    total_hours DECIMAL(7,2) NOT NULL DEFAULT 0.00,
    remarks VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_student_date (user_id, record_date),
    CONSTRAINT fk_dtr_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE journals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    journal_date DATE NOT NULL,
    journal_type ENUM('Daily','Weekly') NOT NULL DEFAULT 'Daily',
    title VARCHAR(200) NOT NULL,
    activities TEXT NOT NULL,
    skills_learned TEXT,
    challenges TEXT,
    reflection TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_journal_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    document_name VARCHAR(255) NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    file_type VARCHAR(100) NOT NULL,
    file_size INT NOT NULL,
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_document_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE evaluations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    supervisor_name VARCHAR(150) NOT NULL,
    attendance TINYINT NOT NULL DEFAULT 0,
    punctuality TINYINT NOT NULL DEFAULT 0,
    work_quality TINYINT NOT NULL DEFAULT 0,
    communication TINYINT NOT NULL DEFAULT 0,
    teamwork TINYINT NOT NULL DEFAULT 0,
    professionalism TINYINT NOT NULL DEFAULT 0,
    overall_rating DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    comments TEXT,
    evaluation_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_evaluation_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Default admin account:
-- Email: admin@ojt.com
-- Password: admin123
INSERT INTO users (student_id, full_name, email, password, role, course, year_level, contact_number, required_hours)
VALUES ('ADMIN001', 'System Administrator', 'admin@ojt.com',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.WfZ6sQ8Q1Q0qf8e',
'admin', 'Administration', 'N/A', '', 0.00);

-- The password hash above is for admin123.
