<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_ADMIN));

global $conn;

<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_ADMIN));

global $conn;
// This file is deprecated. Leave request functionality has been removed from the system.
exit('Leave request functionality has been removed.');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Leave Requests - Payroll System</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1>Leave Requests Management <?php if ($unread_count > 0) { echo "<span class='notification-badge'>$unread_count</span>"; } ?></h1>
    <?php if (isset($_SESSION['success_msg'])): ?>
        <div class="alert-success"><?php echo $_SESSION['success_msg']; unset($_SESSION['success_msg']); ?></div>
    <?php endif; ?>
    <?php if (isset($_SESSION['error_msg'])): ?>
        <div class="alert-error"><?php echo $_SESSION['error_msg']; unset($_SESSION['error_msg']); ?></div>
    <?php endif; ?>
    <?php if ($leave_result && mysqli_num_rows($leave_result) > 0): ?>
        <?php while ($request = mysqli_fetch_assoc($leave_result)): ?>
            <div class="request-card <?php echo strtolower($request['status']); ?>">
                <div class="request-header">
                    <span class="request-employee-name"><?php echo htmlspecialchars($request['employee_name']); ?></span>
                    <span class="status-badge status-<?php echo strtolower($request['status']); ?>\"><?php echo $request['status']; ?></span>
                </div>
                <div class="request-details">
                    <div class="detail-item"><span class="detail-label">Date:</span><span class="detail-value"><?php echo htmlspecialchars($request['request_date']); ?></span></div>
                    <div class="detail-item"><span class="detail-label">Reason:</span><span class="detail-value"><?php echo htmlspecialchars($request['reason_why']); ?></span></div>
                    <div class="detail-item"><span class="detail-label">Branch:</span><span class="detail-value"><?php echo htmlspecialchars($request['branch']); ?></span></div>
                </div>
                <form method="post" onsubmit="return confirm('Are you sure you want to ' + this.action.value.toUpperCase() + ' this leave request?');">
                    <input type="hidden" name="request_id" value="<?php echo $request['id']; ?>">
                    <textarea name="admin_notes" placeholder="Add a message (optional)"></textarea><br>
                    <button type="submit" name="action" value="approve">APPROVE</button>
                    <button type="submit" name="action" value="reject">REJECT</button>
                </form>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>No leave requests found.</p>
    <?php endif; ?>
</body>
</html>
