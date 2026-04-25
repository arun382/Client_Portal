<?php

declare(strict_types=1);

class ClientController
{
    public function invoices(): void
    {
        require_role('client');
        render('client/invoices', ['title' => 'My Invoices', 'invoices' => (new Invoice())->forClient(tenant_id(), current_user_id())]);
    }

    public function documents(): void
    {
        require_role('client');
        render('client/documents', ['title' => 'My Documents', 'documents' => (new Document())->forClient(tenant_id(), current_user_id())]);
    }

    public function messages(): void
    {
        require_role('client');
        render('client/messages', ['title' => 'Messages', 'messages' => (new Message())->forClient(tenant_id(), current_user_id())]);
    }

    public function downloadDocument(): void
    {
        require_login();
        $document = (new Document())->findVisible(tenant_id(), current_user_id(), current_role(), (int) ($_GET['id'] ?? 0));
        if (!$document) {
            http_response_code(404);
            exit('Document not found.');
        }

        $path = UPLOAD_DIR . '/' . $document['stored_filename'];
        if (!is_readable($path)) {
            http_response_code(404);
            exit('File missing from storage.');
        }

        header('Content-Type: ' . $document['mime_type']);
        header('Content-Disposition: attachment; filename="' . str_replace('"', '', $document['original_filename']) . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }
}

