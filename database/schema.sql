-- ================================================================
-- Sistema Cuadro de Flagrancia
-- Base de datos: fiscalia_flagrancia_1  |  Charset: utf8mb4
-- Ejecutar en phpMyAdmin o consola MySQL
-- ================================================================

CREATE DATABASE IF NOT EXISTS fiscalia_flagrancia_1
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE fiscalia_flagrancia_1;

-- ----------------------------------------------------------------
-- USUARIOS
-- ----------------------------------------------------------------
CREATE TABLE IF NOT EXISTS usuarios (
    id      INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) NOT NULL UNIQUE,
    clave   VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------
-- CARPETAS  (recrear desde cero con nuevo esquema)
-- ----------------------------------------------------------------
DROP TABLE IF EXISTS carpetas;

CREATE TABLE carpetas (
    id                      INT AUTO_INCREMENT PRIMARY KEY,

    -- Identificación
    nro_carpeta             VARCHAR(150)  NOT NULL,
    fiscal_responsable      VARCHAR(250)  NOT NULL,
    fiscalia                ENUM('1 FISCALIA','2 FISCALIA','3 FISCALIA','4 FISCALIA') NOT NULL,
    despacho                ENUM('1 D','2 D','3 D','4 D') NOT NULL,

    -- Fecha dividida en 3 campos
    fecha_dia               TINYINT  UNSIGNED NOT NULL,
    fecha_mes               TINYINT  UNSIGNED NOT NULL,
    fecha_anio              SMALLINT UNSIGNED NOT NULL,

    -- Delito y proceso
    delito                  TEXT NOT NULL,
    proceso_inmediato       ENUM('ARCHIVADO','NO ARCHIVADO') NOT NULL,

    -- Formalización (siempre disponible)
    formalizacion           TEXT NULL,

    -- Prisión Preventiva (solo si NO ARCHIVADO)
    prision_fundado_plazo   VARCHAR(200) DEFAULT NULL,
    prision_infundado       VARCHAR(200) DEFAULT NULL,

    -- Comparecencia (solo si NO ARCHIVADO)
    comparecencia_fundado   VARCHAR(200) DEFAULT NULL,
    comparecencia_infundado VARCHAR(200) DEFAULT NULL,

    -- Sentencia (solo si NO ARCHIVADO)
    sentencia_efectiva      VARCHAR(200) DEFAULT NULL,
    sentencia_suspendida    VARCHAR(200) DEFAULT NULL,

    -- Timestamps
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    -- Constraint: si ARCHIVADO -> los 6 campos condicionales deben ser NULL
    -- (Enforced en MySQL 8.0.16+; en versiones anteriores se valida en PHP)
    CONSTRAINT chk_archivado_bloques CHECK (
        proceso_inmediato = 'NO ARCHIVADO'
        OR (
            prision_fundado_plazo   IS NULL AND
            prision_infundado       IS NULL AND
            comparecencia_fundado   IS NULL AND
            comparecencia_infundado IS NULL AND
            sentencia_efectiva      IS NULL AND
            sentencia_suspendida    IS NULL
        )
    )

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ----------------------------------------------------------------
-- INDICES
-- ----------------------------------------------------------------
CREATE INDEX idx_fiscalia  ON carpetas(fiscalia);
CREATE INDEX idx_despacho  ON carpetas(despacho);
CREATE INDEX idx_proceso   ON carpetas(proceso_inmediato);
CREATE INDEX idx_fecha     ON carpetas(fecha_anio, fecha_mes);

-- ================================================================
-- NOTA: Para crear el usuario admin, visita http://localhost/flagrancia/public/seed.php
-- (solo la primera vez, luego eliminar ese archivo)
-- ================================================================
