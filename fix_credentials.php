<?php
/**
 * Fix Employee Login Credentials
 * Updates existing employee records with user_id and password
 */

require_once 'config.php';

// Generate hashed password
$password_hash = password_hash('emp@123', PASSWORD_BCRYPT);

// Update EMP001
$update_query = "UPDATE employees SET user_id = 'emp001', password = '$password_hash' WHERE id = 'EMP001'";

if (mysqli_query($conn, $update_query)) {
    echo "<h3 style='color:green;'>✓ Successfully updated employee EMP001</h3>";
    echo "<p><strong>User ID:</strong> emp001</p>";
    echo "<p><strong>Password:</strong> emp@123</p>";
} else {
    echo "<h3 style='color:red;'>✗ Update failed: " . mysqli_error($conn) . "</h3>";
}

echo "<hr>";
echo "<h3>Admin Credentials Setup</h3>";

// Check if admin exists
$admin_check = "SELECT COUNT(*) as count FROM admins WHERE user_id = 'admin01'";
$result = mysqli_query($conn, $admin_check);
$row = mysqli_fetch_assoc($result);

if ($row['count'] == 0) {
    $admin_password_hash = password_hash('admin@123', PASSWORD_BCRYPT);
    $admin_insert = "INSERT INTO admins (user_id, name, email, password) VALUES ('admin01', 'Admin User', 'admin@payroll.com', '$admin_password_hash')";
    
    if (mysqli_query($conn, $admin_insert)) {
        echo "<p style='color:green;'>✓ Admin created - User ID: admin01, Password: admin@123</p>";
    } else {
        echo "<p style='color:red;'>✗ Admin creation failed: " . mysqli_error($conn) . "</p>";
    }
} else {
    // Update existing admin
    $admin_password_hash = password_hash('admin@123', PASSWORD_BCRYPT);
    $admin_update = "UPDATE admins SET password = '$admin_password_hash' WHERE user_id = 'admin01'";
    mysqli_query($conn, $admin_update);
    echo "<p style='color:green;'>✓ Admin credentials updated - User ID: admin01, Password: admin@123</p>";
}

echo "<hr>";
echo "<h3>Owner/Super Admin Credentials Setup</h3>";

// Check if owner exists
$owner_check = "SELECT COUNT(*) as count FROM owners WHERE user_id = 'owner01'";
$result = mysqli_query($conn, $owner_check);
$row = mysqli_fetch_assoc($result);

if ($row['count'] == 0) {
    $owner_password_hash = password_hash('owner@123', PASSWORD_BCRYPT);
    $owner_insert = "INSERT INTO owners (user_id, name, email, password) VALUES ('owner01', 'Owner/Super Admin', 'owner@payroll.com', '$owner_password_hash')";
    
    if (mysqli_query($conn, $owner_insert)) {
        echo "<p style='color:green;'>✓ Owner created - User ID: owner01, Password: owner@123</p>";
    } else {
        echo "<p style='color:red;'>✗ Owner creation failed: " . mysqli_error($conn) . "</p>";
    }
} else {
    // Update existing owner
    $owner_password_hash = password_hash('owner@123', PASSWORD_BCRYPT);
    $owner_update = "UPDATE owners SET password = '$owner_password_hash' WHERE user_id = 'owner01'";
    mysqli_query($conn, $owner_update);
    echo "<p style='color:green;'>✓ Owner credentials updated - User ID: owner01, Password: owner@123</p>";
}

echo "<hr>";
echo "<h3>✓ All credentials have been set up!</h3>";
echo "<p><a href='index.php'>Go to Login Page</a></p>";

mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial; margin: 40px; background: #f5f5f5; }
        h3 { color: #333; }
        a { color: #0066cc; text-decoration: none; padding: 10px 20px; background: #fff; border-radius: 5px; display: inline-block; margin-top: 15px; }
    </style>
</head>
<body>
</body>
</html>
