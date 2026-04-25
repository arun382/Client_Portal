<?php

declare(strict_types=1);

function flash(string $message, string $class = 'green darken-2'): void
{
    $_SESSION['_flash'][] = ['message' => $message, 'class' => $class];
}

function flashes(): array
{
    $messages = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $messages;
}

