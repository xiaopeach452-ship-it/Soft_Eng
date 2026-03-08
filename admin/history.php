<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_ADMIN, ROLE_OWNER));

global $conn;
$history_result = mysqli_query($conn, "SELECT p.*, e.name FROM payroll p LEFT JOIN employees e ON p.employee_id = e.id ORDER BY p.created_date DESC LIMIT 50");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll History - Payroll System</title>
    <link rel="stylesheet" href="../css/style.css">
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
                    <li><a href="history.php" class="active">History</a></li>
                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="scheduling.php">Scheduling</a></li>
                    <li><a href="Award.php">Awards</a></li>
                    <li><a href="../includes/logout.php" class="logout-btn">Logout</a></li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Payroll History</h1>
            </div>

            <div class="card">
                <h2>Payroll Records</h2>

                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Employee</th>
                                <th>Period</th>
                                <th>Gross Pay</th>
                                <th>Work Days</th>
                                <th>Date Created</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                if ($history_result && mysqli_num_rows($history_result) > 0):
                                    while ($record = mysqli_fetch_assoc($history_result)):
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($record['name'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($record['payroll_period'] ?? 'N/A'); ?></td>
                                    <td>₱<?php echo number_format($record['gross_pay'] ?? 0, 2); ?></td>
                                    <td><?php echo htmlspecialchars($record['work_days'] ?? 0); ?></td>
                                    <td><?php echo $record['created_date'] ? date('M d, Y', strtotime($record['created_date'])) : 'N/A'; ?></td>
                                    <td>
                                        <a href="view_payroll.php?id=<?php echo $record['id']; ?>" class="btn btn-edit" style="padding: 5px 10px; font-size: 12px; width: auto;">View</a>
                                    </td>
                                </tr>
                            <?php 
                                    endwhile;
                                else:
                            ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; color: #666;">No payroll records found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div class="action-buttons" style="margin-top: 20px;">
                    <a href="dashboard.php" class="btn btn-back">← Back</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
