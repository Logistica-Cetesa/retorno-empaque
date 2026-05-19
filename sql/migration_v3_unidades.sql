-- migration_v3_unidades.sql
-- Crea la tabla de unidades operativas (Plantas/Cedis)

USE gaia_db;

CREATE TABLE IF NOT EXISTS unidades_operativas (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    codigo      VARCHAR(30)  NOT NULL UNIQUE,
    nombre      VARCHAR(100) NOT NULL,
    tipo        ENUM('Planta', 'Cedi') NOT NULL,
    direccion   VARCHAR(250),
    lat         DECIMAL(10,7),
    lng         DECIMAL(10,7),
    activo      TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_codigo (codigo),
    INDEX idx_activo (activo)
) ENGINE=InnoDB;

-- Datos iniciales (opcional)
INSERT IGNORE INTO unidades_operativas (codigo, nombre, tipo, direccion, lat, lng) VALUES
('PLANTA-01', 'Planta Central', 'Planta', 'Zona Industrial Bogotá', 4.6097, -74.0817);
