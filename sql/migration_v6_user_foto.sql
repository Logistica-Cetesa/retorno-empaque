-- ============================================================
-- migration_v6_user_foto.sql  –  Add foto column to usuarios
-- ============================================================
ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS foto VARCHAR(250) NULL AFTER nombre;
