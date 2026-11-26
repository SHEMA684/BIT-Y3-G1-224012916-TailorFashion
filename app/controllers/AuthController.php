<?php
declare(strict_types=1);

class AuthController {
    public function login(): void {
        if (is_logged_in()) { redirect('dashboard'); }
        $errors = []; $old = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $old = trim((string)($_POST['login'] ?? ''));
            $pass = (string)($_POST['password'] ?? '');
            if ($old === '' || $pass === '') {
                $errors[] = 'Username/email and password are required.';
            } else {
                $st = db()->prepare('SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1');
                $st->execute([$old, $old]);
                $u = $st->fetch();
                if ($u && password_verify($pass, $u['password_hash'])) {
                    session_regenerate_id(true);
                    $_SESSION['user_id'] = (int)$u['user_id'];
                    $_SESSION['username'] = $u['username'];
                    $_SESSION['role'] = $u['role'];
                    flash('Welcome back, ' . $u['username'] . '!');
                    redirect('dashboard');
                }
                $errors[] = 'Invalid credentials.';
            }
        }
        view('auth/login', ['errors' => $errors, 'old' => $old, 'title' => 'Login']);
    }

    public function register(): void {
        if (is_logged_in()) { redirect('dashboard'); }
        $errors = []; $old = ['username' => '', 'email' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            csrf_check();
            $old['username'] = trim((string)($_POST['username'] ?? ''));
            $old['email']    = trim((string)($_POST['email'] ?? ''));
            $pass  = (string)($_POST['password'] ?? '');
            $pass2 = (string)($_POST['password2'] ?? '');
            if (!preg_match('/^[A-Za-z0-9_]{3,50}$/', $old['username'])) { $errors[] = 'Username: 3-50 letters, digits or underscore.'; }
            if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || strlen($old['email']) > 120) { $errors[] = 'Enter a valid email.'; }
            if (strlen($pass) < 8) { $errors[] = 'Password must be at least 8 characters.'; }
            if ($pass !== $pass2) { $errors[] = 'Passwords do not match.'; }
            if (!$errors) {
                try {
                    $st = db()->prepare('INSERT INTO users (username,email,password_hash,role) VALUES (?,?,?,\'staff\')');
                    $st->execute([$old['username'], $old['email'], password_hash($pass, PASSWORD_DEFAULT)]);
                    flash('Account created. Please log in.');
                    redirect('auth/login');
                } catch (PDOException $ex) {
                    if ($ex->getCode() === '23000') { $errors[] = 'Username or email already taken.'; } else { throw $ex; }
                }
            }
        }
        view('auth/register', ['errors' => $errors, 'old' => $old, 'title' => 'Register']);
    }

    public function logout(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('dashboard'); }
        csrf_check();
        $_SESSION = [];
        session_destroy();
        session_start();
        flash('You have been logged out.');
        redirect('auth/login');
    }
}
