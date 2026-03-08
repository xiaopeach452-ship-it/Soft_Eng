-- Insert default credentials for Payroll System
-- Employee User
INSERT INTO employees (id, user_id, name, email, password, position, department, hire_date, contact_number, status) 
VALUES (
    'EMP001', 
    'emp001', 
    'John Doe', 
    'employee@payroll.com', 
    '$2y$10$xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx',  -- Password: emp@123 (hash needed)
    'Software Engineer', 
    'IT', 
    CURDATE(), 
    '09123456789', 
    'Active'
);

-- Admin User
INSERT INTO admins (user_id, name, email, password) 
VALUES (
    'admin01', 
    'Admin User', 
    'admin@payroll.com', 
    '$2y$10$xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx'  -- Password: admin@123 (hash needed)
);

-- Owner/Super Admin User
INSERT INTO owners (user_id, name, email, password) 
VALUES (
    'owner01', 
    'Owner/Super Admin', 
    'owner@payroll.com', 
    '$2y$10$xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx'  -- Password: owner@123 (hash needed)
);

-- Note: Use the setup_credentials.php script to automatically hash passwords
-- OR generate bcrypt hashes online and replace the placeholder hashes above
