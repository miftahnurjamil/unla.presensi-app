<?php

namespace App\Controllers;

use Config\Auth;

class BaseController
{
    protected function verifyAuth()
    {
        $token = Auth::getTokenFromRequest();
        
        if (!$token) {
            return null;
        }

        return Auth::verifyToken($token);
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

    protected function checkRole($user, $allowedRoles)
    {
        if (!in_array($user['role'], $allowedRoles)) {
            $this->jsonResponse(['error' => 'Forbidden'], 403);
        }
    }
}
