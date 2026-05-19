-- migration_v4_usuario_solicitud.sql
-- Adds tracking of the user who created a collection request

USE gaia_db;

ALTER TABLE solicitudes_recoleccion 
    ADD COLUMN usuario_id INT UNSIGNED NULL AFTER foto_lado,
    ADD CONSTRAINT fk_sol_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL;
