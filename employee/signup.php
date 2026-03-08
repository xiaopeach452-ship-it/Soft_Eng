<?php
require_once '../includes/auth.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $user_id = $_POST['user_id'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $position = $_POST['position'] ?? '';
    $department = $_POST['department'] ?? '';

    if (empty($name) || empty($user_id) || empty($email) || empty($password) || empty($position) || empty($department)) {
        $error = "All fields are required.";
    } else {
        global $conn;
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query = "INSERT INTO employees (name, user_id, email, password, position, department, status) VALUES ('$name', '$user_id', '$email', '$hashed_password', '$position', '$department', 'Active')";
        $result = mysqli_query($conn, $query);
        if ($result) {
            header("Location: login.php?signup=success");
            exit;
        } else {
            $error = "Signup failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Signup - Payroll System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="logo">
                <img src="../img/eldo.jpg" alt="Logo">
            </div>
            <h2>Employee Signup</h2>
            <?php if ($error): ?>
                <div style="color: red; margin-bottom: 10px;"> <?php echo $error; ?> </div>
            <?php endif; ?>
            <form method="post">
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="text" name="user_id" placeholder="User ID" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <input type="text" name="position" placeholder="Position" required>
                <input type="text" name="department" placeholder="Department" required>
                <button type="submit" class="btn">Sign Up</button>
            </form>
            <div style="margin-top: 15px;">
                <a href="login.php">Already have an account? Log in</a>
            </div>
        </div>
    </div>
</body>
</html>
