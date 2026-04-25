<?php

declare(strict_types=1);

function env_value(string $key, mixed $default = null): mixed
{
    static $loaded = false;

    if (!$loaded) {
        $envPath = dirname(__DIR__, 2) . '/.env';
        if (is_readable($envPath)) {
            $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines ?: [] as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                    continue;
                }

                [$name, $value] = explode('=', $line, 2);
                $name = trim($name);
                $value = trim($value);
                if ((str_starts_with($value, '"') && str_ends_with($value, '"')) || (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
                    $value = substr($value, 1, -1);
                }

                $_ENV[$name] = $value;
            }
        }
        $loaded = true;
    }

    return $_ENV[$key] ?? getenv($key) ?: $default;
}

define('BASE_PATH', dirname(__DIR__, 2));
define('APP_NAME', (string) env_value('APP_NAME', 'Client Portal SaaS'));
define('APP_URL', rtrim((string) env_value('APP_URL', ''), '/'));
define('APP_DEBUG', filter_var(env_value('APP_DEBUG', false), FILTER_VALIDATE_BOOL));
define('UPLOAD_DIR', BASE_PATH . '/public/assets/uploads');
define('UPLOAD_MAX_BYTES', (int) env_value('UPLOAD_MAX_BYTES', 5 * 1024 * 1024));

