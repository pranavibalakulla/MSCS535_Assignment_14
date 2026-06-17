<?php
require_once 'connection.php';
require_once 'security.php';

header('Content-Type: application/json');
setSecurityHeaders();

// GET — return a CSRF token to the browser
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode(['csrf_token' => generateCSRFToken()]);
    exit();
}

// POST — handle the login attempt
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed.']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);

// Validate CSRF token first
if (!validateCSRFToken($input['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['error' => 'Invalid security token.']);
    exit();
}

// Validate and sanitize inputs
$email    = filter_var(trim($input['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$password = $input['password'] ?? '';

if (!$email || empty($password)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit();
}

// Query database with a prepared statement
$pdo  = getDBConnection();
$stmt = $pdo->prepare(
    'SELECT id, email, password_hash FROM users WHERE email = ? LIMIT 1'
);
$stmt->execute([$email]);
$user = $stmt->fetch();

// Verify password and respond
if ($user && verifyPassword($password, $user['password_hash'])) {
    processSuccessfulLogin($user);
    echo json_encode(['success' => true, 'message' => 'Login successful!']);
} else {
    echo json_encode(['success' => false,
                      'message' => 'Invalid email or password.']);
}
?>
