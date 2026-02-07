<?php

namespace App\Controllers;

use App\Models\Student;

class StudentController extends BaseController
{
    private $studentModel;

    public function __construct()
    {
        parent::__construct();
        $this->studentModel = new Student();
    }

    public function getProfile()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $user = $this->verifyAuth();
        if (!$user) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $student = $this->studentModel->findByUserId($user['id']);
        if (!$student) {
            return $this->jsonResponse(['error' => 'Student not found'], 404);
        }

        return $this->jsonResponse($student, 200);
    }

    public function getCourses()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $user = $this->verifyAuth();
        if (!$user) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $student = $this->studentModel->findByUserId($user['id']);
        if (!$student) {
            return $this->jsonResponse(['error' => 'Student not found'], 404);
        }

        $courses = $this->studentModel->getCourses($student['id']);
        return $this->jsonResponse($courses, 200);
    }

    public function getQRCode()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $user = $this->verifyAuth();
        if (!$user) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $student = $this->studentModel->findByUserId($user['id']);
        if (!$student) {
            return $this->jsonResponse(['error' => 'Student not found'], 404);
        }

        return $this->jsonResponse([
            'npm' => $student['npm'],
            'qr_code' => $student['kode_qr'],
            'nama' => $student['nama']
        ], 200);
    }
}
