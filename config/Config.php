<?php

namespace Config;

class Config
{
    public static function load()
    {
        $envFile = __DIR__ . '/../.env';
        
        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos(trim($line), '#') === 0) continue;
                
                if (strpos($line, '=') !== false) {
                    [$key, $value] = explode('=', $line, 2);
                    $key = trim($key);
                    $value = trim($value);
                    $_ENV[$key] = $value;
                }
            }
        }

        date_default_timezone_set($_ENV['TIMEZONE'] ?? 'Asia/Jakarta');
    }

    public static function get($key, $default = null)
    {
        return $_ENV[$key] ?? $default;
    }

    public static function set($key, $value)
    {
        $_ENV[$key] = $value;
    }
}
