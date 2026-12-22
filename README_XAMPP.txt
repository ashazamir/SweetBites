SWEETBITES - SETUP (XAMPP)
1. Copy the SweetBites folder to C:\xampp\htdocs\ (replace the old one; keep a backup).
2. Start Apache and MySQL in XAMPP.
3. In phpMyAdmin, open the Import tab and import sql\0_complete_sweetbites.sql
   (or import sql\1_login_users.sql, sql\2_menu_products.sql and sql\3_contact_messages.sql separately).
4. Open http://localhost/SweetBites/ and register an account.
5. To manage products, run in phpMyAdmin > SQL:
   UPDATE sweetbites_db.users SET role='admin' WHERE email='your@email.com';

PARTS
Login and registration : login.php, register.php, dashboard.php, logout.php   (sql\1_login_users.sql)
Menu and products      : menu.php, manage_products.php                         (sql\2_menu_products.sql)
Contact form           : contact.php, view_messages.php (admin)                (sql\3_contact_messages.sql)
