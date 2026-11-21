<?php
// app/Support/flash.php -- one-time messages (Day 7: flash lifecycle)

function flash_set(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

// Read the message and remove it, so it shows only once
function flash_get(): ?array {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}
