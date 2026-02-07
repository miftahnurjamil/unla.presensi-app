<?php

namespace App\Controllers;

use App\Models\User;
use Config\Auth;

class AuthController
{
    private $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $data = $this->getJsonInput();

        if (!isset($data['username']) || !isset($data['password'])) {
            return $this->jsonResponse(['error' => 'Username and password required'], 400);
        }

        $user = $this->userModel->findByUsername($data['username']);

        if (!$user) {
            return $this->jsonResponse(['error' => 'User not found'], 401);
        }

        if (!Auth::verifyPassword($data['password'], $user['sandi'])) {
            return $this->jsonResponse(['error' => 'Invalid password'], 401);
        }

        $token = Auth::generateToken([
            'id' => $user['id'],
            'username' => $user['nama_pengguna'],
            'role' => $user['peran'],
            'email' => $user['email']
        ]);

        return $this->jsonResponse([
            'token' => $token,
            'user' => [
                'id' => $user['id'],
                'username' => $user['nama_pengguna'],
                'role' => $user['peran'],
                'email' => $user['email']
            ]
        ], 200);
    }

    public function logout()
    {
        // Since we use JWT, logout is handled client-side
        return $this->jsonResponse(['message' => 'Logged out successfully'], 200);
    }

    protected function getJsonInput()
    {
        return json_decode(file_get_contents('php://input'), true) ?? [];
    }

    protected function jsonResponse($data, $statusCode = 200)
    {
        header('Content-Type: application/json');
        http_response_code($statusCode);
        echo json_encode($data);
        exit;
    }
}
