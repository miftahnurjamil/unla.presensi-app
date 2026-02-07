<?php
// Database Test
require __DIR__ . '/config/Config.php';
require __DIR__ . '/config/Database.php';

use Config\Database;
use Config\Config;

Config::load();

echo "=== Database Connection Test ===\n\n";

try {
    $db = Database::getInstance();
    echo "✓ Database connection successful\n\n";
    
    // Check tables
    $tables = ['pengguna', 'dosen', 'mahasiswa', 'matakuliah', 'sesi_kehadiran', 'catatan_kehadiran'];
    
    echo "Checking tables:\n";
    foreach ($tables as $table) {
        $result = $db->fetch("SELECT 1 FROM information_schema.tables WHERE table_schema = ? AND table_name = ?", 
                           [$_ENV['DB_NAME'], $table]);
        if ($result) {
            echo "✓ Table '$table' exists\n";
        } else {
            echo "✗ Table '$table' NOT FOUND\n";
        }
    }
    
    // Check demo users
    echo "\nChecking demo users:\n";
    $pengguna = $db->fetchAll("SELECT id, nama_pengguna, peran FROM pengguna LIMIT 5", []);
    if ($pengguna) {
        foreach ($pengguna as $user) {
            echo "  - {$user['nama_pengguna']} ({$user['peran']})\n";
        }
    } else {
        echo "✗ No users found in database\n";
    }
    
} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}
?>
