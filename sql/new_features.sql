-- New Features Tables for Enhanced Payroll System
SET FOREIGN_KEY_CHECKS = 0;

-- 1. NOTIFICATIONS TABLE (leave/absence features removed)
CREATE TABLE IF NOT EXISTS notifications (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT NOT NULL,
    sender_id INT,
    sender_type ENUM('employee', 'admin', 'owner') NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    type ENUM('alert', 'award') DEFAULT 'alert',
    is_read BOOLEAN DEFAULT FALSE,
    read_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_employee (employee_id),
    INDEX idx_is_read (is_read),
    INDEX idx_created_at (created_at)
);

-- 2. AWARDS TABLE for Top Performing Employees
CREATE TABLE IF NOT EXISTS awards (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT NOT NULL,
    award_month DATE NOT NULL,
    award_type ENUM('best_performer', 'no_absences', 'no_lates', 'earliest_bird', 'overall_winner') DEFAULT 'best_performer',
    absent_count INT DEFAULT 0,
    late_count INT DEFAULT 0,
    avg_earliest_time TIME,
    total_points INT DEFAULT 0,
    comments TEXT,
    awarded_by INT,
    awarded_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_award (employee_id, award_month, award_type),
    INDEX idx_employee (employee_id),
    INDEX idx_month (award_month)
);



-- 4. SCHEDULES TABLE (Create if not already exists)
CREATE TABLE IF NOT EXISTS schedules (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT NOT NULL,
    branch VARCHAR(100) NOT NULL,
    date DATE NOT NULL,
    shift VARCHAR(50),
    shift_start TIME,
    shift_end TIME,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_schedule (employee_id, date, branch),
    INDEX idx_branch (branch),
    INDEX idx_date (date),
    INDEX idx_employee (employee_id)
);

-- 5. Modify employees table to add branch (if not exists)
ALTER TABLE employees ADD COLUMN IF NOT EXISTS branch VARCHAR(100);

-- 6. Create BRANCHES reference table
CREATE TABLE IF NOT EXISTS branches (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    location VARCHAR(255),
    manager_id INT,
    contact_number VARCHAR(20),
    email VARCHAR(100),
    status VARCHAR(50) DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (manager_id) REFERENCES admins(id) ON DELETE SET NULL
);

-- Insert default branches
INSERT IGNORE INTO branches (name, location, status) VALUES 
('LABAS', 'Main Street', 'Active'),
('Macabling', 'Macabling Branch', 'Active'),
('Binan', 'Binan Location', 'Active');



SET FOREIGN_KEY_CHECKS = 1;
