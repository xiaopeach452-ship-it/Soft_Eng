<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_OWNER));
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - Owner Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>🍕 El' Dorados Pizza Owner</h2>
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="employees.php">Employees</a></li>
                    <li><a href="payroll.php">Payroll</a></li>
                    <li><a href="reports.php">Reports</a></li>
                    <li><a href="settings.php" class="active">Settings</a></li>
                    <li><a href="admins.php">Manage Admins</a></li>
                    <li><a href="../includes/logout.php" class="logout-btn">Logout</a></li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>System Settings</h1>
            </div>

            <div class="card">
                <h2>⚙️ Company Settings</h2>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Company Name</label>
                        <input type="text" value="El' Dorados Pizza" disabled>
                    </div>
                    <div class="form-group">
                        <label>Company Code</label>
                        <input type="text" value="ELDORADOS-2024" disabled>
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <input type="text" placeholder="Company address" disabled>
                    </div>
                    <div class="form-group">
                        <label>Contact Number</label>
                        <input type="tel" placeholder="Company contact" disabled>
                    </div>
                </div>

                <h2 style="margin-top: 30px;">🔐 Security Settings</h2>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" placeholder="Enter current password">
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" placeholder="Enter new password">
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" placeholder="Confirm new password">
                    </div>
                </div>

                <div class="action-buttons">
                    <button class="btn">💾 Save Settings</button>
                    <a href="dashboard.php" class="btn btn-back">← Back</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
