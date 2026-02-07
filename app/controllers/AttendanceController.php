<?php

namespace App\Controllers;

use App\Models\Attendance;
use App\Models\Student;

class AttendanceController extends BaseController
{
    private $attendanceModel;
    private $studentModel;

    public function __construct()
    {
        parent::__construct();
        $this->attendanceModel = new Attendance();
        $this->studentModel = new Student();
    }

    public function startSession()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $user = $this->verifyAuth();
        if (!$user) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $data = $this->getJsonInput();

        if (!isset($data['course_id'])) {
            return $this->jsonResponse(['error' => 'Course ID required'], 400);
        }

        $sessionId = $this->attendanceModel->createSession([
            'course_id' => $data['course_id'],
            'lecturer_id' => $user['id']
        ]);

        return $this->jsonResponse(['session_id' => $sessionId], 201);
    }

    public function recordAttendance()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $user = $this->verifyAuth();
        if (!$user) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $data = $this->getJsonInput();

        if (!isset($data['session_id']) || !isset($data['npm'])) {
            return $this->jsonResponse(['error' => 'Session ID and NPM required'], 400);
        }

        $student = $this->studentModel->findByNPM($data['npm']);
        if (!$student) {
            return $this->jsonResponse(['error' => 'Student not found'], 404);
        }

        $result = $this->attendanceModel->recordAttendance(
            $data['session_id'],
            $student['id'],
            $data['npm']
        );

        if (!$result) {
            return $this->jsonResponse(['error' => 'Attendance already recorded'], 409);
        }

        return $this->jsonResponse(['message' => 'Attendance recorded'], 201);
    }

    public function getSessionAttendance()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $user = $this->verifyAuth();
        if (!$user) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $sessionId = $_GET['session_id'] ?? null;
        if (!$sessionId) {
            return $this->jsonResponse(['error' => 'Session ID required'], 400);
        }

        $attendance = $this->attendanceModel->getSessionAttendance($sessionId);
        return $this->jsonResponse($attendance, 200);
    }

    public function endSession()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $user = $this->verifyAuth();
        if (!$user) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $data = $this->getJsonInput();

        if (!isset($data['session_id'])) {
            return $this->jsonResponse(['error' => 'Session ID required'], 400);
        }

        $this->attendanceModel->closeSession($data['session_id']);
        return $this->jsonResponse(['message' => 'Session closed'], 200);
    }

    public function getStudentAttendance()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $user = $this->verifyAuth();
        if (!$user) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $courseId = $_GET['course_id'] ?? null;
        if (!$courseId) {
            return $this->jsonResponse(['error' => 'Course ID required'], 400);
        }

        $student = $this->studentModel->findByUserId($user['id']);
        if (!$student) {
            return $this->jsonResponse(['error' => 'Student not found'], 404);
        }

        $attendance = $this->attendanceModel->getStudentAttendance($student['id'], $courseId);
        return $this->jsonResponse($attendance, 200);
    }

    public function getAttendanceStats()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
            return $this->jsonResponse(['error' => 'Method not allowed'], 405);
        }

        $user = $this->verifyAuth();
        if (!$user) {
            return $this->jsonResponse(['error' => 'Unauthorized'], 401);
        }

        $courseId = $_GET['course_id'] ?? null;
        if (!$courseId) {
            return $this->jsonResponse(['error' => 'Course ID required'], 400);
        }

        $student = $this->studentModel->findByUserId($user['id']);
        if (!$student) {
            return $this->jsonResponse(['error' => 'Student not found'], 404);
        }

        $stats = $this->attendanceModel->getAttendanceStats($student['id'], $courseId);
        return $this->jsonResponse($stats, 200);
    }
}
