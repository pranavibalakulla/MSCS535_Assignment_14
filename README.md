# Secure Login Application

A secure user authentication system built with HTML, JavaScript, PHP, and MySQL. This project demonstrates industry standard web security practices including SQL injection prevention, password hashing, CSRF protection, and secure session management.

## Features

- User registration and login with email and password
- Client side input validation using JavaScript
- Server side validation and sanitization using PHP
- Passwords hashed with bcrypt, never stored in plain text
- CSRF token protection on all state changing requests
- Session management with fixation prevention and timeout
- HTTP security headers including Content Security Policy
- Protected dashboard accessible only to authenticated users

## Technology Stack

| Layer | Technology |
|---|---|
| Structure | HTML5 |
| Client Logic | JavaScript (Fetch API) |
| Server Logic | PHP 8 |
| Database | MySQL  |

## Project Structure

```
secure_login/
├── index.html           Login page
├── register.html         Registration page
├── styles.css            Shared stylesheet
├── login_script.js       Client side login validation and AJAX request
├── register_script.js    Client side registration validation and AJAX request
├── login.php             Handles login requests and CSRF token issuance
├── register.php          Handles registration requests and CSRF token issuance
├── dashboard.php         Protected page shown after successful login
├── logout.php            Destroys the session and logs the user out
├── config.php            Database credentials
├── connection.php        Secure PDO database connection
├── security.php          CSRF, password, session, and header functions
├── setup.sql              SQL script to create the database and table
└── README.md
```

## Setup Instructions

### Requirements

- XAMPP (or any Apache and MySQL environment with PHP 8 or higher)

### Steps

1. Clone or download this repository into your XAMPP `htdocs` folder:
   ```
   C:\xampp\htdocs\secure_login\
   ```

2. Start **Apache** and **MySQL** in the XAMPP Control Panel.

3. Open `http://localhost/phpmyadmin`, click the **SQL** tab, paste the contents of `setup.sql`, and click **Go**. This creates the `secure_app_db` database and the `users` table.

4. Open `config.php` and confirm the database credentials match your local MySQL setup. The default XAMPP credentials are:
   ```php
   define('DB_USER', 'root');
   define('DB_PASS', '');
   ```

5. Open the application in your browser:
   ```
   http://localhost/secure_login/index.html
   ```

6. Register a new account on the **Register** page, then log in with the same credentials.

## Security Measures

This application applies a layered, defense in depth approach to security.

**SQL injection prevention.** All database queries use PDO prepared statements with native parameter binding, so user input can never alter the structure of a SQL query.

**Password security.** Passwords are hashed using PHP's `password_hash()` function with the bcrypt algorithm before being stored. Plain text passwords are never written to the database. Verification uses the timing safe `password_verify()` function.

**Cross site scripting prevention.** All dynamic content shown to the user is inserted using `textContent` rather than `innerHTML`, which prevents injected HTML or scripts from executing in the browser.

**Cross site request forgery protection.** A unique token is generated per session using `random_bytes()` and validated on every login and registration request using the timing safe `hash_equals()` function.

**Session security.** The session ID is regenerated immediately after a successful login to prevent session fixation attacks, and sessions expire automatically after thirty minutes of inactivity.

**HTTP security headers.** Responses include a Content Security Policy, `X-Frame-Options`, `X-Content-Type-Options`, and `Strict-Transport-Security` headers to enforce additional browser level protections.

## Notes

This project was built for educational purposes to demonstrate secure coding practices across the full web stack. Database credentials in `config.php` are placeholders intended for a local development environment and should never be used as is in production. For a live deployment, store credentials as environment variables, enable HTTPS, and set `cookie_secure` to `true` in `security.php`.

