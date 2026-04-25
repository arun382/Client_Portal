<?php

declare(strict_types=1);

class Tenant
{
    public function find(int $tenantId): ?array
    {
        $stmt = db()->prepare('SELECT * FROM tenants WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $tenantId]);
        return $stmt->fetch() ?: null;
    }
}

