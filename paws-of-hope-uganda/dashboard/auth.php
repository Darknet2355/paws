<?php
/**
 * auth.php
 * Session-based login guard for the dashboard.
 */

require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_logged_in(): bool {
    return !empty($_SESSION['paws_admin_logged_in']) && $_SESSION['paws_admin_logged_in'] === true;
}

function require_login(): void {
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function attempt_login(string $username, string $password): bool {
    if ($username === DASHBOARD_USERNAME && password_verify($password, DASHBOARD_PASSWORD_HASH)) {
        // Regenerate session id on privilege change to prevent session fixation
        session_regenerate_id(true);
        $_SESSION['paws_admin_logged_in'] = true;
        $_SESSION['paws_admin_username'] = $username;
        return true;
    }
    return false;
}

function logout(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}

/**
 * Simple CSRF token helpers to protect the upload/delete forms.
 */
function csrf_token(): string {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_verify(?string $token): bool {
    return !empty($token) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
