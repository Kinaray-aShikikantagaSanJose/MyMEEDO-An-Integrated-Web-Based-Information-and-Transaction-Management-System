# MyMEEDO: An Integrated Web-Based Information and Transaction Management System

A modernized, mobile-responsive **PHP** web application for the **Municipal Economic Enterprise Development Office (MEEDO) — San Jose de Buenavista, Antique**, packaged with **FrankenPHP + Docker** and deployed through the **Vercel Container Runtime**, using **Supabase PostgreSQL** and **PHPMailer** email notifications.

---

## Features

- **Preserved MEEDO Visual Identity & Responsive Layout**: Retains the original MEEDO San Jose layout, Tailwind CSS + Flowbite styling, hero banners, imagery, navigation, and footer while adding subtle animations, smooth transitions, loading indicators, and full mobile/tablet/desktop responsiveness.
- **Complete Stateless-Safe Authentication**:
  - Account Registration (`/register`), Sign In (`/login`), and Sign Out (`/logout`).
  - Passwords hashed with `password_hash()` (`PASSWORD_DEFAULT`) and verified with `password_verify()`.
  - Database-backed sessions in Supabase PostgreSQL (`user_sessions`) using `HttpOnly`, `SameSite=Lax`, `Secure` cookies and CSRF token validation — safe for Vercel's stateless serverless functions.
- **Administrator Portal**: Role-restricted dashboard (`/admin`), request review and status history (`/admin/transactions`), and citizen/staff account controls (`/admin/users`). Requires Supabase migration `003_admin_access.sql`.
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


## Administrator Portal

The application includes a separate administrator workspace:

- `/admin` — overview and request queue summary.
- `/admin/transactions` — search and filter requests, inspect submitted details, and update statuses with history remarks.
- `/admin/users` — search accounts, assign Citizen or Staff access, and activate or suspend accounts.
- Only active accounts with the `admin` role can open these routes. The public registration form cannot create administrator accounts.
- Administrator accounts are excluded from the user-management screen and cannot be promoted or edited there.

### Enable administrator access in Supabase

1. Apply migrations in order: `001_initial_schema.sql`, `002_supabase_rls_policies.sql`, then `003_admin_access.sql`.
2. Register the account you intend to use as the administrator through the normal `/register` page.
3. In Supabase SQL Editor, replace the example address with that account's exact email and run:

```sql
UPDATE public.users
SET role = 'admin', is_active = TRUE
WHERE LOWER(email) = LOWER('your-admin-email@example.com');

SELECT id, full_name, email, role, is_active
FROM public.users
WHERE LOWER(email) = LOWER('your-admin-email@example.com');
```

4. Confirm the query updated exactly one intended account. Sign in using that account; successful login will open `/admin`.

Migration `003_admin_access.sql` adds admin-only Row Level Security policies for user records, transactions, service details, and transaction status history. Do not skip it. Do not use the public registration form to grant administrator access.


The Vercel Container Runtime is currently in beta and uses Vercel's container/Fluid compute pricing model. Review the current plan limits and pricing before production use.

References:
- [Vercel: Deploy PHP with Docker](https://vercel.com/kb/guide/deploy-php-on-vercel-with-docker)
- [Vercel: Running Docker on Vercel](https://vercel.com/kb/guide/docker)
- [Supabase: Connecting to Postgres](https://supabase.com/docs/guides/database/connecting-to-postgres)
