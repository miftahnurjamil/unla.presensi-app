<?php

namespace Config;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class Auth
{
    private static $secret;
    private static $algorithm = 'HS256';
    private static $expiration;

    public static function initialize()
    {
        self::$secret = $_ENV['JWT_SECRET'] ?? 'your_secret_key';
        self::$expiration = (int)($_ENV['JWT_EXPIRATION'] ?? 604800);
    }

    public static function generateToken($payload)
    {
        self::initialize();
        
        $payload['iat'] = time();
        $payload['exp'] = time() + self::$expiration;
        
        return JWT::encode($payload, self::$secret, self::$algorithm);
    }

    public static function verifyToken($token)
    {
        self::initialize();
        
        try {
            $decoded = JWT::decode($token, new Key(self::$secret, self::$algorithm));
            return (array)$decoded;
        } catch (\Exception $e) {
            return null;
        }
    }

    public static function hashPassword($password)
    {
        return password_hash($password, PASSWORD_BCRYPT, ['cost' => 10]);
    }

    public static function verifyPassword($password, $hash)
    {
        return password_verify($password, $hash);
    }

    public static function getTokenFromRequest()
    {
        $headers = getallheaders();
        $authHeader = $headers['Authorization'] ?? '';
        
        if (preg_match('/Bearer\s+(\S+)/', $authHeader, $matches)) {
            return $matches[1];
        }
        
        return null;
    }
}
