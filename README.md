<div align="center">

<img src="docs/images/banner.svg" alt="MedCore Patient Record Management System Banner" width="100%" />

<br/><br/>

[![CI](https://github.com/dmcpofficial/patient-record-system/actions/workflows/ci.yml/badge.svg)](https://github.com/dmcpofficial/patient-record-system/actions/workflows/ci.yml)
![Release](https://img.shields.io/badge/Release-v1.0.0-0284C7?style=flat-square)
[![Author](https://img.shields.io/badge/Created_by-Pasindu_Dissanayaka_(@dmcpofficial)-18181B?style=flat-square&logo=github&logoColor=white)](https://github.com/dmcpofficial)
![License](https://img.shields.io/badge/License-MIT-10B981?style=flat-square)
![PHP](https://img.shields.io/badge/PHP-8.1+-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0+_%2F_MariaDB-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Security](https://img.shields.io/badge/Security-Prepared_SQL_%2B_CSRF_%2B_bcrypt-059669?style=flat-square)

<p>
  <strong>Lightweight, hardened PHP &amp; MySQL hospital operations dashboard</strong> for managing patient admissions, doctor caseloads, searchable clinical records, and real-time operational stats — built with zero external frameworks and full end-to-end security controls.
</p>

<p>
  <a href="#system-architecture">Architecture</a> &bull;
  <a href="#key-features">Features</a> &bull;
  <a href="#security-hardening">Security</a> &bull;
  <a href="#quick-start-installation">Quick Start</a> &bull;
  <a href="CHANGELOG.md">Changelog</a> &bull;
  <a href="CONTRIBUTING.md">Contributing</a>
</p>

</div>

---

## Table of Contents

1. [System Architecture](#system-architecture)
2. [Key Features](#key-features)
3. [Security Hardening](#security-hardening)
4. [Quick Start Installation](#quick-start-installation)
5. [Configuration (`.env`)](#configuration-env)
6. [Project Structure](#project-structure)
7. [Troubleshooting & Best Practices](#troubleshooting--best-practices)
8. [About Me & Credits](#about-me--credits)

---

## System Architecture

```mermaid
flowchart LR
    Browser["Responsive Web UI<br/>(HTML5 + CSS3 + Vanilla JS)"]
    Pages["Auth-Guarded Pages<br/>(pages/*.php)"]
    Actions["CSRF-Protected Actions<br/>(actions/*.php)"]
    Auth["Security Layer<br/>(includes/auth.php)"]
    DB[("MySQL 8 / MariaDB<br/>hospital_db (utf8mb4)")]

    Browser <--> Pages
    Browser -- "POST + CSRF / Live JSON" --> Actions
    Pages --> Auth
    Actions --> Auth
    Pages -- "Prepared MySQLi" --> DB
    Actions -- "Prepared MySQLi" --> DB
```

---

## Key Features

| Module | Capabilities |
| :--- | :--- |
| **Live Hospital Dashboard (`/pages/dashboard.php`)** | Real-time KPIs (Total Patients, Currently Admitted, Discharged, Total Doctors, Active Doctors) auto-synced via `actions/get_stats.php`, plus a Recent Patients table. |
| **Patients Directory & CRUD (`/pages/patients.php`)** | Search across PID, full name, city, phone, and assigned doctor; filter by status (`Admitted` / `Discharged`); duplicate PID detection; confirmation-guarded `POST` deletion. |
| **Doctor Management (`/pages/doctors.php`)** | Add specialists with specialization & status, monitor live patient caseloads via `LEFT JOIN`, one-click Active/Inactive toggle, and safe deletion (`ON DELETE SET NULL`). |
| **Staff Authentication (`/actions/login.php`)** | `password_verify()` login with automatic bcrypt upgrade for legacy seed rows, `session_regenerate_id(true)`, and CSRF-protected `POST` sign-out. |
| **Responsive Clinical UI (`/assets/css/style.css`)** | Unified CSS design system with mobile sidebar drawer, dismissible flash notifications, and zero external library dependencies. |

---

## Security Hardening

| Layer | Control Implemented |
| :--- | :--- |
| **SQL Injection** | 100% parameterized MySQLi prepared statements across all queries and mutations. |
| **CSRF Protection** | Cryptographic per-session tokens (`random_bytes(32)` + `hash_equals`) verified on every `POST` form (including logout and deletes). |
| **XSS Prevention** | Centralized `e()` helper (`htmlspecialchars(..., ENT_QUOTES \| ENT_SUBSTITUTE, 'UTF-8')`) on every output. |
| **Session Security** | `HttpOnly`, `SameSite=Lax`, `Secure` on HTTPS, `session.use_strict_mode=1`, and ID regeneration on login. |
| **Server Hardening** | Root `.htaccess` disables directory listings and blocks direct HTTP access to `.env`, `config.php`, `database.sql`, `includes/`, and `scripts/`. |

---

## Quick Start Installation

### 1. Clone & Import Database
```bash
git clone https://github.com/dmcpofficial/patient-record-system.git
cd patient-record-system
mysql -u root -p < database.sql
```
*(Or import `database.sql` in **phpMyAdmin** — creates `hospital_db`, tables, indexes, default admin user, and sample data.)*

### 2. Configure Database (Optional)
```bash
cp .env.example .env
# Edit .env if your MySQL host, port, user, or password differs from localhost/root/""
```

### 3. Run Locally
```bash
php -S localhost:8000
```
Open **`http://localhost:8000`** (or place inside XAMPP `htdocs/` / Laragon `www/`).

### Default Local Credentials
| Field | Value |
| :--- | :--- |
| **Username** | `admin` |
| **Password** | `password123` *(auto-upgraded to bcrypt on first sign-in)* |

Create or reset staff passwords anytime via the CLI utility:
```bash
php scripts/create_admin.php admin "YourStrongPasswordHere!"
```

---

## Configuration (`.env`)

| Variable | Default | Description |
| :--- | :--- | :--- |
| `DB_HOST` | `localhost` | MySQL / MariaDB server hostname |
| `DB_PORT` | `3306` | Database TCP port |
| `DB_USER` | `root` | Database username |
| `DB_PASS` | *(empty)* | Database password |
| `DB_NAME` | `hospital_db` | Target schema name |

---

## Project Structure

```text
patient-record-system/
├── index.php                  # Staff sign-in portal
├── config.php                 # Environment-aware MySQLi connection (utf8mb4)
├── database.sql               # Idempotent schema + indexes + sample seed data
├── .env.example               # Local DB configuration template
├── .htaccess                  # Apache directory & sensitive-file hardening
├── actions/                   # Auth, Patient CRUD, Doctor CRUD & live JSON stats
├── includes/                  # Shared auth/CSRF helpers, header, sidebar, flash, footer
├── pages/                     # Dashboard, Patients directory, Add/Edit Patient, Doctors
├── assets/                    # Unified responsive stylesheet & live polling JS
├── scripts/create_admin.php   # CLI password-hashed user manager
└── .github/workflows/ci.yml   # Automated PHP 8.1–8.3 syntax lint CI
```

---

## Troubleshooting & Best Practices

- **Database Connection Error:** Confirm MySQL/MariaDB is running and `database.sql` has been imported; verify credentials in `.env`.
- **Production Deployment:** Change the default `admin` password via `scripts/create_admin.php`, serve over HTTPS, and never commit `.env`.

---

## About Me & Credits

> **Pasindu Dissanayaka** ([`@dmcpofficial`](https://github.com/dmcpofficial)) — Creator & Developer of **MedCore PRMS**.

| Role | Creator | Profile |
| :--- | :--- | :--- |
| **Creator & Developer** | **Pasindu Dissanayaka** | [![GitHub](https://img.shields.io/badge/GitHub-@dmcpofficial-18181B?style=flat-square&logo=github&logoColor=white)](https://github.com/dmcpofficial) |

---

## License

Released under the [MIT License](LICENSE) &copy; 2026 **Pasindu Dissanayaka (`@dmcpofficial`)**. See [SECURITY.md](SECURITY.md) and [CONTRIBUTING.md](CONTRIBUTING.md).

<div align="center">
Designed &amp; built with care by <a href="https://github.com/dmcpofficial"><strong>Pasindu Dissanayaka (@dmcpofficial)</strong></a> &bull; Secure, lightweight clinical record management.
</div>
