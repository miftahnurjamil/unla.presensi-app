<?php
/**
 * Database Migration Script
 * Pastikan database MySQL sudah ada sebelum menjalankan ini
 * 
 * Run: php database/migrate.php
 */

require_once __DIR__ . '/../config/Config.php';
require_once __DIR__ . '/../config/Database.php';

use Config\Database;
use Config\Config;

Config::load();

try {
    $db = Database::getInstance();
    
    echo "Starting database migration...\n\n";
    
    // Database sudah ada dari versi Node.js
    // Script ini hanya untuk verifikasi dan setup tambahan jika diperlukan
    
    echo "✓ Database connection successful\n";
    
    // Test table existence
    $tables = ['pengguna', 'dosen', 'mahasiswa', 'matakuliah', 'sesi_kehadiran', 'catatan_kehadiran'];
    
    foreach ($tables as $table) {
        $result = $db->fetch("SELECT 1 FROM information_schema.tables WHERE table_schema = ? AND table_name = ?", 
                           [$_ENV['DB_NAME'], $table]);
        if ($result) {
            echo "✓ Table '$table' exists\n";
        } else {
            echo "✗ Table '$table' NOT FOUND\n";
        }
    }
    
    echo "\nMigration check completed!\n";
    echo "If any table is missing, restore from Node.js version or run schema.sql\n";
    
} catch (\Exception $e) {
    echo "Migration error: " . $e->getMessage() . "\n";
    exit(1);
}
