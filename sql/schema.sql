-- =============================================================
-- RETORNO DE MATERIAL DE EMPAQUE – Schema MySQL 8+
-- =============================================================
CREATE DATABASE IF NOT EXISTS retorno_empaque
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE retorno_empaque;

-- -----------------------------------------------------------
-- CLIENTES
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS clientes (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nit         VARCHAR(20)  NOT NULL UNIQUE,
    razon_social VARCHAR(150) NOT NULL,
    email       VARCHAR(120) NOT NULL,
    telefono    VARCHAR(20),
    ciudad      VARCHAR(80),
    activo      TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_nit (nit),
    INDEX idx_activo (activo)
) ENGINE=InnoDB;

-- -----------------------------------------------------------
-- OBRAS
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS obras (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cliente_id  INT UNSIGNED NOT NULL,
    codigo      VARCHAR(30)  NOT NULL UNIQUE,
    nombre      VARCHAR(150) NOT NULL,
    direccion   VARCHAR(250),
    ciudad      VARCHAR(80),
    lat         DECIMAL(10,7),
    lng         DECIMAL(10,7),
    activa      TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_obra_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE RESTRICT,
    INDEX idx_cliente (cliente_id),
    INDEX idx_codigo (codigo),
    INDEX idx_activa (activa)
) ENGINE=InnoDB;

-- -----------------------------------------------------------
-- VEHICULOS
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS vehiculos (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    placa       VARCHAR(10)  NOT NULL UNIQUE,
    tipo        VARCHAR(60),
    capacidad   INT UNSIGNED COMMENT 'sacos aprox',
    activo      TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_placa (placa),
    INDEX idx_activo (activo)
) ENGINE=InnoDB;

-- -----------------------------------------------------------
-- USUARIOS
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS usuarios (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre      VARCHAR(100) NOT NULL,
    email       VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    rol         ENUM('admin','logistica','comercial') NOT NULL,
    cliente_id  INT UNSIGNED NULL COMMENT 'solo si rol=cliente',
    activo      TINYINT(1)   NOT NULL DEFAULT 1,
    created_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_usuario_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id) ON DELETE SET NULL,
    INDEX idx_email (email),
    INDEX idx_rol (rol)
) ENGINE=InnoDB;

-- -----------------------------------------------------------
-- SOLICITUDES DE RECOLECCION
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS solicitudes_recoleccion (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cliente_id      INT UNSIGNED NOT NULL,
    obra_id         INT UNSIGNED NOT NULL,
    cantidad_sacos  INT UNSIGNED NOT NULL,
    contacto_nombre VARCHAR(100),
    contacto_tel    VARCHAR(20)  NOT NULL,
    foto_frente     VARCHAR(250) NOT NULL COMMENT 'ruta relativa a /uploads/',
    foto_lado       VARCHAR(250) NOT NULL COMMENT 'ruta relativa a /uploads/',
    usuario_id      INT UNSIGNED NULL,
    estado          ENUM('PENDIENTE','PROGRAMADA','RECOLECTADA','CANCELADA') NOT NULL DEFAULT 'PENDIENTE',
    observaciones   TEXT,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_sol_cliente FOREIGN KEY (cliente_id) REFERENCES clientes(id),
    CONSTRAINT fk_sol_obra    FOREIGN KEY (obra_id)    REFERENCES obras(id),
    CONSTRAINT fk_sol_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    INDEX idx_sol_cliente (cliente_id),
    INDEX idx_sol_obra    (obra_id),
    INDEX idx_sol_estado  (estado),
    INDEX idx_sol_created (created_at)
) ENGINE=InnoDB;

-- -----------------------------------------------------------
-- PROGRAMACIONES DE RECOLECCION
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS programaciones_recoleccion (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    solicitud_id    INT UNSIGNED NOT NULL UNIQUE COMMENT 'Una solicitud → una programación activa',
    vehiculo_id     INT UNSIGNED NOT NULL,
    fecha_programada DATE         NOT NULL,
    observaciones   TEXT,
    usuario_programa INT UNSIGNED NOT NULL COMMENT 'FK a usuarios.id',
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_prog_solicitud FOREIGN KEY (solicitud_id)    REFERENCES solicitudes_recoleccion(id),
    CONSTRAINT fk_prog_vehiculo  FOREIGN KEY (vehiculo_id)     REFERENCES vehiculos(id),
    CONSTRAINT fk_prog_usuario   FOREIGN KEY (usuario_programa) REFERENCES usuarios(id),
    INDEX idx_prog_fecha (fecha_programada),
    INDEX idx_prog_vehiculo (vehiculo_id)
) ENGINE=InnoDB;

-- =============================================================
-- DATOS SEMILLA
-- =============================================================

-- Clientes demo
INSERT INTO clientes (nit, razon_social, email, telefono, ciudad) VALUES
('860001234-5', 'Constructora Demo S.A.S', 'cliente@demo.co', '6015551234', 'Bogotá'),
('900987654-1', 'Obras y Cimientos Ltda',  'obras@cimientos.co', '6045559876', 'Medellín');

-- Obras demo (coordenadas dentro de Colombia)
INSERT INTO obras (cliente_id, codigo, nombre, direccion, ciudad, lat, lng) VALUES
(1, 'OBR-001', 'Edificio Central Bogotá',  'Cra 7 # 32-10', 'Bogotá',   4.6520, -74.0680),
(1, 'OBR-002', 'Urbanización El Prado',    'Cll 80 # 45-20', 'Bogotá',  4.6800, -74.0470),
(2, 'OBR-003', 'Torre Norte Medellín',     'Av El Poblado', 'Medellín', 6.2086, -75.5743);

-- Vehículos demo
INSERT INTO vehiculos (placa, tipo, capacidad) VALUES
('TEC-123', 'Camión 2 ejes',  500),
('XYZ-456', 'Camioneta 4x4',  150);

-- Usuarios (passwords: Admin1234 / Log12345 / Cliente1)
INSERT INTO usuarios (nombre, email, password_hash, rol, cliente_id) VALUES
('Administrador', 'admin@retorno.co',
 '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- Admin1234
 'admin', NULL),
('Gestor Logística', 'logistica@retorno.co',
 '$2y$12$7J4zBqiOPpLBNfNg3XVSJ.OZdM1E9JpVJxBmJT4zVsNPf9VqDsYK', -- Log12345
 'logistica', NULL);

-- Solicitudes demo
INSERT INTO solicitudes_recoleccion
    (cliente_id, obra_id, cantidad_sacos, contacto_nombre, contacto_tel, foto_frente, foto_lado, estado)
VALUES
(1, 1, 120, 'Juan Pérez',    '3001234567', 'demo/frente1.jpg', 'demo/lado1.jpg', 'PENDIENTE'),
(1, 2,  80, 'María García',  '3109876543', 'demo/frente2.jpg', 'demo/lado2.jpg', 'PENDIENTE');
