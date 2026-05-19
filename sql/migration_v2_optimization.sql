-- migration_v2_optimization.sql
-- Adds fields for route optimization (time windows, capacity)

USE gaia_db;

-- 1. Updates to solicitudes_recoleccion
ALTER TABLE solicitudes_recoleccion
    ADD COLUMN ventana_inicio TIME DEFAULT '08:00:00' AFTER observaciones,
    ADD COLUMN ventana_fin    TIME DEFAULT '17:00:00' AFTER ventana_inicio,
    ADD COLUMN peso_kg        DECIMAL(10,2) DEFAULT NULL AFTER ventana_fin,
    ADD COLUMN volumen_m3    DECIMAL(10,2) DEFAULT NULL AFTER peso_kg;

-- 2. Updates to vehiculos
ALTER TABLE vehiculos
    ADD COLUMN capacidad_kg       DECIMAL(10,2) DEFAULT 0.00 AFTER capacidad,
    ADD COLUMN capacidad_volumen  DECIMAL(10,2) DEFAULT 0.00 AFTER capacidad_kg;

-- 3. Updates to seed data for testing
UPDATE vehiculos SET capacidad_kg = 5000, capacidad_volumen = 20 WHERE placa = 'TEC-123';
UPDATE vehiculos SET capacidad_kg = 1000, capacidad_volumen = 5 WHERE placa = 'XYZ-456';

UPDATE solicitudes_recoleccion SET 
    ventana_inicio = '08:00:00', 
    ventana_fin = '12:00:00', 
    peso_kg = 600, 
    volumen_m3 = 2.5 
WHERE id = 1;

UPDATE solicitudes_recoleccion SET 
    ventana_inicio = '14:00:00', 
    ventana_fin = '18:00:00', 
    peso_kg = 400, 
    volumen_m3 = 1.8 
WHERE id = 2;
