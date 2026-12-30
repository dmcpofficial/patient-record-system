# MedCore — Patient Record Management System

A lightweight, secure **PHP & MySQL** web application for managing hospital patient admissions, doctor assignments, and real-time operational statistics.

[![PHP Syntax Check](https://github.com/dmcpofficial/patient-record-system/actions/workflows/ci.yml/badge.svg)](https://github.com/dmcpofficial/patient-record-system/actions/workflows/ci.yml)
[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)

## Features

- **Staff Authentication & Session Security**
  - Password hashing with PHP `password_hash()` / `password_verify()` (with automatic migration of legacy seed rows on first sign-in)
  - Session fixation protection (`session_regenerate_id`), HTTP-only `SameSite=Lax` cookies, and CSRF-protected logout
- **Real-Time Hospital Dashboard**
  - Live summary metrics (Total Patients, Currently Admitted, Discharged, Total Doctors, Active Doctors) synced automatically via `actions/get_stats.php`
  - Recent patient registrations overview with quick edit access
- **Full Patient CRUD & Directory**
  - Search patients by PID, full name, city, phone number, or assigned doctor
  - Filter by admission status (`Admitted` / `Discharged`)
  - Create, edit, and confirmation-guarded deletion of patient records with duplicate PID detection
- **Doctor Management**
  - Add doctors with specialization and availability status
  - View assigned patient caseload per doctor
  - One-click toggle between `Active` and `Inactive`, plus safe deletion (`ON DELETE SET NULL` preserves patient records)
- **Security Hardening**
  - Prepared MySQLi statements across all database reads and writes
  - CSRF tokens on every state-changing `POST` form
  - Output escaping (`htmlspecialchars`) to prevent XSS
  - `.htaccess` rules blocking direct HTTP access to internal files and directories
- **Responsive Modern UI**
  - Clean unified CSS with mobile navigation drawer, flash notifications, and accessible controls — zero external framework dependencies

## Tech Stack

- **Backend:** PHP 8.1+ (MySQLi, native sessions, zero Composer dependencies)
- **Database:** MySQL 8.0+ / MariaDB 10.4+ (`utf8mb4`)
- **Frontend:** Semantic HTML5, modern CSS3 (custom properties, Grid/Flexbox), Vanilla ES6+ JavaScript

## Project Structure

```text
patient-system/
├── index.php                  # Login page
├── config.php                 # Environment-aware MySQLi connection
├── database.sql               # Idempotent schema + sample seed data
├── .env.example               # Local DB configuration template
├── .htaccess                  # Apache hardening rules
├── actions/
│   ├── login.php              # Authenticated sign-in & hash upgrade
│   ├── logout.php             # CSRF-protected POST sign-out
│   ├── create_patient.php     # Prepared-statement patient creation
│   ├── update_patient.php     # Prepared-statement patient update
│   ├── delete_patient.php     # CSRF-protected POST patient deletion
│   ├── manage_doctor.php      # Create, toggle status, or delete doctors
│   └── get_stats.php          # Auth-protected JSON endpoint for live stats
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
│   ├── css/style.css          # Unified responsive stylesheet
│   └── js/main.js             # Live stats polling, mobile drawer & confirmations
├── scripts/
│   └── create_admin.php       # CLI helper to create/reset hashed staff accounts
└── .github/workflows/ci.yml   # Automated PHP syntax lint across PHP 8.1–8.3
```

## Getting Started

### Prerequisites

- PHP **8.1+** with the `mysqli` extension enabled
- MySQL **8.0+** or MariaDB **10.4+** (e.g., via XAMPP, Laragon, WAMP, or Docker)

### 1. Clone the repository

```bash
git clone https://github.com/dmcpofficial/patient-record-system.git
cd patient-record-system
```

### 2. Import the database

Using the MySQL CLI:

```bash
mysql -u root -p < database.sql
```

Or import `database.sql` via **phpMyAdmin** (creates `hospital_db`, tables, default admin user, and sample doctors/patients).

### 3. Configure database credentials (optional)

By default, `config.php` connects to `localhost:3306` as `root` with an empty password and database `hospital_db`. To customize credentials, copy `.env.example` to `.env`:

```bash
cp .env.example .env
```

Edit `.env` with your database host, user, password, and database name. `.env` is ignored by Git.

### 4. Run the application

- **PHP built-in server:**
  ```bash
  php -S localhost:8000
  ```
  Then open `http://localhost:8000` in your browser.
- **XAMPP / Laragon / WAMP:** Place the folder inside `htdocs/` (or `www/`) and navigate to `http://localhost/patient-record-system/`.

### Default Local Credentials

- **Username:** `admin`
- **Password:** `password123`

> **Security note:** On your first login, the default password is automatically upgraded to a secure bcrypt hash. Before deploying anywhere beyond localhost, change the default password using the CLI helper:
>
> ```bash
> php scripts/create_admin.php admin "YourStrongPasswordHere!"
> ```

## License

This project is open source and available under the [MIT License](LICENSE).
