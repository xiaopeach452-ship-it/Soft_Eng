<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_EMPLOYEE));

$employee_id = $_SESSION['user_id'];
$employee = get_employee_details($employee_id);
$payroll = get_employee_payroll($employee_id);
$deductions = array();

if ($payroll) {
    $deduction_result = get_deductions($payroll['id']);
    if ($deduction_result) {
        while ($row = mysqli_fetch_assoc($deduction_result)) {
            $deductions[] = $row;
        }
    }
}

$current_page = 'dashboard';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard - Payroll System</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        @media print {
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            
            body {
                background: #fff;
            }
            
            .dashboard-container {
                display: block;
            }
            
            .sidebar {
                display: none !important;
            }
            
            .main-content {
                margin: 0;
                width: 100%;
            }
            
            .header {
                display: none;
            }
            
            .action-buttons {
                display: none !important;
            }
            
            .card {
                page-break-inside: avoid;
                margin: 0;
                padding: 15px;
                border: none;
                box-shadow: none;
                border-top: 1px solid #ddd;
            }
            
            .card h2 {
                font-size: 16px;
                margin-bottom: 10px;
            }
            
            .info-group {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 10px;
            }
            
            .info-item {
                margin-bottom: 8px;
            }
            
            .info-item label {
                font-size: 11px;
                font-weight: bold;
            }
            
            .info-item value {
                font-size: 12px;
            }
            
            .payroll-details {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 15px;
            }
            
            .payroll-section h3 {
                font-size: 13px;
                margin-bottom: 8px;
            }
            
            .payroll-item {
                display: flex;
                justify-content: space-between;
                font-size: 11px;
                margin-bottom: 5px;
            }
            
            .payroll-item label {
                font-weight: normal;
            }
            
            .btn-print {
                display: none !important;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <h2>🍕 El' Dorados Pizza</h2>
            <nav>
                <ul>
                    <li><a href="dashboard.php" class="active">Dashboard</a></li>
                    <li><a href="payroll.php">My Payroll</a></li>
                    <li><a href="details.php">My Details</a></li>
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
                    <h1>Employee Dashboard</h1>
                </div>
                <div class="user-info">
                    <p><strong>Welcome, <?php echo htmlspecialchars($_SESSION['name'] ?? 'Employee'); ?></strong></p>
                    <p>Employee ID: <?php echo htmlspecialchars($_SESSION['user_login_id']); ?></p>
                </div>
            </div>

            <!-- Employee Info Card -->
            <div class="card">
                <h2>My Information</h2>
                
                <?php if ($employee): ?>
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
                    </div>
                <?php else: ?>
                    <p style="color: #666;">Employee information not found.</p>
                <?php endif; ?>
            </div>

            <!-- Latest Payroll Card -->
            <div class="card">
                <h2>Latest Payroll Information</h2>
                
                <?php if ($payroll): ?>
                    <div class="payroll-details">
                        <div class="payroll-section">
                            <h3>Payroll Details</h3>
                            <div class="payroll-item">
                                <label>Payroll Period:</label>
                                <value><?php echo htmlspecialchars($payroll['payroll_period'] ?? 'N/A'); ?></value>
                            </div>
                            <div class="payroll-item">
                                <label>Work Days:</label>
                                <value><?php echo htmlspecialchars($payroll['work_days'] ?? 'N/A'); ?></value>
                            </div>
                            <div class="payroll-item">
                                <label>Total Hours:</label>
                                <value><?php echo htmlspecialchars($payroll['total_hours'] ?? 'N/A'); ?></value>
                            </div>
                            <div class="payroll-item">
                                <label>Hourly Rate:</label>
                                <value>₱<?php echo number_format($payroll['hourly_rate'] ?? 0, 2); ?></value>
                            </div>
                            <div class="payroll-item">
                                <label>Gross Pay:</label>
                                <value style="color: #28a745;">₱<?php echo number_format($payroll['gross_pay'] ?? 0, 2); ?></value>
                            </div>
                        </div>

                        <div class="payroll-section">
                            <h3>Deductions & Net Pay</h3>
                            <?php 
                            $total_deductions = 0;
                            foreach ($deductions as $deduction): 
                                $total_deductions += $deduction['amount'] ?? 0;
                            ?>
                                <div class="payroll-item">
                                    <label><?php echo htmlspecialchars($deduction['type'] ?? 'N/A'); ?>:</label>
                                    <value>-₱<?php echo number_format($deduction['amount'] ?? 0, 2); ?></value>
                                </div>
                            <?php endforeach; ?>
                            
                            <div style="border-top: 2px solid #667eea; padding-top: 10px; margin-top: 15px;">
                                <div class="payroll-item">
                                    <label style="font-size: 16px;">Total Deductions:</label>
                                    <value style="color: #dc3545;">-₱<?php echo number_format($total_deductions, 2); ?></value>
                                </div>
                                <div class="payroll-item" style="margin-top: 10px;">
                                    <label style="font-size: 16px; font-weight: bold;">Net Pay:</label>
                                    <value style="color: #28a745; font-size: 18px;">₱<?php echo number_format(($payroll['gross_pay'] ?? 0) - $total_deductions, 2); ?></value>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <button class="btn btn-print" onclick="window.print()">📄 Print Payroll (PDF)</button>
                    </div>
                <?php else: ?>
                    <p style="color: #666;">No payroll information available yet.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
