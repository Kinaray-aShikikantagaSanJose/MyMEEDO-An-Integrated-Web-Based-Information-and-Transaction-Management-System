# MyMEEDO: An Integrated Web-Based Information and Transaction Management System

A modernized, mobile-responsive **PHP** web application for the **Municipal Economic Enterprise Development Office (MEEDO) — San Jose de Buenavista, Antique**, engineered for serverless deployment on **Vercel (`vercel-php@0.7.4`)** with **Supabase PostgreSQL** and **PHPMailer** email notifications.

> **Architecture Constraint:** Strictly **Vercel + Supabase PostgreSQL** only — no Docker, no Render, and no PDF/document upload requirements.

---

## Features

- **Preserved MEEDO Visual Identity & Responsive Layout**: Retains the original MEEDO San Jose layout, Tailwind CSS + Flowbite styling, hero banners, imagery, navigation, and footer while adding subtle animations, smooth transitions, loading indicators, and full mobile/tablet/desktop responsiveness.
- **Complete Stateless-Safe Authentication**:
  - Account Registration (`/register`), Sign In (`/login`), and Sign Out (`/logout`).
  - Passwords hashed with `password_hash()` (`PASSWORD_DEFAULT`) and verified with `password_verify()`.
  - Database-backed sessions in Supabase PostgreSQL (`user_sessions`) using `HttpOnly`, `SameSite=Lax`, `Secure` cookies and CSRF token validation — safe for Vercel's stateless serverless functions.
- **Strictly 6 Online Transactions (Zero PDF / File Uploads)**:
  1. **Office & Workspace Rental** (`/services/office-rental` · `office_workspace_rental`)
  2. **Conference & Meeting Rooms** (`/services/conference-rooms` · `conference_room_booking`)
  3. **Atrium Hall Rental** (`/services/atrium-hall` · `atrium_hall_reservation`)
  4. **Tradetown Dalipe Market** (`/services/tradetown-market` · `tradetown_market_stall`)
  5. **Business Permit Assistance** (`/services/business-permit` · `business_permit_assistance`)
  6. **Economic Programs & Events** (`/services/economic-programs` · `economic_program_registration`)
- **Strict User Isolation & Supabase RLS**:
  - Every transaction is linked to the authenticated user (`user_id`), and users can only view or cancel their own records in **My Transactions** (`/my-transactions`).
  - SQL migration `002_supabase_rls_policies.sql` enables Row Level Security (RLS) on all tables, revokes `anon` access, and enforces owner policies using `mymeedo_current_user_id()`.
- **PHPMailer Email Confirmations**:
  - Upon successful transaction persistence in Supabase PostgreSQL, PHPMailer sends a branded HTML confirmation email (plus plain-text fallback) containing the Reference Number, transaction name, submission timestamp, and all submitted fields to the user's account email.
  - Email delivery failures are caught and logged to `email_notification_logs` without rolling back or duplicating transaction records.

---

## Directory Structure

```text
MyMEEDO-vercel/
├── api/
│   └── index.php                        # Vercel PHP serverless front controller & router
├── app/
│   ├── Auth/
│   │   ├── AuthService.php              # Registration, login, logout
│   │   └── SessionManager.php           # PostgreSQL-backed sessions + CSRF protection
│   ├── Config/
│   │   ├── Database.php                 # PDO PostgreSQL (SSL) + RLS user context
│   │   └── Env.php                      # .env loader & environment helper
│   ├── Mail/
│   │   ├── MailerService.php            # PHPMailer SMTP integration & audit logging
│   │   └── Templates/
│   │       └── transaction_confirmation.php
│   ├── Support/
│   │   ├── Response.php                 # HTML/JSON responses, escaping, signed flash cookies
│   │   └── Validator.php                # Server-side validation engine
│   └── Transactions/
│       ├── TransactionCatalog.php       # Schema & validation for the 6 transactions
│       └── TransactionService.php       # Persistence, duplicate guard, email trigger
├── database/
│   └── migrations/
│       ├── 001_initial_schema.sql       # Tables, constraints, indexes, triggers
│       └── 002_supabase_rls_policies.sql# Supabase Row Level Security policies
├── public/
│   ├── assets/css/app.css
│   ├── assets/js/app.js
│   ├── images/
│   └── images2/
├── views/
│   ├── auth/                            # login.php, register.php
│   ├── layouts/                         # header.php, footer.php
│   ├── pages/                           # home.php, about.php, services.php, gallery.php, contact.php
│   └── transactions/                    # 6 service forms + index.php + show.php
├── composer.json
├── composer.lock
├── router.php                           # Local PHP dev server router
├── vercel.json                          # Vercel PHP 8.3 (vercel-php@0.7.4) config
├── .env.example
└── README.md
```

---

## 1. Supabase PostgreSQL Setup

1. Create a new project in [Supabase](https://supabase.com/).
2. Open the **SQL Editor** in your Supabase dashboard.
3. Run `database/migrations/001_initial_schema.sql` to create all tables, constraints, indexes, and triggers.
4. Run `database/migrations/002_supabase_rls_policies.sql` to enable Row Level Security policies and revoke `anon` table access.
5. Go to **Project Settings → Database → Connection string** and copy the **Transaction Pooler (port `6543`)** PostgreSQL URI (recommended for serverless environments like Vercel). Ensure `?sslmode=require` is appended.

---

## 2. Local Development Setup

### Prerequisites
- PHP 8.2+ with `pdo_pgsql` and `openssl` extensions enabled (`extension=pdo_pgsql` in `php.ini`)
- Composer 2.x

### Steps
```bash
cd MyMEEDO-vercel
composer install
cp .env.example .env
# Edit .env with your Supabase PostgreSQL DATABASE_URL and SMTP credentials
php -S 127.0.0.1:8000 router.php
```
Open `http://127.0.0.1:8000` in your browser. You can verify database connectivity at `http://127.0.0.1:8000/api/health`.

---

## 3. PHPMailer SMTP Setup

Configure the following environment variables (in `.env` locally or Vercel Environment Variables in production):

| Variable | Example | Description |
|---|---|---|
| `SMTP_HOST` | `smtp.gmail.com` | SMTP server hostname |
| `SMTP_PORT` | `587` | `587` for TLS/STARTTLS, `465` for SSL |
| `SMTP_ENCRYPTION` | `tls` | `tls` or `ssl` |
| `SMTP_USERNAME` | `you@gmail.com` | SMTP account username |
| `SMTP_PASSWORD` | `xxxx xxxx xxxx xxxx` | App Password / SMTP secret (never commit) |
| `MAIL_FROM_ADDRESS` | `you@gmail.com` | Sender email address |
| `MAIL_FROM_NAME` | `MyMEEDO San Jose` | Sender display name |

---

## 4. Deploying to Vercel (No Docker, No Render)

1. Push the `MyMEEDO-vercel` folder as a Git repository (GitHub, GitLab, or Bitbucket) or import it via Vercel CLI (`npx vercel`).
2. In **Vercel Project Settings → General**:
   - **Framework Preset:** `Other`
   - **Node.js Version:** `22.x` (required by `vercel-php@0.7.4`)
   - **Build Command:** *(leave empty)*
   - **Output Directory:** *(leave empty)*
3. In **Vercel Project Settings → Environment Variables**, add all variables listed in `.env.example`:
   - `APP_ENV=production`
   - `APP_URL=https://your-project.vercel.app`
   - `APP_KEY=<64-char random hex>`
   - `DB_CONNECTION=pgsql`
   - `DATABASE_URL=<Supabase Transaction Pooler URI with ?sslmode=require>`
   - `SMTP_HOST`, `SMTP_PORT`, `SMTP_ENCRYPTION`, `SMTP_USERNAME`, `SMTP_PASSWORD`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME`
4. Deploy! Vercel will automatically:
   - Install `phpmailer/phpmailer` via `composer.json` / `composer.lock`.
   - Build `api/index.php` using `vercel-php@0.7.4` (PHP 8.3.x with `pgsql` & `pdo_pgsql` pre-enabled).
   - Serve static assets from `public/assets`, `public/images`, and `public/images2` directly via Vercel's edge CDN.
5. After deployment, visit `/api/health` to confirm `php_version`, `database_connected: true`, and `database_driver: "pgsql"`.
