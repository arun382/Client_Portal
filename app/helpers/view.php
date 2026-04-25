<?php

declare(strict_types=1);

function render(string $view, array $data = []): void
{
    extract($data, EXTR_SKIP);
    $viewFile = BASE_PATH . '/app/views/' . $view . '.php';
    if (!is_readable($viewFile)) {
        http_response_code(500);
        echo 'View not found.';
        return;
    }

    require BASE_PATH . '/app/views/partials/header.php';
    require BASE_PATH . '/app/views/partials/nav.php';
    require $viewFile;
    require BASE_PATH . '/app/views/partials/footer.php';
}

