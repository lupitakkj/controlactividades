-- RIJAYA / CL-P1 — Proyectos privados de CutList
-- ESTADO: PREPARADO Y REVISADO ESTATICAMENTE; NO EJECUTADO.
-- No declarar listo para produccion sin comprobar version, esquema y permisos.
-- Destino: base seleccionada MANUALMENTE en phpMyAdmin. No incluye USE.
-- No ejecutar sobre checador_final ni produccion desde Codex.
--
-- ORDEN MANUAL:
-- 1. Respaldar la base y verificar que el respaldo es recuperable.
-- 2. Ejecutar SOLO la seccion A del archivo *_verificacion.sql.
--    Confirmar base/version, InnoDB y ausencia de LAS TRES tablas destino.
--    Comparar tipos efectivos de users.id y materiales.id con el contrato.
-- 3. Solo tras revision/autorizacion, ejecutar este archivo en phpMyAdmin.
-- 4. Ejecutar la seccion B del archivo *_verificacion.sql.
-- 5. Publicar la integracion de proyectos solo despues de verificar el esquema.
--
-- PRECAUCIONES:
-- CREATE TABLE produce commits implicitos: NO hay rollback atomico del DDL.
-- No se usa IF NOT EXISTS para no ocultar colisiones de tablas/esquemas.
-- Si alguna sentencia falla, detenerse y revisar lo creado; no borrar tablas
-- ni repetir el archivo completo sin comprobar el estado parcial.
-- No altera ni copia piezas, hojas, materiales o usuarios existentes.
-- No hay FK a users: su tipo efectivo no ha sido inspeccionado en destino.
-- Laravel debe obtener usuario_id de la sesion y controlar su existencia.
-- Evaluar FK a users solo despues de confirmar estructura y politica de baja.
-- material_id es referencia opcional SIN FK; nombre/espesor se conservan como
-- instantanea para que renombrar/eliminar catalogo no cambie lo guardado.
-- Las FK internas nuevas usan RESTRICT, nunca borrado en cascada.
-- CHECK es defensa adicional: MySQL anterior a 8.0.16 puede ignorarlo.
-- Validacion Laravel obligatoria siempre. DDL propuesto para MariaDB10.4 /
-- MySQL5.7+ con InnoDB y utf8mb4_unicode_ci, por comprobar en destino.
--
-- REVERSION: no se proporciona DROP TABLE automatico. Antes de retirar una
-- integracion, respaldar proyectos y revisar dependencias. Eliminar tablas
-- con proyectos guardados causaria perdida de datos y exige autorizacion.

CREATE TABLE `cutlist_proyectos` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `usuario_id` BIGINT UNSIGNED NOT NULL,
    `nombre` VARCHAR(150) NOT NULL,
    `descripcion` TEXT NULL,
    `configuracion` LONGTEXT COLLATE utf8mb4_bin NOT NULL,
    `version` INT UNSIGNED NOT NULL DEFAULT 1,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_cutlist_proyectos_usuario_actualizado` (`usuario_id`, `updated_at`, `id`),
    KEY `idx_cutlist_proyectos_actualizado` (`updated_at`, `id`),
    CONSTRAINT `chk_cutlist_proyectos_usuario` CHECK (`usuario_id` > 0),
    CONSTRAINT `chk_cutlist_proyectos_version` CHECK (`version` > 0),
    CONSTRAINT `chk_cutlist_proyectos_nombre` CHECK (CHAR_LENGTH(TRIM(`nombre`)) > 0),
    CONSTRAINT `chk_cutlist_proyectos_config_json` CHECK (JSON_VALID(`configuracion`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cutlist_proyecto_piezas` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `proyecto_id` BIGINT UNSIGNED NOT NULL,
    `clave_local` INT UNSIGNED NOT NULL,
    `largo` DECIMAL(12,2) NOT NULL,
    `ancho` DECIMAL(12,2) NOT NULL,
    `cantidad` INT UNSIGNED NOT NULL,
    `material_id` BIGINT UNSIGNED NULL,
    `material_nombre` VARCHAR(150) NOT NULL,
    `material_espesor` DECIMAL(12,4) NULL,
    `etiqueta` VARCHAR(150) NULL,
    `direccion_grano` VARCHAR(20) NOT NULL,
    `permitir_rotacion` TINYINT UNSIGNED NOT NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_cutlist_proyecto_piezas_clave` (`proyecto_id`, `clave_local`),
    CONSTRAINT `fk_cutlist_proyecto_piezas_proyecto`
        FOREIGN KEY (`proyecto_id`) REFERENCES `cutlist_proyectos` (`id`)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT `chk_cutlist_proyecto_piezas_clave` CHECK (`clave_local` > 0),
    CONSTRAINT `chk_cutlist_proyecto_piezas_dimensiones` CHECK (`largo` > 0 AND `ancho` > 0),
    CONSTRAINT `chk_cutlist_proyecto_piezas_cantidad` CHECK (`cantidad` > 0),
    CONSTRAINT `chk_cutlist_proyecto_piezas_grano`
        CHECK (`direccion_grano` IN ('horizontal', 'vertical', 'indiferente')),
    CONSTRAINT `chk_cutlist_proyecto_piezas_rotacion` CHECK (`permitir_rotacion` IN (0, 1)),
    CONSTRAINT `chk_cutlist_proyecto_piezas_material` CHECK (CHAR_LENGTH(TRIM(`material_nombre`)) > 0),
    CONSTRAINT `chk_cutlist_proyecto_piezas_espesor`
        CHECK (`material_espesor` IS NULL OR `material_espesor` > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cutlist_proyecto_hojas` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `proyecto_id` BIGINT UNSIGNED NOT NULL,
    `clave_local` INT UNSIGNED NOT NULL,
    `largo` DECIMAL(12,2) NOT NULL,
    `ancho` DECIMAL(12,2) NOT NULL,
    `cantidad` INT UNSIGNED NOT NULL,
    `material_id` BIGINT UNSIGNED NULL,
    `material_nombre` VARCHAR(150) NOT NULL,
    `material_espesor` DECIMAL(12,4) NULL,
    `etiqueta` VARCHAR(150) NULL,
    `peso_valor` DECIMAL(16,6) NULL,
    `peso_unidad` VARCHAR(10) NULL,
    `created_at` TIMESTAMP NULL DEFAULT NULL,
    `updated_at` TIMESTAMP NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_cutlist_proyecto_hojas_clave` (`proyecto_id`, `clave_local`),
    CONSTRAINT `fk_cutlist_proyecto_hojas_proyecto`
        FOREIGN KEY (`proyecto_id`) REFERENCES `cutlist_proyectos` (`id`)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT `chk_cutlist_proyecto_hojas_clave` CHECK (`clave_local` > 0),
    CONSTRAINT `chk_cutlist_proyecto_hojas_dimensiones` CHECK (`largo` > 0 AND `ancho` > 0),
    CONSTRAINT `chk_cutlist_proyecto_hojas_cantidad` CHECK (`cantidad` > 0),
    CONSTRAINT `chk_cutlist_proyecto_hojas_material` CHECK (CHAR_LENGTH(TRIM(`material_nombre`)) > 0),
    CONSTRAINT `chk_cutlist_proyecto_hojas_espesor`
        CHECK (`material_espesor` IS NULL OR `material_espesor` > 0),
    CONSTRAINT `chk_cutlist_proyecto_hojas_peso`
        CHECK ((`peso_valor` IS NULL AND `peso_unidad` IS NULL)
            OR (`peso_valor` IS NOT NULL AND `peso_unidad` IS NOT NULL
                AND `peso_valor` > 0 AND `peso_unidad` IN ('kg_hoja', 'kg_m2')))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
