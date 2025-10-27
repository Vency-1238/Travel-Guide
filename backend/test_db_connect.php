<?php
// Small test script to verify DB connection. Access via browser or CLI.
require_once __DIR__ . '/src/config.php';
require_once __DIR__ . '/src/Core/Database.php';

header('Content-Type: application/json');

try {
    $db = \Core\Database::getInstance()->getConnection();
    echo json_encode([
        'status' => 'success',
        'message' => 'Connected to database',
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage(),
    ]);
}
