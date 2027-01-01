# Admin-Verified Boarding House Finder for USJ Students
PHP 8.1+, MySQL, Bootstrap 5, JavaScript.

## Setup (XAMPP)
1. Copy the `usj-boarding` folder into `C:\xampp\htdocs\`.
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin, choose Import, select `database.sql`.
4. Open http://localhost/usj-boarding/
5. Register your admin account, then run in phpMyAdmin:
   `UPDATE usj_boarding_new.users SET role='admin' WHERE email='you@example.com';`
   Log out and log in again.

## Roles
Student: search, send/edit/delete inquiries. Owner: manage listings, reply. Admin: approve, reject, delete.
