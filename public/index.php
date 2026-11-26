<?php
declare(strict_types=1);
require __DIR__ . '/../app/bootstrap.php';

$res = require APP . '/resources.php';
$parts = explode('/', trim((string)($_GET['r'] ?? 'dashboard'), '/'));
$a = $parts[0];
$b = $parts[1] ?? 'index';
$id = (int)($_GET['id'] ?? 0);

try {
    if ($a === 'auth' && in_array($b, ['login', 'register', 'logout'], true)) {
        (new AuthController())->$b();
    } elseif ($a === 'dashboard') {
        require_login();
        (new DashboardController())->index();
    } elseif ($a === 'changelog' && $b === 'index') {
        require_login();
        view('changelog/index', ['title' => 'What’s new']);
    } elseif ($a === 'api' && isset($res[$b])) {
        require_login();
        (new ResourceController($b, $res[$b]))->api();
    } elseif (isset($res[$a]) && in_array($b, ['index','create','store','edit','update','delete'], true)) {
        require_login();
        (new ResourceController($a, $res[$a]))->$b($id);
    } else {
        http_response_code(404);
        echo 'Page not found.';
    }
} catch (Throwable $ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    echo 'Something went wrong. Check the server log and your DB settings in config/db.php.';
}
