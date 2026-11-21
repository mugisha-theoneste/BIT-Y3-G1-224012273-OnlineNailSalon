<?php
// app/Support/helpers.php -- small helper functions used everywhere

// Escape text for safe output in HTML (prevents XSS)
function e(?string $value): string {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// Link to a route handled by public/index.php
function url(string $route = 'home', array $params = []): string {
    return BASE_PATH . '/index.php?' . http_build_query(['route' => $route] + $params);
}

// Link to a file in public/assets
function asset(string $path): string {
    return BASE_PATH . '/assets/' . ltrim($path, '/');
}

function redirect(string $route, array $params = []): never {
    header('Location: ' . url($route, $params));
    exit;
}

// Format a price in Rwandan francs
function money($amount): string {
    return number_format((float)$amount, 0, '.', ',') . ' RWF';
}

// Format a MySQL datetime for display
function format_datetime(string $datetime): string {
    return date('D, d M Y \a\t H:i', strtotime($datetime));
}

// Coloured status label
function status_badge(string $status): string {
    return '<span class="badge badge-' . e($status) . '">' . e(ucfirst($status)) . '</span>';
}

// Read a positive integer id from $_GET or $_POST. Returns null if missing or invalid.
function request_id(array $source, string $key): ?int {
    $value = filter_var($source[$key] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $value === false ? null : $value;
}

// Remove spaces from a phone number
function clean_phone(?string $phone): string {
    return preg_replace('/\s+/', '', $phone ?? '');
}

// 9 to 15 digits, optional leading +
function is_valid_phone(string $phone): bool {
    return (bool)preg_match('/^\+?[0-9]{9,15}$/', $phone);
}

function not_found(string $message = 'Page not found.'): never {
    http_response_code(404);
    render('errors/error', ['code' => 404, 'message' => $message], 'Not found');
    exit;
}

// Number of characters in a text (works with accents; needs no extra PHP extension)
function text_length(string $text): int {
    $count = preg_match_all('/./us', $text);
    return $count === false ? strlen($text) : $count;
}
