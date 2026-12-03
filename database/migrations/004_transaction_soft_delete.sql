-- =============================================================================
-- MyMEEDO Migration 004: Retained Transaction Deletion / Soft Delete
-- Apply after migrations 001, 002, and 003.
-- =============================================================================

ALTER TABLE public.transactions
    ADD COLUMN IF NOT EXISTS deleted_at TIMESTAMPTZ NULL,
    ADD COLUMN IF NOT EXISTS deleted_by_user_id BIGINT NULL
        REFERENCES public.users(id) ON DELETE SET NULL;

CREATE INDEX IF NOT EXISTS idx_transactions_active_submitted
    ON public.transactions (submitted_at DESC)
    WHERE deleted_at IS NULL;

COMMENT ON COLUMN public.transactions.deleted_at IS
    'Soft-delete timestamp. Underlying transaction and audit records are retained.';
COMMENT ON COLUMN public.transactions.deleted_by_user_id IS
    'Authenticated customer or administrator who removed the transaction from active views.';
