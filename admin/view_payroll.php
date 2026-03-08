<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_ADMIN, ROLE_OWNER));

global $conn;

$payroll_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($payroll_id <= 0) {
    header('Location: history.php');
    exit();
}

// Get payroll details
$payroll_query = "SELECT p.*, e.name, e.id as employee_id FROM payroll p 
                  LEFT JOIN employees e ON p.employee_id = e.id 
                  WHERE p.id = $payroll_id";
$payroll_result = mysqli_query($conn, $payroll_query);
$payroll = mysqli_fetch_assoc($payroll_result);

if (!$payroll) {
    header('Location: history.php');
    exit();
}

// Get deductions for this payroll
$deductions_query = "SELECT * FROM deductions WHERE payroll_id = $payroll_id";
$deductions_result = mysqli_query($conn, $deductions_query);
$deductions = [];
$total_deductions = 0;
while ($deduction = mysqli_fetch_assoc($deductions_result)) {
    $deductions[] = $deduction;
    $total_deductions += $deduction['amount'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Payroll - Payroll System</title>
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
                display: flex;
            }
            
            .sidebar {
                display: none !important;
            }
            
            .main-content {
                margin: 0;
                width: 100%;
            }
            
            .action-buttons {
                display: none !important;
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
            <div class="sidebar-logo">
                <img src="../img/eldo.jpg" alt="El Dorados Pizza Logo" style="max-width: 100%; height: auto;">
            </div>
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="employees.php">Employees</a></li>
                    <li><a href="add_employee.php">Add Employee</a></li>
                    <li><a href="payroll.php">Payroll</a></li>
                    <li><a href="attendance.php">Attendance</a></li>
                    <li><a href="history.php">History</a></li>
                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="scheduling.php">Scheduling</a></li>
                    <li><a href="../includes/logout.php" class="logout-btn">Logout</a></li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Payroll Details</h1>
            </div>

            <div class="card">
                <h2>Employee Information</h2>
                <div class="info-group">
                    <div class="info-item">
                        <label>Employee Name:</label>
                        <value><?php echo htmlspecialchars($payroll['name'] ?? 'N/A'); ?></value>
                    </div>
                    <div class="info-item">
                        <label>Payroll Period:</label>
                        <value><?php echo htmlspecialchars($payroll['payroll_period'] ?? 'N/A'); ?></value>
                    </div>
                </div>
            </div>

            <div class="card">
                <h2>Payroll Summary</h2>
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                    <div>
                        <h3>Work Details</h3>
                        <div class="info-group">
                            <div class="info-item">
                                <label>Work Days:</label>
                                <value><?php echo htmlspecialchars($payroll['work_days'] ?? 0); ?></value>
                            </div>
                            <div class="info-item">
                                <label>Total Hours:</label>
                                <value><?php echo htmlspecialchars($payroll['total_hours'] ?? 0); ?></value>
                            </div>
                            <div class="info-item">
                                <label>Hourly Rate:</label>
                                <value>₱<?php echo number_format($payroll['hourly_rate'] ?? 0, 2); ?></value>
                            </div>
                        </div>
                    </div>
                    <div>
                        <h3>Pay Summary</h3>
                        <div class="info-group">
                            <div class="info-item">
                                <label>Gross Pay:</label>
                                <value style="color: #28a745; font-weight: bold;">₱<?php echo number_format($payroll['gross_pay'] ?? 0, 2); ?></value>
                            </div>
                            <div class="info-item">
                                <label>Total Deductions:</label>
                                <value style="color: #dc3545; font-weight: bold;">-₱<?php echo number_format($total_deductions, 2); ?></value>
                            </div>
                            <div class="info-item">
                                <label>Net Pay:</label>
                                <value style="color: #667eea; font-weight: bold; font-size: 18px;">₱<?php echo number_format(($payroll['gross_pay'] ?? 0) - $total_deductions, 2); ?></value>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php if (!empty($deductions)): ?>
            <div class="card">
                <h2>Deductions</h2>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Type</th>
                                <th>Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($deductions as $deduction): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($deduction['type'] ?? 'N/A'); ?></td>
                                <td style="text-align: right;">-₱<?php echo number_format($deduction['amount'] ?? 0, 2); ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php endif; ?>

            <div class="action-buttons">
                <button class="btn btn-print" onclick="window.print()">📄 Print (PDF)</button>
                <a href="history.php" class="btn btn-back">← Back to History</a>
            </div>
        </div>
    </div>
</body>
</html>
