<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_EMPLOYEE));

$employee_id = $_SESSION['user_id'];
$employee = get_employee_details($employee_id);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Details - Payroll System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>🍕 El' Dorados Pizza</h2>
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="payroll.php">My Payroll</a></li>
                    <li><a href="details.php" class="active">My Details</a></li>
                    <li><a href="attendance.php">Attendance</a></li>
                    <li><a href="scheduling.php">My Schedule</a></li>
                    <li><a href="../includes/logout.php" class="logout-btn">Logout</a></li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div>
                    <h1>My Employee Details</h1>
                </div>
                <div class="user-info">
                    <p><strong><?php echo htmlspecialchars($_SESSION['name'] ?? 'Employee'); ?></strong></p>
                </div>
            </div>

            <?php if ($employee): ?>
                <div class="card">
                    <h2>👤 Personal Information</h2>
                    <div class="info-group">
                        <div class="info-item">
                            <label>Employee ID</label>
                            <value><?php echo htmlspecialchars($employee['id'] ?? 'N/A'); ?></value>
                        </div>
                        <div class="info-item">
                            <label>Full Name</label>
                            <value><?php echo htmlspecialchars($employee['name'] ?? 'N/A'); ?></value>
                        </div>
                        <div class="info-item">
                            <label>Age</label>
                            <value><?php echo htmlspecialchars($employee['age'] ?? 'N/A'); ?></value>
                        </div>
                        <div class="info-item">
                            <label>Gender</label>
                            <value><?php echo htmlspecialchars($employee['gender'] ?? 'N/A'); ?></value>
                        </div>
                        <div class="info-item">
                            <label>Contact Number</label>
                            <value><?php echo htmlspecialchars($employee['contact_number'] ?? 'N/A'); ?></value>
                        </div>
                        <div class="info-item">
                            <label>Email Address</label>
                            <value><?php echo htmlspecialchars($employee['email'] ?? 'N/A'); ?></value>
                        </div>
                        <div class="info-item">
                            <label>Address</label>
                            <value><?php echo htmlspecialchars($employee['address'] ?? 'N/A'); ?></value>
                        </div>
                        <div class="info-item">
                            <label>City</label>
                            <value><?php echo htmlspecialchars($employee['city'] ?? 'N/A'); ?></value>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <h2>💼 Employment Details</h2>
                    <div class="info-group">
                        <div class="info-item">
                            <label>Position</label>
                            <value><?php echo htmlspecialchars($employee['position'] ?? 'N/A'); ?></value>
                        </div>
                        <div class="info-item">
                            <label>Department</label>
                            <value><?php echo htmlspecialchars($employee['department'] ?? 'N/A'); ?></value>
                        </div>
                        <div class="info-item">
                            <label>Hire Date</label>
                            <value><?php echo $employee['hire_date'] ? date('M d, Y', strtotime($employee['hire_date'])) : 'N/A'; ?></value>
                        </div>
                        <div class="info-item">
                            <label>Employment Status</label>
                            <value><?php echo htmlspecialchars($employee['status'] ?? 'Active'); ?></value>
                        </div>
                        <div class="info-item">
                            <label>SSS Number</label>
                            <value><?php echo htmlspecialchars($employee['sss_number'] ?? 'N/A'); ?></value>
                        </div>
                        <div class="info-item">
                            <label>PagIBIG Number</label>
                            <value><?php echo htmlspecialchars($employee['pagibig_number'] ?? 'N/A'); ?></value>
                        </div>
                        <div class="info-item">
                            <label>PhilHealth Number</label>
                            <value><?php echo htmlspecialchars($employee['philhealth_number'] ?? 'N/A'); ?></value>
                        </div>
                        <div class="info-item">
                            <label>TIN Number</label>
                            <value><?php echo htmlspecialchars($employee['tin_number'] ?? 'N/A'); ?></value>
                        </div>
                    </div>
                </div>

                <div class="action-buttons">
                    <a href="dashboard.php" class="btn btn-back">← Back to Dashboard</a>
                </div>
            <?php else: ?>
                <div class="card">
                    <p style="color: #666; text-align: center; padding: 40px;">Employee details not found.</p>
                    <div class="action-buttons">
                        <a href="dashboard.php" class="btn btn-back">← Back to Dashboard</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
