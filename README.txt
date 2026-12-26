DISCOVER EGYPT — PHP / MySQL / Bootstrap
========================================

REQUIREMENTS
- XAMPP (Apache + MySQL)
- PHP 8.0+ recommended
- A modern web browser
- Internet connection for Bootstrap, Google Fonts, icons and remote sample photos

INSTALLATION
1. Copy the folder Discover_Egypt into: C:\xampp\htdocs\
2. Open XAMPP Control Panel and start Apache and MySQL.
3. Open http://localhost/phpmyadmin
4. Choose Import and import Discover_Egypt/database.sql.
   The SQL file creates the discover_egypt database and sample data.
5. Check config.php. Default XAMPP settings are host=localhost, database=discover_egypt,
   username=root, password empty. Change them if your MySQL setup differs.
6. Open http://localhost/Discover_Egypt/

ADMIN LOGIN (LOCAL CLASSROOM USE)
URL: http://localhost/Discover_Egypt/admin/login.php
Username: admin
Password: password
Change the default password before any deployment. This project is intended for local
classroom use; do not publish the admin section publicly without additional hardening.

FEATURES
- Homepage reads published posts from MySQL.
- Search and category filtering.
- Individual destination details page.
- Categories management (add and list).
- Posts management (add, list, publish/draft, delete with confirmation).
- PDO prepared statements, output escaping, CSRF checks, password hashing and sessions.
- Responsive Bootstrap layout.

DATABASE RELATIONSHIP
categories (1) -------- (many) posts
posts.category_id references categories.id.
admins stores the local administrator login.

TROUBLESHOOTING
- If connection fails, check MySQL is running and config.php credentials.
- If database is missing, import database.sql in phpMyAdmin.
- If photos do not load, check internet access; sample images are remote URLs.
- If PHP reports an unknown column, make sure you imported this project's database.sql
  into the database named discover_egypt, not an older project database.
