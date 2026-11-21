<?php
// app/Support/csrf.php -- CSRF protection (Day 10 pattern)

function csrf_token(): string {
    $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}

// Hidden input to place inside every POST form
function csrf_field(): string {
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

// Stop the request if the token is missing or wrong
function csrf_verify(): void {
    $expected = (string)($_SESSION['csrf'] ?? '');
    $sent     = (string)($_POST['csrf'] ?? '');
    // An empty expected token (no session yet) must never be accepted
    if ($expected === '' || !hash_equals($expected, $sent)) {
        http_response_code(403);
        render('errors/error', ['code' => 403, 'message' => 'Invalid security token. Please go back, refresh the page and try again.'], 'Forbidden');
        exit;
    }
}
