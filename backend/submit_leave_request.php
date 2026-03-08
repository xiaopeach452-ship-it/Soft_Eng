<?php
// This file is deprecated. Leave request functionality has been removed from the system.
exit('Leave request functionality has been removed.');
    $employee = get_employee_details($employee_id);
    $admin_emails = [];
    while ($admin = mysqli_fetch_assoc($admin_result)) {
        $admin_emails[] = $admin['email'];
    }
    
    if (!empty($admin_emails)) {
        $subject = "New Leave Request - " . htmlspecialchars($employee['name']);
        $body = "
        <h3>New Leave Request</h3>
        <p><strong>Employee:</strong> " . htmlspecialchars($employee['name']) . "</p>
        <p><strong>Employee ID:</strong> " . htmlspecialchars($employee['id']) . "</p>
        <p><strong>Requester Name:</strong> " . htmlspecialchars($name) . "</p>
        <p><strong>Reason:</strong> " . htmlspecialchars($reason_why) . "</p>
        <p><strong>Date:</strong> " . htmlspecialchars($request_date) . "</p>
        <p><strong>Branch:</strong> " . htmlspecialchars($branch) . "</p>
        <p><strong>Status:</strong> Pending Approval</p>
        <p><a href='http://localhost/payrol/admin/dashboard.php'>View in Admin Panel</a></p>
        ";
        
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type: text/html; charset=UTF-8" . "\r\n";
        $headers .= "From: payroll@eldorados.com" . "\r\n";
        
        foreach ($admin_emails as $email) {
            mail($email, $subject, $body, $headers);
        }
    }
    
    echo json_encode(['success' => true, 'message' => 'Leave request submitted successfully. Admin will review and notify you.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to submit leave request: ' . mysqli_error($conn)]);
}

function trimEmpties($str) {
    return trim(stripslashes($str));
}
?>
