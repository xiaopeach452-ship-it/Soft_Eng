<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_ADMIN, ROLE_OWNER));

global $conn;
$success = '';
$error = '';

$employee_id = isset($_GET['id']) ? mysqli_real_escape_string($conn, $_GET['id']) : '';
$employee = null;

if (empty($employee_id)) {
    $error = "Employee ID not provided.";
} else {
    $query = "SELECT * FROM employees WHERE id = '$employee_id'";
    $result = mysqli_query($conn, $query);
    if ($result && mysqli_num_rows($result) > 0) {
        $employee = mysqli_fetch_assoc($result);
    } else {
        $error = "Employee not found.";
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($employee_id)) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $age = mysqli_real_escape_string($conn, $_POST['age']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $position = mysqli_real_escape_string($conn, $_POST['position']);
    $department = mysqli_real_escape_string($conn, $_POST['department']);
    $hire_date = mysqli_real_escape_string($conn, $_POST['hire_date']);
    $contact_number = mysqli_real_escape_string($conn, $_POST['contact_number']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    
    $query = "UPDATE employees SET name='$name', age='$age', gender='$gender', position='$position', department='$department', hire_date='$hire_date', contact_number='$contact_number', email='$email', address='$address', city='$city', status='$status' WHERE id='$employee_id'";
    
    if (mysqli_query($conn, $query)) {
        $success = "Employee updated successfully!";
        $employee = get_employee_details($employee_id);
    } else {
        $error = "Error updating employee: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Employee - Payroll System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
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
                    <li><a href="Award.php">Awards</a></li>
                    <li><a href="../includes/logout.php" class="logout-btn">Logout</a></li>
                </ul>
            </nav>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Edit Employee</h1>
            </div>

            <?php if ($success): ?>
                <div class="success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($employee): ?>
                <div class="card">
                    <form method="POST">
                        <h2>Employee Information</h2>

                        <div class="info-group">
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($employee['name']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="age">Age</label>
                                <input type="number" id="age" name="age" value="<?php echo htmlspecialchars($employee['age'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="gender">Gender</label>
                                <select id="gender" name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="Male" <?php echo $employee['gender'] === 'Male' ? 'selected' : ''; ?>>Male</option>
                                    <option value="Female" <?php echo $employee['gender'] === 'Female' ? 'selected' : ''; ?>>Female</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="position">Position *</label>
                                <input type="text" id="position" name="position" value="<?php echo htmlspecialchars($employee['position']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label for="department">Department</label>
                                <input type="text" id="department" name="department" value="<?php echo htmlspecialchars($employee['department'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="hire_date">Hire Date</label>
                                <input type="date" id="hire_date" name="hire_date" value="<?php echo $employee['hire_date'] ?? ''; ?>">
                            </div>
                            <div class="form-group">
                                <label for="contact_number">Contact Number</label>
                                <input type="tel" id="contact_number" name="contact_number" value="<?php echo htmlspecialchars($employee['contact_number'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($employee['email'] ?? ''); ?>">
                            </div>
                        </div>

                        <h2 style="margin-top: 30px;">Address Information</h2>

                        <div class="info-group">
                            <div class="form-group">
                                <label for="address">Address</label>
                                <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($employee['address'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="city">City</label>
                                <input type="text" id="city" name="city" value="<?php echo htmlspecialchars($employee['city'] ?? ''); ?>">
                            </div>
                            <div class="form-group">
                                <label for="status">Employment Status</label>
                                <select id="status" name="status">
                                    <option value="Active" <?php echo $employee['status'] === 'Active' ? 'selected' : ''; ?>>Active</option>
                                    <option value="Inactive" <?php echo $employee['status'] === 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                                    <option value="On Leave" <?php echo $employee['status'] === 'On Leave' ? 'selected' : ''; ?>>On Leave</option>
                                </select>
                            </div>
                        </div>

                        <div class="action-buttons">
                            <button type="submit" class="btn">✓ Save Changes</button>
                            <a href="employees.php" class="btn btn-back">← Cancel</a>
                        </div>
                    </form>
                </div>
            <?php else: ?>
                <div class="card">
                    <p style="color: #666; text-align: center; padding: 40px;">Employee not found.</p>
                    <div class="action-buttons">
                        <a href="employees.php" class="btn btn-back">← Back to Employees</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
