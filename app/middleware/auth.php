<?php

declare(strict_types=1);

function current_user_id(): ?int
{
    return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null;
}

function current_tenant_id(): ?int
{
    return isset($_SESSION['tenant_id']) ? (int) $_SESSION['tenant_id'] : null;
}

function current_role(): ?string
{
    return $_SESSION['role'] ?? null;
}

function is_logged_in(): bool
{
    return current_user_id() !== null && current_tenant_id() !== null && current_role() !== null;
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('Please login to continue.', 'red darken-2');
        redirect('login');
    }
}

function require_role(string $role): void
{
    require_login();
    if (current_role() !== $role) {
        http_response_code(403);
        exit('Forbidden');
    }
}

function tenant_id(): int
{
    $tenantId = current_tenant_id();
    if ($tenantId === null) {
        http_response_code(403);
        exit('Missing tenant context.');
    }

    return $tenantId;
}

