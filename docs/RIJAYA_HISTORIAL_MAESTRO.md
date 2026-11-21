---
name: rijaya-memoria
description: Consulta y actualización del historial, decisiones y cambios del sistema Laravel RIJAYA.
---

# Skill: Memoria permanente de RIJAYA

## Objetivo

Mantener una fuente documental centralizada y actualizada del proyecto RIJAYA.

## Instrucciones

Antes de realizar cualquier modificación:

1. Leer `AGENTS.md`.
2. Leer `docs/RIJAYA_HISTORIAL_MAESTRO.md`.
3. Leer `docs/RIJAYA_BITACORA_CAMBIOS.md`.
4. Revisar el código real relacionado con la solicitud.
5. Identificar módulos, dependencias y riesgos.
6. Distinguir información confirmada de propuestas.

## Al realizar cambios

- Trabajar en el módulo solicitado.
- Respetar las reglas existentes.
- Conservar compatibilidad cuando sea posible.
- No modificar la base de datos de producción sin autorización.
- No desplegar cambios automáticamente.
- Ejecutar pruebas disponibles y documentar sus resultados.

## Registro obligatorio

Después de cada intervención con cambios, agrega un registro al final de `docs/RIJAYA_BITACORA_CAMBIOS.md`. Omite las consultas de solo lectura.

Registrar:

- Fecha y hora.
- Módulo.
- Solicitud original.
- Problema encontrado.
- Solución aplicada.
- Archivos modificados.
- Cambios SQL.
- Pruebas realizadas.
- Estado de despliegue.
- Pendientes.

Nunca eliminar entradas anteriores.

Si únicamente se propone una solución, marcarla como PROPUESTA.

Si se modifican archivos locales, no indicar que están publicados en producción.

## Actualización del historial maestro

Cuando una regla de negocio, decisión arquitectónica o funcionalidad quede confirmada, actualizar el historial maestro con la fecha y su estado.

## Finalización de cada tarea

Entregar un resumen que incluya:

1. Qué cambió.
2. Qué archivos se modificaron.
3. Qué pruebas se realizaron.
4. Si se actualizó la bitácora.
5. Si está pendiente subir a GitHub.
6. Si está pendiente publicar en producción.

Si no se puede escribir en los archivos, entregar el registro listo para copiar y explicar que no se guardó.
## Reglas del Checador verificadas en el repositorio

### 2026-11-13 — Entorno, permisos y avance

**Estado:** Verificado por inspección estática del repositorio.

- `composer.json` declara Laravel `^12.0` y PHP `^8.2`.
- `config/database.php` define la conexión MySQL y lee `DB_CONNECTION`. La plantilla `.env.example` y el valor de respaldo de la configuración usan SQLite. MySQL es el motor indicado por `AGENTS.md`. La configuración efectiva de producción queda por verificar cuando un cambio dependa de ella.
- `routes/web.php` contiene un grupo protegido con `auth` y acciones con permisos `can:`, entre ellas la importación de pedidos y los tickets de calidad. Al intervenir una ruta o acción, revisar sus controles de acceso.
- El avance se calcula en `app/Models/Pedido.php` y en puntos específicos como `app/Http/Controllers/DespieceController.php`, `app/Http/Controllers/RutaClaveController.php` y `app/Services/AsignarRutaPorClave.php`. Preservar estos cálculos al intervenir otros módulos.
- `database/sql/` contiene scripts SQL manuales. Para los cambios de RIJAYA, la política vigente exige SQL MySQL manual. El usuario ejecuta los scripts productivos en phpMyAdmin.
- InfinityFree es el alojamiento indicado en `AGENTS.md`. La configuración del alojamiento no se verificó en esta revisión. Cualquier cambio en producción requiere autorización explícita.

### 2026-11-13 — Memoria de Backend por slices

**Estado:** Decisión de trabajo confirmada para RIJAYA. El chat **RIJAYA | 02 - Backend** mantiene el inventario y la continuidad de los slices en [BACKEND.md](especialidades/BACKEND.md). La bitácora central registra las intervenciones y el historial maestro conserva las decisiones confirmadas. El inventario identifica las dependencias de Frontend y Database y distingue la evidencia del repositorio de los antecedentes y las propuestas.


### 2026-11-13 — Memoria de Frontend por slices

**Estado:** Decisión de trabajo confirmada. El chat **RIJAYA | 03 - Frontend** mantiene el inventario, historial de interfaz y continuidad de los slices en [FRONTEND.md](especialidades/FRONTEND.md). Cada intervención con cambios registra cambios visuales y funcionales, archivos, pruebas y dependencias con Backend o Database en la memoria y la bitácora central.

### 2026-11-13 — Rol del Coordinador General

**Estado:** Decisión confirmada y documentada localmente. [AGENTS.md](../AGENTS.md) enlaza la [guía del Coordinador General](agent-context/coordinador-general.md). La guía define la coordinación por slices, el SQL manual y los requisitos de verificación, autorización y entrega. La autorización explícita aplica también a los commits locales.

### 2026-11-13 — Inicialización de Composer sin migraciones automáticas

**Estado:** Decisión confirmada en SLICE 0. `composer.json` conserva los pasos de inicialización ajenos a las migraciones. La [guía de auditoría](bitacora-interna.md#activación-mediante-sql-manual) documenta el SQL manual vigente. La bitácora registra intervenciones con cambios y omite consultas de solo lectura.

### 2026-11-13 — Acceso de Ventas a Importación de pedidos

Ventas y Gerencia Ventas pueden abrir Importación y cargar pedidos. Laravel reconoce ambas capacidades mediante los roles existentes y conserva las concesiones de Spatie para las demás cuentas.


### CO-S1 — Autorización de Control Operativo

La precedencia aplica las capacidades de un solo rol reconocido del guard web. El orden es Administrador, Gerente Producción, Supervisor, Gerencia Ventas, Producción, Calidad, Operador de producción y Diseñador. El nombre Gerente Producción se verificó en el catálogo local. La cancelación y la reactivación de cancelados quedan bloqueadas hasta CO-S3.


### CO-S1 — Persistencia de surtido y consulta de cancelados

El primer surtido asigna explícitamente el valor validado dentro de la misma transacción que la actividad. Despiece mantiene los pedidos cancelados visibles para consulta y bloquea su captura en escritorio y móvil, además de la protección del servidor.

### 2026-11-17 — Presentación de campos sin permiso
Decisión confirmada por usuario: Operador de producción consulta Abastecimiento, Fecha de producción y Entrega de información como texto. Se mantienen la matriz CO-S1, jerarquía y protección HTTP existentes. Verificación y evidencia local registradas en bitácora.

### 2026-11-17 — CO-M1: consulta móvil de Control Operativo
Decisión autorizada: móvil presenta Pedido, Cliente, Estado yAvance, con Pedido fijo ydetalle por pedido para otros datos yactividades. Conserva tabla completa de escritorio, permisos y cálculo de avance. Detalle reutiliza controles existentes, sin duplicarlos. Implementación local ypruebas documentadas en docs/evidencias/CO-M1/README.md; visual Operador pendiente. Sin despliegue ni SQL.

### 2026-11-18 — Arranque local de MariaDB sin precarga del buffer
Recuperación autorizada: respaldo físico offline verificado y dump lógico antes de cambiar my.ini local. Se conserva innodb_buffer_pool_load_at_startup=0 tras ensayo en copia y comprobación del servicio127.0.0.1:3307. No borrar ibdata1/logs ni habilitar force_recovery como procedimiento rutinario. Ver bitácora para aviso pendiente de importaciones y límites de comprobación. No afecta InfinityFree.

### 2026-11-18 — USR-S1: contraseñas temporales exclusivas de Administrador
Decisión autorizada: Administrador del guard web puede generar y entregar la temporal exacta al crear cuentas y restablecer por usuario. Las actuales siguen como hash no recuperable. No conservar temporales en sesión, logs o almacenamiento del navegador; respuestas privadas no-store. Restablecimiento rota remember_token sin garantizar cierre de sesiones abiertas. No se requiere esquema nuevo. Verificación y límites en docs/evidencias/USR-S1/README.md.


### 2026-11-18 11:20 — CL-S2: contrato geométrico local de CutList

Veta vertical requiere giro autorizado globalmente y por pieza; si no es posible, conservar la unidad no colocada. Kerf se exige entre piezas, no contra borde exterior. Implementado localmente;6 pruebas98 aserciones sin DB. Sin despliegue; ver bitácora y docs/evidencias/CL-S2/README.md. No implica garantía de optimalidad ni cierre de seguridad CL-S1.


### 2026-11-18 11:45 — CL-S3: área/peso opcional y faltantes (local)

Área automática m²; peso opcional kg/hoja o kg/m² conservado solo en navegador y recibido como configuración. Sin esquema nuevo ni persistencia central. Faltantes por material estimados por geometría, diferenciando incompatibles y límites. Implementado localmente;19tests163assertions y visual sintético aprobados; HTTP Laravel real pendiente. Ver docs/evidencias/CL-S3/README.md y bitácora. Sin despliegue.


### 2026-11-18 13:29 — CL-S4: presentación de hojas en carrusel (local)

Decisión autorizada: una hoja completa por vez, Anterior/Siguiente, indicador/selector y Ver todas; resumen queda fuera. Nodos originales conservan planos, cotas y selección. No cambia cálculo. Implementación y pruebas aisladas en docs/evidencias/CL-S4/README.md; gesto físico e impresión real pendientes. Sin despliegue.


### 2026-11-18 16:37 — CL-S5: distribución de trabajo CutList (local)

Autorizado: configuraciónizquierda≈30%, resultadosderecha≈70%, scrollindependiente yOptimizar accesible; móvilpestañas. IDsestables conservan editores/pesos/carrusel. Usuario confirmó preservar trabajo concurrente materiales/CL-S6/CL-S7. Implementación local; pruebas aisladas aprobadas yvisualmóvil/zoompendingporherramientainterrumpida. Ver docs/evidencias/CL-S5/README.md. Sin despliegue niSQL.


### 2026-11-18 17:12 — Autorización permanente de arranque local

Usuario autorizó recuperar y mantener arranque directo MariaDB3307/Checador8001. Procedimiento en tools/iniciar-checador.ps1 y guía del Coordinador; no abrir XAMPP ni repetir confirmación para este alcance local. Sin autorización implícita de reparaciones, escrituras SQL, cambios de esquema, tareas/servicios Windows o producción. Recuperado yverificado localmente; detalle en docs/evidencias/MYSQL-ARRANQUE-20261118/README.md.


### 2026-11-19 09:40 — CL-P1: proyectos privados CutList (código local)

Decisión confirmada: propietario por sesión, Administrador guard web gestiona; tres tablas nuevas sin migrar legado automáticamente. Guardado manual atómico yversionado, carga coherente, configuración/peso/snapshotmaterial por proyecto. Borrador en memoria no usa CRUDglobal. Copia explícita de datos anteriores soloAdmin, sin modificar originales. SQL preparado, no aplicado; Guardar/Cargar reales pendientes de esquema ypruebas MySQL aislado.42pruebas287aserciones y146JS, visual sintético escritorio/móvil. Ver docs/evidencias/CL-P1/README.md. Sin despliegue.


### 2026-11-20 09:58 — Inicio local verificado
Decisión confirmada por usuario: cada inicio de Checador exige conexión real Laravel/PDO a127.0.0.1:3307/checador_final, más HTTP200 y segunda consulta tras5s. tools/iniciar-checador.ps1 usa tools/verificar-mysql-local.php, con guardas de destino y sin secretos. No declarar disponible por puerto/login únicamente. Recuperación actual exitosa, APPCRASH20nov causa raíz pendiente; no autoriza reparaciones de datos ni servicios/tareasWindows. Detalle en bitácora y evidencia MYSQL-ARRANQUE-20261120.


### 2026-11-20 10:14 — CL-C1: criterios de cálculo CutList
Decisión autorizada: prioridades efectivas (colocar piezas primero; después tableros/desperdicio/retales), área consumida evita premiar hoja grande; retal útil comparte umbrales con estadísticas. Desperdicio porcentual es área irrecuperable, separado de retales. Secuencia completa exige explicar todas las piezas y cortes. Implementado localmente54PHP/426 y88JS, visual sintético real. Sin óptimo global ni despliegue; incidencia JSproyectos ypersistencia CLP1 pendientes. Ver evidencias/CL-C1/README.md.


### 2026-11-20 14:43 — Candidato modular CutList
Paquete local21archivos conrutas/menú exclusivosCutList derivadosdee242842; guardas porhash bloquean destinosdistintos. Usuario autorizó incluir yverificar vistareciente concurrente. Correcciones catálogo100/2decimales eimportdirty incluidas.55PHP415 y176JS; sinSQL/publicación. Es candidato, no versiónproductiva confirmada. Detalle releases/CutList-20261120-01/LEER_PRIMERO.md.


### 2026-11-20 15:05 — CL-SEQ1
Secuencia visible porhoja usa contratoexistente sinrecalcular: medida relativabloque, izquierda/arriba segúnplano, kerfnoadicional. Completa/pendiente/encajeexacto diferenciados. Desktop/móvil/Detalles eimpresión implementados;55PHP415 y215JS ycapturasrealesaisladasPASS. SinSQL/nuevapersistencia. ZIP20261120-01 permanece versiónanterior, noincluyeUI nueva. Ver evidencias/CL-SEQ1/README.md.


### 2026-11-21 09:26 — CL-CUT-ID
Líneasnumeradas yselecciónbidireccional plano/Detalles porhoja:número:orden, coordenadasABS delmotor yestado solosobre resultadoactual. Implementación20nov/cierre21nov;265JS/55PHP415 ybrowserrealaisladoPASS. Motorconcurrente retal_protegido noeditado; prueba adaptada sinrebajar conservación. SinSQL/publicación/actualizarZIP. Evidencia CL-CUT-ID.


## CL-CUT-EXPERIMENTO — 2026-11-21 (investigación local)

Solicitud: buscar menos de 15 cortes sin mover 12 piezas ni dos retales de V2. Backend `/root/exp_cortes_backend`, búsqueda `/root/exp_cortes_busqueda` y QA `/root/exp_cortes_qa` entregaron sus informes. Variantes: 17/17/18/15; búsqueda memoizada no mejora 15. Validación independiente: diez árboles válidos, once mutaciones rechazadas; cota matemática 15 para este acomodo y modelo de guillotina sin apilamiento, no para otros acomodos o máquinas. Decisión: conservar V2 sin cambios. Kerf 0.01 cm y geometrías exactas preservados.

Archivos: cinco herramientas `tests/experiments/cutlist_guillotine_*` y evidencias `docs/evidencias/CL-CUT-EXPERIMENTO/`; inventario completo con rutas relativas y absolutas en `archivos.csv`. Pruebas PHP/simulador/validador y capturas reales de Edge aislado satisfactorias; JSON, salidas, límites y demostración en README.md de esa carpeta. Sin SQL, migraciones, acceso a bases reales, cambios de aplicación ni producción. Git desarrollo: índice y cambios anteriores preservados, sin add/commit/push. Estado: investigación concluida; ninguna mejora implementada, sin siguiente slice. Pendiente: revisión del usuario; validación industrial fuera del alcance.
