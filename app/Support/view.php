<?php
// app/Support/view.php -- renders a view inside the shared layout

function render(string $view, array $data = [], string $title = ''): void {
    $flash = flash_get();
    $pageTitle = $title !== '' ? $title . ' | ' . APP_NAME : APP_NAME;
    extract($data, EXTR_SKIP);

    ob_start();
    require APP_PATH . '/Views/' . $view . '.php';
    $content = ob_get_clean();

    require APP_PATH . '/Views/layouts/main.php';
}
