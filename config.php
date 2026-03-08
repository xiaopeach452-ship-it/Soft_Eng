<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'payroll_system');

// Create connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set character encoding
mysqli_set_charset($conn, "utf8");

// Define roles
define('ROLE_EMPLOYEE', 1);
define('ROLE_ADMIN', 2);
define('ROLE_OWNER', 3);

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
