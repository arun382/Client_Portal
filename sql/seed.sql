INSERT INTO tenants (id, name, slug) VALUES
(1, 'DemoCo', 'democo');

INSERT INTO users (id, tenant_id, name, email, password_hash, role, is_active) VALUES
(1, 1, 'Demo Admin', 'admin@demo.co', '$2y$10$u2d8iqynF7bmYYkbn/TqceD3pAAJdZt582HyyAxFtiPOxibnUadhG', 'admin', 1),
(2, 1, 'Demo Client', 'client@demo.co', '$2y$10$u2d8iqynF7bmYYkbn/TqceD3pAAJdZt582HyyAxFtiPOxibnUadhG', 'client', 1);

INSERT INTO invoices (tenant_id, client_user_id, invoice_no, amount, currency, status, due_date, notes) VALUES
(1, 2, 'DEMO-INV-1001', 499.00, 'USD', 'unpaid', '2026-05-15', 'Monthly support retainer.'),
(1, 2, 'DEMO-INV-1002', 1200.00, 'USD', 'paid', '2026-04-10', 'Website maintenance package.');

INSERT INTO documents (tenant_id, client_user_id, title, stored_filename, original_filename, mime_type, size_bytes) VALUES
(1, NULL, 'Welcome Pack', 'demo-welcome-pack.pdf', 'welcome-pack.pdf', 'application/pdf', 245760),
(1, 2, 'Client Project Brief', 'demo-project-brief.pdf', 'project-brief.pdf', 'application/pdf', 180224);

INSERT INTO messages (tenant_id, to_user_id, subject, body, created_by_user_id) VALUES
(1, NULL, 'Portal Launch', 'Welcome to the new DemoCo client portal.', 1),
(1, 2, 'Invoice Reminder', 'Your latest invoice is available in the portal.', 1);

