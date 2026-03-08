-- Table to log generated reports
CREATE TABLE IF NOT EXISTS reports_log (
    id INT PRIMARY KEY AUTO_INCREMENT,
    report_type VARCHAR(50) NOT NULL,
    generated_by INT NOT NULL,
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    summary_data TEXT NOT NULL
) ENGINE=InnoDB;