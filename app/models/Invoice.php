<?php

declare(strict_types=1);

class Invoice
{
    public function forAdmin(int $tenantId): array
    {
        $stmt = db()->prepare('SELECT invoices.*, users.name AS client_name FROM invoices JOIN users ON users.id = invoices.client_user_id AND users.tenant_id = invoices.tenant_id WHERE invoices.tenant_id = :tenant_id ORDER BY invoices.created_at DESC');
        $stmt->execute(['tenant_id' => $tenantId]);
        return $stmt->fetchAll();
    }

    public function forClient(int $tenantId, int $clientUserId): array
    {
        $stmt = db()->prepare('SELECT * FROM invoices WHERE tenant_id = :tenant_id AND client_user_id = :client_user_id ORDER BY due_date ASC, created_at DESC');
        $stmt->execute(['tenant_id' => $tenantId, 'client_user_id' => $clientUserId]);
        return $stmt->fetchAll();
    }

    public function create(int $tenantId, int $clientUserId, string $invoiceNo, float $amount, string $currency, string $status, string $dueDate, string $notes): void
    {
        $user = (new User())->findByTenant($tenantId, $clientUserId);
        if (!$user || $user['role'] !== 'client') {
            throw new InvalidArgumentException('Client does not belong to this tenant.');
        }

        $stmt = db()->prepare('INSERT INTO invoices (tenant_id, client_user_id, invoice_no, amount, currency, status, due_date, notes) VALUES (:tenant_id, :client_user_id, :invoice_no, :amount, :currency, :status, :due_date, :notes)');
        $stmt->execute([
            'tenant_id' => $tenantId,
            'client_user_id' => $clientUserId,
            'invoice_no' => $invoiceNo,
            'amount' => $amount,
            'currency' => strtoupper($currency),
            'status' => $status,
            'due_date' => $dueDate,
            'notes' => $notes,
        ]);
    }
}

