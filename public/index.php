<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/app/config/config.php';

$sessionName = (string) env_value('SESSION_NAME', 'client_portal_session');
session_name($sessionName);
session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

require_once BASE_PATH . '/app/config/database.php';
require_once BASE_PATH . '/app/helpers/security.php';
require_once BASE_PATH . '/app/helpers/flash.php';
require_once BASE_PATH . '/app/middleware/csrf.php';
require_once BASE_PATH . '/app/middleware/auth.php';
require_once BASE_PATH . '/app/helpers/view.php';

foreach (glob(BASE_PATH . '/app/models/*.php') as $file) {
    require_once $file;
}
foreach (glob(BASE_PATH . '/app/controllers/*.php') as $file) {
    require_once $file;
}

$route = trim((string) ($_GET['r'] ?? 'login'), '/');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$routes = [
    'GET login' => [AuthController::class, 'showLogin'],
    'POST login' => [AuthController::class, 'login'],
    'GET logout' => [AuthController::class, 'logout'],
    'GET dashboard' => [DashboardController::class, 'index'],
    'GET admin/clients' => [AdminController::class, 'clients'],
    'POST admin/clients/create' => [AdminController::class, 'createClient'],
    'GET admin/invoices' => [AdminController::class, 'invoices'],
    'POST admin/invoices/create' => [AdminController::class, 'createInvoice'],
    'GET admin/documents' => [AdminController::class, 'documents'],
    'POST admin/documents/upload' => [AdminController::class, 'uploadDocument'],
    'GET admin/messages' => [AdminController::class, 'messages'],
    'POST admin/messages/send' => [AdminController::class, 'sendMessage'],
    'GET client/invoices' => [ClientController::class, 'invoices'],
    'GET client/documents' => [ClientController::class, 'documents'],
    'GET client/messages' => [ClientController::class, 'messages'],
    'GET documents/download' => [ClientController::class, 'downloadDocument'],
];

$handler = $routes[$method . ' ' . $route] ?? null;
if (!$handler) {
    http_response_code(404);
    echo 'Route not found.';
    exit;
}

try {
    [new $handler[0](), $handler[1]]();
} catch (PDOException $e) {
    http_response_code(500);
    echo APP_DEBUG ? e($e->getMessage()) : 'Application error.';
}

