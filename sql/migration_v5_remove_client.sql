-- migration_v5_remove_client.sql
-- Removes the 'cliente' demo user and strictly enforces the 3 requested roles

USE gaia_db;

-- 1. Add 'comercial' to the ENUM so we can transition data
ALTER TABLE usuarios MODIFY COLUMN rol ENUM('admin', 'logistica', 'cliente', 'comercial') NOT NULL;

-- 2. Migrate existing 'cliente' users to 'comercial'
UPDATE usuarios SET rol = 'comercial' WHERE rol = 'cliente';

-- 3. Remove 'cliente' from the ENUM to strictly allow only the final 3 roles
ALTER TABLE usuarios MODIFY COLUMN rol ENUM('admin', 'logistica', 'comercial') NOT NULL;
