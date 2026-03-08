<?php
require_once '../includes/auth.php';
protect_page(array(ROLE_ADMIN, ROLE_OWNER));

global $conn;

// Check if post request to approve/reject
<?php
// This file is deprecated. Leave request functionality has been removed from the system.
exit('Leave request functionality has been removed.');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Requests - Payroll System</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .notification-badge {
            display: inline-block;
            background: #dc3545;
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
            margin-left: 10px;
        }
        
        .alert-message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
            border-left: 4px solid;
        }
        
        .alert-success {
            background: #d4edda;
            border-color: #28a745;
            color: #155724;
        }
        
        .alert-error {
            background: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }
        
        .request-card {
            background: white;
            border-left: 4px solid #001a4d;
            padding: 20px;
            margin-bottom: 15px;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        
        .request-card.pending {
            border-left-color: #ffc107;
        }
        
        .request-card.approved {
            border-left-color: #28a745;
        }
        
        .request-card.rejected {
            border-left-color: #dc3545;
        }
        
        .request-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            flex-wrap: wrap;
        }
        
        .request-employee-name {
            font-size: 18px;
            font-weight: bold;
            color: #001a4d;
        }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        
        .status-pending {
            background: #fff3cd;
            color: #856404;
        }
        
        .status-approved {
            background: #d4edda;
            color: #155724;
        }
        
        .status-rejected {
            background: #f8d7da;
            color: #721c24;
        }
        
        .request-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin: 15px 0;
            padding: 15px 0;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
        }
        
        .detail-item {
            display: flex;
            flex-direction: column;
        }
        
        .detail-label {
            color: #666;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
        }
        
        .detail-value {
            color: #333;
            font-size: 14px;
        }
        
        .request-reason {
            padding: 10px;
            background: #f9f9f9;
            border-radius: 3px;
            margin: 10px 0;
            border-left: 3px solid #667eea;
        }
        
        .admin-notes {
            padding: 10px;
            background: #f0f0f0;
            border-radius: 3px;
            margin: 10px 0;
            border-left: 3px solid #28a745;
            color: #555;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            margin-top: 15px;
            flex-wrap: wrap;
        }
        
        .btn-approve, .btn-reject {
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s;
        }
        
        .btn-approve {
            background: #28a745;
            color: white;
        }
        
        .btn-approve:hover {
            background: #218838;
        }
        
        .btn-reject {
            background: #dc3545;
            color: white;
        }
        
        .btn-reject:hover {
            background: #c82333;
        }
        
        .filter-section {
            background: #f9f9f9;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr auto;
            gap: 15px;
            align-items: end;
        }
        
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }
        
        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background-color: #fefefe;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            max-width: 500px;
            width: 90%;
        }
        
        .modal-header {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 15px;
            color: #001a4d;
        }
        
        .modal-body {
            margin-bottom: 20px;
            color: #666;
        }
        
        .modal-footer {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        
        .modal-footer button {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
        }
        
        .btn-confirm {
            background: #28a745;
            color: white;
        }
        
        .btn-cancel {
            background: #6c757d;
            color: white;
        }
        
        .no-requests {
            text-align: center;
            padding: 40px;
            color: #999;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-logo">
                <h2>🍕 El' Dorados<br>Leave Manager</h2>
            </div>
            <nav>
                <ul>
                    <?php if ($_SESSION['role'] == ROLE_ADMIN): ?>
                        <li><a href="../admin/dashboard.php">Dashboard</a></li>
                        <li><a href="../admin/employees.php">Employees</a></li>
                        <li><a href="Leave.php" class="active">Leave Requests</a></li>
                        <li><a href="../admin/attendance.php">Attendance</a></li>
                        <li><a href="../admin/payroll.php">Payroll</a></li>
                        <li><a href="../admin/scheduling.php">Scheduling</a></li>
                    <?php else: ?>
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="employees.php">Employees</a></li>
                        <li><a href="Leave.php" class="active">Leave Requests</a></li>
                        <li><a href="scheduling.php">Scheduling</a></li>
                        <li><a href="reports.php">Reports</a></li>
                    <?php endif; ?>
                    <li><a href="../includes/logout.php" class="logout-btn">Logout</a></li>
                </ul>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <div>
                    <h1>Leave Requests Management
                        <?php if ($unread_count > 0): ?>
                            <span class="notification-badge"><?php echo $unread_count; ?> Unread</span>
                        <?php endif; ?>
                    </h1>
                </div>
                <div class="user-info">
                    <p style="color: #667eea; font-weight: bold;">Welcome, <?php echo htmlspecialchars($_SESSION['name'] ?? 'Admin'); ?></p>
                </div>
            </div>

            <!-- Status Messages -->
            <?php if (isset($_SESSION['success_msg'])): ?>
                <div class="alert-message alert-success">
                    ✓ <?php echo htmlspecialchars($_SESSION['success_msg']); unset($_SESSION['success_msg']); ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_SESSION['error_msg'])): ?>
                <div class="alert-message alert-error">
                    ✗ <?php echo htmlspecialchars($_SESSION['error_msg']); unset($_SESSION['error_msg']); ?>
                </div>
            <?php endif; ?>

            <!-- Filters -->
            <div class="filter-section">
                <div>
                    <label>Filter by Status:</label>
                    <select id="statusFilter" onchange="filterRequests()">
                        <option value="Pending" <?php echo ($filter_status == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                        <option value="Approved" <?php echo ($filter_status == 'Approved') ? 'selected' : ''; ?>>Approved</option>
                        <option value="Rejected" <?php echo ($filter_status == 'Rejected') ? 'selected' : ''; ?>>Rejected</option>
                        <option value="" <?php echo ($filter_status == '') ? 'selected' : ''; ?>>All</option>
                    </select>
                </div>
                
                <?php if (!empty($branches)): ?>
                <div>
                    <label>Filter by Branch:</label>
                    <select id="branchFilter" onchange="filterRequests()">
                        <option value="">All Branches</option>
                        <?php foreach ($branches as $branch): ?>
                            <option value="<?php echo htmlspecialchars($branch); ?>" <?php echo ($filter_branch == $branch) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($branch); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                
                <div></div>
                <button onclick="location.href='Leave.php'" class="btn">Refresh</button>
            </div>

            <!-- Leave Requests -->
            <div class="card">
                <?php if ($leave_result && mysqli_num_rows($leave_result) > 0): ?>
                    <?php while ($request = mysqli_fetch_assoc($leave_result)): ?>
                        <div class="request-card <?php echo strtolower($request['status']); ?>">
                            <div class="request-header">
                                <div class="request-employee-name">
                                    <?php echo htmlspecialchars($request['employee_name'] ?? 'Unknown Employee'); ?>
                                </div>
                                <span class="status-badge status-<?php echo strtolower($request['status']); ?>">
                                    <?php echo $request['status']; ?>
                                </span>
                            </div>
                            
                            <div class="request-details">
                                <div class="detail-item">
                                    <span class="detail-label">Date Requested</span>
                                    <span class="detail-value"><?php echo date('M d, Y', strtotime($request['request_date'])); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Request Type</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($request['name'] ?? 'Leave'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Branch</span>
                                    <span class="detail-value"><?php echo htmlspecialchars($request['branch'] ?? 'N/A'); ?></span>
                                </div>
                                <div class="detail-item">
                                    <span class="detail-label">Submitted On</span>
                                    <span class="detail-value"><?php echo date('M d, Y H:i', strtotime($request['created_at'])); ?></span>
                                </div>
                            </div>
                            
                            <div>
                                <div class="detail-label">Reason:</div>
                                <div class="request-reason">
                                    <?php echo htmlspecialchars($request['reason_why']); ?>
                                </div>
                            </div>
                            
                            <?php if (!empty($request['admin_notes'])): ?>
                                <div>
                                    <div class="detail-label">Admin Notes:</div>
                                    <div class="admin-notes">
                                        <?php echo htmlspecialchars($request['admin_notes']); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($request['status'] == 'Pending'): ?>
                                <div class="action-buttons">
                                    <button class="btn-approve" onclick="openModal('approve', <?php echo $request['id']; ?>)">✓ APPROVE</button>
                                    <button class="btn-reject" onclick="openModal('reject', <?php echo $request['id']; ?>)">✗ REJECT</button>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="no-requests">
                        <p style="font-size: 40px; margin-bottom: 10px;">📭</p>
                        <p>No leave requests found.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Confirmation Modal -->
    <div id="confirmModal" class="modal">
        <div class="modal-content">
            <div class="modal-header" id="modalTitle">Confirm Action</div>
            <div class="modal-body" id="modalBody">Are you sure?</div>
            <form id="actionForm" method="POST" style="display: none;">
                <input type="hidden" id="actionType" name="action">
                <input type="hidden" id="requestId" name="request_id">
                <div style="margin-bottom: 15px;">
                    <label style="display: block; margin-bottom: 5px; font-weight: bold;">Admin Notes (Optional):</label>
                    <textarea name="admin_notes" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; min-height: 80px;"></textarea>
                </div>
            </form>
            <div class="modal-footer">
                <button class="btn-cancel" onclick="closeModal()">Cancel</button>
                <button class="btn-confirm" onclick="confirmAction()">Confirm</button>
            </div>
        </div>
    </div>

    <script>
        function filterRequests() {
            const status = document.getElementById('statusFilter').value;
            const branch = document.getElementById('branchFilter') ? document.getElementById('branchFilter').value : '';
            
            let url = 'Leave.php?';
            if (status) url += 'status=' + status + '&';
            if (branch) url += 'branch=' + branch + '&';
            
            window.location.href = url;
        }
        
        function openModal(action, requestId) {
            const modal = document.getElementById('confirmModal');
            const title = document.getElementById('modalTitle');
            const body = document.getElementById('modalBody');
            
            if (action === 'approve') {
                title.textContent = 'Approve Leave Request';
                body.textContent = 'Once approved, the employee will be notified via email. This action cannot be reversed easily.';
            } else {
                title.textContent = 'Reject Leave Request';
                body.textContent = 'Once rejected, the employee will be notified via email. Add notes to explain the reason for rejection.';
            }
            
            document.getElementById('actionType').value = action;
            document.getElementById('requestId').value = requestId;
            
            modal.classList.add('show');
        }
        
        function closeModal() {
            const modal = document.getElementById('confirmModal');
            modal.classList.remove('show');
            document.getElementById('actionForm').reset();
        }
        
        function confirmAction() {
            document.getElementById('actionForm').submit();
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('confirmModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>
