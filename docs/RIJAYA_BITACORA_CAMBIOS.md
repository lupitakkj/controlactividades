# RIJAYA — Bitácora de cambios

**Fecha de inicio:** 13 de noviembre de 2026

Este archivo registra las modificaciones realizadas a partir de su creación.

El historial anterior se encuentra en `RIJAYA_HISTORIAL_MAESTRO.md`.

## Reglas

- Agregar al final una entrada por intervención con cambios. Omitir las consultas de solo lectura.
- No borrar cambios anteriores.
- No registrar despliegues sin evidencia.
- Separar propuestas de modificaciones realizadas.
- Documentar pruebas y errores pendientes.

## Registro inicial

### 2026-11-13 — Creación de memoria para Codex

**Módulo:** Documentación general.

**Estado:** DOCUMENTADO.

**Cambio:** Se estableció una fuente de información histórica para RIJAYA y una skill para su mantenimiento.

**Despliegue:** Pendiente de incorporar al repositorio.

---

## Plantilla de nuevas entradas

### AAAA-MM-DD — Nombre del cambio

**Módulo:**

**Estado:**

**Solicitud:**

**Comportamiento anterior:**

**Problema identificado:**

**Solución implementada:**

**Archivos modificados:**

**Cambios en base de datos:**

**Pruebas realizadas:**

**Resultado:**

**Commit de Git:**

**Despliegue a producción:**

**Errores pendientes:**

**Próximos pasos:**

---
### 2026-11-13 11:04 (Ciudad de México) — Verificación inicial de la memoria de RIJAYA

**Módulo:** Documentación general.

**Estado:** DOCUMENTADO LOCALMENTE.

**Solicitud:** Consultar la memoria de RIJAYA, comprobar las reglas contra el código y registrar las intervenciones en la bitácora.

**Hallazgo:** El historial maestro contenía el procedimiento de mantenimiento de la memoria. La plantilla de entorno usa SQLite y el código admite MySQL.

**Solución:** Agregar al historial referencias verificadas sobre dependencias, configuración de base de datos, permisos y avance.

**Archivos modificados:** `docs/RIJAYA_HISTORIAL_MAESTRO.md` y `docs/RIJAYA_BITACORA_CAMBIOS.md`.

**Cambios en base de datos:** Ninguno.

**Verificación:** Inspección estática de dependencias, configuración, rutas, cálculos de avance y scripts SQL. Comprobación documental de conservación de las entradas previas y de las referencias agregadas.

**Despliegue a producción:** No realizado.

**Pendiente:** Confirmar la configuración efectiva de InfinityFree cuando una intervención dependa de ella.

### 2026-11-13 — Tabla de auditoría en el Checador local

**Módulo:** Inicio de sesión y auditoría.
**Solicitud:** Corregir el error HTTP 500 al iniciar sesión en el entorno local.
**Causa:** La base MySQL local carecía de auditoria_eventos y RegistrarAuditoria intentaba insertar el evento del POST de inicio de sesión.
**Solución:** Aplicado en la base local checador el CREATE TABLE IF NOT EXISTS del SQL versionado database/sql/2026_11_10_bitacora_interna.sql.
**Archivos:** Bitácora actualizada. Se reutilizó el SQL existente.
**Verificación:** Se confirmó que la tabla faltaba antes de aplicar el SQL y que existe después. Una petición sintética al middleware de auditoría devolvió HTTP 302 y registró el evento. La transacción de prueba se revirtió y se verificó que el evento sintético no quedó guardado.
**Estado:** Corregido y verificado localmente en el middleware. Pendiente de validar el inicio de sesión completo con una cuenta real. Producción sin intervención.

### 2026-11-13 — Recuperación local de semanas operativas

**Módulo:** Dashboard de Producción.
**Objetivo y alcance:** Restaurar únicamente semanas_operativas en la base local checador (127.0.0.1:3307).
**Implementación:** Se extrajeron estructura, índices y 53 filas del respaldo entregado. Se generó un SQL manual de dos sentencias, con InnoDB para verificar y revertir la carga de filas si fallaba.
**Archivos:** Bitácora y SQL de recuperación guardado fuera del repositorio.
**Verificación:** 53 filas importadas y Laravel seleccionó la semana 46 de 2026. La ejecución directa del controlador avanzó hasta encontrar otra tabla ausente, pedidos (SQLSTATE 42S02).
**Estado y pendientes:** Semanas operativas recuperadas localmente. Dashboard aún bloqueado por un esquema local incompleto. Revisar por separado el alcance de recuperación de las demás tablas.

### 2026-11-13 — Restauración completa del respaldo local

**Módulo:** Base local del Checador y Dashboard de Producción.
**Implementación:** Restauradas las 79 tablas en checador_final en MariaDB local 127.0.0.1:3307. Se reconstruyeron columnas omitidas en auditoria_eventos, receta_componentes y variantes_productos con el SQL del proyecto y los datos exportados. Se agregaron claves primarias id donde el AUTO_INCREMENT del respaldo las requería.
**Archivos:** .env local (DB_DATABASE=checador_final) y bitácora. La base anterior checador se conserva para revertir la conexión.
**Verificación:** 79 tablas, 251 pedidos y 53 semanas. Dashboard de Producción renderizado mediante Laravel con usuario de prueba cargado localmente. Login HTTP 200.
**Pendientes:** Validar con la sesión de navegador y recorrer los demás módulos. Los esquemas parciales de intentos de importación quedaron fuera de la conexión activa.

### 2026-11-13 12:12 (Ciudad de México) — Recuperación de memoria Backend

**Módulo y estado:** Backend · documentación local.
**Solicitud y alcance:** Reconstruir el contexto desde chats accesibles, documentación y código en c86149f. Conservar las entradas previas y distinguir implementación, antecedentes, propuestas y pendientes.
**Archivos:** Creado docs/especialidades/BACKEND.md. Actualizados docs/RIJAYA_HISTORIAL_MAESTRO.md y docs/RIJAYA_BITACORA_CAMBIOS.md.
**Implementación:** Inventario de módulos, contratos Laravel/Blade/MySQL, reglas de avance, permisos, API, incidentes y flujo por slices. Revisiones estáticas independientes de Backend, Database y QA.
**Verificación y evidencia:** Referencias locales, conservación de ambos documentos y alcance del diff comprobados mediante verificaciones documentales. Evidencia adjunta en el chat Backend. Las pruebas funcionales históricas se consignan con su contexto.
**SQL, commit y despliegue:** Ninguno.
**Pendientes y riesgos:** Matriz de permisos por recurso, destinos de rutas ausentes, perímetro API, esquema efectivo y pruebas aisladas por slice. Reapertura y cancelación explícitas siguen como propuestas.


### 2026-11-13 12:24 (Ciudad de México) — Recuperación de memoria Frontend

**Módulo y estado:** Frontend · documentación local.
**Solicitud y alcance:** Recuperar los antecedentes de interfaz desde los chats accesibles de Codex y contrastarlos con la documentación y el código en c86149f.
**Archivos:** Creado docs/especialidades/FRONTEND.md. Actualizados docs/RIJAYA_HISTORIAL_MAESTRO.md y docs/RIJAYA_BITACORA_CAMBIOS.md.
**Implementación:** Inventario de Blade, CSS, JavaScript, pantallas, formularios, tablas, filtros, modales, calendarios y diseño responsivo. Se documentaron correcciones históricas, contratos Laravel y pendientes. Revisiones estáticas independientes de Frontend y Backend.
**Verificación:** Comprobaciones de enlaces locales, conservación de los documentos previos y alcance del diff. Evidencia de la verificación documental en el chat Frontend. Las pruebas funcionales históricas conservan su contexto.
**SQL, commit, push y despliegue:** Ninguno.
**Pendientes:** Validación en navegador, contratos y permisos por recurso, persistencia en Agenda y pruebas por slice. Reapertura y cancelación explícitas siguen como propuestas.

### 2026-11-13 12:37 (Ciudad de México) — Configuración del Coordinador General

**Módulo y estado:** Coordinación · configuración documental local.
**Solicitud:** Conservar las reglas del rol para futuras sesiones y revisar la memoria existente.
**Archivos:** Creado [coordinador-general.md](agent-context/coordinador-general.md). Actualizados [AGENTS.md](../AGENTS.md), [historial maestro](RIJAYA_HISTORIAL_MAESTRO.md), esta bitácora y [DATABASE.md](especialidades/DATABASE.md).
**Decisión:** Descubrimiento desde AGENTS.md, autorización explícita para commits y cambios de datos mediante SQL manual. El usuario ejecuta el SQL productivo.
**Criterios y evidencia:** Verificación documental de enlaces, skills, perfiles, alcance y formato del diff. La salida de la verificación se adjunta en el chat de Coordinación.
**Git, SQL y despliegue:** Rama desarrollo, revisión base c86149f y tres commits preexistentes por delante de la referencia local origin/desarrollo. Cambios de esta intervención sin commit. Sin push, SQL ni despliegue.
**Pendientes:** La guía antigua de auditoría conserva una instrucción de migración retirada. El inventario de Database identifica el SQL vigente. El siguiente slice queda sujeto a autorización.

### 2026-11-13 12:51 (Ciudad de México) — SLICE 0 — Corrección de configuración y documentación de RIJAYA

**Módulo y estado:** Coordinación y configuración local · implementación del slice autorizado.
**Solicitud y solución:** Retirar dos llamadas automáticas a migraciones de Composer, documentar la activación manual de auditoría y alinear el alcance de los slices y las reglas de registro.
**Archivos:** `composer.json`, `AGENTS.md`, `docs/bitacora-interna.md`, `docs/RIJAYA_HISTORIAL_MAESTRO.md`, `docs/especialidades/FRONTEND.md` y `docs/RIJAYA_BITACORA_CAMBIOS.md`.
**Pruebas y evidencia:** Comprobación estática del JSON, de los comandos conservados, del enlace SQL, de las reglas documentales, del alcance y de la preservación de cambios previos. Captura `rijaya-slice-0-verificacion.png` adjunta al cierre del chat de Coordinación.
**Git, SQL y producción:** Rama desarrollo, base c86149f. Cambios locales sin commit. Se referenció el SQL existente de auditoría; no se generó ni ejecutó SQL. Sin push ni despliegue.
**Riesgo y pendiente:** Una instalación nueva requiere aprovisionar manualmente su esquema. Pendiente de revisión por el usuario.
