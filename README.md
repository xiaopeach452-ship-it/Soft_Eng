# El' Dorados Pizza Payroll Management System

A comprehensive web-based payroll management system built with PHP, MySQL, and modern web technologies for managing employee payroll, attendance, and administration.

## Features

### Employee Features
- **Login System** - Secure login with employee ID and password
- **View Payroll Details** - Read-only view of personal payroll information
- **View Employee Details** - Access to employee information
- **Print to PDF** - Print payroll details as PDF documents

### Administrator Features
- **Dashboard** - Overview of company payroll metrics
- **Employee Management** - Add, edit, and view employee information
- **Payroll Management** - Manage and distribute payroll
- **Attendance Tracking** - Monitor employee attendance
- **History** - View payroll history and records
- **Scheduling** - Create employee work schedules
- **Profile Management** - Manage admin profile and settings

### Owner/Super Admin Features
- **System Dashboard** - Complete system overview with financial metrics
- **Full Administrator Capabilities** - Access to all system features
- **Admin Management** - Create and manage administrator accounts
- **Advanced Reports** - Generate comprehensive financial and employee reports
- **System Settings** - Configure system-wide settings

## Installation Instructions

### 1. Prerequisites
- XAMPP (with PHP 7.4+ and MySQL)
- A web browser (Chrome, Firefox, Safari, Edge)
- Basic knowledge of XAMPP and MySQL

### 2. Setup Steps

1. **Copy Project Files**
   - Copy the entire `payrol` folder to: `C:\xampp\htdocs\payrol`

2. **Start XAMPP**
   - Open XAMPP Control Panel
   - Start Apache and MySQL services

3. **Initialize Database**
   - Open your browser and navigate to: `http://localhost/payrol/setup.php`
   - This will automatically create all necessary tables and add sample data

4. **Access the System**
   - Navigate to: `http://localhost/payrol/`
   - You will see the login page

## Login Credentials

After running setup.php, use these credentials:

### Admin Login
- **User ID:** ADMIN001
- **Password:** admin123
- **Role:** Administrator

### Owner Login
- **User ID:** OWNER001
- **Password:** owner123
- **Role:** Owner/Super Admin

### Employee Login
- Add employees through the Admin panel
- Employees can then log in with their Employee ID and password (set by admin)

## Default Employee
- **Employee ID:** EMP001
- **Name:** John Doe
- **Position:** Chef
- **Department:** Kitchen

You can add more employees through the Admin Dashboard.

## Directory Structure

```
payrol/
├── index.php                    # Main login page
├── config.php                   # Database configuration
├── setup.php                    # Database initialization (run once)
├── css/
│   └── style.css               # Main stylesheet
├── js/
│   └── (future JavaScript files)
├── includes/
│   ├── auth.php                # Authentication functions
│   └── logout.php              # Logout handler
├── employee/
│   ├── dashboard.php           # Employee dashboard
│   ├── payroll.php             # Employee payroll view
│   └── details.php             # Employee details view
├── admin/
│   ├── dashboard.php           # Admin dashboard
│   ├── employees.php           # Employee management
│   ├── add_employee.php        # Add new employee
│   ├── edit_employee.php       # Edit employee details
│   ├── payroll.php             # Payroll distribution
│   ├── attendance.php          # Attendance tracking
│   ├── history.php             # Payroll history
│   ├── profile.php             # Admin profile
│   └── scheduling.php          # Work scheduling
├── owner/
│   ├── dashboard.php           # Owner dashboard
│   ├── employees.php           # View all employees
│   ├── payroll.php             # Payroll reports
│   ├── reports.php             # Analytics & reports
│   ├── settings.php            # System settings
│   └── admins.php              # Manage administrators
└── pdf/
    └── (PDF generation files)
```

## Key Features Explained

### Authentication System
- Three-level role-based access control (Employee, Admin, Owner)
- Secure password hashing using PHP's `password_hash()`
- Session-based authentication
- Role-specific page protection

### Employee Module
- View personal payroll information
- Access employee details (read-only)
- Print payroll as PDF using browser's print function
- Dashboard showing latest payroll

### Admin Module
- Manage employee records (add, edit, delete)
- Track employee attendance
- View payroll history
- Schedule employee work shifts
- Access admin profile and settings

### Owner Module
- Complete system overview with financial metrics
- Total payroll, employee count, deductions tracking
- Manage administrators
- Generate reports
- Configure system settings
- Access to all features

## Database Tables

### employees
- Stores employee information
- New employees added through admin panel
- Contains contact, government ID numbers, and employment details

### admins
- Administrator accounts
- User ID and password for login

### owners
- Owner/Super admin accounts
- Full system access

### payroll
- Payroll records for each employee
- Contains earnings per period

### deductions
- Employee deductions (SSS, PagIBIG, PhilHealth, etc.)
- Associated with payroll records

### attendance
- Daily attendance records
- Time in/out tracking

## Security Features

1. **Password Hashing** - Passwords stored using bcrypt
2. **Session Management** - Secure session handling
3. **Role-Based Access Control** - Different permissions per role
4. **SQL Injection Prevention** - Parameterized queries
5. **XSS Prevention** - HTML entity encoding

## PDF Generation

Print payroll to PDF using the browser's built-in print function:
1. Navigate to Employee > My Payroll
2. Click "Print Payroll (PDF)" button
3. In the print dialog, select "Save as PDF"
4. Choose your desired location and save

## Troubleshooting

### Database Connection Error
- Ensure MySQL is running in XAMPP
- Check database credentials in `config.php`
- Verify the database name is correct

### Setup.php Not Creating Tables
- Go directly to: `http://localhost/payrol/setup.php`
- Check XAMPP logs for errors
- Ensure `config.php` has correct credentials

### Login Not Working
- Verify credentials are correct
- Check database has sample data (run setup.php if needed)
- Clear browser cache
- Try incognito/private browsing mode

### Pages Showing Blank
- Check PHP error log in XAMPP
- Verify all required files are in correct directories
- Ensure `config.php` can connect to database

## Future Enhancements

- Real PDF generation with TCPDF library
- Email notifications for payroll
- Advanced reporting with charts
- Mobile app
- Multi-branch support
- Automated payroll calculation
- Leave management system
- Performance tracking

## Support & Maintenance

For issues or feature requests:
1. Check the troubleshooting section
2. Review XAMPP error logs
3. Verify all files are in correct directories
4. Ensure database connection is working

## License

This system is developed for El' Dorados Pizza.

## Version

Current Version: 1.0.0
Last Updated: 2026-03-05
