1. Copy the cers folder to C:\xampp\htdocs\ .
2. Start Apache and MySQL, then import database.sql in phpMyAdmin (new database: cers2).
3. Register at http://localhost/cers/customer/register.php, then run:
   UPDATE cers2.users SET role='admin' WHERE email='your@email.com';
4. Admin:      http://localhost/cers/admin/login.php
   Technician: http://localhost/cers/staff/login.php
   Customer:   http://localhost/cers/customer/login.php
