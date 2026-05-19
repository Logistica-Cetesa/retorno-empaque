-- ============================================================
-- migration_v7_must_change_password.sql
-- ============================================================
ALTER TABLE usuarios
    ADD COLUMN IF NOT EXISTS must_change_password TINYINT(1) NOT NULL DEFAULT 0 AFTER foto;
