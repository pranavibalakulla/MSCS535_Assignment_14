SECURE LOGIN APPLICATION
Assignment 14 - Secure Web Development
========================================

REQUIREMENTS
  - XAMPP (https://www.apachefriends.org)
  - Apache and MySQL running in XAMPP Control Panel

SETUP STEPS
-----------
1. Extract this zip into:
     C:\xampp\htdocs\secure_login\

2. Open XAMPP Control Panel and START both Apache and MySQL

3. Open your browser and go to:
     http://localhost/phpmyadmin

4. Click the SQL tab and paste the contents of setup.sql, then click Go
   (This creates the database and the users table)

5. Go to:
     http://localhost/secure_login/seed.php
   (This creates a test account automatically)
   TEST CREDENTIALS:
     Email:    test@example.com
     Password: Password123!

6. Open the app:
     http://localhost/secure_login/index.html

PAGES TO SCREENSHOT
-------------------
  index.html     - Login form
  register.html  - Registration form
  dashboard.php  - Protected dashboard (after login)
  seed.php       - Shows bcrypt hash being generated
  phpMyAdmin     - Shows users table with hashed password

IMPORTANT
---------
  Delete seed.php after taking your screenshots.
  In production, set cookie_secure => true in security.php (requires HTTPS).
