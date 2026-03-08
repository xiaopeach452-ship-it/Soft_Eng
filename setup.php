<?php
// Database Setup Script - Run this file once to create all necessary tables
require_once 'config.php';

$tables = array(

    // Employees Table
    "CREATE TABLE IF NOT EXISTS employees (
        id VARCHAR(50) PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        age INT,
        gender VARCHAR(20),
        position VARCHAR(100),
        department VARCHAR(100),
        hire_date DATE,
        contact_number VARCHAR(20),
        email VARCHAR(100),
        address VARCHAR(255),
        city VARCHAR(100),
        sss_number VARCHAR(50),
        pagibig_number VARCHAR(50),
        philhealth_number VARCHAR(50),
        tin_number VARCHAR(50),
        status VARCHAR(50) DEFAULT 'Active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",

    // Admins Table
    "CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id VARCHAR(100) UNIQUE NOT NULL,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(100),
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",

    // Owners Table
    "CREATE TABLE IF NOT EXISTS owners (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id VARCHAR(100) UNIQUE NOT NULL,
        name VARCHAR(255) NOT NULL,
        email VARCHAR(100),
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )",

    // Payroll Table
    "CREATE TABLE IF NOT EXISTS payroll (
        id INT AUTO_INCREMENT PRIMARY KEY,
        employee_id VARCHAR(50),
        payroll_period VARCHAR(50),
        work_days INT,
        total_hours DECIMAL(10, 2),
        hourly_rate DECIMAL(10, 2),
        gross_pay DECIMAL(10, 2),
        created_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (employee_id) REFERENCES employees(id)
    )",

    // Deductions Table
    "CREATE TABLE IF NOT EXISTS deductions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        payroll_id INT,
        type VARCHAR(100),
        amount DECIMAL(10, 2),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (payroll_id) REFERENCES payroll(id)
    )",

    // Attendance Table
    "CREATE TABLE IF NOT EXISTS attendance (
        id INT AUTO_INCREMENT PRIMARY KEY,
        employee_id VARCHAR(50),
        date DATE,
        time_in TIME,
        time_out TIME,
        status VARCHAR(50),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (employee_id) REFERENCES employees(id)
    )"
);

$created = 0;
$failed = 0;

foreach ($tables as $table_sql) {
    if (mysqli_query($conn, $table_sql)) {
        $created++;
    } else {
        $failed++;
        echo "Error: " . mysqli_error($conn) . "<br>";
    }
}

// Insert sample data
$sample_employee = "INSERT IGNORE INTO employees (id, name, age, gender, position, department, hire_date, contact_number, email, address, city, status) 
                    VALUES ('EMP001', 'John Doe', 28, 'Male', 'Chef', 'Kitchen', '2023-01-15', '09123456789', 'john@example.com', '123 Main St', 'Manila', 'Active')";
$sample_admin = "INSERT IGNORE INTO admins (user_id, name, email, password) 
                 VALUES ('ADMIN001', 'Administrator', 'admin@example.com', '" . password_hash('admin123', PASSWORD_DEFAULT) . "')";
$sample_owner = "INSERT IGNORE INTO owners (user_id, name, email, password) 
                 VALUES ('OWNER001', 'Owner', 'owner@example.com', '" . password_hash('owner123', PASSWORD_DEFAULT) . "')";

// The employees table already has PRIMARY KEY (id) in CREATE TABLE. No need to alter again.

mysqli_query($conn, $sample_employee);
mysqli_query($conn, $sample_admin);
mysqli_query($conn, $sample_owner);

mysqli_close($conn);

echo "Database setup completed!<br>";
echo "Tables created: $created<br>";
if ($failed > 0) {
    echo "Tables failed: $failed<br>";
}
echo "<br>Sample login credentials:<br>";
echo "<strong>Employee:</strong> Not set (Add employees through admin panel)<br>";
echo "<strong>Admin ID:</strong> ADMIN001 | Password: admin123<br>";
echo "<strong>Owner ID:</strong> OWNER001 | Password: owner123<br>";
echo "<br><a href='index.php'>Go to Login Page</a>";
?>
