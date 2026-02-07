<?php

require __DIR__ . '/../vendor/autoload.php';

use Config\Config;
use Config\Router;

// Load configuration
Config::load();

// Enable CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Initialize router
$router = new Router();

// Authentication routes
$router->post('/otentikasi/login', 'AuthController@login');
$router->post('/otentikasi/logout', 'AuthController@logout');

// Lecturer routes
$router->get('/dosen/courses', 'LecturerController@getCourses');
$router->get('/dosen/profile', 'LecturerController@getProfile');

// Student routes
$router->get('/mahasiswa/profile', 'StudentController@getProfile');
$router->get('/mahasiswa/courses', 'StudentController@getCourses');
$router->get('/mahasiswa/qrcode', 'StudentController@getQRCode');

// Attendance routes
$router->post('/kehadiran/start-session', 'AttendanceController@startSession');
$router->post('/kehadiran/record', 'AttendanceController@recordAttendance');
$router->get('/kehadiran/session', 'AttendanceController@getSessionAttendance');
$router->post('/kehadiran/end-session', 'AttendanceController@endSession');
$router->get('/kehadiran/student', 'AttendanceController@getStudentAttendance');
$router->get('/kehadiran/stats', 'AttendanceController@getAttendanceStats');

// Health check
if ($_SERVER['REQUEST_URI'] === '/soa-kehadiran-php/api/health' && $_SERVER['REQUEST_METHOD'] === 'GET') {
    http_response_code(200);
    echo json_encode(['status' => 'API is running', 'timestamp' => date('c')]);
    exit;
}

// Dispatch request
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
