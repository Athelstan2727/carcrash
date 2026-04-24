<?php
// =============================================
//  NYC Crash Viewer — Login Endpoint
//  POST: { email, password }
// =============================================

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed.']);
    exit;
}

require_once 'db.php';

$raw  = file_get_contents('php://input');
$data = json_decode($raw, true);

$email    = trim($data['email']    ?? '');
$password = $data['password']      ?? '';

// ── Validation ──────────────────────────────
if (!$email || !$password) {
    echo json_encode(['success' => false, 'message' => 'Email and password are required.']);
    exit;
}

// ── Look up user ────────────────────────────
$stmt = $pdo->prepare('SELECT id, username, email, password FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    // Intentionally vague message to prevent user enumeration
    echo json_encode(['success' => false, 'message' => 'Invalid email or password.']);
    exit;
}

// ── Success ─────────────────────────────────
echo json_encode([
    'success' => true,
    'message' => 'Login successful.',
    'user'    => [
        'id'       => $user['id'],
        'username' => $user['username'],
        'email'    => $user['email'],
    ],
]);
