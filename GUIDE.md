# PurePHP WebKit Guide

> This guide explains the structure, routing, authentication, advanced features, and best practices for building with this PurePHP WebKit.

## Project Structure

- `public/` — Web root. All requests go through `public/index.php`.
  - `assets/` — CSS, JS, images, minifier, dark mode.
  - `pages/` — All public-facing pages (auto-routed).
  - `api-docs.php` — API documentation page.
  - `api/` — API endpoints (auto-routed).
- `app/`
  - `templates/` — Layout, partials, error pages.
  - `data/` — SQLite DB and logs.
  - `Controllers/` — Modular controllers (e.g. file upload, verification).
  - `logic/` — (For custom logic/helpers if needed)
- `system/` — Core logic (router, db, auth, csrf, flash, error, env, migrate, logging, caching, i18n, rate limiting, roles).
- `cli/` — CLI utilities (e.g. `backup_db.php`).
- `config/` — Configuration files (e.g. `settings.php`).
- `.env` — Environment config (DB, site name, admin email, etc).

## Routing

- Any file in `public/pages/` is auto-routed. E.g. `home.php` → `/home`.
- `/` loads `/home` if it exists.
- Any file in `public/api/` or `api/endpoints/` is auto-routed as `/api/filename`.
- `.htaccess` ensures all requests go through `public/index.php`.

## Authentication & Protected Pages

- Use `require_login();` at the top of any page to require login.
- If not logged in, user is redirected to `/login` and, after login, sent back to the intended page.
- If already logged in, `/login` redirects to `/profile`.
- Auth helpers are in `system/auth.php`.
- Registration and login support intended URL redirect.

## Flash Messages

- Use `set_flash('Message');` to set a message.
- Display with `include app/templates/partials/flash.php` in your layout or page.

## CSRF Protection

- All forms should include `<?= csrf_field() ?>`.
- Use `verify_csrf();` at the top of POST-handling scripts.

## Database

- Supports SQLite and MySQL. Configure in `.env`.
- **Primary migration method**: `php system/migrate.php` creates/updates the `users` table.
- **Alternative**: Individual migration scripts in `db_changes/` folder for advanced changes.
- Tracks `last_login` and `last_ip` for users.

## Error Handling

- All errors are logged to `app/data/error.log`.
- User-friendly error pages in `app/templates/`.

## Layout & Components

- Use `app/templates/layout.php` for consistent look.
- Header, footer, and flash messages are modular partials.
- **Dynamic Layout System**: 4 built-in layouts (Default, Sidebar, Centered, Full-width)
- **Admin Layout Control**: Only administrators can change site layout at `/layout-selector`
- Accessible, responsive, and dark mode support.

## File Uploads

- `/upload` page for file uploads (allowed types, audit log).
- Uploaded files stored in `storage/uploads/`.

## Admin Features

- Audit log at `/admin-audit-log` (admin only, view/search).
- **Layout customization** at `/layout-selector` (admin only).
- Role-based access control.

## API

- Place PHP files in `api/endpoints/` or `public/api/`.
- Use `system/api_auth.php` for token-protected APIs.
- API documentation at `/api-docs.php`.
- Health check at `/api/health.php`.

## CLI Utilities

- `cli/backup_db.php` for database backup.

## Internationalization (i18n)

- `system/i18n.php` for translation support.

## Caching & Logging

- File-based cache and logging utilities in `system/`.

## Accessibility

- Skip link for screen readers (visually hidden unless focused).
- Keyboard and screen reader friendly.


## Advanced Features & Composer

For advanced features like PDF export and email, Composer is recommended. It allows you to use robust libraries (e.g., dompdf for PDF, PHPMailer for email) and makes it easier to implement and maintain complex functionality. For simple features, raw PHP is fine, but Composer is preferred for anything beyond basic file handling or mail.



## Best Practices

- Always use layout and partials for consistency.
- Use `require_login()` for any page that should be protected.
- Use flash and CSRF helpers for forms.
- Use migrations for DB changes.

---

## Security & Production Checklist

- Never commit `.env` or database files to version control.
- Set strong permissions on `app/data/` and `storage/`.
- Set `DB_PASS`, `API_TOKEN`, and other secrets in `.env` only.
- Disable error display in production (show user-friendly error pages only).
- Use HTTPS in production.
- Change all default tokens/passwords before going live.
- Regularly backup your database.

---

## Database Changes (Non-Coder Friendly)

- All database changes are in the `db_changes/` folder.
- Each file is named and commented in plain English (e.g. `001_create_users_table.php`).
- To apply a change, run the script in your terminal:
  ```
  php db_changes/001_create_users_table.php
  ```
- Run each script in order. Each prints a message about what it does.
- No coding required—just run the scripts as you add new features!

---

## Testing

- All tests are in the `tests/` folder. Run them with:
  ```
  php run_tests.php
  ```
- Tests are plain PHP scripts that check if pages, APIs, and features work as expected.
- When you add a new feature or page, always add a test for it in `tests/`.
- This helps you (and any AI or coder using this kit) catch issues early and keep your app reliable.

---

For more, see the code comments and this guide. Happy building!
