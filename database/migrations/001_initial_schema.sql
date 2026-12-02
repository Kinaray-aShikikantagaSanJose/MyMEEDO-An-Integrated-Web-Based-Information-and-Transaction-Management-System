-- =============================================================================
-- MyMEEDO: An Integrated Web-Based Information and Transaction Management System
-- Migration 001: Initial Schema for Supabase PostgreSQL
-- =============================================================================

CREATE EXTENSION IF NOT EXISTS pgcrypto;

-- -----------------------------------------------------------------------------
-- 1. Users Table
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.users (
    id BIGSERIAL PRIMARY KEY,
    uuid UUID NOT NULL DEFAULT gen_random_uuid() UNIQUE,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(180) NOT NULL,
    contact_number VARCHAR(40) NOT NULL DEFAULT '',
    barangay VARCHAR(120) NOT NULL DEFAULT '',
    password_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'citizen' CHECK (role IN ('citizen', 'staff', 'admin')),
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    last_login_at TIMESTAMPTZ,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE UNIQUE INDEX IF NOT EXISTS idx_users_email_lower ON public.users (LOWER(email));
CREATE INDEX IF NOT EXISTS idx_users_role ON public.users (role);

-- -----------------------------------------------------------------------------
-- 2. Database-Backed Sessions (Serverless-Safe for Vercel)
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.user_sessions (
    id BIGSERIAL PRIMARY KEY,
    session_token_hash CHAR(64) NOT NULL UNIQUE,
    user_id BIGINT NOT NULL REFERENCES public.users(id) ON DELETE CASCADE,
    csrf_token CHAR(64) NOT NULL,
    ip_address VARCHAR(64) NOT NULL DEFAULT '',
    user_agent VARCHAR(300) NOT NULL DEFAULT '',
    expires_at TIMESTAMPTZ NOT NULL,
    last_active_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_user_sessions_user_id ON public.user_sessions (user_id);
CREATE INDEX IF NOT EXISTS idx_user_sessions_expires_at ON public.user_sessions (expires_at);

-- -----------------------------------------------------------------------------
-- 3. Master Transactions Table (Strictly Limited to the 6 MyMEEDO Services)
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.transactions (
    id BIGSERIAL PRIMARY KEY,
    reference_number VARCHAR(40) NOT NULL UNIQUE,
    user_id BIGINT NOT NULL REFERENCES public.users(id) ON DELETE CASCADE,
    transaction_code VARCHAR(50) NOT NULL CHECK (
        transaction_code IN (
            'office_workspace_rental',
            'conference_room_booking',
            'atrium_hall_reservation',
            'tradetown_market_stall',
            'business_permit_assistance',
            'economic_program_registration'
        )
    ),
    transaction_name VARCHAR(120) NOT NULL,
    applicant_name VARCHAR(150) NOT NULL,
    applicant_email VARCHAR(180) NOT NULL,
    applicant_contact VARCHAR(40) NOT NULL,
    status VARCHAR(30) NOT NULL DEFAULT 'submitted' CHECK (
        status IN ('submitted', 'under_review', 'approved', 'completed', 'cancelled', 'rejected')
    ),
    submission_fingerprint CHAR(64) NOT NULL,
    form_payload JSONB NOT NULL DEFAULT '{}'::jsonb,
    email_status VARCHAR(30) NOT NULL DEFAULT 'pending' CHECK (
        email_status IN ('pending', 'sent', 'failed', 'skipped')
    ),
    email_sent_at TIMESTAMPTZ,
    submitted_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_transactions_user_id ON public.transactions (user_id, submitted_at DESC);
CREATE INDEX IF NOT EXISTS idx_transactions_code ON public.transactions (transaction_code);
CREATE INDEX IF NOT EXISTS idx_transactions_status ON public.transactions (status);
CREATE INDEX IF NOT EXISTS idx_transactions_fingerprint ON public.transactions (user_id, transaction_code, submission_fingerprint, submitted_at DESC);

-- -----------------------------------------------------------------------------
-- 4. Transaction 1: Office & Workspace Rental (office_workspace_rental)
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.tx_office_workspace_rentals (
    id BIGSERIAL PRIMARY KEY,
    transaction_id BIGINT NOT NULL UNIQUE REFERENCES public.transactions(id) ON DELETE CASCADE,
    user_id BIGINT NOT NULL REFERENCES public.users(id) ON DELETE CASCADE,
    company_agency_name VARCHAR(160) NOT NULL,
    workspace_type VARCHAR(80) NOT NULL,
    rental_duration VARCHAR(60) NOT NULL,
    preferred_start_date DATE NOT NULL,
    estimated_occupants INTEGER NOT NULL CHECK (estimated_occupants >= 1 AND estimated_occupants <= 200),
    special_requirements TEXT NOT NULL DEFAULT '',
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_tx_office_user_id ON public.tx_office_workspace_rentals (user_id);

-- -----------------------------------------------------------------------------
-- 5. Transaction 2: Conference & Meeting Rooms (conference_room_booking)
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.tx_conference_room_bookings (
    id BIGSERIAL PRIMARY KEY,
    transaction_id BIGINT NOT NULL UNIQUE REFERENCES public.transactions(id) ON DELETE CASCADE,
    user_id BIGINT NOT NULL REFERENCES public.users(id) ON DELETE CASCADE,
    organization_name VARCHAR(160) NOT NULL,
    meeting_purpose VARCHAR(200) NOT NULL,
    room_preference VARCHAR(100) NOT NULL,
    booking_date DATE NOT NULL,
    start_time VARCHAR(20) NOT NULL,
    end_time VARCHAR(20) NOT NULL,
    number_of_attendees INTEGER NOT NULL CHECK (number_of_attendees >= 1 AND number_of_attendees <= 300),
    equipment_needed VARCHAR(300) NOT NULL DEFAULT '',
    additional_notes TEXT NOT NULL DEFAULT '',
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_tx_conference_user_id ON public.tx_conference_room_bookings (user_id);
CREATE INDEX IF NOT EXISTS idx_tx_conference_date ON public.tx_conference_room_bookings (booking_date);

-- -----------------------------------------------------------------------------
-- 6. Transaction 3: Atrium Hall Rental (atrium_hall_reservation)
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.tx_atrium_hall_reservations (
    id BIGSERIAL PRIMARY KEY,
    transaction_id BIGINT NOT NULL UNIQUE REFERENCES public.transactions(id) ON DELETE CASCADE,
    user_id BIGINT NOT NULL REFERENCES public.users(id) ON DELETE CASCADE,
    organizer_name VARCHAR(160) NOT NULL,
    event_name VARCHAR(160) NOT NULL,
    event_type VARCHAR(100) NOT NULL,
    requested_hall VARCHAR(150) NOT NULL,
    event_date DATE NOT NULL,
    start_time VARCHAR(20) NOT NULL,
    end_time VARCHAR(20) NOT NULL,
    expected_guests INTEGER NOT NULL CHECK (expected_guests >= 1 AND expected_guests <= 2000),
    equipment_addons VARCHAR(400) NOT NULL DEFAULT '',
    event_description TEXT NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_tx_atrium_user_id ON public.tx_atrium_hall_reservations (user_id);
CREATE INDEX IF NOT EXISTS idx_tx_atrium_date ON public.tx_atrium_hall_reservations (event_date);

-- -----------------------------------------------------------------------------
-- 7. Transaction 4: Tradetown Dalipe Market (tradetown_market_stall)
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.tx_tradetown_market_stalls (
    id BIGSERIAL PRIMARY KEY,
    transaction_id BIGINT NOT NULL UNIQUE REFERENCES public.transactions(id) ON DELETE CASCADE,
    user_id BIGINT NOT NULL REFERENCES public.users(id) ON DELETE CASCADE,
    request_subtype VARCHAR(100) NOT NULL,
    business_name VARCHAR(160) NOT NULL,
    business_commodity_type VARCHAR(150) NOT NULL,
    stall_type_preference VARCHAR(80) NOT NULL,
    preferred_location VARCHAR(150) NOT NULL,
    preferred_stall_number VARCHAR(80) NOT NULL DEFAULT '',
    government_id_number VARCHAR(100) NOT NULL,
    additional_details TEXT NOT NULL DEFAULT '',
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_tx_market_user_id ON public.tx_tradetown_market_stalls (user_id);

-- -----------------------------------------------------------------------------
-- 8. Transaction 5: Business Permit Assistance (business_permit_assistance)
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.tx_business_permit_assistance (
    id BIGSERIAL PRIMARY KEY,
    transaction_id BIGINT NOT NULL UNIQUE REFERENCES public.transactions(id) ON DELETE CASCADE,
    user_id BIGINT NOT NULL REFERENCES public.users(id) ON DELETE CASCADE,
    business_name VARCHAR(160) NOT NULL,
    owner_full_name VARCHAR(150) NOT NULL,
    application_type VARCHAR(60) NOT NULL,
    business_type VARCHAR(120) NOT NULL,
    dti_sec_registration_no VARCHAR(100) NOT NULL DEFAULT '',
    barangay VARCHAR(120) NOT NULL,
    business_address VARCHAR(255) NOT NULL,
    additional_notes TEXT NOT NULL DEFAULT '',
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_tx_permit_user_id ON public.tx_business_permit_assistance (user_id);

-- -----------------------------------------------------------------------------
-- 9. Transaction 6: Economic Programs & Events (economic_program_registration)
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.tx_economic_program_registrations (
    id BIGSERIAL PRIMARY KEY,
    transaction_id BIGINT NOT NULL UNIQUE REFERENCES public.transactions(id) ON DELETE CASCADE,
    user_id BIGINT NOT NULL REFERENCES public.users(id) ON DELETE CASCADE,
    participant_name VARCHAR(150) NOT NULL,
    barangay VARCHAR(120) NOT NULL,
    program_type VARCHAR(120) NOT NULL,
    preferred_schedule VARCHAR(80) NOT NULL,
    employment_status VARCHAR(80) NOT NULL,
    business_interest VARCHAR(200) NOT NULL DEFAULT '',
    special_notes TEXT NOT NULL DEFAULT '',
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_tx_programs_user_id ON public.tx_economic_program_registrations (user_id);

-- -----------------------------------------------------------------------------
-- 10. Transaction Status History
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.transaction_status_history (
    id BIGSERIAL PRIMARY KEY,
    transaction_id BIGINT NOT NULL REFERENCES public.transactions(id) ON DELETE CASCADE,
    user_id BIGINT NOT NULL REFERENCES public.users(id) ON DELETE CASCADE,
    from_status VARCHAR(30),
    to_status VARCHAR(30) NOT NULL,
    remarks TEXT NOT NULL DEFAULT '',
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_tx_status_history_tx_id ON public.transaction_status_history (transaction_id);

-- -----------------------------------------------------------------------------
-- 11. Email Notification Logs (PHPMailer Audit Trail)
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.email_notification_logs (
    id BIGSERIAL PRIMARY KEY,
    transaction_id BIGINT NOT NULL REFERENCES public.transactions(id) ON DELETE CASCADE,
    user_id BIGINT NOT NULL REFERENCES public.users(id) ON DELETE CASCADE,
    recipient_email VARCHAR(180) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    status VARCHAR(30) NOT NULL CHECK (status IN ('sent', 'failed', 'skipped')),
    error_message TEXT NOT NULL DEFAULT '',
    sent_at TIMESTAMPTZ,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_email_logs_tx_id ON public.email_notification_logs (transaction_id);
CREATE INDEX IF NOT EXISTS idx_email_logs_user_id ON public.email_notification_logs (user_id);

-- -----------------------------------------------------------------------------
-- 12. Contact Inquiries
-- -----------------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS public.contact_messages (
    id BIGSERIAL PRIMARY KEY,
    user_id BIGINT REFERENCES public.users(id) ON DELETE SET NULL,
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(180) NOT NULL,
    subject VARCHAR(200) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE INDEX IF NOT EXISTS idx_contact_messages_user_id ON public.contact_messages (user_id);

-- -----------------------------------------------------------------------------
-- 13. Updated_at Trigger
-- -----------------------------------------------------------------------------
CREATE OR REPLACE FUNCTION public.set_updated_at()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = NOW();
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

DROP TRIGGER IF EXISTS trg_users_updated_at ON public.users;
CREATE TRIGGER trg_users_updated_at
    BEFORE UPDATE ON public.users
    FOR EACH ROW EXECUTE FUNCTION public.set_updated_at();

DROP TRIGGER IF EXISTS trg_transactions_updated_at ON public.transactions;
CREATE TRIGGER trg_transactions_updated_at
    BEFORE UPDATE ON public.transactions
    FOR EACH ROW EXECUTE FUNCTION public.set_updated_at();
