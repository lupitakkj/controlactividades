-- RIJAYA / CL-P1 — Comprobaciones de SOLO LECTURA para phpMyAdmin.
-- ESTADO: PREPARADO, NO EJECUTADO. No cambia ningun dato ni esquema.
-- No contiene credenciales ni selecciona una base automaticamente.
-- Ejecutar A antes de aplicar. Ejecutar B SOLO despues de crear las tablas.
-- Si no se conoce el destino/estructura, no considerar SQL listo para aplicar.

-- ======================================================================
-- A. ANTES DE APLICAR: seleccionar manualmente la base correcta.
-- ======================================================================
SELECT DATABASE() AS base_seleccionada, VERSION() AS version_servidor;
SHOW ENGINES;

-- Antes de aplicar deben existir CERO tablas con estos nombres.
SELECT TABLE_NAME, ENGINE, TABLE_COLLATION
FROM INFORMATION_SCHEMA.TABLES
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME IN ('cutlist_proyectos', 'cutlist_proyecto_piezas', 'cutlist_proyecto_hojas')
ORDER BY TABLE_NAME;

-- Comparar con esquema propuesto: no se ha supuesto FK hacia estas tablas.
SELECT TABLE_NAME, COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_KEY, COLLATION_NAME
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME IN ('users', 'materiales') AND COLUMN_NAME = 'id'
ORDER BY TABLE_NAME;

-- Las filas heredadas no se copian, asignan ni actualizan por este slice.
-- Registrar los totales para comparar despues, en ventana sin otras escrituras.
SELECT 'piezas' AS tabla_heredada, COUNT(*) AS filas FROM `piezas`
UNION ALL SELECT 'hojas', COUNT(*) FROM `hojas`;

-- ======================================================================
-- B. DESPUES DE APLICAR: no ejecutar antes de que existan LAS TRES tablas.
-- ======================================================================
SELECT TABLE_NAME, ENGINE, TABLE_COLLATION
FROM INFORMATION_SCHEMA.TABLES
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME IN ('cutlist_proyectos', 'cutlist_proyecto_piezas', 'cutlist_proyecto_hojas')
ORDER BY TABLE_NAME;

SELECT TABLE_NAME, COLUMN_NAME, COLUMN_TYPE, IS_NULLABLE, COLUMN_DEFAULT
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME IN ('cutlist_proyectos', 'cutlist_proyecto_piezas', 'cutlist_proyecto_hojas')
ORDER BY TABLE_NAME, ORDINAL_POSITION;

SELECT TABLE_NAME, INDEX_NAME, NON_UNIQUE, SEQ_IN_INDEX, COLUMN_NAME
FROM INFORMATION_SCHEMA.STATISTICS
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME IN ('cutlist_proyectos', 'cutlist_proyecto_piezas', 'cutlist_proyecto_hojas')
ORDER BY TABLE_NAME, INDEX_NAME, SEQ_IN_INDEX;

SELECT TABLE_NAME, CONSTRAINT_NAME, REFERENCED_TABLE_NAME, UPDATE_RULE, DELETE_RULE
FROM INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS
WHERE CONSTRAINT_SCHEMA = DATABASE()
  AND TABLE_NAME IN ('cutlist_proyecto_piezas', 'cutlist_proyecto_hojas')
ORDER BY TABLE_NAME;

SHOW CREATE TABLE `cutlist_proyectos`;
SHOW CREATE TABLE `cutlist_proyecto_piezas`;
SHOW CREATE TABLE `cutlist_proyecto_hojas`;

-- Tras crear y antes de utilizar la aplicacion: las tres cuentas deben ser 0.
SELECT 'cutlist_proyectos' AS tabla, COUNT(*) AS filas FROM `cutlist_proyectos`
UNION ALL SELECT 'cutlist_proyecto_piezas', COUNT(*) FROM `cutlist_proyecto_piezas`
UNION ALL SELECT 'cutlist_proyecto_hojas', COUNT(*) FROM `cutlist_proyecto_hojas`;

-- Diagnostico de invariantes tras pruebas autorizadas: todas deben ser 0.
SELECT COUNT(*) AS proyectos_sin_usuario
FROM `cutlist_proyectos` AS p LEFT JOIN `users` AS u ON u.id = p.usuario_id
WHERE u.id IS NULL;
SELECT COUNT(*) AS piezas_sin_proyecto
FROM `cutlist_proyecto_piezas` AS p LEFT JOIN `cutlist_proyectos` AS c ON c.id = p.proyecto_id
WHERE c.id IS NULL;
SELECT COUNT(*) AS hojas_sin_proyecto
FROM `cutlist_proyecto_hojas` AS h LEFT JOIN `cutlist_proyectos` AS c ON c.id = h.proyecto_id
WHERE c.id IS NULL;
SELECT COUNT(*) AS configuraciones_invalidas
FROM `cutlist_proyectos` WHERE JSON_VALID(configuracion) = 0 OR version < 1;
SELECT COUNT(*) AS pesos_invalidos
FROM `cutlist_proyecto_hojas`
WHERE (`peso_valor` IS NULL AND `peso_unidad` IS NOT NULL)
   OR (`peso_valor` IS NOT NULL AND (`peso_unidad` IS NULL OR `peso_valor` <= 0
       OR `peso_unidad` NOT IN ('kg_hoja', 'kg_m2')));

-- Comparar contra A; cualquier diferencia requiere explicar escrituras concurrentes.
SELECT 'piezas' AS tabla_heredada, COUNT(*) AS filas FROM `piezas`
UNION ALL SELECT 'hojas', COUNT(*) FROM `hojas`;
