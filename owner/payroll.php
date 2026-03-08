<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_OWNER));

global $conn;

// Get all employees
$employees_query = "SELECT id, user_id, name, email, position, department FROM employees WHERE status = 'Active' ORDER BY name ASC";
$employees_result = mysqli_query($conn, $employees_query);
$employees = array();

if ($employees_result) {
    while ($row = mysqli_fetch_assoc($employees_result)) {
        $employees[] = $row;
    }
}

// Get selected employee data if requested
$selected_employee = null;
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['employee_id'])) {
    $emp_id = mysqli_real_escape_string($conn, $_GET['employee_id']);
    $emp_query = "SELECT * FROM employees WHERE id = '$emp_id'";
    $emp_result = mysqli_query($conn, $emp_query);
    if ($emp_result && mysqli_num_rows($emp_result) > 0) {
        $selected_employee = mysqli_fetch_assoc($emp_result);
    }
}

$payroll_result = mysqli_query($conn, "SELECT p.*, e.name FROM payroll p LEFT JOIN employees e ON p.employee_id = e.id ORDER BY p.created_date DESC LIMIT 20");
?>

<!DOCTYPE html>
                    
                    <!-- Payroll Dashboard Form -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payroll Report - Owner Dashboard</title>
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
                    <li><a href="payroll.php" class="active">Payroll</a></li>
                    <li><a href="reports.php">Reports</a></li>
                    <li><a href="settings.php">Settings</a></li>
                    <li><a href="admins.php">Manage Admins</a></li>
                    <li><a href="scheduling.php">Schedules</a></li>
                    <li><a href="../includes/logout.php" class="logout-btn">Logout</a></li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Payroll Reports</h1>
            </div>

            <div class="card">
                <h2>Payroll Management</h2>
                <p style="color: #666; margin-bottom: 20px;">View, create, and manage payroll for all employees.</p>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                    <div class="form-group">
                        <label>Payroll Period</label>
                        <input type="month" id="period">
                    </div>
                    <div class="form-group">
                        <label>Employee</label>
                        <select id="employeeSelect" onchange="filterEmployee(this.value)">
                            <option value="">Select Employee</option>
                            <?php foreach ($employees as $emp): ?>
                                <option value="<?php echo $emp['id']; ?>" <?php echo ($selected_employee && $selected_employee['id'] == $emp['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($emp['name']) . ' (' . htmlspecialchars($emp['position']) . ')'; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- All Employees Table -->
                <div style="margin-top: 30px;">
                    <h3 style="color: #333; margin-bottom: 15px;">📋 All Active Employees</h3>
                    <div class="table-container">
                        <table style="width: 100%; border-collapse: collapse;">
                            <thead>
                                <tr style="background: #f0f0f0; border-bottom: 2px solid #ddd;">
                                    <th style="padding: 12px; text-align: left; font-weight: bold;">Name</th>
                                    <th style="padding: 12px; text-align: left; font-weight: bold;">Position</th>
                                    <th style="padding: 12px; text-align: left; font-weight: bold;">Department</th>
                                    <th style="padding: 12px; text-align: left; font-weight: bold;">Email</th>
                                    <th style="padding: 12px; text-align: left; font-weight: bold;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($employees) > 0): ?>
                                    <?php foreach ($employees as $emp): ?>
                                        <tr style="border-bottom: 1px solid #ddd; transition: background 0.2s;">
                                            <td style="padding: 12px;"><?php echo htmlspecialchars($emp['name']); ?></td>
                                            <td style="padding: 12px;"><?php echo htmlspecialchars($emp['position']); ?></td>
                                            <td style="padding: 12px;"><?php echo htmlspecialchars($emp['department']); ?></td>
                                            <td style="padding: 12px;"><?php echo htmlspecialchars($emp['email']); ?></td>
                                            <td style="padding: 12px;">
                                                <button class="btn" style="padding: 8px 12px; font-size: 0.9rem; background: #667eea; border: none; border-radius: 5px; cursor: pointer; transition: all 0.3s ease; font-weight: 600;" onmouseover="this.style.background='#5568d3'; this.style.transform='scale(1.05)'; this.style.boxShadow='0 4px 12px rgba(102, 126, 234, 0.4)';" onmouseout="this.style.background='#667eea'; this.style.transform='scale(1)'; this.style.boxShadow='none';" onclick="selectEmployee(<?php echo $emp['id']; ?>)">
                                                    💼 Select
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" style="padding: 20px; text-align: center; color: #999;">
                                            No active employees found
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Selected Employee Details (if any) -->
                <?php if ($selected_employee): ?>
                    <div style="margin-top: 30px; background: #f9f9f9; padding: 20px; border-radius: 8px; border-left: 4px solid #667eea;">
                        <h3 style="color: #333; margin-bottom: 15px;">✓ Selected Employee Details</h3>
                        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
                            <div>
                                <label style="font-weight: bold; color: #666;">Employee ID</label>
                                <p><?php echo htmlspecialchars($selected_employee['id']); ?></p>
                            </div>
                            <div>
                                <label style="font-weight: bold; color: #666;">Name</label>
                                <p><?php echo htmlspecialchars($selected_employee['name']); ?></p>
                            </div>
                            <div>
                                <label style="font-weight: bold; color: #666;">Position</label>
                                <p><?php echo htmlspecialchars($selected_employee['position']); ?></p>
                            </div>
                            <div>
                                <label style="font-weight: bold; color: #666;">Department</label>
                                <p><?php echo htmlspecialchars($selected_employee['department']); ?></p>
                            </div>
                            <div>
                                <label style="font-weight: bold; color: #666;">Email</label>
                                <p><?php echo htmlspecialchars($selected_employee['email']); ?></p>
                            </div>
                            <div>
                                <label style="font-weight: bold; color: #666;">Status</label>
                                <p><?php echo htmlspecialchars($selected_employee['status']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div style="margin-top: 30px;">
                    <h2 style="color: #333; margin-bottom: 15px;">Payroll Records</h2>
                    <div class="table-container">
                        <table>
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Period</th>
                                    <th>Work Days</th>
                                    <th>Gross Pay</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                    if ($payroll_result && mysqli_num_rows($payroll_result) > 0):
                                        while ($record = mysqli_fetch_assoc($payroll_result)):
                                ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($record['name'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($record['payroll_period'] ?? 'N/A'); ?></td>
                                        <td><?php echo htmlspecialchars($record['work_days'] ?? 0); ?></td>
                                        <td style="color: #28a745; font-weight: bold;">₱<?php echo number_format($record['gross_pay'] ?? 0, 2); ?></td>
                                        <td><?php echo $record['created_date'] ? date('M d, Y', strtotime($record['created_date'])) : 'N/A'; ?></td>
                                    </tr>
                                <?php 
                                        endwhile;
                                    else:
                                ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; color: #666;">No payroll records</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="action-buttons" style="margin-top: 20px;">
                    <button class="btn btn-print" onclick="window.print()">📄 Print Report</button>
                    <a href="dashboard.php" class="btn btn-back">← Back</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Handle employee selection
        function selectEmployee(employeeId) {
            // Redirect to same page with employee_id parameter
            window.location.href = '?employee_id=' + employeeId;
        }

        // Filter employee in dropdown
        function filterEmployee(employeeId) {
            if (employeeId) {
                selectEmployee(employeeId);
            }
        }

        // Populate payroll form when employee is selected
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('employee_id')) {
                const employeeId = urlParams.get('employee_id');
                document.getElementById('employeeSelect').value = employeeId;
            }
        });
    </script>
</body>
</html>
