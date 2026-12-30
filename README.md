<div align="center">

# MedCore — Patient Record Management System

### Secure, Lightweight PHP & MySQL Hospital Operations Dashboard

[![PHP CI](https://img.shields.io/github/actions/workflow/status/dmcpofficial/patient-record-system/ci.yml?branch=main&style=for-the-badge&logo=githubactions&logoColor=white&label=PHP%20CI)](https://github.com/dmcpofficial/patient-record-system/actions/workflows/ci.yml)
[![PHP 8.1+](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL 8+](https://img.shields.io/badge/MySQL-8.0%2B%20%2F%20MariaDB-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![License: MIT](https://img.shields.io/badge/License-MIT-10B981?style=for-the-badge)](LICENSE)

<p align="center">
  <strong>Manage patient admissions, doctor caseloads, and real-time hospital stats — zero frameworks, hardened end-to-end.</strong>
</p>

[Features](#-features) •
[Architecture](#-architecture) •
[Quick Start](#-quick-start) •
[Security Highlights](#-security-highlights) •
[Project Structure](#-project-structure)

</div>

---

## ✨ Features

| Module | Highlights |
| :--- | :--- |
| 📊 **Live Hospital Dashboard** | Real-time counters (Total Patients, Admitted, Discharged, Total & Active Doctors) auto-synced via JSON polling, plus a recent registrations overview. |
| 🩺 **Patients Directory & CRUD** | Search by PID, name, city, phone, or assigned doctor; filter by admission status; create, update, and confirmation-guarded deletion with duplicate PID checks. |
| 👨‍⚕️ **Doctor Management** | Add specialists, monitor live assigned patient counts (`LEFT JOIN`), one-click Active/Inactive toggle, and safe deletion preserving patient records (`ON DELETE SET NULL`). |
| 🔐 **Staff Authentication** | `password_hash()` / `password_verify()` login with automatic hash migration on first login, session fixation defense, and CSRF-protected POST logout. |
| 📱 **Modern Responsive UI** | Clean clinical design system with CSS custom properties, mobile navigation drawer, dismissible flash alerts, and zero external CSS/JS libraries. |

---

## 🏗️ Architecture

```mermaid
flowchart LR
    Browser["Responsive Web UI<br/>(HTML5 + CSS3 + Vanilla JS)"]
    Pages["Protected Pages<br/>(pages/*.php)"]
    Actions["CSRF-Guarded Actions<br/>(actions/*.php)"]
    Auth["Security Layer<br/>(includes/auth.php)"]
    DB[("MySQL / MariaDB<br/>hospital_db")]

    Browser <--> Pages
    Browser -- "POST + CSRF / Live JSON" --> Actions
    Pages --> Auth
    Actions --> Auth
    Pages -- "Prepared MySQLi" --> DB
    Actions -- "Prepared MySQLi" --> DB
```

---

## 🛡️ Security Highlights

- **Prepared Statements Everywhere:** Zero string-interpolated SQL across all patient, doctor, search, and authentication queries.
- **CSRF Protection:** Synchronizer tokens (`hash_equals`) enforced on every state-changing `POST` action (including sign-out and deletions).
- **XSS Prevention:** Strict `htmlspecialchars(..., ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')` escaping on all rendered values.
- **Session Hardening:** `session_regenerate_id(true)` on sign-in, `HttpOnly`, `SameSite=Lax`, and `session.use_strict_mode=1`.
- **Apache Hardening:** Root `.htaccess` disables directory listing and blocks direct web requests to `.env`, `config.php`, `database.sql`, `includes/`, and `scripts/`.

---

## 🚀 Quick Start

### Prerequisites

- **PHP 8.1+** with the `mysqli` extension enabled
- **MySQL 8.0+** or **MariaDB 10.4+** (XAMPP, Laragon, WAMP, or Docker)

### 1. Clone & Import Database

```bash
git clone https://github.com/dmcpofficial/patient-record-system.git
cd patient-record-system
mysql -u root -p < database.sql
```

*(Or import `database.sql` in **phpMyAdmin** — includes schema, indexes, default admin account, and sample doctors/patients.)*

### 2. Configure Database (Optional)

`config.php` defaults to `localhost:3306`, user `root`, empty password, and database `hospital_db`. To customize:

```bash
cp .env.example .env
# Edit .env with your DB_HOST, DB_PORT, DB_USER, DB_PASS, DB_NAME
```

### 3. Run Locally

```bash
php -S localhost:8000
```

Open **http://localhost:8000** (or place the folder in `htdocs/` / `www/` for XAMPP/Laragon).

### Default Local Sign-In

| Field | Value |
| :--- | :--- |
| **Username** | `admin` |
| **Password** | `password123` |

> **Production Note:** On first sign-in, the default password is automatically upgraded to a bcrypt hash. Change it anytime via the CLI utility:
> ```bash
> php scripts/create_admin.php admin "YourStrongPasswordHere!"
> ```

---

## 📁 Project Structure

<details>
<summary><strong>Expand full directory layout</strong></summary>

```text
patient-system/
├── index.php                  # Login portal
├── config.php                 # Environment-aware MySQLi connection
├── database.sql               # Idempotent utf8mb4 schema + sample seed data
├── .env.example               # Local DB configuration template
├── .htaccess                  # Apache hardening rules
├── actions/
│   ├── login.php              # Authenticated sign-in & automatic hash upgrade
│   ├── logout.php             # CSRF-protected POST sign-out
│   ├── create_patient.php     # Prepared-statement patient creation
│   ├── update_patient.php     # Prepared-statement patient update
│   ├── delete_patient.php     # CSRF-protected POST patient deletion
│   ├── manage_doctor.php      # Create, toggle status, or delete doctors
│   └── get_stats.php          # Auth-protected JSON endpoint for live dashboard
├── includes/
│   ├── auth.php               # Session, auth guards, CSRF, flash & escaping helpers
│   ├── header.php             # Top navigation bar & sign-out form
│   ├── sidebar.php            # Responsive navigation sidebar
│   ├── flash.php              # Dismissible notification banner
│   └── footer.php             # Footer & JS loader
├── pages/
│   ├── dashboard.php          # Live metrics & recent patients
│   ├── patients.php           # Searchable, filterable patient directory
│   ├── add_patient.php        # New patient registration form
│   ├── edit_patient.php       # Patient record editor
│   └── doctors.php            # Doctor directory & management
├── assets/
│   ├── css/style.css          # Unified responsive clinical stylesheet
│   └── js/main.js             # Live stats polling, mobile drawer & confirmations
├── scripts/
│   └── create_admin.php       # CLI helper to create/reset hashed staff accounts
└── .github/workflows/ci.yml   # Automated PHP 8.1–8.3 syntax lint workflow
```

</details>

---

## 📄 License

Distributed under the **MIT License**. See [LICENSE](LICENSE) for details.
