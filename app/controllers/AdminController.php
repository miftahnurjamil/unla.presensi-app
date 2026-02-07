<?php

namespace App\Controllers;

use App\Models\User;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\Course;

class AdminController extends BaseController
{
    private $userModel;
    private $lecturerModel;
    private $studentModel;
    private $courseModel;

    public function __construct()
    {
        parent::__construct();
        $this->userModel = new User();
        $this->lecturerModel = new Lecturer();
        $this->studentModel = new Student();
        $this->courseModel = new Course();
    }

    public function getUsers()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $user = $this->verifyAuth();
        if (!$user) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $this->checkRole($user, ['admin']);

        $users = $this->userModel->getAll();
        return $this->jsonResponse($users, 200);
    }

    public function getLecturers()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $user = $this->verifyAuth();
        if (!$user) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $this->checkRole($user, ['admin']);

        $lecturers = $this->lecturerModel->getAll();
        return $this->jsonResponse($lecturers, 200);
    }

    public function getStudents()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $user = $this->verifyAuth();
        if (!$user) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $this->checkRole($user, ['admin']);

        $students = $this->studentModel->getAll();
        return $this->jsonResponse($students, 200);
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

        $this->checkRole($user, ['admin']);

        $courses = $this->courseModel->getAll();
        return $this->jsonResponse($courses, 200);
    }

    public function createUser()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $user = $this->verifyAuth();
        if (!$user) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $this->checkRole($user, ['admin']);

        $data = $this->getJsonInput();

        if (!isset($data['username']) || !isset($data['password']) || !isset($data['role'])) {
            return $this->jsonResponse(['error' => 'Missing required fields'], 400);
        }

        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 10]);
        $this->userModel->create($data);

        return $this->jsonResponse(['message' => 'User created successfully'], 201);
    }

    public function createCourse()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $user = $this->verifyAuth();
        if (!$user) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $this->checkRole($user, ['admin']);

        $data = $this->getJsonInput();

        if (!isset($data['kode']) || !isset($data['nama']) || !isset($data['lecturer_id'])) {
            return $this->jsonResponse(['error' => 'Missing required fields'], 400);
        }

        $this->courseModel->create($data);

        return $this->jsonResponse(['message' => 'Course created successfully'], 201);
    }

    public function updateUser()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $user = $this->verifyAuth();
        if (!$user) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $this->checkRole($user, ['admin']);

        $data = $this->getJsonInput();
        $userId = $_GET['id'] ?? null;

        if (!$userId) {
            return $this->jsonResponse(['error' => 'User ID required'], 400);
        }

        $this->userModel->update($userId, $data);

        return $this->jsonResponse(['message' => 'User updated successfully'], 200);
    }

    public function deleteUser()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $user = $this->verifyAuth();
        if (!$user) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $this->checkRole($user, ['admin']);

        $userId = $_GET['id'] ?? null;

        if (!$userId) {
            return $this->jsonResponse(['error' => 'User ID required'], 400);
        }

        // Implement delete logic (soft delete recommended)
        return $this->jsonResponse(['message' => 'User deleted successfully'], 200);
    }
}
