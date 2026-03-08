

-- Create Login Attempts Table for Device Security
CREATE TABLE IF NOT EXISTS login_attempts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT NOT NULL,
    device_id VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45),
    attempt_status ENUM('Success', 'Failed') DEFAULT 'Failed',
    failed_count INT DEFAULT 0,
    last_attempt TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_locked BOOLEAN DEFAULT FALSE,
    locked_until TIMESTAMP NULL,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    INDEX idx_device_email (device_id, employee_id),
    INDEX idx_last_attempt (last_attempt)
);

-- Create Attendance Summary Table for Cutoff Tracking
CREATE TABLE IF NOT EXISTS attendance_summary (
    id INT PRIMARY KEY AUTO_INCREMENT,
    employee_id INT NOT NULL,
    cutoff_start_date DATE NOT NULL,
    cutoff_end_date DATE NOT NULL,
    total_days INT DEFAULT 0,
    present_days INT DEFAULT 0,
    late_days INT DEFAULT 0,
    absent_days INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (employee_id) REFERENCES employees(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cutoff (employee_id, cutoff_start_date, cutoff_end_date)
);

-- Add branches column if not exists
ALTER TABLE employees ADD COLUMN IF NOT EXISTS branch VARCHAR(100);
