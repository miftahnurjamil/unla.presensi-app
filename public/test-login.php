<?php
/**
 * Simple login test untuk debug
 */

require __DIR__ . '/../config/Config.php';
require __DIR__ . '/../vendor/autoload.php';

use Config\Config;
use Config\Database;

Config::load();

header('Content-Type: application/json');

// Test data
$username = 'dosen1';
$password = 'lecturer123';

try {
    // Test database connection
    $db = Database::getInstance();
    echo json_encode(['step' => '1', 'message' => 'Database connected'], JSON_PRETTY_PRINT);
    echo "\n";
    
    // Test user fetch
    $user = $db->fetch(
        "SELECT * FROM pengguna WHERE nama_pengguna = ?",
        [$username]
    );
    
    if ($user) {
        echo json_encode([
            'step' => '2',
            'message' => 'User found',
            'user' => [
                'id' => $user['id'],
                'username' => $user['nama_pengguna'],
                'role' => $user['peran'],
                'password_hash' => substr($user['sandi'], 0, 10) . '...' // partial hash
            ]
        ], JSON_PRETTY_PRINT);
    } else {
        echo json_encode([
            'step' => '2',
            'error' => 'User not found',
            'searched_username' => $username
        ], JSON_PRETTY_PRINT);
    }
    
} catch (\Exception $e) {
    http_response_code(500);
    echo json_encode([
        'error' => $e->getMessage(),
        'file' => $e->getFile(),
        'line' => $e->getLine()
    ], JSON_PRETTY_PRINT);
}
?>
