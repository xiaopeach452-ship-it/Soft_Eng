<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_ADMIN, ROLE_OWNER));

global $conn;

if ($_SESSION['role'] == ROLE_ADMIN) {
    $query = "SELECT * FROM admins WHERE id = '" . $_SESSION['user_id'] . "'";
} else {
    $query = "SELECT * FROM owners WHERE id = '" . $_SESSION['user_id'] . "'";
}

$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Payroll System</title>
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
                    <li><a href="history.php">History</a></li>
                    <li><a href="profile.php" class="active">Profile</a></li>
                    <li><a href="scheduling.php">Scheduling</a></li>
                        <li><a href="Award.php">Awards</a></li>
                    
                    
                    <li><a href="../includes/logout.php" class="logout-btn">Logout</a></li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>My Profile</h1>
            </div>

            <div class="card">
                <h2>👤 Profile Information</h2>

                <?php if ($user): ?>
                    <div class="info-group">
                        <div class="info-item">
                            <label>User ID</label>
                            <value><?php echo htmlspecialchars($user['user_id'] ?? 'N/A'); ?></value>
                        </div>
                        <div class="info-item">
                            <label>Name</label>
                            <value><?php echo htmlspecialchars($user['name'] ?? $user['username'] ?? 'N/A'); ?></value>
                        </div>
                        <div class="info-item">
                            <label>Email</label>
                            <value><?php echo htmlspecialchars($user['email'] ?? 'N/A'); ?></value>
                        </div>
                        <div class="info-item">
                            <label>Role</label>
                            <value><?php echo $_SESSION['role'] == ROLE_ADMIN ? 'Administrator' : 'Owner/Super Admin'; ?></value>
                        </div>
                    </div>

                    <h2 style="margin-top: 30px;">Security</h2>
                    <form id="passwordForm">
                        <div class="info-group">
                            <div class="form-group">
                                <label for="current_password">Current Password</label>
                                <input type="password" id="current_password" name="current_password" placeholder="Enter current password" required>
                            </div>
                            <div class="form-group">
                                <label for="new_password">New Password</label>
                                <input type="password" id="new_password" name="new_password" placeholder="Enter new password" required>
                            </div>
                            <div class="form-group">
                                <label for="confirm_password">Confirm Password</label>
                                <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm new password" required>
                            </div>
                        </div>
                        <div id="messageBox" style="display: none; padding: 15px; margin-bottom: 20px; border-radius: 4px; font-weight: bold;"></div>
                        <div class="action-buttons">
                            <button type="submit" class="btn" id="submitBtn">💾 Update Password</button>
                            <a href="dashboard.php" class="btn btn-back">← Back</a>
                        </div>
                    </form>
                <?php else: ?>
                    <p style="color: #666;">Profile not found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('passwordForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const currentPassword = document.getElementById('current_password').value;
            const newPassword = document.getElementById('new_password').value;
            const confirmPassword = document.getElementById('confirm_password').value;
            const messageBox = document.getElementById('messageBox');
            const submitBtn = document.getElementById('submitBtn');

            // Clear previous messages
            messageBox.style.display = 'none';
            messageBox.textContent = '';

            // Validation
            if (!currentPassword || !newPassword || !confirmPassword) {
                showMessage('All fields are required', false);
                return;
            }

            if (newPassword !== confirmPassword) {
                showMessage('New passwords do not match', false);
                return;
            }

            if (newPassword.length < 6) {
                showMessage('Password must be at least 6 characters long', false);
                return;
            }

            // Submit form
            submitBtn.disabled = true;
            submitBtn.textContent = '⏳ Updating...';

            const formData = new FormData();
            formData.append('current_password', currentPassword);
            formData.append('new_password', newPassword);
            formData.append('confirm_password', confirmPassword);

            try {
                const response = await fetch('../backend/update_password.php', {
                    method: 'POST',
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    showMessage('Password updated successfully! Redirecting...', true);
                    document.getElementById('passwordForm').reset();
                    setTimeout(() => {
                        window.location.href = 'dashboard.php';
                    }, 2000);
                } else {
                    showMessage(data.message || 'Failed to update password', false);
                    submitBtn.disabled = false;
                    submitBtn.textContent = '💾 Update Password';
                }
            } catch (error) {
                showMessage('An error occurred. Please try again.', false);
                submitBtn.disabled = false;
                submitBtn.textContent = '💾 Update Password';
                console.error('Error:', error);
            }
        });

        function showMessage(message, isSuccess) {
            const messageBox = document.getElementById('messageBox');
            messageBox.textContent = message;
            messageBox.style.display = 'block';
            if (isSuccess) {
                messageBox.style.backgroundColor = '#d4edda';
                messageBox.style.color = '#155724';
                messageBox.style.borderLeft = '4px solid #28a745';
            } else {
                messageBox.style.backgroundColor = '#f8d7da';
                messageBox.style.color = '#721c24';
                messageBox.style.borderLeft = '4px solid #dc3545';
            }
        }
    </script>
</body>
</html>
