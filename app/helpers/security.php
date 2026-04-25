<?php

declare(strict_types=1);

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function clean_string(?string $value): string
{
    return trim((string) $value);
}

function hash_password(string $password): string
{
    return password_hash($password, PASSWORD_DEFAULT);
}

function verify_password(string $password, string $hash): bool
{
    return password_verify($password, $hash);
}

function redirect(string $route): never
{
    header('Location: ' . url($route));
    exit;
}

function url(string $route = ''): string
{
    $route = ltrim($route, '/');
    $base = APP_URL !== '' ? APP_URL : rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
    return $base . '/index.php' . ($route !== '' ? '?r=' . urlencode($route) : '');
}

