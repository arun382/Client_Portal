<?php

declare(strict_types=1);

class User
{
    public function findActiveByEmail(string $email): ?array
    {
        $stmt = db()->prepare('SELECT * FROM users WHERE email = :email AND is_active = 1 LIMIT 1');
        $stmt->execute(['email' => $email]);
        return $stmt->fetch() ?: null;
    }

    public function findByTenant(int $tenantId, int $userId): ?array
    {
        $stmt = db()->prepare('SELECT * FROM users WHERE tenant_id = :tenant_id AND id = :id LIMIT 1');
        $stmt->execute(['tenant_id' => $tenantId, 'id' => $userId]);
        return $stmt->fetch() ?: null;
    }

    public function clients(int $tenantId): array
    {
        $stmt = db()->prepare("SELECT id, name, email, is_active, created_at FROM users WHERE tenant_id = :tenant_id AND role = 'client' ORDER BY created_at DESC");
        $stmt->execute(['tenant_id' => $tenantId]);
        return $stmt->fetchAll();
    }

    public function createClient(int $tenantId, string $name, string $email, string $password): void
    {
        $stmt = db()->prepare("INSERT INTO users (tenant_id, name, email, password_hash, role, is_active) VALUES (:tenant_id, :name, :email, :password_hash, 'client', 1)");
        $stmt->execute([
            'tenant_id' => $tenantId,
            'name' => $name,
            'email' => $email,
            'password_hash' => hash_password($password),
        ]);
    }
}

