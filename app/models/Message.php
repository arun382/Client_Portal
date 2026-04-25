<?php

declare(strict_types=1);

class Message
{
    public function forAdmin(int $tenantId): array
    {
        $stmt = db()->prepare('SELECT messages.*, users.name AS to_name, creators.name AS created_by_name FROM messages LEFT JOIN users ON users.id = messages.to_user_id AND users.tenant_id = messages.tenant_id JOIN users creators ON creators.id = messages.created_by_user_id AND creators.tenant_id = messages.tenant_id WHERE messages.tenant_id = :tenant_id ORDER BY messages.created_at DESC');
        $stmt->execute(['tenant_id' => $tenantId]);
        return $stmt->fetchAll();
    }

    public function forClient(int $tenantId, int $clientUserId): array
    {
        $stmt = db()->prepare('SELECT * FROM messages WHERE tenant_id = :tenant_id AND (to_user_id = :client_user_id OR to_user_id IS NULL) ORDER BY created_at DESC');
        $stmt->execute(['tenant_id' => $tenantId, 'client_user_id' => $clientUserId]);
        return $stmt->fetchAll();
    }

    public function create(int $tenantId, ?int $toUserId, string $subject, string $body, int $createdByUserId): void
    {
        if ($toUserId !== null) {
            $user = (new User())->findByTenant($tenantId, $toUserId);
            if (!$user || $user['role'] !== 'client') {
                throw new InvalidArgumentException('Recipient does not belong to this tenant.');
            }
        }

        $creator = (new User())->findByTenant($tenantId, $createdByUserId);
        if (!$creator || $creator['role'] !== 'admin') {
            throw new InvalidArgumentException('Only tenant admins can create messages.');
        }

        $stmt = db()->prepare('INSERT INTO messages (tenant_id, to_user_id, subject, body, created_by_user_id) VALUES (:tenant_id, :to_user_id, :subject, :body, :created_by_user_id)');
        $stmt->execute([
            'tenant_id' => $tenantId,
            'to_user_id' => $toUserId,
            'subject' => $subject,
            'body' => $body,
            'created_by_user_id' => $createdByUserId,
        ]);
    }
}

