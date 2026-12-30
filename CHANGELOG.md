# Changelog

All notable changes to **MedCore Patient Record Management System** are documented here.

## [1.0.0] - 2026-12-30
### Added
- Full `pages/patients.php` directory with search, status filtering, doctor joins, and confirmation-guarded deletion.
- Authentication & CSRF security layer (`includes/auth.php`, `actions/login.php`, `actions/logout.php`).
- Doctor management controls (`actions/manage_doctor.php`) with specialization, caseload counts, status toggle, and safe deletion.
- CLI account utility (`scripts/create_admin.php`), `.env` support, Apache `.htaccess` hardening, and GitHub Actions PHP 8.1–8.3 CI.
- Custom SVG repository banner and comprehensive documentation.

### Changed
- Migrated all queries to prepared MySQLi statements and upgraded schema to `utf8mb4` with indexes and timestamps.
- Unified CSS design system (`assets/css/style.css`) and wired live dashboard JSON syncing (`assets/js/main.js`).
