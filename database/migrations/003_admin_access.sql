-- =============================================================================
-- MyMEEDO Migration 003: Admin Portal Access and Administrative RLS Policies
-- Apply after 001_initial_schema.sql and 002_supabase_rls_policies.sql.
-- =============================================================================

-- The app sets app.current_user_id from its signed, database-backed session.
-- SECURITY DEFINER avoids recursive users-table RLS checks in this helper.
CREATE OR REPLACE FUNCTION public.mymeedo_is_admin()
RETURNS BOOLEAN
LANGUAGE sql
STABLE
SECURITY DEFINER
SET search_path = public, pg_temp
AS $$
    SELECT EXISTS (
        SELECT 1
        FROM public.users AS actor
        WHERE actor.id = public.mymeedo_current_user_id()
          AND actor.role = 'admin'
          AND actor.is_active IS TRUE
    );
$$;

REVOKE ALL ON FUNCTION public.mymeedo_is_admin() FROM PUBLIC;
GRANT EXECUTE ON FUNCTION public.mymeedo_is_admin() TO PUBLIC;

-- Preserve the original owner policies and add a separate admin policy.
DROP POLICY IF EXISTS users_select_admin ON public.users;
CREATE POLICY users_select_admin ON public.users
    FOR SELECT
    USING (public.mymeedo_is_admin());

-- Admins can manage citizen/staff accounts, but cannot promote another account
-- to admin, edit an existing admin, or change their own account from this screen.
DROP POLICY IF EXISTS users_update_admin ON public.users;
CREATE POLICY users_update_admin ON public.users
    FOR UPDATE
    USING (public.mymeedo_is_admin() AND role <> 'admin')
    WITH CHECK (public.mymeedo_is_admin() AND role IN ('citizen', 'staff'));

DROP POLICY IF EXISTS transactions_select_admin ON public.transactions;
CREATE POLICY transactions_select_admin ON public.transactions
    FOR SELECT
    USING (public.mymeedo_is_admin());

DROP POLICY IF EXISTS transactions_update_admin ON public.transactions;
CREATE POLICY transactions_update_admin ON public.transactions
    FOR UPDATE
    USING (public.mymeedo_is_admin())
    WITH CHECK (public.mymeedo_is_admin());

-- Admin read access to service-specific detail records.
DROP POLICY IF EXISTS tx_office_select_admin ON public.tx_office_workspace_rentals;
CREATE POLICY tx_office_select_admin ON public.tx_office_workspace_rentals
    FOR SELECT USING (public.mymeedo_is_admin());

DROP POLICY IF EXISTS tx_conference_select_admin ON public.tx_conference_room_bookings;
CREATE POLICY tx_conference_select_admin ON public.tx_conference_room_bookings
    FOR SELECT USING (public.mymeedo_is_admin());

DROP POLICY IF EXISTS tx_atrium_select_admin ON public.tx_atrium_hall_reservations;
CREATE POLICY tx_atrium_select_admin ON public.tx_atrium_hall_reservations
    FOR SELECT USING (public.mymeedo_is_admin());

DROP POLICY IF EXISTS tx_market_select_admin ON public.tx_tradetown_market_stalls;
CREATE POLICY tx_market_select_admin ON public.tx_tradetown_market_stalls
    FOR SELECT USING (public.mymeedo_is_admin());

DROP POLICY IF EXISTS tx_permit_select_admin ON public.tx_business_permit_assistance;
CREATE POLICY tx_permit_select_admin ON public.tx_business_permit_assistance
    FOR SELECT USING (public.mymeedo_is_admin());

DROP POLICY IF EXISTS tx_programs_select_admin ON public.tx_economic_program_registrations;
CREATE POLICY tx_programs_select_admin ON public.tx_economic_program_registrations
    FOR SELECT USING (public.mymeedo_is_admin());

DROP POLICY IF EXISTS tx_history_select_admin ON public.transaction_status_history;
CREATE POLICY tx_history_select_admin ON public.transaction_status_history
    FOR SELECT USING (public.mymeedo_is_admin());

DROP POLICY IF EXISTS tx_history_insert_admin ON public.transaction_status_history;
CREATE POLICY tx_history_insert_admin ON public.transaction_status_history
    FOR INSERT WITH CHECK (public.mymeedo_is_admin());

DROP POLICY IF EXISTS email_logs_select_admin ON public.email_notification_logs;
CREATE POLICY email_logs_select_admin ON public.email_notification_logs
    FOR SELECT USING (public.mymeedo_is_admin());

DROP POLICY IF EXISTS contact_messages_select_admin ON public.contact_messages;
CREATE POLICY contact_messages_select_admin ON public.contact_messages
    FOR SELECT USING (public.mymeedo_is_admin());

-- Record which administrator performed status changes while keeping the
-- original user_id column tied to the transaction owner for applicant history.
ALTER TABLE public.transaction_status_history
    ADD COLUMN IF NOT EXISTS changed_by_user_id BIGINT
    REFERENCES public.users(id) ON DELETE SET NULL;

CREATE INDEX IF NOT EXISTS idx_tx_status_changed_by
    ON public.transaction_status_history (changed_by_user_id);

-- Bootstrap an administrator using Supabase SQL Editor after creating a normal
-- account. Replace the email with the exact email of your existing account:
-- UPDATE public.users SET role = 'admin' WHERE LOWER(email) = LOWER('<ADMIN_EMAIL>');
