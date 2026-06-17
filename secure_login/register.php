<?php
require_once 'connection.php';
require_once 'security.php';

header('Content-Type: application/json');
setSecurityHeaders();

// GET — return CSRF token
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode(['csrf_token' => generateCSRFToken()]);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed.']);
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);

if (!validateCSRFToken($input['csrf_token'] ?? '')) {
    http_response_code(403);
    echo json_encode(['error' => 'Invalid security token.']);
    exit();
}

$email    = filter_var(trim($input['email'] ?? ''), FILTER_VALIDATE_EMAIL);
$password = $input['password'] ?? '';
$confirm  = $input['confirm']  ?? '';

if (!$email) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email.']);
    exit();
}
if (strlen($password) < 8) {
    echo json_encode(['success' => false, 'message' => 'Password must be at least 8 characters.']);
    exit();
}
if ($password !== $confirm) {
    echo json_encode(['success' => false, 'message' => 'Passwords do not match.']);
    exit();
}

$pdo = getDBConnection();

// Check if email already exists
$check = $pdo->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
$check->execute([$email]);
if ($check->fetch()) {
    echo json_encode(['success' => false, 'message' => 'An account with that email already exists.']);
    exit();
}

// Insert new user with hashed password
$stmt = $pdo->prepare('INSERT INTO users (email, password_hash) VALUES (?, ?)');
$stmt->execute([$email, hashPassword($password)]);

echo json_encode(['success' => true, 'message' => 'Account created! You can now log in.']);
?>
