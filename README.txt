OJT RECORDS MANAGEMENT SYSTEM
=============================

REQUIREMENTS
- XAMPP
- Apache
- MySQL
- PHP 7.4+ (PHP 8.x recommended)

INSTALLATION
1. Copy the "ojt_records" folder to:
   C:\xampp\htdocs\

2. Start Apache and MySQL in XAMPP.

3. Open phpMyAdmin:
   http://localhost/phpmyadmin

4. Import:
   database.sql

5. Open:
   http://localhost/ojt_records/setup_admin.php

6. Login using:
   Email: admin@ojt.com
   Password: admin123

7. Delete setup_admin.php after creating the admin account.

8. Student registration:
   http://localhost/ojt_records/register.php

FEATURES
- Student/Admin Login and Registration
- Password Hashing
- Student Profile
- OJT Daily Time Records
- Automatic OJT Hour Calculation
- Daily/Weekly OJT Journal
- OJT Document Upload/Download/Delete
- Supervisor Evaluation
- OJT Progress Monitoring
- Search Student Records
- Admin Student Management
- One MySQL Database

DATABASE
Database name: ojt_records

All modules use:
config/database.php

UPLOADS
Uploaded documents are stored in:
uploads/

For production use, add CSRF protection, stronger file validation, role-based permissions, audit logs, and secure server configuration.
