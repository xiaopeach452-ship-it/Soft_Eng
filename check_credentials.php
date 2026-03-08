<?php
require_once 'config.php';

echo "<h2>Credential Database Check</h2>";
echo "<hr>";

// Check employees table
echo "<h3>Employees Table:</h3>";
$emp_query = "SELECT id, user_id, name, email FROM employees LIMIT 5";
$emp_result = mysqli_query($conn, $emp_query);
if ($emp_result && mysqli_num_rows($emp_result) > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>User ID</th><th>Name</th><th>Email</th></tr>";
    while ($row = mysqli_fetch_assoc($emp_result)) {
        echo "<tr><td>{$row['id']}</td><td>{$row['user_id']}</td><td>{$row['name']}</td><td>{$row['email']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:red;'>No employees found</p>";
}

echo "<br><h3>Admins Table:</h3>";
$admin_query = "SELECT id, user_id, name, email FROM admins LIMIT 5";
$admin_result = mysqli_query($conn, $admin_query);
if ($admin_result && mysqli_num_rows($admin_result) > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>User ID</th><th>Name</th><th>Email</th></tr>";
    while ($row = mysqli_fetch_assoc($admin_result)) {
        echo "<tr><td>{$row['id']}</td><td>{$row['user_id']}</td><td>{$row['name']}</td><td>{$row['email']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:red;'>No admins found</p>";
}

echo "<br><h3>Owners Table:</h3>";
$owner_query = "SELECT id, user_id, name, email FROM owners LIMIT 5";
$owner_result = mysqli_query($conn, $owner_query);
if ($owner_result && mysqli_num_rows($owner_result) > 0) {
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>User ID</th><th>Name</th><th>Email</th></tr>";
    while ($row = mysqli_fetch_assoc($owner_result)) {
        echo "<tr><td>{$row['id']}</td><td>{$row['user_id']}</td><td>{$row['name']}</td><td>{$row['email']}</td></tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color:red;'>No owners found</p>";
}

echo "<hr>";
echo "<h3>Test Credentials:</h3>";
echo "<pre>
EMPLOYEE:
  User ID: emp001
  Password: emp@123

ADMIN:
  User ID: admin01
  Password: admin@123

OWNER:
  User ID: owner01
  Password: owner@123
</pre>";

echo "<p><a href='setup_credentials.php'>Run Setup Script</a> | <a href='index.php'>Back to Home</a></p>";

mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial; margin: 20px; background: #f5f5f5; }
        h2, h3 { color: #333; }
        table { background: #fff; border-collapse: collapse; margin: 10px 0; }
        td, th { padding: 10px; }
        th { background: #333; color: #fff; }
        tr:nth-child(even) { background: #f9f9f9; }
        a { color: #0066cc; text-decoration: none; margin: 0 10px; }
        pre { background: #fff; padding: 15px; border: 1px solid #ddd; }
    </style>
</head>
<body>
</body>
</html>
