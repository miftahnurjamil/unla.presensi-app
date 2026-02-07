<?php
require __DIR__ . '/../config/Config.php';
require __DIR__ . '/../vendor/autoload.php';

use Config\Config;

Config::load();

// Route to appropriate view
$page = $_GET['page'] ?? 'login';

switch ($page) {
    case 'lecturer':
        include __DIR__ . '/../app/views/lecturer_dashboard.html';
        break;
    case 'student':
        include __DIR__ . '/../app/views/student_dashboard.html';
        break;
    case 'login':
    default:
        include __DIR__ . '/../app/views/login.html';
        break;
}
