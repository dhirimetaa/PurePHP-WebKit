# Production & Development Checklist for PurePHP WebKit

## Before Going Live (Production)

- [ ] Set `APP_ENV=production` in your `.env` file
- [ ] Set strong values for all secrets in `.env` (DB_PASS, API_TOKEN, etc.)
- [ ] Ensure `.env`, database files, and backups are **not** committed to version control
- [ ] Set correct permissions on `app/data/`, `storage/`, and `db_changes/` (not world-writable)
- [ ] Set your web server's document root to the `public/` folder
- [ ] Ensure `public/.htaccess` is present and correct (for Apache)
- [ ] Enforce HTTPS (SSL/TLS) in production
- [ ] Change all default tokens/passwords before going live
- [ ] Remove or restrict any test/dev-only code (e.g., CSRF test bypass)
- [ ] Review admin accounts and permissions
- [ ] Review file upload settings (allowed types, size, virus scanning if needed)
- [ ] Regularly backup your database (use `cli/backup_db.php`)
- [ ] Disable error display in production; show user-friendly error pages only
- [ ] Run all tests (`php run_tests.php`) and ensure they pass
- [ ] Review and update API documentation if needed
- [ ] Check accessibility (keyboard navigation, skip links, dark mode)
- [ ] Update copyright and branding

## During Development

- [ ] Set `APP_ENV=development` in `.env`
- [ ] Enable error display for debugging
- [ ] Add a test in `tests/` for every new feature or page
- [ ] Use the `db_changes/` folder for all database changes
- [ ] Use flash messages and CSRF protection for all forms
- [ ] Use `require_login()` for protected pages
- [ ] Use version control (e.g., git) and commit regularly

---

Keep this checklist handy for every new project and before every deployment!
