<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_ADMIN, ROLE_OWNER));

global $conn;
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = mysqli_real_escape_string($conn, $_POST['id']);
    $user_id = mysqli_real_escape_string($conn, $_POST['user_id']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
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
    $sss_number = mysqli_real_escape_string($conn, $_POST['sss_number']);
    $pagibig_number = mysqli_real_escape_string($conn, $_POST['pagibig_number']);
    $philhealth_number = mysqli_real_escape_string($conn, $_POST['philhealth_number']);
    $tin_number = mysqli_real_escape_string($conn, $_POST['tin_number']);

    if (empty($id) || empty($user_id) || empty($password) || empty($name) || empty($position)) {
        $error = "Please fill in all required fields.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO employees (id, user_id, name, age, gender, position, department, hire_date, contact_number, email, password, address, city, sss_number, pagibig_number, philhealth_number, tin_number, status) 
                  VALUES ('$id', '$user_id', '$name', '$age', '$gender', '$position', '$department', '$hire_date', '$contact_number', '$email', '$hashed_password', '$address', '$city', '$sss_number', '$pagibig_number', '$philhealth_number', '$tin_number', 'Active')";

        if (mysqli_query($conn, $query)) {
            $success = "Employee added successfully!";
        } else {
            $error = "Error adding employee: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Employee - Payroll System</title>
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
                    <li><a href="add_employee.php" class="active">Add Employee</a></li>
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
                <h1>Add New Employee</h1>
            </div>

            <?php if ($success): ?>
                <div class="success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <div class="card">
                <form method="POST">
                    <h2>Employee Information</h2>

                    <div class="info-group">
                        <div class="form-group">
                            <label for="id">Employee ID *</label>
                            <input type="text" id="id" name="id" required>
                        </div>
                        <div class="form-group">
                            <label for="user_id">Username or Email (for login) *</label>
                            <input type="text" id="user_id" name="user_id" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Password *</label>
                            <input type="password" id="password" name="password" required>
                        </div>
                        <div class="form-group">
                            <label for="name">Full Name *</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="age">Age</label>
                            <input type="number" id="age" name="age">
                        </div>
                        <div class="form-group">
                            <label for="gender">Gender</label>
                            <select id="gender" name="gender">
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="position">Position *</label>
                            <input type="text" id="position" name="position" required>
                        </div>
                        <div class="form-group">
                            <label for="department">Department</label>
                            <input type="text" id="department" name="department">
                        </div>
                        <div class="form-group">
                            <label for="hire_date">Hire Date</label>
                            <input type="date" id="hire_date" name="hire_date">
                        </div>
                        <div class="form-group">
                            <label for="contact_number">Contact Number</label>
                            <input type="tel" id="contact_number" name="contact_number">
                        </div>
                    </div>

                    <h2 style="margin-top: 30px;">Contact & Government Information</h2>

                    <div class="info-group">
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email">
                        </div>
                        <div class="form-group">
                            <label for="address">Address</label>
                            <input type="text" id="address" name="address">
                        </div>
                        <div class="form-group">
                            <label for="city">City</label>
                            <input type="text" id="city" name="city">
                        </div>
                        <div class="form-group">
                            <label for="sss_number">SSS Number</label>
                            <input type="text" id="sss_number" name="sss_number">
                        </div>
                        <div class="form-group">
                            <label for="pagibig_number">PagIBIG Number</label>
                            <input type="text" id="pagibig_number" name="pagibig_number">
                        </div>
                        <div class="form-group">
                            <label for="philhealth_number">PhilHealth Number</label>
                            <input type="text" id="philhealth_number" name="philhealth_number">
                        </div>
                    </div>

                    <div class="info-group">
                        <div class="form-group">
                            <label for="tin_number">TIN Number</label>
                            <input type="text" id="tin_number" name="tin_number">
                        </div>
                    </div>

                    <div class="action-buttons">
                        <button type="submit" class="btn">✓ Add Employee</button>
                        <a href="employees.php" class="btn btn-back">← Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
