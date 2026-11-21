<?php
// app/bootstrap.php -- loaded first by every request (front controller and API files)
declare(strict_types=1);

define('APP_PATH', __DIR__);
define('ROOT_PATH', dirname(__DIR__));

require ROOT_PATH . '/config/app.php';
require ROOT_PATH . '/config/database.php';

date_default_timezone_set('Africa/Kigali');

// Errors: details are shown only while APP_DEBUG is true
ini_set('display_errors', APP_DEBUG ? '1' : '0');
ini_set('log_errors', '1');
error_reporting(E_ALL);

// Web path of the "public" folder, e.g. /online-nail-salon/public
define('BASE_PATH', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/'));

// Basic browser protections
header('X-Content-Type-Options: nosniff');      // do not guess file types
header('X-Frame-Options: SAMEORIGIN');          // do not allow other sites to frame this site
header('Referrer-Policy: same-origin');

// Safer session cookie, then start the session
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure'   => !empty($_SERVER['HTTPS']),
]);
session_start();

// Load all support functions, services, models and controllers
foreach (['Support', 'Services', 'Models', 'Controllers'] as $folder) {
    foreach (glob(APP_PATH . '/' . $folder . '/*.php') as $file) {
        require_once $file;
    }
}

// Any uncaught error: log it privately, show a safe message publicly
set_exception_handler(function (Throwable $e): void {
    error_log('Uncaught: ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) {
        http_response_code(500);
    }
    // API routes always answer with JSON and a generic message (no SQL, paths or credentials)
    if (str_starts_with((string)($_GET['route'] ?? ''), 'api-')) {
        json_response(['message' => 'Server error. Please try again later.'], 500);
    }
    $detail = APP_DEBUG ? $e->getMessage() : 'Something went wrong. Please try again later.';
    render('errors/error', ['code' => 500, 'message' => $detail], 'Error');
});

// Re-read the logged-in user's name and role from the database on every request.
// If an admin changes this user's role (or deletes the account), it takes effect immediately.
if (isset($_SESSION['user_id'])) {
    $sessionUser = (new User())->findById((int)$_SESSION['user_id']);
    if ($sessionUser === null) {
        logout_user();
    } else {
        $_SESSION['username'] = $sessionUser['username'];
        $_SESSION['role']     = $sessionUser['role'];
    }
}
