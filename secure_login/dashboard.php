<?php
require_once 'security.php';
requireLogin();
$email = htmlspecialchars($_SESSION['user_email'], ENT_QUOTES, 'UTF-8');
$since = date('H:i:s', $_SESSION['login_time']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — Secure App</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<main>
    <div class="dashboard-card">
        <div class="welcome-header">
            <div class="logo"><span>&#x1F6E1;</span></div>
            <h1>Welcome!</h1>
            <p class="subtitle">You are securely logged in</p>
        </div>

        <div class="user-badge">
            <strong>Logged in as:</strong> <?= $email ?><br>
            <strong>Session started:</strong> <?= $since ?>
        </div>

        <p style="font-weight:600; color:#333; margin-bottom:12px; font-size:14px;">
            Security measures active on this application:
        </p>
        <ul class="security-checklist">
            <li><span class="check">&#10003;</span> HTML: Input validation attributes and Content Security Policy</li>
            <li><span class="check">&#10003;</span> JavaScript: Client side validation and safe message display (textContent)</li>
            <li><span class="check">&#10003;</span> JavaScript: Secure AJAX via Fetch API with CSRF token</li>
            <li><span class="check">&#10003;</span> PHP: PDO connection with native prepared statements</li>
            <li><span class="check">&#10003;</span> PHP: CSRF token validated before processing request</li>
            <li><span class="check">&#10003;</span> PHP: Password stored as bcrypt hash (never plain text)</li>
            <li><span class="check">&#10003;</span> PHP: Session ID regenerated after login (prevents fixation)</li>
            <li><span class="check">&#10003;</span> PHP: HTTP security headers (CSP, X-Frame-Options, HSTS)</li>
            <li><span class="check">&#10003;</span> SQL: Prepared statements prevent SQL injection at database level</li>
            <li><span class="check">&#10003;</span> SQL: Password column stores bcrypt hash — never plain text</li>
        </ul>

        <a href="logout.php">
            <button class="logout-btn">&#x1F512; Log Out</button>
        </a>
    </div>
</main>
</body>
</html>
