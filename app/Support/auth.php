<?php
// app/Support/auth.php -- login state and role checks

function is_logged_in(): bool {
    return isset($_SESSION['user_id']);
}

function current_user(): ?array {
    if (!is_logged_in()) {
        return null;
    }
    return [
        'user_id'  => (int)$_SESSION['user_id'],
        'username' => (string)$_SESSION['username'],
        'role'     => (string)$_SESSION['role'],
    ];
}

function is_admin(): bool {
    return ($_SESSION['role'] ?? '') === 'admin';
}

// Authentication: user must be logged in
function require_login(): void {
    if (!is_logged_in()) {
        flash_set('error', 'Please log in to continue.');
        redirect('login');
    }
}

// Authorisation: user must be an administrator
function require_admin(): void {
    require_login();
    if (!is_admin()) {
        http_response_code(403);
        render('errors/error', ['code' => 403, 'message' => 'You do not have permission to open this page.'], 'Forbidden');
        exit;
    }
}

function login_user(array $user): void {
    session_regenerate_id(true);          // prevents session fixation
    $_SESSION['user_id']  = (int)$user['user_id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role']     = $user['role'];
}

function logout_user(): void {
    $_SESSION = [];                       // remove all login data
    session_regenerate_id(true);          // new session id; the old session is deleted
}
