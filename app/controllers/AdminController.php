<?php

declare(strict_types=1);

class AdminController
{
    public function clients(): void
    {
        require_role('admin');
        render('admin/clients', ['title' => 'Clients', 'clients' => (new User())->clients(tenant_id())]);
    }

    public function createClient(): void
    {
        require_role('admin');
        verify_csrf();
        $name = clean_string($_POST['name'] ?? '');
        $email = clean_string($_POST['email'] ?? '');
        $password = (string) ($_POST['password'] ?? '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
            flash('Enter a valid name, email, and password with at least 8 characters.', 'red darken-2');
            redirect('admin/clients');
        }

        try {
            (new User())->createClient(tenant_id(), $name, $email, $password);
            flash('Client created.');
        } catch (Throwable $e) {
            flash('Could not create client. The email may already exist.', 'red darken-2');
        }
        redirect('admin/clients');
    }

    public function invoices(): void
    {
        require_role('admin');
        render('admin/invoices', [
            'title' => 'Invoices',
            'clients' => (new User())->clients(tenant_id()),
            'invoices' => (new Invoice())->forAdmin(tenant_id()),
        ]);
    }

    public function createInvoice(): void
    {
        require_role('admin');
        verify_csrf();
        $status = clean_string($_POST['status'] ?? 'unpaid');

        if (!in_array($status, ['unpaid', 'paid', 'overdue'], true)) {
            $status = 'unpaid';
        }

        try {
            (new Invoice())->create(
                tenant_id(),
                (int) ($_POST['client_user_id'] ?? 0),
                clean_string($_POST['invoice_no'] ?? ''),
                (float) ($_POST['amount'] ?? 0),
                clean_string($_POST['currency'] ?? 'USD'),
                $status,
                clean_string($_POST['due_date'] ?? ''),
                clean_string($_POST['notes'] ?? '')
            );
            flash('Invoice created.');
        } catch (Throwable $e) {
            flash('Could not create invoice. Check the client and invoice fields.', 'red darken-2');
        }
        redirect('admin/invoices');
    }

    public function documents(): void
    {
        require_role('admin');
        render('admin/documents', [
            'title' => 'Documents',
            'clients' => (new User())->clients(tenant_id()),
            'documents' => (new Document())->forAdmin(tenant_id()),
        ]);
    }

    public function uploadDocument(): void
    {
        require_role('admin');
        verify_csrf();

        if (empty($_FILES['document']) || $_FILES['document']['error'] !== UPLOAD_ERR_OK) {
            flash('Choose a valid file to upload.', 'red darken-2');
            redirect('admin/documents');
        }

        $allowed = [
            'pdf' => ['application/pdf'],
            'jpg' => ['image/jpeg'],
            'jpeg' => ['image/jpeg'],
            'png' => ['image/png'],
            'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip'],
        ];
        $file = $_FILES['document'];
        $title = clean_string($_POST['title'] ?? '');
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $detectedMime = function_exists('mime_content_type') ? (string) mime_content_type($file['tmp_name']) : ($allowed[$extension][0] ?? '');

        if ($title === '' || !isset($allowed[$extension]) || !in_array($detectedMime, $allowed[$extension], true) || (int) $file['size'] > UPLOAD_MAX_BYTES) {
            flash('Upload must be a PDF, JPG, PNG, or DOCX under 5MB.', 'red darken-2');
            redirect('admin/documents');
        }

        $stored = bin2hex(random_bytes(20)) . '.' . $extension;
        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0755, true);
        }

        if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . '/' . $stored)) {
            flash('Could not store uploaded file.', 'red darken-2');
            redirect('admin/documents');
        }

        $clientId = (int) ($_POST['client_user_id'] ?? 0);
        try {
            (new Document())->create(
                tenant_id(),
                $clientId > 0 ? $clientId : null,
                $title,
                $stored,
                basename((string) $file['name']),
                $detectedMime,
                (int) $file['size']
            );
            flash('Document uploaded.');
        } catch (Throwable $e) {
            @unlink(UPLOAD_DIR . '/' . $stored);
            flash('Could not save document metadata.', 'red darken-2');
        }
        redirect('admin/documents');
    }

    public function messages(): void
    {
        require_role('admin');
        render('admin/messages', [
            'title' => 'Messages',
            'clients' => (new User())->clients(tenant_id()),
            'messages' => (new Message())->forAdmin(tenant_id()),
        ]);
    }

    public function sendMessage(): void
    {
        require_role('admin');
        verify_csrf();
        $toUserId = (int) ($_POST['to_user_id'] ?? 0);

        try {
            (new Message())->create(
                tenant_id(),
                $toUserId > 0 ? $toUserId : null,
                clean_string($_POST['subject'] ?? ''),
                clean_string($_POST['body'] ?? ''),
                current_user_id()
            );
            flash('Message sent.');
        } catch (Throwable $e) {
            flash('Could not send message.', 'red darken-2');
        }
        redirect('admin/messages');
    }
}
