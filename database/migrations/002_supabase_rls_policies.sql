-- =============================================================================
-- MyMEEDO: An Integrated Web-Based Information and Transaction Management System
-- Migration 002: Supabase Row Level Security (RLS) Policies
-- =============================================================================

-- Helper function reading the authenticated user ID set by the PHP backend
-- via `SELECT set_config('app.current_user_id', $1, true)` inside transactions.
CREATE OR REPLACE FUNCTION public.mymeedo_current_user_id()
RETURNS BIGINT AS $$
DECLARE
    raw_val TEXT;
BEGIN
    raw_val := current_setting('app.current_user_id', true);
    IF raw_val IS NULL OR raw_val = '' THEN
        RETURN NULL;
    END IF;
    RETURN raw_val::BIGINT;
EXCEPTION
    WHEN OTHERS THEN
        RETURN NULL;
END;
$$ LANGUAGE plpgsql STABLE;

-- Revoke public PostgREST anon/authenticated direct access to protect private data
REVOKE ALL ON ALL TABLES IN SCHEMA public FROM anon;
REVOKE ALL ON ALL SEQUENCES IN SCHEMA public FROM anon;

-- Enable Row Level Security on every application table
ALTER TABLE public.users ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.user_sessions ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.transactions ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.tx_office_workspace_rentals ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.tx_conference_room_bookings ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.tx_atrium_hall_reservations ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.tx_tradetown_market_stalls ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.tx_business_permit_assistance ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.tx_economic_program_registrations ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.transaction_status_history ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.email_notification_logs ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.contact_messages ENABLE ROW LEVEL SECURITY;

-- -----------------------------------------------------------------------------
-- Users Policies
-- -----------------------------------------------------------------------------
DROP POLICY IF EXISTS users_select_own ON public.users;
CREATE POLICY users_select_own ON public.users
    FOR SELECT
    USING (id = public.mymeedo_current_user_id());

DROP POLICY IF EXISTS users_update_own ON public.users;
CREATE POLICY users_update_own ON public.users
    FOR UPDATE
    USING (id = public.mymeedo_current_user_id())
    WITH CHECK (id = public.mymeedo_current_user_id());

-- -----------------------------------------------------------------------------
-- User Sessions Policies
-- -----------------------------------------------------------------------------
DROP POLICY IF EXISTS user_sessions_own ON public.user_sessions;
CREATE POLICY user_sessions_own ON public.user_sessions
    FOR ALL
    USING (user_id = public.mymeedo_current_user_id())
    WITH CHECK (user_id = public.mymeedo_current_user_id());

-- -----------------------------------------------------------------------------
-- Master Transactions Policies
-- -----------------------------------------------------------------------------
DROP POLICY IF EXISTS transactions_select_own ON public.transactions;
CREATE POLICY transactions_select_own ON public.transactions
    FOR SELECT
    USING (user_id = public.mymeedo_current_user_id());

DROP POLICY IF EXISTS transactions_insert_own ON public.transactions;
CREATE POLICY transactions_insert_own ON public.transactions
    FOR INSERT
    WITH CHECK (user_id = public.mymeedo_current_user_id());

DROP POLICY IF EXISTS transactions_update_own ON public.transactions;
CREATE POLICY transactions_update_own ON public.transactions
    FOR UPDATE
    USING (user_id = public.mymeedo_current_user_id())
    WITH CHECK (user_id = public.mymeedo_current_user_id());

-- -----------------------------------------------------------------------------
-- 6 Transaction Detail Tables Policies (Strict Owner Isolation)
-- -----------------------------------------------------------------------------
DROP POLICY IF EXISTS tx_office_own ON public.tx_office_workspace_rentals;
CREATE POLICY tx_office_own ON public.tx_office_workspace_rentals
    FOR ALL
    USING (user_id = public.mymeedo_current_user_id())
    WITH CHECK (user_id = public.mymeedo_current_user_id());

DROP POLICY IF EXISTS tx_conference_own ON public.tx_conference_room_bookings;
CREATE POLICY tx_conference_own ON public.tx_conference_room_bookings
    FOR ALL
    USING (user_id = public.mymeedo_current_user_id())
    WITH CHECK (user_id = public.mymeedo_current_user_id());

DROP POLICY IF EXISTS tx_atrium_own ON public.tx_atrium_hall_reservations;
CREATE POLICY tx_atrium_own ON public.tx_atrium_hall_reservations
    FOR ALL
    USING (user_id = public.mymeedo_current_user_id())
    WITH CHECK (user_id = public.mymeedo_current_user_id());

DROP POLICY IF EXISTS tx_market_own ON public.tx_tradetown_market_stalls;
CREATE POLICY tx_market_own ON public.tx_tradetown_market_stalls
    FOR ALL
    USING (user_id = public.mymeedo_current_user_id())
    WITH CHECK (user_id = public.mymeedo_current_user_id());

DROP POLICY IF EXISTS tx_permit_own ON public.tx_business_permit_assistance;
CREATE POLICY tx_permit_own ON public.tx_business_permit_assistance
    FOR ALL
    USING (user_id = public.mymeedo_current_user_id())
    WITH CHECK (user_id = public.mymeedo_current_user_id());

DROP POLICY IF EXISTS tx_programs_own ON public.tx_economic_program_registrations;
CREATE POLICY tx_programs_own ON public.tx_economic_program_registrations
    FOR ALL
    USING (user_id = public.mymeedo_current_user_id())
    WITH CHECK (user_id = public.mymeedo_current_user_id());

-- -----------------------------------------------------------------------------
-- Status History, Email Logs & Contact Messages Policies
-- -----------------------------------------------------------------------------
DROP POLICY IF EXISTS tx_status_history_own ON public.transaction_status_history;
CREATE POLICY tx_status_history_own ON public.transaction_status_history
    FOR ALL
    USING (user_id = public.mymeedo_current_user_id())
    WITH CHECK (user_id = public.mymeedo_current_user_id());

DROP POLICY IF EXISTS email_logs_own ON public.email_notification_logs;
CREATE POLICY email_logs_own ON public.email_notification_logs
    FOR ALL
    USING (user_id = public.mymeedo_current_user_id())
    WITH CHECK (user_id = public.mymeedo_current_user_id());

DROP POLICY IF EXISTS contact_messages_own ON public.contact_messages;
CREATE POLICY contact_messages_own ON public.contact_messages
    FOR ALL
    USING (user_id = public.mymeedo_current_user_id())
    WITH CHECK (user_id = public.mymeedo_current_user_id());
