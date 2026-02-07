<?php

namespace App\Controllers;

use App\Models\Lecturer;
use App\Models\Course;

class LecturerController extends BaseController
{
    private $lecturerModel;
    private $courseModel;

    public function __construct()
    {
        parent::__construct();
        $this->lecturerModel = new Lecturer();
        $this->courseModel = new Course();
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

        $lecturer = $this->lecturerModel->findByUserId($user['id']);
        if (!$lecturer) {
            return $this->jsonResponse(['error' => 'Lecturer not found'], 404);
        }

        $courses = $this->lecturerModel->getCourses($lecturer['id']);
        return $this->jsonResponse($courses, 200);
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

        $lecturer = $this->lecturerModel->findByUserId($user['id']);
        if (!$lecturer) {
            return $this->jsonResponse(['error' => 'Lecturer not found'], 404);
        }

        return $this->jsonResponse($lecturer, 200);
    }
}
