# Quick Start Guide

## Getting Started in 5 Minutes

### Step 1: Prepare XAMPP
1. Open XAMPP Control Panel
2. Click "Start" for both Apache and MySQL
3. Wait for both to show as running (green status)

### Step 2: Initialize the Database
1. Open your browser
2. Go to: `http://localhost/payrol/setup.php`
3. You should see a success message with credentials
4. Note down the default credentials

### Step 3: Access the System
1. Go to: `http://localhost/payrol/`
2. You'll see the Employee Login System with three login options

### Step 4: Try Admin Login
**First Login (Admin):**
- Select: **Admin** from dropdown
- User ID: `ADMIN001`
- Password: `admin123`
- Click **ENTER**

**You should now see the Admin Dashboard with:**
- Dashboard overview
- Employee Management
- Payroll Distribution
- Attendance Tracking
- And more options

### Step 5: Add Your First Employee
1. Click **Add Employee** in the sidebar
2. Fill in the form with employee details
3. Click **✓ Add Employee**
4. The employee is now in the system

### Step 6: Try Employee Login
1. Go back to: `http://localhost/payrol/`
2. Select: **Employee** from dropdown
3. User ID: Use the Employee ID from the sample (EMP001)
4. Password: Employee password (if set by admin)
5. Click **ENTER**

**Employee Dashboard Options:**
- View payroll information
- View personal details
- Print payroll as PDF

### Step 7: Try Owner Login
1. Go back to: `http://localhost/payrol/`
2. Select: **Owner** from dropdown
3. User ID: `OWNER001`
4. Password: `owner123`
5. Click **ENTER**

**Owner Dashboard Features:**
- System statistics
- Financial overview
- Manage all employees
- View all payroll records
- Generate reports
- Manage administrators
- System settings

## Common Tasks

### Add a New Employee
1. Login as Admin
2. Click "Add Employee"
3. Enter employee details (ID, Name, Position required)
4. Click "Add Employee"

### Create Payroll for Employee
1. Login as Admin
2. Click "Payroll" in sidebar
3. Enter payroll details
4. Click "Create New Payroll"

### View Employee Payroll
1. Login as Employee
2. Click "My Payroll"
3. See all payroll details
4. Click "Print Payroll (PDF)" to download

### Track Attendance
1. Login as Admin
2. Click "Attendance"
3. View today's attendance records
4. Track time in/out records

## Important Notes

- **First Time Setup:** Always run `setup.php` once to create database
- **Password Change:** Change default passwords in production
- **Security:** Keep admin credentials private
- **Backups:** Regularly backup your database
- **Employees:** Add employees before they can login

## Tips

✅ **Best Practices:**
- Change default admin passwords immediately
- Regularly backup your database
- Keep employee records updated
- Monitor attendance records

❌ **Avoid:**
- Sharing admin credentials
- Running setup.php multiple times
- Storing in public folders
- Using weak passwords

## Logout

Always logout when done:
- Click **Logout** in the sidebar
- You will be redirected to the login page
- Session will be cleared

## Need Help?

1. Check the full README.md file
2. Review troubleshooting section
3. Check XAMPP error logs
4. Verify database connection in config.php

---

**Happy Managing! 🍕**
