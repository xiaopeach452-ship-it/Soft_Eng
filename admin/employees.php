<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_ADMIN, ROLE_OWNER));

$employees_result = get_all_employees();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees - Payroll System</title>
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
                    <li><a href="employees.php" class="active">Employees</a></li>
                    <li><a href="add_employee.php">Add Employee</a></li>
                    <li><a href="payroll.php">Payroll</a></li>
                    <li><a href="attendance.php">Attendance</a></li>
                    <li><a href="history.php">History</a></li>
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
                <div>
                    <h1>Employees Management</h1>
                </div>
                <div class="user-info">
                    <a href="add_employee.php" class="btn" style="width: 150px; margin: 0;">➕ Add Employee</a>
                </div>
            </div>

            <div class="card">
                <h2>Employee List</h2>
                                <div style="margin-bottom: 10px;">
                                    <a href="employees.php" class="btn" style="margin-right: 10px;">Show Active</a>
                                    <a href="employees.php?show_archived=1" class="btn">Show Archived</a>
                                </div>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Position</th>
                                <th>Department</th>
                                <th>Contact</th>
                                <th>Email</th>
                                <th>Hire Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                                if ($employees_result && mysqli_num_rows($employees_result) > 0):
                                    while ($employee = mysqli_fetch_assoc($employees_result)):
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($employee['id']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['name']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['position']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['department']); ?></td>
                                    <td><?php echo htmlspecialchars($employee['contact_number'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($employee['email'] ?? 'N/A'); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($employee['hire_date'])); ?></td>
                                    <td style="color: #28a745; font-weight: bold;">
                                        <?php echo htmlspecialchars($employee['status'] ?? 'Active'); ?>
                                    </td>
                                    <td>
                                        <a href="edit_employee.php?id=<?php echo $employee['id']; ?>" class="btn btn-edit" style="padding: 5px 10px; font-size: 12px; width: auto;">Edit</a>
                                        <?php if (($employee['status'] ?? 'Active') === 'Active' && (!isset($_GET['show_archived']) || $_GET['show_archived'] != '1')): ?>
                                            <form method="post" action="archive_employee.php" style="display:inline;">
                                                <input type="hidden" name="employee_id" value="<?php echo $employee['id']; ?>">
                                                <button type="submit" class="btn btn-archive" style="padding: 5px 10px; font-size: 12px; width: auto; background: #888; color: #fff; border: none; cursor: pointer;">Archive</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php 
                                    endwhile;
                                else:
                            ?>
                                <tr>
                                    <td colspan="9" style="text-align: center; color: #666; padding: 30px;">No employees found. <a href="add_employee.php">Add one now</a></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="action-buttons">
                <a href="dashboard.php" class="btn btn-back">← Back to Dashboard</a>
            </div>
        </div>
    </div>
</body>
</html>
