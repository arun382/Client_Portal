<?php

declare(strict_types=1);

class Document
{
    public function forAdmin(int $tenantId): array
    {
        $stmt = db()->prepare('SELECT documents.*, users.name AS client_name FROM documents LEFT JOIN users ON users.id = documents.client_user_id AND users.tenant_id = documents.tenant_id WHERE documents.tenant_id = :tenant_id ORDER BY documents.created_at DESC');
        $stmt->execute(['tenant_id' => $tenantId]);
        return $stmt->fetchAll();
    }

    public function forClient(int $tenantId, int $clientUserId): array
    {
        $stmt = db()->prepare('SELECT * FROM documents WHERE tenant_id = :tenant_id AND (client_user_id = :client_user_id OR client_user_id IS NULL) ORDER BY created_at DESC');
        $stmt->execute(['tenant_id' => $tenantId, 'client_user_id' => $clientUserId]);
        return $stmt->fetchAll();
    }

    public function findVisible(int $tenantId, int $userId, string $role, int $documentId): ?array
    {
        if ($role === 'admin') {
            $stmt = db()->prepare('SELECT * FROM documents WHERE tenant_id = :tenant_id AND id = :id LIMIT 1');
            $stmt->execute(['tenant_id' => $tenantId, 'id' => $documentId]);
        } else {
            $stmt = db()->prepare('SELECT * FROM documents WHERE tenant_id = :tenant_id AND id = :id AND (client_user_id = :user_id OR client_user_id IS NULL) LIMIT 1');
            $stmt->execute(['tenant_id' => $tenantId, 'id' => $documentId, 'user_id' => $userId]);
        }

        return $stmt->fetch() ?: null;
    }

    public function create(int $tenantId, ?int $clientUserId, string $title, string $storedFilename, string $originalFilename, string $mimeType, int $sizeBytes): void
    {
        if ($clientUserId !== null) {
            $user = (new User())->findByTenant($tenantId, $clientUserId);
            if (!$user || $user['role'] !== 'client') {
                throw new InvalidArgumentException('Client does not belong to this tenant.');
            }
        }

        $stmt = db()->prepare('INSERT INTO documents (tenant_id, client_user_id, title, stored_filename, original_filename, mime_type, size_bytes) VALUES (:tenant_id, :client_user_id, :title, :stored_filename, :original_filename, :mime_type, :size_bytes)');
        $stmt->execute([
            'tenant_id' => $tenantId,
            'client_user_id' => $clientUserId,
            'title' => $title,
            'stored_filename' => $storedFilename,
            'original_filename' => $originalFilename,
            'mime_type' => $mimeType,
            'size_bytes' => $sizeBytes,
        ]);
    }
}

