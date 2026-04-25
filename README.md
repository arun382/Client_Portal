# Client Portal SaaS

A simple multi-tenant client portal built with PHP 8, MySQL, PDO, PHP sessions, and Materialize CSS. It is intentionally framework-free and cPanel friendly for shared hosting portfolio use.

## Features

- Tenant-scoped users, invoices, documents, and messages.
- Roles: `admin` and `client`.
- Admin screens for client creation, invoice creation, document upload, and notices.
- Client screens for invoices, documents, and messages.
- Session login with `password_hash()` and `password_verify()`.
- CSRF protection on all POST forms.
- Upload validation for PDF, JPG, PNG, and DOCX files.
- Responsive Materialize navigation and tables.

## Setup

1. Create a MySQL database, for example `client_portal`.
2. Import `sql/schema.sql`.
3. Import `sql/seed.sql`.
4. Copy `.env.example` to `.env`.
5. Update the database credentials in `.env`.
6. Point your web server document root to `public`, or open `public/index.php` through your local PHP setup.

For cPanel, upload the project, set the domain or subdomain document root to the `public` folder, import the SQL files in phpMyAdmin, and update `.env`.

## Demo Credentials

- Admin: `admin@demo.co` / `Password123!`
- Client: `client@demo.co` / `Password123!`

The seed includes document metadata for two demo files. Upload real files through the admin document screen to create downloadable assets.

## Folder Structure

- `public/`: web root with router, assets, and upload folder.
- `app/config/`: environment loading and PDO connection.
- `app/middleware/`: auth, role checks, tenant context, and CSRF helpers.
- `app/helpers/`: view rendering, escaping, flash messages, and password helpers.
- `app/models/`: tenant-aware PDO data access classes.
- `app/controllers/`: route handlers for auth, dashboard, admin, and client flows.
- `app/views/`: Materialize PHP templates.
- `sql/`: schema and seed data.
- `storage/`: logs and cache placeholders.
- `screenshots/`: screenshot placeholder for portfolio images.
- `docs/screenshots/`: optional docs area for future diagrams or annotated screenshots.

## Security Notes

- Every model query includes `tenant_id` filtering where tenant-owned data is read or written.
- Admin-only and client-only pages are guarded with role middleware.
- Client reads are limited to the signed-in user plus broadcast documents/messages.
- POST routes require CSRF tokens.
- Passwords are never stored in plain text.
- Login regenerates the session ID and stores only `user_id`, `tenant_id`, `role`, and display name.
- Uploaded filenames are randomized. Original filenames are stored only as metadata.
- `public/assets/uploads/.htaccess` disables indexes and PHP execution. For stronger production hardening, move uploads outside the web root and serve downloads through the authenticated controller.

## Git Recommendations

Suggested commit plan:

1. `chore: init repo structure + readme`
2. `feat: add db schema + seed`
3. `feat: add PDO db connector + env loader`
4. `feat: add auth (login/logout) + session hardening`
5. `feat: add RBAC middleware + tenant guard`
6. `feat: add admin CRUD (clients, invoices)`
7. `feat: add documents upload + listing`
8. `feat: add messages/notice system`
9. `feat: add client views (invoices/docs/messages)`
10. `chore: polish UI + validation + final readme updates`

Suggested tags:

- `v0.1` skeleton
- `v0.2` auth+rbac
- `v1.0` first complete demo

Only commit `.env.example`; never commit real `.env` secrets.

## Screenshots

Place screenshots in `screenshots/`.
