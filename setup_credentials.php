<?php
/**
 * Setup Default Credentials for Payroll System
 * Run this file once to create default test users
 * 
 * Default Credentials:
 * Employee: user_id: emp001 | password: emp@123 | email: employee@payroll.com
 * Admin: user_id: admin01 | password: admin@123 | email: admin@payroll.com
 * Super Admin (Owner): user_id: owner01 | password: owner@123 | email: owner@payroll.com
 */

require_once 'config.php';

// Function to hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

// Credentials to add
$credentials = array(
    // Employee
    array(
        'table' => 'employees',
        'data' => array(
            'id' => 'EMP001',
            'user_id' => 'emp001',
            'name' => 'John Doe',
            'email' => 'employee@payroll.com',
            'password' => hashPassword('emp@123'),
            'position' => 'Software Engineer',
            'department' => 'IT',
            'hire_date' => date('Y-m-d'),
            'contact_number' => '09123456789',
            'status' => 'Active'
        )
    ),
    // Admin
    array(
        'table' => 'admins',
        'data' => array(
            'user_id' => 'admin01',
            'name' => 'Admin User',
            'email' => 'admin@payroll.com',
            'password' => hashPassword('admin@123')
        )
    ),
    // Owner/Super Admin
    array(
        'table' => 'owners',
        'data' => array(
            'user_id' => 'owner01',
            'name' => 'Owner/Super Admin',
            'email' => 'owner@payroll.com',
            'password' => hashPassword('owner@123')
        )
    )
);

// Insert credentials
$inserted = 0;
$failed = 0;
$skipped = 0;

foreach ($credentials as $item) {
    $table = $item['table'];
    $data = $item['data'];
    $user_id = mysqli_real_escape_string($conn, $data['user_id']);
    
    // Check if user already exists - use different checks for different tables
    if ($table === 'employees') {
        // For employees, check by id (primary key)
        $id = mysqli_real_escape_string($conn, $data['id']);
        $check_query = "SELECT COUNT(*) as count FROM $table WHERE id = '$id' OR user_id = '$user_id'";
    } else {
        // For admins and owners, check by user_id
        $check_query = "SELECT COUNT(*) as count FROM $table WHERE user_id = '$user_id'";
    }
    
    $check_result = mysqli_query($conn, $check_query);
    if (!$check_result) {
        echo "<p style='color: red;'>✗ {$table}: Check query failed - " . mysqli_error($conn) . "</p>";
        $failed++;
        continue;
    }
    
    $check_row = mysqli_fetch_assoc($check_result);
    
    if ($check_row['count'] > 0) {
        echo "<p style='color: orange;'>⊘ {$table}: User '{$user_id}' already exists (skipped)</p>";
        $skipped++;
        continue;
    }
    
    // Build INSERT query
    $columns = implode(', ', array_keys($data));
    $values = implode(', ', array_map(function($val) use ($conn) {
        return "'" . mysqli_real_escape_string($conn, $val) . "'";
    }, array_values($data)));
    
    $query = "INSERT INTO $table ($columns) VALUES ($values)";
    
    if (mysqli_query($conn, $query)) {
        echo "<p style='color: green;'>✓ {$table}: Successfully added user_id = {$user_id}</p>";
        $inserted++;
    } else {
        echo "<p style='color: red;'>✗ {$table}: Failed - " . mysqli_error($conn) . "</p>";
        $failed++;
    }
}

echo "<hr>";
echo "<h3>Summary</h3>";
echo "<p><strong>Inserted:</strong> $inserted</p>";
echo "<p><strong>Skipped (already exist):</strong> $skipped</p>";
echo "<p><strong>Failed:</strong> $failed</p>";

if ($failed == 0 && $skipped == 0) {
    echo "<h3>✓ Setup Complete!</h3>";
    echo "<h4>Default Credentials:</h4>";
    echo "<pre>
EMPLOYEE:
  User ID: emp001
  Password: emp@123
  Email: employee@payroll.com
  
ADMIN:
  User ID: admin01
  Password: admin@123
  Email: admin@payroll.com
  
SUPER ADMIN (Owner):
  User ID: owner01
  Password: owner@123
  Email: owner@payroll.com
    </pre>";
} else {
    echo "<h4>⚠ Some users already exist or there was an error. Check if users are already in the database.</h4>";
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payroll System - Credentials Setup</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f6f3ee; }
        h3, h4 { color: #2c2412; }
        pre { background: #fff; padding: 15px; border-radius: 8px; overflow-x: auto; border: 1px solid #ddd; }
    </style>
</head>
<body>
    <h2>Payroll System - Credentials Setup</h2>
    <p>This script sets up default credentials for testing the payroll system.</p>
</body>
</html>
