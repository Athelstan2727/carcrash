<?php
// =============================================
//  NYC Crash Viewer — Database Connection
//  Replace the values below with your InfinityFree
//  MySQL credentials from the control panel.
// =============================================

define('DB_HOST', 'sql203.infinityfree.com');   // your InfinityFree MySQL host
define('DB_USER', 'if0_41745748');           // e.g. if0_xxxxxxxx
define('DB_PASS', '9iUWmuFnvrm3bK');
define('DB_NAME', 'if0_41745748_nyc_crash');               // e.g. if0_xxxxxxxx_nyc_crash

try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Database connection failed.']);
    exit;
}
