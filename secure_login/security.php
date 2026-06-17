<?php
// security.php — CSRF, passwords, sessions, headers

session_start([
    'cookie_secure'   => false,     // Set true on production HTTPS
    'cookie_httponly' => true,      // Block JS from reading the cookie
    'cookie_samesite' => 'Strict',  // Block cross-site requests
]);

// ── CSRF ──────────────────────────────────────────────────
function generateCSRFToken(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function validateCSRFToken(string $token): bool {
    if (empty($_SESSION['csrf_token'])) return false;
    return hash_equals($_SESSION['csrf_token'], $token);
}

// ── Passwords ─────────────────────────────────────────────
function hashPassword(string $plain): string {
    return password_hash($plain, PASSWORD_DEFAULT); // bcrypt
}

function verifyPassword(string $plain, string $hash): bool {
    return password_verify($plain, $hash);          // timing-safe
}

// ── Session ───────────────────────────────────────────────
function processSuccessfulLogin(array $user): void {
    session_regenerate_id(true);                    // prevent fixation
    $_SESSION['user_id']    = $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['login_time'] = time();
}

function requireLogin(): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: index.html');
        exit();
    }
    if ((time() - ($_SESSION['login_time'] ?? 0)) > 1800) {
        session_unset(); session_destroy();
        header('Location: index.html?expired=1');
        exit();
    }
}

// ── HTTP Security Headers ─────────────────────────────────
function setSecurityHeaders(): void {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('X-XSS-Protection: 1; mode=block');
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self';");
}
?>
