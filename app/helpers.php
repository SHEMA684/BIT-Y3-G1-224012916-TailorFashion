<?php
declare(strict_types=1);

function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }

function csrf_token(): string {
    if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(32)); }
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">'; }
function csrf_check(): void {
    $t = $_POST['csrf'] ?? '';
    if (!is_string($t) || !hash_equals($_SESSION['csrf'] ?? '', $t)) {
        http_response_code(419);
        exit('Invalid or missing CSRF token.');
    }
}

function flash(?string $msg = null, string $type = 'ok') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return null; }
    $f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']); return $f;
}
function redirect(string $route): void { header('Location: index.php?r=' . $route); exit; }

function is_logged_in(): bool { return isset($_SESSION['user_id']); }
function is_admin(): bool { return ($_SESSION['role'] ?? '') === 'admin'; }
function require_login(): void { if (!is_logged_in()) { redirect('auth/login'); } }
function require_admin(): void {
    require_login();
    if (!is_admin()) { http_response_code(403); exit('403 - Admins only.'); }
}

function view(string $file, array $d = []): void {
    extract($d);
    require APP . '/views/layout/header.php';
    require APP . '/views/' . $file . '.php';
    require APP . '/views/layout/footer.php';
}
