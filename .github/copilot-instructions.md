# Copilot Instructions for PurePHP WebKit

## Architecture Overview
- **Web root:** All requests route through `public/index.php`.
- **Routing:** Pages in `public/pages/` and APIs in `api/endpoints/` are auto-discovered and routed by `system/router.php`. `/` loads `/home` if present.
- **Core logic:** Found in `system/` (router, db, auth, csrf, flash, error, env, migrate, logging, caching, i18n, rate limiting, roles, validate).
- **Templates:** Use `app/templates/layout.php` for page layout; partials for header, footer, flash messages.
- **Database:** Supports SQLite/MySQL, configured via `.env`. Migrations/scripts in `db_changes/`.
- **Authentication:** Use `require_login()` for protected pages. Auth helpers in `system/auth.php` (PSR-4 namespaced). Role checks in `system/roles.php`.
- **Admin:** Audit log at `/admin-audit-log` (admin only). Audit helpers in `system/audit_log.php`.
- **API:** Token-protected endpoints use `system/api_auth.php`. API docs at `/api-docs.php`.
- **File Uploads:** `/upload` uses `app/Controllers/FileUploadController.php`, stores files in `storage/uploads/`.
- **CLI:** Utilities in `cli/` (e.g., `backup_db.php`).
- **Namespaces:** PSR-4 compliant with `App\System` namespace for system functions.
- **Security:** HTTP security headers (CSP, HSTS, X-Frame-Options), CSRF protection, password policies.
- **Dependencies:** Managed via Composer with autoloading in `vendor/`.
- **Testing:** PHPUnit framework with test suites in `tests/`.

## Developer Workflows
- **Setup:** Copy `.env.example` to `.env`, configure DB/site settings, run `composer install`.
- **DB Migration:** Run `php system/migrate.php` and scripts in `db_changes/` to update schema.
- **Testing:** Run all tests with `php run_tests.php` or `vendor/bin/phpunit`. Add new tests in `tests/` for each feature/page.
- **Error Handling:** Errors logged to `app/data/error.log`. User-facing error pages in `app/templates/`.
- **Production:** Set `APP_ENV=production` in `.env`, enforce HTTPS, restrict error display, secure sensitive files/folders.
- **Assets:** Use `public/assets/minify.php` to combine/minify CSS/JS with versioning.

## Project Conventions & Patterns
- **Routing:** No manual route config; add PHP files to `public/pages/` or `api/endpoints/` to create new routes.
- **Forms:** Always use CSRF protection (`<?= csrf_field() ?>` in forms, `verify_csrf()` in POST handlers).
- **Flash Messages:** Set with `set_flash()`, display with `app/templates/partials/flash.php`.
- **Auth:** Use `require_login()` for protected pages, `require_admin()` for admin-only pages.
- **Intended URL:** After login/registration, users are redirected to their intended page.
- **Database Changes:** Scripts in `db_changes/` are plain-English, run in order via CLI.
- **Testing:** Tests are PHPUnit classes; add one for every new feature.
- **Assets:** CSS/JS in `public/assets/`; use `minify.php` to combine/minify with cache-busting.
- **Accessibility:** Layout includes skip link, keyboard/screen reader friendly.
- **Namespaces:** System functions in `App\System` namespace; global functions available for page files.
- **Security:** Password validation with strength requirements, secure session handling, input sanitization.

## Integration Points
- **Environment:** `.env` for config; loaded by `system/env.php`.
- **DB:** `system/db.php` abstracts SQLite/MySQL with prepared statements.
- **API Auth:** `system/api_auth.php` for Bearer token validation.
- **Audit Log:** `system/audit_log.php` for admin actions.
- **i18n:** `system/i18n.php` for translations.
- **Cache/Log:** `system/cache.php`, `system/log.php` for file-based cache/logging.
- **Validation:** `system/validate.php` for input validation and password policies.
- **Composer:** `composer.json` for dependencies, `vendor/autoload.php` for autoloading.

## Examples
- To add a new page: create `public/pages/yourpage.php`.
- To add an API endpoint: create `api/endpoints/yourapi.php`.
- To protect a page: add `require_login();` at the top.
- To add a DB column: create a new script in `db_changes/` and run via CLI.
- To test: add a PHPUnit test class in `tests/` and run `vendor/bin/phpunit`.
- To add a namespaced function: define in `App\System` namespace in appropriate system file.
- To use system functions: call global wrappers or fully qualified namespaced functions.

---
For more, see `GUIDE.md` and code comments. Keep instructions concise and codebase-specific.
