# MyMEEDO: An Integrated Web-Based Information and Transaction Management System

A modernized, mobile-responsive **PHP** web application for the **Municipal Economic Enterprise Development Office (MEEDO) — San Jose de Buenavista, Antique**, packaged with **FrankenPHP + Docker** and deployed through the **Vercel Container Runtime**, using **Supabase PostgreSQL** and **PHPMailer** email notifications.

> **Deployment Architecture:** Vercel Container Runtime + Supabase PostgreSQL. Docker packages the PHP application runtime; PostgreSQL remains a managed Supabase service. No Render service or PDF/document upload requirement.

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
MyMEEDO/
├── Dockerfile.vercel                    # FrankenPHP/PHP 8.4 container image
├── Caddyfile                             # HTTP server and PHP front controller
├── .dockerignore                         # Excludes local secrets and build artifacts
├── api/
│   └── index.php                         # Existing PHP application router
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
│   ├── index.php                          # FrankenPHP document-root entry point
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
├── vercel.json                          # Vercel Container Service entrypoint and route
├── .env.example
└── README.md
```

---

## 1. Supabase PostgreSQL Setup

1. Create a new project in [Supabase](https://supabase.com/).
2. Open the **SQL Editor** in your Supabase dashboard.
3. Run `database/migrations/001_initial_schema.sql` to create all tables, constraints, indexes, and triggers.
4. Run `database/migrations/002_supabase_rls_policies.sql` to enable Row Level Security policies and revoke `anon` table access.
5. Go to **Connect → Session Pooler** and copy the PostgreSQL URI (port `5432`). This PHP application uses native PDO prepared statements and session-level PostgreSQL settings, so use Session Pooler rather than Transaction Pooler (port `6543`). Ensure `?sslmode=require` is appended.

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

## 4. Deploying to Vercel (FrankenPHP Container Runtime)

This repository deploys as one Vercel Container Service. The service entrypoint is explicitly declared in `vercel.json`, which avoids the Vercel error `Container service must specify an entrypoint`.

### Required deployment files

- `Dockerfile.vercel` — builds the FrankenPHP image with PHP 8.4 and `pdo_pgsql`.
- `Caddyfile` — serves `public/` and forwards PHP requests to the front controller.
- `public/index.php` — forwards requests to the existing `api/index.php` router.
- `.dockerignore` — keeps local environment files and local artifacts out of the build context.
- `vercel.json` — declares the `mymeedo` container service and sends all incoming routes to it.

### Vercel project configuration

1. Import this GitHub repository into Vercel.
2. Set **Root Directory** to `./`.
3. Set **Application Preset** to **Container**.
4. Leave Build Command and Output Directory unconfigured. The container image is built from `Dockerfile.vercel`.
5. Add the environment variables listed below under **Project Settings → Environment Variables**. Select **Production** for the production credentials.
6. Deploy the project.

The service definition in `vercel.json` uses:

- Root: `./`
- Runtime: `container`
- Entrypoint: `Dockerfile.vercel`

The top-level rewrite routes all requests—including PHP routes and static assets—to the FrankenPHP service. Caddy serves assets from `public/`.

### Required production environment variables

| Variable | Value |
|---|---|
| `APP_ENV` | `production` |
| `APP_URL` | Your actual Vercel deployment URL |
| `APP_KEY` | A unique, randomly generated 64-character hexadecimal secret |
| `SESSION_LIFETIME_MINUTES` | `1440` |
| `DB_CONNECTION` | `pgsql` |
| `DATABASE_URL` | Supabase Session Pooler URI using port `5432` and `sslmode=require` |
| `SMTP_HOST` | `smtp.gmail.com` (or your SMTP provider) |
| `SMTP_PORT` | `587` for TLS/STARTTLS |
| `SMTP_ENCRYPTION` | `tls` |
| `SMTP_USERNAME` | SMTP account username |
| `SMTP_PASSWORD` | SMTP password or provider-issued app password |
| `MAIL_FROM_ADDRESS` | Verified sender address |
| `MAIL_FROM_NAME` | `MyMEEDO San Jose` |

Do not commit a real `.env` file or place database/SMTP secrets in frontend code. For Gmail SMTP, use a Google App Password rather than the normal Google account password. The sender address should match the authenticated Gmail account unless the provider has authorized an alternative sender.

### Runtime details and verification

- FrankenPHP runs PHP 8.4 and Caddy inside the Vercel container.
- The image installs the `pdo_pgsql` extension and Composer production dependencies.
- Vercel routes HTTP requests to the container on port `80` by default.
- Persistent sessions and application records are stored in Supabase PostgreSQL, not the container filesystem.
- After deployment, visit `/api/health`. A successful response should report `database_connected: true` and `database_driver: "pgsql"`.

The Vercel Container Runtime is currently in beta and uses Vercel's container/Fluid compute pricing model. Review the current plan limits and pricing before production use.

References:
- [Vercel: Deploy PHP with Docker](https://vercel.com/kb/guide/deploy-php-on-vercel-with-docker)
- [Vercel: Running Docker on Vercel](https://vercel.com/kb/guide/docker)
- [Supabase: Connecting to Postgres](https://supabase.com/docs/guides/database/connecting-to-postgres)
