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

### 2026-11-13 17:19 (Ciudad de México) — Permisos de Importación de pedidos

**Módulo y alcance:** Importación de pedidos. Se reconocen los roles Ventas y Gerencia Ventas al autorizar la vista y la carga. El menú usa la misma capacidad de lectura.
**Archivos:** app/Providers/AppServiceProvider.php, resources/views/layouts/navigation.blade.php, docs/RIJAYA_HISTORIAL_MAESTRO.md, docs/RIJAYA_BITACORA_CAMBIOS.md.
**Pruebas:** Gate de Laravel con roles sintéticos. Ventas y Gerencia Ventas permitidos. Supervisor y Diseñador sin permiso adicional, denegados. Sintaxis PHP correcta. La sesión del navegador era Supervisor y recibió 403. No se cargó un archivo. Evidencia de Gate en el chat.
**Estado:** Implementado localmente. Sin SQL ni cambios de esquema. Sin commit, push o despliegue.

### 2026-11-13 17:22 (Ciudad de México) — Cambio local de asignación de rol

**Módulo:** Usuarios e Importación de pedidos. Por autorización expresa se sustituyó una asignación Supervisor por Gerencia Ventas en model_has_roles de la base local.
**Archivos y SQL:** Bitácora actualizada. SQL de una fila conservado fuera del repositorio. Para revertir, aplicar la transición inversa condicionada al rol actual.
**Verificación:** Una fila cambiada en transacción. Laravel confirmó el rol de destino y las capacidades de abrir Importación y cargar pedidos. Sin commit, push ni despliegue.

### 2026-11-13 17:28 (Ciudad de México) — Recepción local de archivos Excel

**Módulo:** Importación de pedidos.
**Causa:** PHP no pudo crear el archivo temporal de una carga de prueba (código 6). Los límites locales de PHP también eran inferiores al máximo de Laravel.
**Solución:** Se reinició el servidor local con upload_tmp_dir en storage/app/php-upload-tmp, upload_max_filesize=20M y post_max_size=64M. Se mostraron mensajes en español y el límite de la aplicación en el formulario.
**Archivos:** app/Http/Controllers/ImportacionController.php, resources/views/importaciones/index.blade.php y esta bitácora. La configuración se aplicó al proceso local y debe repetirse si se reinicia.
**Pruebas:** PHP recibió 20 MiB en una prueba multipart aislada y rechazó 20 MiB más un byte. El Checador respondió HTTP 200 y el controlador pasó php -l. Evidencia: rijaya-carga-excel.png, adjunta en el chat.
**Estado:** Corregida la recepción local. Pendiente reintentar el Excel original. Sin SQL, commit, push ni despliegue.

### 2026-11-13 17:36 (Ciudad de México) — Lectura de Excel en Importación

**Módulo:** Importación de pedidos. Se redujo la memoria de lectura al omitir celdas vacías, acotar columnas a los encabezados y procesar por fila. Se liberan las hojas al cerrar cada archivo.
**Archivos:** app/Http/Controllers/ImportacionController.php y esta bitácora.
**Pruebas:** XLSX y XLS sintéticos con formato extendido llegaron a la validación del controlador y devolvieron 302. Una prueba comparativa conservó identificador, resultado de fórmula y fecha. Sintaxis y diff verificados.
**Estado:** Cambio local. El archivo original no estaba disponible y no se confirmó la causa específica de ese envío. Sin SQL, commit, push ni despliegue.


### 2026-11-13 18:27 (Ciudad de México) — CO-S1

Control Operativo y captura de Despiece aplican la matriz aprobada y la precedencia por guard web. Surtido verifica ambas capacidades antes de escribir cuando genera actividad. El PATCH de estado rechaza cancelación y reactivación. Despiece comprueba el estado bajo bloqueo antes de las ramas normal y N/A.

Se modificaron el proveedor Laravel, rutas web, controladores de Control Operativo y Despiece, sus vistas y la navegación. Se creó la clase de autorización y la prueba funcional. Se actualizaron las memorias de Backend y Frontend, el historial maestro y esta bitácora.

PHPUnit pasó 17 pruebas y 247 aserciones sin ejecutar SQL. Quedan pendientes la persistencia y concurrencia en MySQL aislado, la descarga XLSX y la verificación en navegador. Evidencia en cos1-verificacion.png y diff en cos1.patch, ambos adjuntos en el chat. Cambios locales sin preparar. El índice previo se conservó. SQL y despliegue no requeridos para esta intervención.


### 2026-11-14 — Cierre de CO-S1

**Alcance:** Persistencia del primer surtido y bloqueo visual de captura de cancelados. Backend /root/cierre_backend ajustó ControlOperativoController.php. Frontend /root/cierre_frontend ajustó DespieceController.php y resources/views/despiece/index.blade.php. Database /root/cierre_database revisó transacciones y esquema por lectura. Coordinación actualizó el historial, esta bitácora y las memorias de Backend y Frontend.

**Pruebas:** Coordinación ejecutó 17 pruebas y 247 aserciones de regresión y comprobó alta, actualización, limpieza y actividad con dobles. El límite de ejecución impidió invocar QA. La captura de esa salida y el parche exclusivo quedaron fuera del repositorio.

**Estado:** Parcialmente verificado. Falta MySQL aislado autorizado para persistencia real, rollback, rechazo HTTP sobre registros cancelados persistidos y concurrencia. El índice de Git se preservó y los cambios quedaron sin preparar. Sin SQL de cambio ni despliegue.

### 2026-11-17 — Recuperación del arranque local de MySQL

**Módulo:** Entorno local e inicio de sesión.
**Problema:** Login fallaba con SQLSTATE 2002 porque MariaDB no escuchaba en 3307. La ejecución con consola confirmó metadatos dañados en multi-master.info y el fallo de inicialización de replicación.
**Solución:** Arranque de una única instancia local con my.ini existente y argumentos --port=3307 --bind-address=127.0.0.1 --skip-slave-start --master-info-file=checador-local-master.info. Se reutilizó el archivo alternativo existente multi-checador-local-master.info, vacío. El proceso requiere acceso fuera del entorno restringido a los archivos de XAMPP.
**Archivos:** Esta bitácora. Argumentos aplicados al proceso, sin modificar my.ini. Al reiniciar MySQL debe conservarse este comando.
**Pruebas:** Puerto 3307 en escucha. Laravel SELECT 1 y consulta de users correctos. GET /login HTTP 200. Inicio de sesión real con credenciales ya completadas por el navegador redirigió a /dashboard-produccion y mostró el dashboard. Captura visible en el chat.
**Estado:** Servicio local recuperado y acceso verificado. Sin SQL manual de cambio, commit, push ni despliegue. Pendiente conservar los argumentos indicados en próximos arranques.

### 2026-11-17 — Cambio autorizado de rol local del usuario 38

**Módulo:** Usuarios y permisos. Por autorización expresa se sustituyó Gerencia Ventas por Operador de producción (guard web), mediante relación Spatie y transacción en model_has_roles. Roles identificados por nombre y guard; se preservan asignaciones distintas de la sustituida.
**Entorno:** Exclusivamente 127.0.0.1:3307, checador_final, comprobado antes de escribir. Sin acceso a InfinityFree.
**Pruebas:** Lectura previa: Gerencia Ventas. Lectura posterior desde base: Operador de producción. Gates reales: ver=true, editar=false, ventas=false, actividades=true, despiece.capturar=true. Salida de terminal como evidencia; comprobación visual de sesión pendiente.
**Archivos:** docs/RIJAYA_BITACORA_CAMBIOS.md (registro añadido). Sin cambios de implementación ni scripts SQL físicos; escritura local ejecutada mediante Laravel, sin migraciones. Reversión viable: sustituir el rol destino por Gerencia Ventas previa autorización.
**Estado:** Asignación y permisos verificados por lectura y Gates. Rama desarrollo. Sin git add, commit, push ni despliegue. Trabajo preexistente preservado.

### 2026-11-17 — CO-S1: campos de consulta para Operador

**Solicitud y resultado:** Abastecimiento, Fecha de producción y Entrega de información se muestran como texto cuando faltan sus Gates; autorizados conservan edición. Ordenación de Entrega información compatible con texto. Sin cambio de matriz ni cálculos.
**Delegación real:** /root/readonly_fields (Frontend, vista), /root/readonly_qa (QA, prueba), /root/readonly_backend_database (Backend y revisión de necesidades Database, solo lectura). Coordinación: navegador, regresión y memoria.
**Archivos:** resources/views/control-operativo/index.blade.php; tests/Feature/ControlOperativoAuthorizationTest.php; docs/RIJAYA_BITACORA_CAMBIOS.md; docs/RIJAYA_HISTORIAL_MAESTRO.md; docs/especialidades/FRONTEND.md; docs/evidencias/CO-S1-consulta-operador/campos-consulta.jpg; docs/evidencias/CO-S1-consulta-operador/phpunit.txt.
**Pruebas:** PHPUnit directo 18 pruebas,250 aserciones OK, sin SQL ni RefreshDatabase; operador HTTP403 en tres PATCH. Frontend informa compilación/lint Blade y12 aserciones de render aislado correctas. Navegador local recargado:0 controles de las tres clases, valores conservados como texto. Captura real y salida PHPUnit en carpeta de evidencia indicada. git diff --check correcto, avisos CRLF existentes.
**Estado:** Cambio visual verificado en sesión local; comprobación móvil específica pendiente. Rama desarrollo,55 archivos previamente preparados preservados. Sin add,commit,push ni despliegue. Sin SQL ni cambios de base en esta intervención. Producción intacta. Reversión: retirar únicamente ramas de presentación añadidas, conservando Gates existentes.

### 2026-11-17 — CO-S1: reparación de ordenación de encabezados

**Causa:** El botón exportar no se renderiza sin permiso, pero su addEventListener incondicional lanzaba TypeError e interrumpía el registro de ordenación. **Corrección:** optional chaining al registrar ese evento, único cambio funcional de una línea en resources/views/control-operativo/index.blade.php:3312. Copia previa temporal conservada.
**Delegación:** /root/sort_review Frontend diagnóstico/corrección; Coordinación navegador, regresión y documentación. No requiere Backend/Database: sin cambios de contrato ni datos.
**Pruebas:** Frontend compilación Blade/lint y Node botón ausente/presente correctos. Navegador real Operador:24 comprobaciones asc/desc de12 encabezados visibles,252 filas, correctas; filtro Pendientes conservado. Pedido descendente14401,14335,14267,14245, persistente tras recarga. Pendientes2 columnas ocultas (Su Pedido,Enviar a): intento visual no logró hacerlas visibles; configuración de checks restaurada. Exportación completa por rol autorizado y móvil específico no probados. Regresión PHPUnit18 pruebas250 aserciones OK sin SQL.
**Archivos:** vista indicada; docs/RIJAYA_BITACORA_CAMBIOS.md; docs/especialidades/FRONTEND.md; docs/evidencias/CO-S1-ordenacion/pruebas-navegador.json; docs/evidencias/CO-S1-ordenacion/pedido-desc.jpg.
**Estado:** Corrección local comprobada para encabezados visibles. No SQL ni datos modificados, no producción. Sin add/commit/push/despliegue; trabajo anterior preservado. Reversión: retirar solo el operador opcional agregado (restauraría el fallo).

### 2026-11-17 12:10 (Ciudad de México) — CO-M1: tabla móvil de Control Operativo

**Solicitud autorizada:** Tabla móvil compacta (Pedido, Cliente, Estado, Avance), Pedido fijo, detalle de otros datos/actividades, controles táctiles; escritorio y permisos existentes conservados. Solo Control Operativo.
**Implementación:** resources/views/control-operativo/index.blade.php, único editor /root/co_mobile_frontend. Detalle reutiliza nodos dentro de la fila y restaura al cerrar/Escape/cambiar tamaño; alternancia completa/compacta no cambia preferencias persistidas. Sin cambios de cálculos, rutas, modelos o controladores.
**Delegación:** Backend /root/co_mobile_backend revisó contratos; Database /root/co_mobile_database confirmó sin SQL; QA /root/co_mobile_qa ejecutó regresión y15 aserciones Node/VM; Coordinación ejecutó navegador y memoria.
**Archivos modificados:** vista indicada, esta bitácora, docs/RIJAYA_HISTORIAL_MAESTRO.md, docs/especialidades/FRONTEND.md. Creados en docs/evidencias/CO-M1/: README.md, antes-movil.jpg, movil-tabla.jpg, movil-detalle.jpg, escritorio.jpg, navegador.json, vista.patch, phpunit.txt. Raíz absoluta C:\Users\Ventas1\Documents\checador\checador.
**Pruebas:** 18 pruebas250 aserciones PHPUnit OK sin SQL; compilación Blade/lint/sintaxis JS correctos. Navegador Administrador:4 columnas, detalle/cierre/Escape, formulario actividad sin envío, filtro yordenación,14 columnas escritorio,252 filas1278 controles conservados. Pedido sticky comprobado con scroll1261.25px; sin errores consola. Evidencias y ficha en README de CO-M1.
**Estado y pendientes:** Implementado y verificado localmente con Administrador. Visual Operador pendiente, sin cambio de roles. No prueba de persistencia ni cierre completo CO-S1. Reversión por parche exclusivo respecto copia previa preservando trabajo anterior.
**Git y producción:** desarrollo;55 archivos preparados anteriores intactos; sin add,commit,push,merge,reset,stash ni despliegue. No SQL ni cambios de datos o producción. Vista candidata de publicación, destino InfinityFree por verificar. Docs ypruebas no publicar automáticamente.

### 2026-11-17 — CO-M1: menú cubierto al volver de móvil a escritorio

**Problema y causa:** Después de resize, bindings Alpine basados en window.innerWidth no se reevaluaban si sidebarOpen no cambiaba. Escritorio conservaba mobile-content-full sin margen; menú quedaba cubierto. Navegador confirmó margen0px con ancho1570px.
**Corrección:** resources/views/layouts/app.blade.php agrega viewportMovil reactivo actualizado en cada resize; margen depende de ese estado. resources/views/layouts/navigation.blade.php usa el mismo estado para overlay, botón móvil y ocultación. Contratos de permisos intactos. Cambios anteriores de navegación preservados mediante copia temporal y patch exclusivo.
**Delegación:** /root/menu_overlap entregó causa y cambios; /root/menu_qa informó regresión18 pruebas250 aserciones OK. Ambos alcanzaron límite de ejecución antes del informe final; Coordinación repitió regresión y completó compilación Blade/lint, navegador y evidencia.
**Pruebas reales:** escritorio contraído margen64px; expandido256px; ambos coinciden con borde de navegación. Móvil margen0px y menú oculto; regreso sin recargar a escritorio1588px restaura64px; nueva expansión256px. Capturas reales y resize.json en docs/evidencias/CO-M1-menu/. Regresión repetida18 pruebas250 aserciones OK sin base real. Ambos Blade compilan y lint correcto. Primer intento de lint no pudo crear temporal por ruta del sistema; repetición con ruta temporal explícita correcta.
**Archivos:** los dos Blade indicados; esta bitácora; docs/especialidades/FRONTEND.md; evidencias creadas antes.jpg, menu-expandido.jpg, regreso-escritorio.jpg, resize.json, phpunit.txt, correccion.patch en docs/evidencias/CO-M1-menu/. Raíz C:\Users\Ventas1\Documents\checador\checador.
**Estado:** corrección verificada localmente en Control Operativo. Layout compartido: revisión visual de otros módulos pendiente. No cambios SQL, datos, migraciones ni producción. Rama desarrollo; índice anterior intacto; sin add, commit, push ni despliegue. Publicación candidata: ambos Blade juntos, destino InfinityFree por verificar. Reversión por patch exclusivo; no descartar trabajo anterior.

### 2026-11-17 — CO-M1: menú hamburguesa móvil por encima del contenido

**Solicitud y causa:** Menú móvil se abría debajo de Control Operativo. Capas de tabla100/130/150 ypanel columnas999999 escapaban del contenido ysuperaban menú50. Fondo móvil también estaba anulado por bloque CSS duplicado display:none.
**Solución:** resources/views/layouts/app.blade.php agrega .app-content con position:relative,z-index:0 yclase en wrapper. resources/views/layouts/navigation.blade.php elimina exclusivamente el bloque duplicado del fondo. Conserva permisos, rutas, controles ydatos. Cambios previos preservados en copias temporales yparche exclusivo.
**Delegación real:** Frontend /root/hamburger_layers implementó ycompiló ambos Blade, lint correcto y6 comprobaciones estáticas aprobadas. QA /root/hamburger_qa revisó yejecutó regresión18 pruebas250 aserciones OK; Coordinación repitió PHPUnit yverificó navegador.
**Navegador:** Inicialmente ocho enlaces comprobados no recibían toques; después todos los ocho sí. Fondo block al abrir ynone al tocar fuera; detalle yformulario Nueva actividad abren sin guardar. Navegación por menú desde Dashboard aControl Operativo, aDespiece yregreso aControl Operativo confirmada. Captura real de Despiece disponible. Viewport restaurado, escritorio1588px margen64px. Se requirió inicio de sesión del usuario durante verificación; no se capturaron credenciales. Un timeout de automatización se recuperó sin cambios de implementación adicionales.
**Archivos:** los dos Blade indicados, esta bitácora, docs/especialidades/FRONTEND.md. Creados docs/evidencias/CO-M1-menu-movil/antes.jpg, menu-abierto.jpg, navegacion-despiece.jpg, phpunit.txt, correccion.patch. Raíz absoluta C:\Users\Ventas1\Documents\checador\checador.
**Estado:** Corrección local verificada para menú sobre Control Operativo yselección de módulo. Otros módulos ymodal surtido no revisados exhaustivamente; no se declara verificación global. No SQL manual, migraciones ni cambios de pedidos/roles. Sin producción, add,commit,push ni despliegue. Índice SHA256 D174C0C6F8A713DB9F0641BD796048506FD3215ABF9167D8B18BC5387BB46948 preservado. Reversión por parche propio conservando correcciones anteriores. Candidatos hosting: ambos Blade, destino por verificar; evidencia ydocs no publicar automáticamente.

### 2026-11-18 09:50 (Ciudad de México) — Recuperación del arranque MySQL local

**Solicitud:** Corregir servicio MySQL que caía con assertion InnoDB os0file.cc6132/slot. Database /root/mysql_crash_review investigó en solo lectura; Coordinación ejecutó recuperación autorizada. Los avisos LSN futuros eran del17nov, no prueba concluyente de corrupción actual.
**Preservación:** MySQL detenido antes de copia;999 archivos físicos comparados por SHA256. Ensayo en copia independiente puerto33318, con datadir, innodb_data_home_dir, innodb_log_group_home_dir y temporales redirigidos a copia. Nunca se usó InfinityFree.
**Solución:** Ensayo con innodb_buffer_pool_load_at_startup=0 arrancó y permitió leer/checkear79 tablas. Se añadió exclusivamente esa opción y comentario en C:\xampp\mysql\bin\my.ini, preservando copia anterior. Sin innodb_force_recovery, eliminación de logs, reemplazo de ibdata1 ni importación de datos. Tras cierre limpio, un intento inmediato encontró ibdata1 ocupado; reintento cuando terminó el proceso anterior correcto. Servicio actual127.0.0.1:3307.
**Respaldos:** C:\Users\Ventas1\Documents\Respaldos-RIJAYA\mysql-20261118-72676061e19b4ed98bff5c0762eb9ca4\ contiene data\ (999 archivos), inventario.csv con rutas/hashes, my-original.ini y checador_final-respaldo.sql (2987231bytes), generado desde copia y no aplicado. Copias de trabajo temporales conservadas fuera de Git.
**Pruebas:** Laravel SELECT1 correcto,12 usuarios y252 pedidos;79 resultados OK en mysqlcheck y aviso adicional importaciones (MyISAM) sobre cliente usando tabla/cierre previo. No se reparó esa tabla. Precarga0 comprobada por SELECT; puerto3307 activo; reinicio confirmado; GET/login200. Captura real de acceso limpio en acceso.jpg. Inicio de sesión autenticado no probado. Reporte HTML a partir de salidas reales creado; no fue capturado en navegador porque política bloquea URLsfile; no se intentó evadir.
**Archivos del repositorio:** esta bitácora, docs/especialidades/DATABASE.md, docs/RIJAYA_HISTORIAL_MAESTRO.md. Evidencia nueva docs/evidencias/MYSQL-LOCAL-20261118/: comprobacion-tablas.txt, conexion.txt, verificacion.html, acceso.jpg, my-ini.patch, README.md. Archivo externo modificado: C:\xampp\mysql\bin\my.ini. Motores alteran sus logs y temporales al arrancar; inventario privado documenta respaldo anterior, sin reproducir datos en Git.
**Estado:** Acceso MySQL restablecido y verificado. No se certifica integridad lógica exhaustiva ni recuperación del backup por importación. Causa interna exacta no demostrada. Aviso importaciones pendiente. Reversión: detener limpiamente, esperar salida completa y restaurar my-original.ini (reintroduciría ajuste anterior posiblemente fallido); datos no requieren reversión por esta opción.
**Git/producción:** desarrollo; índice SHA256 D174C0C6F8A713DB9F0641BD796048506FD3215ABF9167D8B18BC5387BB46948 intacto. Sin add,commit,push ni despliegue. Configuración XAMPP exclusivamente local; ningún archivo candidato para InfinityFree. No SQL de aplicación ni migraciones; sí SELECT yCHECK de diagnóstico y respaldo lógico, no ejecutado como restauración.

### 2026-11-18 10:12 (Ciudad de México) — USR-S1: temporales y restablecimiento de usuarios

**Solicitud autorizada:** Administrador puede ver y entregar la contraseña temporal correcta al crear y restablecer cuentas; las contraseñas actuales no son recuperables.
**Implementación:** UsuarioController valida Administrador web antes de consultar, guarda hash exacto de temporal enviada y rol en transacción, restablece con nueva temporal servidor y rotación de remember_token; JSON no-store. Ruta PATCH numérica limitada a seis/minuto. Vista permite generar criptográficamente, mostrar/ocultar, copiar y confirmar restablecimiento, sin storage de secretos ni duplicación de envíos. Se retiró credencial SMTP incrustada; solo correo SMTP configurado, con entrega manual informada si no se envía.
**Delegación real:** /root/users_backend (controlador y rutas), /root/users_frontend (vista), /root/users_qa (prueba nueva). Database no se pudo asignar por límite de agentes; Coordinación revisó invariantes y esquema documental. No se declara ejecutada esa delegación.
**Archivos:** app/Http/Controllers/UsuarioController.php; routes/web.php; resources/views/usuarios/index.blade.php; tests/Feature/UsuarioPasswordAdministrationTest.php; esta bitácora; docs/RIJAYA_HISTORIAL_MAESTRO.md; docs/especialidades/BACKEND.md; docs/especialidades/FRONTEND.md. Creados docs/evidencias/USR-S1/README.md, cambios-revisables.diff (redactado, no aplicable), phpunit.txt, usuarios-escritorio.jpg, usuarios-movil.jpg. Rutas absolutas bajo C:\Users\Ventas1\Documents\checador\checador.
**Pruebas:** nuevas 11/73; conjuntas con CO 29/323 aprobadas en PHPUnit directo sin SQL ni PDO real; Frontend 23 aserciones JS sintéticas aprobadas; compilación/lint correctos. Navegador real escritorio/móvil con contraseña oculta; no se incluyeron secretos en capturas. Timeout al probar confirmación, cancelación real no certificada; sí cubierta sintéticamente.
**Validación manual:** usuario confirmó expresamente que él restableció y copió la contraseña de su cuenta Administrador durante la revisión. Se distingue de pruebas automáticas; sí hubo esa actualización de hash/token por acción manual del usuario. Coordinación no leyó ni registró la contraseña. No se crearon cuentas reales mediante pruebas.
**Estado y pendientes:** parcialmente verificado; creación/rollback real MySQL aislado, SMTP real e inicio con nueva contraseña pendientes. No se garantiza cierre de sesiones abiertas ni expiración automática. Sin SQL independiente ni cambios de esquema, migraciones, producción o despliegue. Sin add/commit/push/merge/reset/stash; índice anterior y55 archivos preparados preservados. Copias y diff propio permiten separar trabajo anterior; detalles en ficha USR-S1.


### 2026-11-18 11:20 — CL-S2: grano, rotación y kerf de CutList (local)

**Solicitud y alcance:** implementar CL-S2 autorizado; motor de cortes y regresión aislada, sin interfaz, permisos, SQL ni cambios de avance. Coordinación es único editor.
**Corrección:** veta vertical sin permiso global o individual de giro produce cero orientaciones y cada unidad se conserva como no colocada con motivo grano_incompatible_con_rotacion. Validador exige separación kerf entre piezas con tolerancia1e-6cm, sin margen contra borde. Se mantiene contrato restante.
**Archivos:** app/Services/CutListOptimizer.php; tests/Unit/CutListOptimizerTest.php; docs/RIJAYA_BITACORA_CAMBIOS.md; docs/RIJAYA_HISTORIAL_MAESTRO.md; docs/especialidades/BACKEND.md. Evidencias y copias iniciales enumeradas en docs/evidencias/CL-S2/README.md. Raíz absoluta C:\Users\Ventas1\Documents\checador\checador.
**Delegación real:** /root/cl_s2_backend y /root/cl_s2_qa revisaron estáticamente motor y pruebas; /root/cl_s2_database confirmó sin persistencia. Informes recibidos. Coordinación ejecutó pruebas; los especialistas no las ejecutaron. Frontend no requiere edición: contrato JSON conservado con motivo aditivo.
**Pruebas:** PHPUnit sin configuración ni bootstrap Laravel, solo vendor/autoload.php y objetos sintéticos;6 pruebas98 aserciones OK. La copia inicial reproduce3 fallos con la suite inicial; versión corregida pasa.99piezas108x87.2 en hojas305x122 conkerf0.3:33hojas con giro,50 sin giro. Matriz24 combinaciones; separaciones X/Y, hojas distintas, encaje exacto, exceso dimensional, inventario insuficiente e incompatibles. Lint PHP y git diff --check OK. Un primer intento de logger PSR no aceptó arrays; adaptador Illuminate de pruebas corregido antes de repetir.
**Evidencia y limitaciones:** logs reales pruebas-antes.txt y pruebas-despues.txt; patch exclusivo y preservacion.json. Captura del registro no obtenida: navegador rechazó protocolo data: por política; no se intentó eludirla. No pruebas HTTP/navegador de optimización completa ni validación de taller o optimalidad general. Regresión de materiales mixtos y determinismo pendiente.
**Git y producción:** rama desarrollo; índice anterior SHA256 D174C0C6F8A713DB9F0641BD796048506FD3215ABF9167D8B18BC5387BB46948 conservado. Sin add/commit/push/merge/reset/stash/despliegue. Datos y producción intactos. Único candidato productivo: app/Services/CutListOptimizer.php, destino InfinityFree por verificar. Reversión mediante patch inverso exclusivo revisando primero cambios concurrentes. Estado: implementado y probado automáticamente, parcialmente verificado por evidencia visual/funcional pendiente. CL-S1 seguridad sigue pendiente.


### 2026-11-18 11:45 — CL-S3: área, peso opcional y faltantes CutList

**Solicitud autorizada:** mostrar área y peso opcional, admitiendo kg por hoja o kg/m²; indicar material faltante.
**Alcance y contrato:** área unitaria/total calculada en m² desde cm; pesos opcionales por formato de hoja como configuración localStorage de este navegador (no DB), enviados en pesos_hojas. Kg/hoja se convierte por área de esa hoja a kg/m². Referencias faltantes o contradictorias producen null/—; sin densidades inventadas. Peso no influye en acomodo. Respuesta agrega resumen_materiales sin alterar motor CL-S2.
**Faltantes:** por material, piezas pendientes y área, estimación de hojas adicionales por formato usando el motor real sobre unidades pendientes. Se distingue grano/giro, tamaño incompatible y ausencia de formato. Estimación heurística, no mínimo global. Límite2000unidades/200pasadas compartidas y5s cooperativos, no timeout duro; fuera de límite queda pendiente, no cero.
**Delegación real:** /root/cl_s3_backend creó servicio+prueba; /root/cl_s3_frontend editó vista; /root/cl_s3_database revisó esquema documentado sin consultar bases; /root/cl_s3_qa revisó integración. Informes recibidos. QA y Database no ejecutaron app. Coordinación único editor de controlador, fixture, prueba de validación y documentos.
**Archivos/rutas:** lista completa con rutas relativas y absolutas en docs/evidencias/CL-S3/README.md; raíz C:\Users\Ventas1\Documents\checador\checador. Cambios existentes del slice limitados a controlador/vista y cinco documentos; nuevos servicio, dos pruebas, fixture y evidencias. Copias iniciales temporales identificadas en README.
**Pruebas:**19tests163assertions PHPunit directo, autoload únicamente, sin Laravel/Pest/RefreshDatabase/DB. Incluye12tests resumen,6regresiónCL-S2 y1test con13escenarios que ejecuta reglas reales del controlador y detiene flujo antes de Eloquent. No es HTTP422 real.7scriptsJS sintaxis y11aserciones propias OK; Frontend informó15aserciones puras adicionales sin sumarlas. Lint5PHP y diff--check OK. Sin credenciales introducidas.
**Navegador real aislado:** puerto127.0.0.1:18763, router de fixtures sin DB ni Laravel; vista real y motor real con7piezas sintéticas108x87.2 y1hoja305x122. Resultado4pendientes/3.76704m²/2hojas adicionales. Sinpeso=>—;10kg/m² equivale37.21kg/hoja=>9.4176kg/pieza y65.9232kg total. Recarga conserva37.21kg_hoja local. Escritorio/móvil capturados; móvil mantiene desplazamiento horizontal, no rediseñoCL-S4. Cero errores consola observados. Servidor fixture detenido al terminar. Aviso debug preexistente al optimizar se cerró durante prueba, no corregido fuera de alcance.
**Evidencias:** escritorio.jpg, sin-peso.jpg, movil-peso.jpg, movil-faltantes.jpg; snapshots navegador-escritorio.txt/navegador-movil.txt, phpunit.txt, javascript.txt, slice.patch, preservacion.json, backup-location.txt y README.md en docs/evidencias/CL-S3/.
**Estado y pendientes:** parcialmente verificado: pruebas de motor y visual aisladas aprobadas; integración HTTP real Laravel/422, carga extensa y validación de taller pendientes. CL-S1 seguridad API continúa pendiente. Persistencia central y proyectos fuera de alcance. Un intento de cierre por consulta de procesos no localizó listener; se detuvo el proceso propio mediante su sesión.
**Git y producción:** desarrollo; índice inicial intacto, cambios anteriores conservados; origin/desarrollo...HEAD0/0 según referencia local sin fetch. Sin add/commit/push/merge/reset/stash/despliegue. Sin SQL, migraciones o datos reales. Candidatos productivos: servicio nuevo, controlador y vista juntos, destino InfinityFree por verificar. Revertir solo diff exclusivo y retirar nuevos archivos tras comprobar cambios posteriores; no restablecer archivos enteros.


### 2026-11-18 13:29 — CL-S4: carrusel de planos CutList

**Solicitud autorizada:** sustituir lista larga de planos por carrusel con Anterior/Siguiente, indicador, selector, Ver todas, teclado y gesto móvil; conservar resumen y cálculos.
**Implementación:** único archivo de aplicación resources/views/cutlist/index.blade.php, editor /root/cl_s4_carousel_frontend. Reutiliza nodos originales de hojas con plano/lista, controles44px, sin autoplay/animación; no altera permisos/motor/datos. Limpia hovercotas al cambiar, reinicia al reoptimizar; printCSS muestra todas.
**Incidencia y corrección:** primera prueba real detectó que HTMLpreexistente cerraba tarjeta antes de plano/lista; inicializador ocultaba soloencabezados. Coordinación lo informó y Frontend retiró cierre prematuro. Nueva comprobaciónDOM:3hojas/3planos dentro/0fuera y1hojacompleta visible; selección/cotas funcionan tras cambio/regreso. QA inicial revisó solo lógica estática y matizó su informe al recibir defectoDOM.
**Delegaciones reales recibidas:** /root/cl_s4_carousel_frontend implementó vista y verificó8scripts/3aserciones iniciales; /root/cl_s4_carousel_backend revisó contrato/eventos sin edición; /root/cl_s4_carousel_database confirmó sinSQL/DB; /root/cl_s4_carousel_qa revisó código y corrección, no ejecutóapp. Coordinación realizó fixture, pruebasDOM, navegador y documentación.
**Pruebas reales:** node tests/cutlist-carousel.test.cjs =>8scripts sintaxisOK y36aserciones; PHPUnit regresiónCL-S2/3=>19tests163assertions OK, autoload sinLaravel/DB. Navegador aislado127.0.0.1:18764 con vista/motor reales yobjetos sintéticos:0/1/3hojas, botones/límites, selector, teclado, Ver todas/regreso, selecciónpieza enhoja2 conservada, reoptimizar reinicia1sin duplicados, controles móviles. Ceroerrores consola observados. Servidorfixture detenido yviewport restablecido.
**Evidencias:** docs/evidencias/CL-S4/: escritorio.jpg, movil.jpg, estructura-antes.txt, estructura-despues.txt, navegador.json, phpunit.txt, javascript.txt, slice.patch, preservacion.json, backup-location.txt y README.md. Lista completa/rutas absolutas enREADME; raíz C:\Users\Ventas1\Documents\checador\checador. Archivosnuevos pruebas: tests/cutlist-carousel.test.cjs y tests/fixtures/cutlist-carousel-router.php.
**Pendientes y estado:** parcialmente verificado. Gesto touch probado porhandlersDOMsintético, no dispositivo físico; impresión verificada estáticamente porCSS, no impresiónreal. Integración HTTP Laravel/producción no ejecutada. Móvil mantiene plano existente, sin rediseñar motor. CL-S1seguridad siguependiente.
**Git/producción/SQL:** desarrollo; índice inicial y cambios anteriores preservados. Sin add/commit/push/merge/reset/stash/despliegue. Sin SQL/migraciones ni bases. Único candidato productivo es vista, destino InfinityFree porverificar. Reversión con diff exclusivo tras revisar cambios posteriores; nunca restaurar vista completa porque incluyeCL-S3. No iniciar otro slice sin autorización.


### 2026-11-18 16:37 — CL-S5: configuración izquierda y resultados derecha

**Solicitud autorizada:** panel configuración compacto≈30%, resultados≈70%, desplazamiento independiente; móvil Configuración/Resultados. Conservar cálculos, pesos y carrusel.
**Implementación:** Frontend /root/cl_s5_frontend editó únicamente resources/views/cutlist/index.blade.php. IDs estables para sustituir selectores .card posicionales, fichas con mismosTD/data-campo yhandlers, secciones plegables yOptimizar fijo; resultadosamplios; pestañasARIA teclado ypaso aResultados solo tras optimizaréxito; printCSS liberaoverflow. Modales fuera paneles. Coordinación no editó la vista después del editor.
**Delegación real:** Backend /root/cl_s5_backend yDatabase /root/cl_s5_database completaron revisiones estáticas; Frontend yQA /root/cl_s5_qa entregaron avances pero agotaronlímite antes informe final. No declarar sus tareas completadas; Coordinación realizó pruebas yconsolidación. QA no ejecutóapp.
**Concurrencia confirmada porusuario:** otrochat modificó MaterialController.php, routes/api.php yla mismavista (materiales,CL-S6zoom,CL-S7filascompactas). Usuario autorizó conservar yverificar juntos. No se sobrescribieron ni se atribuyen aCL-S5. Hashes confirmados conservados. vista-exclusiva.patch separa CL-S5 de esosbloques, usando candidato temporal9scripts probado; vista real combinada12scripts permaneceíntegra. Estos cambiosconcurrentes requieren su revisión/documentación propia.
**Pruebas:**19tests163assertions PHPunit sinLaravel/DB;36aserciones carrusel,32paneles/tabs/foco/plegado/CSS.12scriptscombinados sintaxisOK; candidatoCL-S5solo9scripts/32asercionesOK. Sintaxisfixture ydiff--checkOK. Pruebas específicas del layout en tests/cutlist-workspace.test.cjs; ajuste harnesscarrusel ya no depende del último script.
**Navegador real aislado:**127.0.0.1:18765, fixture CLIloopback sin Laravel/Eloquent/DB; edición únicamente JSONtemporal conmarcador. CSSviewport1600x900: configuración469.20px, resultados1078.83px, ambos terminan886.02px ybotónOptimizar874.77px. Editó8piezas/2hojas,10kg/m²=>9.4176kg/pieza75.3408kg total; optimizó2hojas/2piezaspendientes/1adicional. Modalhoja fuera panel; creación yrenombrado de material sintético confirmados enselector. No crearhojas/datosreales. Estadofixture yobservaciones en evidencia; no confundirfixtureconvalidaciónHTTP/controladorreal.
**Limitaciones reales:** navegadorintegrado se desconectó durante ensayo zoom, herramienta retirada; desenlace zoom no confirmado. Control alternativo escritorio detectó actividadusuario yno se continuó sobre su navegación. VisualmóvilCL-S5, zoom/ampliaciónCL-S6, impresiónreal yHTTP Laravel pendientes. Tabs cubiertas sintéticamente, no declarar visualmóvil realizada. Puerto18765 sinlistener tras terminación deherramientas, comprobado por socketloopback. No cambios producción.
**Evidencias yarchivos:** inventario exacto rutasrelativas/absolutas en docs/evidencias/CL-S5/README.md; raíz C:\Users\Ventas1\Documents\checador\checador. Captura real modal-material.jpg; observaciones-visuales.json documenta observacionesdelaherramienta (no export crudo); estado-sintetico.json; logsPHP/JS; parchespropios ypreservacion.json. Copias temporales identificadas enbackup-location.txt.
**Estado:** implementado localmente/parcialmente verificado. Pendientes visuales explícitos yseguridadCL-S1. Sin comenzar otro slice. Git desarrollo, índice previo intacto; sin add/commit/push/merge/reset/stash/despliegue. Sin SQL/migraciones ni base real. Único candidatoCL-S5 es vista pero versiónactualtambiénincluyeotroscambios: revisar conjunto antes publicar; destinoInfinityFreeporverificar. Revertir solo hunkspropios tras revisar conflictos, no restaurarvista completa.


### 2026-11-18 17:12 — Recuperación del arranque directo y autorización permanente

**Solicitud:** usuario autorizó recuperar el arranque y mantenerlo en futuras intervenciones. Alcance local MariaDB127.0.0.1:3307 yChecador8001; no producción ni reparaciones.
**Causa observable:** servidor detenido. Intento previo en aislamiento falló por permisos de archivosXAMPP; arranque externo fue bloqueado por revisión automática antes de autorización específica. Nueva autorización explícita permitió ejecutar arranque oculto fuera de aislamiento, con parámetros documentados ysin modificar my.ini. No se demuestra causa exacta del crash al usar XAMPP.
**Solución:** proceso MariaDB23724 iniciado con --defaults-file=C:\xampp\mysql\bin\my.ini --port=3307 --bind-address=127.0.0.1 --skip-slave-start --master-info-file=checador-local-master.info. Creado tools/iniciar-checador.ps1: comprueba puertos, evita segunda instancia MySQL, inicia PHP8.2 artisanserve8001 si falta. Sin servicios/tareas Windows ni monitor continuo.
**Autorización persistente:** guía coordinador, historial yDatabase actualizados. Futuras solicitudes de iniciarChecador incluyen este arranque local y escrituras internas normales del motor; no requieren pedir permiso nuevamente. No extiende permiso a reparaciones, DDL/DML, archivos/ACL o producción.
**Pruebas:** sintaxisPowerShellOK; PDOlocal checador_final ySELECT1=1,@@port3307; GET/login yGET/api/piezas HTTP200. Segunda ejecución delscript conserva mismoPIDMySQL sin duplicarlo. Credenciales no impresas. Puertos activos y proceso oculto permanecen disponibles. Pruebas de diagnóstico de conexión autorizadas, no pruebas funcionales que escriban registros.
**Archivos:** scriptnuevo, docs/agent-context/coordinador-general.md, docs/RIJAYA_HISTORIAL_MAESTRO.md, docs/RIJAYA_BITACORA_CAMBIOS.md ydocs/especialidades/DATABASE.md; evidenciasREADME.md/verificacion.txt en docs/evidencias/MYSQL-ARRANQUE-20261118/. Rutas completas enREADME. Configuración yfuentes de aplicación no modificadas.
**SQL:** consultas de lectura SELECT1 ySELECT@@port únicamente; sin scriptsSQL, migraciones, modificaciones de registros ni reparaciones. MySQL escribe sus archivos internos normales al arrancar según autorización.
**Límites:** captura no disponible por desconexión del navegador integrado yactividadusuario en alternativa de escritorio; evidencia textual real conservada. No se apagó/reinició MySQL para probar desdecero otra vez; sí se verificó el arranque real yreutilización. No arranqueautomático deWindows configurado.
**Git/producción:** rama desarrollo, índice anterior preservado; cambios anteriores no restablecidos. Sin add,commit,push,merge,reset,stash ni despliegue. Archivos de arranque/documentación solo locales, no candidatosInfinityFree.


### 2026-11-19 09:40 — CL-P1: guardar y cargar proyectos privados de CutList

**Solicitud y autorización:** continuar implementación local del plan aprobado. Proyectos privados por usuario; Administrador del guard `web` puede gestionarlos. CL-S3 se conserva como área/peso/faltantes; esta funcionalidad se identifica como CL-P1.

**Implementación:** tres modelos/tablas nuevas independientes, servicio y política de propietario/Administrador, controlador y rutas bajo sesión web/auth/CSRF. Borrador inicial vacío en memoria; editar no modifica tablas globales. Guardar y Guardar copia transmiten snapshot completo (piezas, hojas, materiales, pesos opcionales, configuración) y el servidor asigna propietario. Guardado con transacción/lockForUpdate/versión; conflicto409; carga con transacción/sharedLock. Nombre/espesor de material se conservan como referencia histórica. JSON private/no-store, esquema ausente503 claro, otros errores SQL genéricos sin detalles.

**Compatibilidad y aislamiento:** API global antigua de piezas/hojas/optimización retirada. Catálogo compartido conserva sus rutas pero usa sesión/auth/CSRF; Bridge no se cambia. Admin puede solicitar explícitamente copiar datos anteriores a un borrador; no se ejecuta al abrir, no asigna ni modifica originales y exige guardar después. Importación normal/APIguardrechazada antes de consultas. Material inexistente o límites excedidos se rechazan sin truncar silenciosamente. Pesos/configuración ya no dependen del localStorage global. Datos actuales de checador_final permanecen sin reasignar.

**Delegaciones reales:** /root/cl_p1_database completó dos SQL estáticos; /root/cl_p1_backend y /root/cl_p1_frontend dejaron trabajo parcial en ejecución interrumpida; /root/cl_p1_backend_finish y /root/cl_p1_frontend_finish completaron e informaron. /root/cl_p1_qa_finish entregó revisión estática final y hallazgos corregidos; no ejecutó aplicación. Coordinación editó exclusivamente rutas, prueba HTTP, fixture y documentación/evidencias, y consolidó pruebas. Un editor por archivo; sin mensajes a chats independientes.

**Correcciones de revisión:** guardado/carga ya no descarta ediciones pendientes; contador de cambios y mensaje de guardado correctos; carga coherente de cabecera/hijos; escape HTML en renderizadores sin corromper datos originales; IDs locales no reutilizados para evitar heredar peso; export de cargarPiezas para refrescar proyecto. El reintento de una creación tras pérdida de respuesta no tiene idempotencia de servidor: posible duplicado, pendiente; busy evita doble clic, no garantiza exact-once.

**Pruebas reales:** 42 pruebas PHP/287 aserciones aprobadas; incluyen 13 puras nuevas, regresión de cálculo y 10 HTTP con conexión sintética única que impide toda ejecución SQL. No Pest/RefreshDatabase. HTTP: invitado401, APIlegacy404, owner inyectado422, esquema ausente503 sin SQL expuesto, render Blade autenticado200, CSRFreal sin token419/con token201 y optimizar borrador sin tablas. JavaScript:13scripts válidos,78 aserciones proyectos,36 carrusel,32 paneles. Lint PHP/rutas/fixture ydiff--check OK.

**Navegador aislado real:** servidor127.0.0.1:18766 con vista/servicios puros reales y JSON sintético fuera de DB. Guardó Alfa con dos piezas100x50, hoja244x122, peso10kg/m² ykerf0.4; recarga/Cargar recuperó valores; copia editada a tres piezas no cambió original. Cancelar conservó cambios yDescartar creó borrador vacío. Beta no vio proyectos Alfa; Admin vio propietarios. Dos pestañas produjeron409 yconservaron borrador. Móvil390x844 verificado, optimización del proyecto cargado:1m²/10kg/una hoja. Estos resultados no certifican persistencia ni concurrencia MySQL. Fixture detenido, viewport restaurado; sin cuentas reales ni datos sensibles en capturas.

**SQL:** solo preparados/revisados estáticamente, NO ejecutados: database/sql/2026-11-18_cl_p1_proyectos_aplicacion.sql y _verificacion.sql. Inspección de metadatos local previa: MariaDB10.4.32, users.id ymateriales.id bigint unsigned; sin consultas de registros. No se modificó esquema/datos local ni productivo. SQL requiere revisión de destino y prueba MySQL aislada; aplicación manual usuario phpMyAdmin, sección A antes yB después. Sin DROP de reversión automático.

**Archivos y evidencias:** inventario exhaustivo con rutas relativas/absolutas en docs/evidencias/CL-P1/README.md, raíz C:\Users\Ventas1\Documents\checador\checador. Logs PHP/JS, SQL estático, JSON sintético, snapshots/capturas escritorio/móvil ydiff propio en esa carpeta. Copia inicial en ruta indicada porbackup-location.txt. No incluir tests/fixture/docs en publicación de aplicación.

**Estado:** implementación local de código completada, CL-P1 PARCIALMENTE VERIFICADO. Pendientes: aplicar esquema tras revisión; persistencia/rollback/concurrencia real en MySQL aislado, lectura Admin real del legado, límites/carga e idempotencia de creación tras respuesta perdida. Guardar/Cargar en Checador real muestra503 hasta aplicar SQL; no declarar funcionalidad productiva activa. Sin comenzar otro slice.

**Git y producción:** desarrollo; índice previo intacto, cambios anteriores preservados por hashes. Sin add/commit/push/merge/reset/stash/despliegue. Referencia local origin/desarrollo...HEAD0/0 sin fetch nuevo. Destino InfinityFree por verificar; publicación requiere paquete completo ySQL verificado primero, luego modelos/policy/servicio/controlador, rutas yvista. Mantener respaldo; no revertir eliminando proyectos. No producción modificada.

### 2026-11-20 — Arranque local: verificación real MySQL obligatoria
Usuario solicita corregir nueva caída y verificar MySQL en cada inicio. Windows Application Error1000/WER1001 registró APPCRASH mysqld10.4.32 a09:52:08, excepción0x80000003 tras ready3307. Causa interna pendiente; dump existente C:\xampp\mysql\data\mysqld.dmp, no alterado. Backend /root/arranque_mysql modificó tools/iniciar-checador.ps1 y creó tools/verificar-mysql-local.php: valida configuración efectiva Laravel antes de conectar, solo127.0.0.1:3307/checador_final, rechaza URLs/read/write/socket/INIT_COMMAND; consulta solo SELECT1/DATABASE/@@port. Comprueba antes de arrancar PHP, HTTPlogin200 y repite MySQL tras5s. No éxito basado solo en puerto. Copia previa script en Temp/rijaya-arranque-30460e72157942af97f58381964151c6.
Pruebas: único arranque autorizado exitoso; conexión real dos veces y revalidación posterior por Coordinación aprobadas; QA /root/arranque_qa lintPHP/parserPowerShell/config-onlyPASS y URLexterna rechazadaexit2 antes de conectar. Database /root/mysql_diagnostico confirmó caídaWindows sin atribuir corrupción ni reparación. Evidencia terminal docs/evidencias/MYSQL-ARRANQUE-20261120/verificacion.txt. Captura no obtenida: runtime CUA terminó inesperadamente al inicializar. Estado: disponibilidad local recuperada, causa raíz del crash pendiente;5s no garantiza permanencia. No tareasWindows/servicios, recuperación forzada, reparación, SQLmodificación, migraciones o producción. Arranque normal del motor sí escribe sus archivos internos; no equivale a modificación de datos por aplicación. Gitdesarrollo con cambiosprevios preservados; sinadd/commit/push. No candidato para InfinityFree: herramientas locales.


### 2026-11-20 10:14 — CL-C1: corrección del cálculo CutList (local)
Solicitud autorizada: corregir secuencia física, prioridades y métricas tras auditoría, sin ampliar la búsqueda ni modificar datos. Motor: árbol que separa pieza/retales, conserva identidades y origen del bloque; lista no completa si faltan piezas o divisiones. Score por tres prioridades efectivas, superficie consumida antes de premiar grandes sobrantes; criterio de retal común lado/área. Desperdicio irrecuperable y retales separados con porcentajes coherentes. Vista: selector, carga/default/dirty y advertencia por secuencia incompleta. Servicio CL-P1: enum/default de prioridad dentro del JSON, sin esquema nuevo.
Pruebas finales reales:54 PHP/426 aserciones aprobadas (44 puras/364 +10 HTTP/62). JS13scripts válidos y20 nuevas+36carrusel+32paneles aprobadas. Fixture HTTP actualizado solo con rolProducción/permisos/cachéSpatie en memoria; mantiene guardasSQL/auth/roles/CSRF. Primer ensayo HTTP falló por fixture desfasado, registro conservado. Incidencia previa JSproyectos: falla línea71 al esperar dirty sin mutación; diagnóstico adicional importLegacy dirty pendiente de CL-P1. Test original preservado idéntico, no corregir aplicación ajena al cálculo.
Navegador real Edgeheadless, vista/scripts y servicios actuales, fixture sintético sin MySQL y red limitada127.0.0.1:18767: pieza50x40 con hojas100x100/200x100 elige pequeña,20%piezas/0.45%irrecuperable/79.55%retales,2cortes completos. Capturas escritorio1440x1000 y móvil390x844. Se sustituyó solo envoltorio Blade por documento con viewport; no certifica navegación/layout autenticado completo. La herramienta CUA falló1920; alternativa headless exitosa. Procesos de fixture terminados. Sin cuentas ni datos reales.
Delegación real completada: /root/cl_c1_motor editor motor; /root/cl_c1_frontend vista+testJSnuevo; /root/cl_c1_qa testPHPnuevo+fixtureHTTP; /root/cl_c1_database revisión estática compatibilidadJSON sinSQL. Root servicio/probe navegador/docs/evidencias. Un editor por archivo.
Archivos exactos, rutas ydiff exclusivo respecto de copia inicial en docs/evidencias/CL-C1/README.md yslice.patch. Copia inicial: C:\Users\Ventas1\AppData\Local\Temp\rijaya-cl-c1-bdb3ad29666e41c289ab96f60676d603. Gitdesarrollo, índice previo intacto, modificaciones ajenas preservadas. Sinadd/commit/push/reset/stash/merge/despliegue. NoSQL generado/aplicado, sin bases ni producción modificadas. Estado: correcciones verificadas en los casos automatizados y visual sintético; módulo parcialmente verificado por incidencia JSpreexistente, persistenciaCLP1 y prueba integral autenticada pendientes. Heurística no garantiza óptimo global; rendimiento/banco amplio yvalidación física taller pendientes. No se inició otro slice.


### 2026-11-20 10:24 — Demostración visible CL-C1
Usuario pide ver la prueba. Repetida la prueba existente mediante ejecución en memoria sin cambiar código, Edge visible (sin headless), pasos con pausas8s antes/después y5s móvil. Pieza50x40, hojas100x100/200x100, kerf0.3; eligió100x100,20%piezas/0.45%irrecuperable/79.55%retales,2cortes completos. Proceso exit0. Capturas reales antes/escritorio/móvil/indicadores yJSON resultado en docs/evidencias/CL-C1-DEMO-20261120/. Vista aislada con servicios reales yfixture sintético, sinMySQL ni proyectos guardados; wrapperHTMLviewport en lugar del layoutautenticado. No cuenta como prueba productiva ni persistencia. Archivoscreados:antes.png,escritorio.png,movil.png,movil-indicadores.png,navegador.json en esa carpeta; único documento modificado esta bitácora. SinSQL/migraciones/commit/push/despliegue; procesos de prueba terminados; producción intacta.


### 2026-11-20 14:43 — CL-PACK: paquete completo CutList preparado, no publicado
Usuario autoriza preparar paquete completo coherente. Directorio releases/CutList-20261120-01 yZIPhermano,21archivos aplicación,3SQL manuales separados ydocumentación/evidencias. Rutas/menú candidatos derivados dee242842 +soloCutList/shellmóvil, sinarrastrarCO/Usuarios/importación. NO asumir que basecoincide producción. ComprobadorPython local verifica hashes ybloquea copiasdedestino desconocidas; prueba positiva/negativa aprobada.
Correcciones necesarias autorizadas dentropreparación: MaterialController nombre100/espesor999999.99 máximo y2decimales; prueba2/15 sinDB. VistaimportLegacy mantiene aviso hastaGuardar/cancelar; testdirty conmutaciónreal. Durantepausa aparecieron cambiosconcurrentes de diseño/diálogometadatos; usuario confirmó incluir versiónreciente ysepreservó/copió. TestJSadaptado a su diálogo real/listado ytimeoutdeinteracción; nofalsePASS por promesa pendiente.
Verificaciónfinal delcandidato exacto enTemp conbootstrap/autoload apuntando a susclases ysin.envreal:55PHP415asercionesPASS; excluye testdelcontroladorlegado nopublicado. JSactual16scripts/176asercionesPASS. Navegadorrealfixture sintético sinMySQL escritorio/móvil;fotografías reales en03_VERIFICACION. Casodecorte20%piezas/79.55%retales/0.45%pérdida;interfazreciente80%sobranteTOTAL. PHP-lint/secretpatterns/hashes/guardasdedestino aprobadas. Primerosensayosdecandidato fallaronporcargador/APP_KEYsintética delharness; corregidos solo enharness, diagnóstico conservado. gitdiff--check global detecta unespaciofinal1602 de vista concurrente, no loedité por preservar trabajoajeno; no fallo de sintaxis.
Delegacionesrealesrecibidas: /root/paquete_backend,/root/paquete_frontend,/root/paquete_database completados; /root/paquete_qa informó56PHP441/175JS antesdelúltimodiseño, luego límiteejecución yno revisiónZIP. Coordinación completó validaciónfinaldelpaquete. Archivos exactos/rutas en docs/evidencias/CL-PACK-20261120/ARCHIVOS.csv eINVENTARIO.csv delpaquete. SQL01preflight/02aplicación/03verificación preparadosrevisados sin ejecutar. No datos/Bases/InfinityFree modificados. Dependencias/schema/versiondestino yMySQLpersistencia/rollback/concurrencia pendientes. Estado PREPARADO, PUBLICACIÓNBLOQUEADA hasta comparación real ypruebasaisladas; no promesaceroerrores. Noadd/commit/push/merge/reset/stash/despliegue; ramadesarrollo yprevioíndice intacto. Próximo: revisar copia real delservidor ypreflight seguro antesdepublicar, sin comenzar otroslice.


### 2026-11-20 15:05 — CL-SEQ1: Secuencia de cortes por hoja
Usuario autoriza crear Secuencia de cortes. Se añadió details porhoja y sección enpanelDetalles usando lista_cortes delmotor existente: orden, tipo, medidaRELATIVA desdeborde delbloque, ruta/dimensiones/origen,longitud ykerf. Verticaldesdeizquierda, horizontaldesdesuperiorsegúnplano; kerfyaaplicado, no sumarlo. Datos incompletos/ausentes/malformados advierten pendiente; encajeexactocompleto0cortesválido. EscapeXSS yruta&gt; normalizada. Responsive móvil eimpresión, sin cambiar cálculo/avance/permisos/motor.
Delegacionesreales /root/secuencia_frontend implementóvista ytest39aserciones; /root/secuencia_backend_qa confirmócontrato y12PHP139; /root/secuencia_datos confirmócálculo enmemoria sinSQL/esquema. Root añadiópruebabrowser aislada yconsolidó55PHP415/215JS/16scriptsválidosPASS. Edgeheadlessreal fixture sinMySQL: dospasos50cmvertical y40cmhorizontal, kerf0.3; capturas desktop1440x1000 ymobile390x844 en docs/evidencias/CL-SEQ1. Mobilecaption corregido yrecapturado. Capturasdelavista aislada, sin navegaciónproductiva ni datos reales.
Archivos: resources/views/cutlist/index.blade.php, nuevos tests/cutlist-sequence.test.cjs ytests/cutlist-sequence-browser.cjs, documentacióncentral/frontend/estado yartefactos enumerados en docs/evidencias/CL-SEQ1/ARCHIVOS.csv. Diffexclusivo ypreservación en esa carpeta; copia inicial C:\Users\Ventas1\AppData\Local\Temp\rijaya-secuencia-5a317011b23a49079fb6bcf5ba22738e. Gitdesarrollo, índicereal intacto; noadd/commit/push/merge/reset/stash/despliegue. El único aviso diffcheckglobal esespaciofinal1602de vista preexistente, preservado.
NoSQLscripts ni modificacionesDB. Secuencia secalcula alOptimizar; no sealmacena comoresultado delproyecto. Pendienteprueba enmáquinareal/navegaciónintegral; persistenciaCLP1 noprobada aquí. Estadoimplementadoyverificado enentornosseguros disponibles. ZIP releases/CutList-20261120-01.zip preservado yNOincluyeesta sección; requiere nueva preparaciónversión para publicarla, junto con losbloqueosprevios deldestino/MySQL. No modificarInfinityFree; esperarevisiónusuario.


### 2026-11-20 15:15 — Secuencia trasladada a Detalles (CL-SEQ1-D)
Usuario pide mover tabla deSecuenciacortes al bloqueDetalles. Frontend /root/secuencia_detalles_frontend movió renderizado dentro details.cutlist-sheet-technical: escritorio solo panelDetalles, móvil Detallesdeestahoja>Secuencia. Tarjetasverticales ysaltodelínea enpanelestrecho, sin mover/cambiarcálculo, medidas,kerf,permisos oDB. Rootadaptó testbrowser a abrircadaDetalle correcto.222asercionesJS/16scriptsPASS, Edge real fixture sintético desktop/móvil capturado en docs/evidencias/CL-SEQ1-DETALLES. NoSQL ni producción; noGitadd/commit/push; índiceintacto. Archivos: vistaCutList,tests/cutlist-sequence.test.cjs,tests/cutlist-sequence-browser.cjs,bitácora yFRONTEND, artefactos enumeradosARCHIVOS.csv. ZIPanterior noactualizado. Vistaactualpreservada segúnbackup C:\Users\Ventas1\AppData\Local\Temp\rijaya-seq-detalles-ae4e74498b244a4082eb563f717dfae1; espaciofinal1602preexistente conservado. Verificaciónaislada,noproductiva; no probarMySQL/persistencia ni motor porsertrasladoUI.


### 2026-11-21 09:26 — CL-CUT-ID: identificación de cortes (cierre tras interrupción)
Solicitud20nov: seleccionar un corte delplano e identificar su número. Implementación local Frontend20nov: líneas/botones numerados porhoja, resaltadonaranja, medida ymensaje «CorteN», selecciónbidireccional plano/Detalles, teclado ymóvil; clavehoja_id:hoja_numero:orden, resetalreoptimizar. CoordenadasABS desde/hasta delmotor, sinrecalcular acomodo/kerf ni alterar piezas/retales. Corrección visual: etiqueta «seleccionado» oculta explícitamente aldesmarcar; restauraciónfoco solo si controlrealmente tenía foco, no pisar selecciónposterior.
Delegacionesreales resultados recibidos20nov: /root/corte_identificar_frontend implementóvista y43JSnuevas, /root/corte_identificar_qa revisócontrato y12PHP139+casobloquedesplazado; /root/corte_identificar_datos confirmósinBD/esquema. Coordinación añadiótests/cutlist-cut-selection-browser.cjs, verificóintegra ycerró21nov. Sinmensajes achatsindependientes.
Pruebasrepetidas21nov:17scripts/265asercionesJS aprobadas (43selección+46secuencia+88proyectos+20cálculoUI+36carrusel+32paneles), browserEdgeactual sinMySQL yredlocal: plano1→Detalles, paso2→plano, EnterrealCDP, mobileviewport, reset y2hojas mismoid/diferentenumero. Capturasreales sintéticas escritorio/corte2/móvil en docs/evidencias/CL-CUT-ID. Primeraejecución teclado requirió estabilizarfoco; se corrigió restauraciónnointrusiva ytestconPagefocus.
Alretomar detecté cambioCONCURRENTE delmotor20nov18:02(protecciónretales/tiporetal_protegido y4reconstrucciones), hash61a93cae8eda9438c11c9382225c474894129e89f9e98d0b4ad656f8eb4ad565. No lo implementé/revertí/modifiqué. Dosejercicios fallaban porrecorrido de pruebaantiguo que trataba retal_protegido comorama sinárea. AdaptaciónEXCLUSIVA de tests/Unit/CutListCalculationCorrectionTest.php reconoceese tipocomoterminal, sin suprimir aserciones deconservación. Reejecución55PHP415PASS. No atribuir fallo decontrato detest a unerrorgeométrico demotorni declarar motorconcurrente plenamenteauditado porestaUI.
Estado: identificaciónimplementada yverificada local/aisladamente, cierrecompleto delencargo. Pendientespruebadepantallaautenticadaintegral/gestotáctilfísico/cargagrande, persistenciaMySQLCLP1 yvalidacióndestino siguenfuera. NoSQLscripts/migraciones/bases/producción, noGitadd/commit/push/merge/reset/stash. Gitdesarrollo, índice deeste cierreintacto, cambiospreviosconservados incluido motorconcurrente. Diffexclusivo ylistacompletarutas en docs/evidencias/CL-CUT-ID/ARCHIVOS.csv; ZIPprevio noactualizado. Aviso diffcheckespaciofinal1602preexistente sepreservó. No iniciarotro slice sinrevisión.


## CL-CUT-EXPERIMENTO — 2026-11-21 (investigación local)

Solicitud: buscar menos de 15 cortes sin mover 12 piezas ni dos retales de V2. Backend `/root/exp_cortes_backend`, búsqueda `/root/exp_cortes_busqueda` y QA `/root/exp_cortes_qa` entregaron sus informes. Variantes: 17/17/18/15; búsqueda memoizada no mejora 15. Validación independiente: diez árboles válidos, once mutaciones rechazadas; cota matemática 15 para este acomodo y modelo de guillotina sin apilamiento, no para otros acomodos o máquinas. Decisión: conservar V2 sin cambios. Kerf 0.01 cm y geometrías exactas preservados.

Archivos: cinco herramientas `tests/experiments/cutlist_guillotine_*` y evidencias `docs/evidencias/CL-CUT-EXPERIMENTO/`; inventario completo con rutas relativas y absolutas en `archivos.csv`. Pruebas PHP/simulador/validador y capturas reales de Edge aislado satisfactorias; JSON, salidas, límites y demostración en README.md de esa carpeta. Sin SQL, migraciones, acceso a bases reales, cambios de aplicación ni producción. Git desarrollo: índice y cambios anteriores preservados, sin add/commit/push. Estado: investigación concluida; ninguna mejora implementada, sin siguiente slice. Pendiente: revisión del usuario; validación industrial fuera del alcance.
