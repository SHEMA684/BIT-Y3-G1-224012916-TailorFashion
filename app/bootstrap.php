<?php
declare(strict_types=1);
define('APP', __DIR__);
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
require APP . '/../config/db.php';
require APP . '/helpers.php';
require APP . '/controllers/AuthController.php';
require APP . '/controllers/DashboardController.php';
require APP . '/controllers/ResourceController.php';
