# Estado común de Rijaya

Fecha: 2026-11-11. Revisión de la aplicación inspeccionada: `70a8889`. Alcance: Control Operativo, revisión estática de solo lectura.

## Decisiones y arquitectura

- El agente principal coordina y conserva este registro. Se definen cuatro perfiles nativos por proyecto. La prueba delegó tres revisiones primero y QA al liberarse un cupo. La herramienta de esta sesión solo permite dar nombre e instrucciones al subagente; la selección de un perfil TOML por nombre queda pendiente de probar en un chat que la exponga.
- El flujo verificado es ruta web autenticada → ControlOperativoController → Eloquent → Blade. Los cambios de base se preparan como SQL manual para phpMyAdmin según AGENTS.md. El esquema efectivo queda fuera de esta prueba.

## Contrato observado

| Frontera | Contrato confirmado en el código | Por confirmar |
| --- | --- | --- |
| Backend → Blade | GET `/control-operativo` entrega `pedidos`, `pedidosActivos` y `avanceGlobal` a `control-operativo.index`. | Experiencia en navegador y reglas de acceso por rol. |
| Blade → backend | POST `/control-operativo/exportar` envía `pedido_ids` de filas visibles. Laravel valida un arreglo de 1 a 5000 enteros distintos. La vista espera XLSX o JSON de error. | Exportación con IDs ajenos y comportamiento con cuentas de distintos roles. |
| Backend → MySQL | Eloquent espera un control y varias actividades por pedido, y carga partidas, despiece y procesos. | DDL, índices, unicidad y claves foráneas efectivos. |

## Informes de la prueba

| Rol | Evidencia confirmada | Riesgo o pendiente |
| --- | --- | --- |
| Frontend | La exportación usa las filas visibles y el modal semanal maneja Escape y devuelve el foco. [Vista](../../resources/views/control-operativo/index.blade.php#L3281), [teclado](../../resources/views/control-operativo/index.blade.php#L5418). | Verificar que Tab permanezca en el diálogo. Las preferencias usan claves fijas; probar aislamiento entre cuentas en el mismo navegador. |
| Backend | Las rutas PATCH de comentario y responsable referencian métodos ausentes del controlador. [Comentario](../../routes/web.php#L219), [responsable](../../routes/web.php#L241), [controlador](../../app/Http/Controllers/ControlOperativoController.php#L22). | Reproducir el fallo y definir el comportamiento esperado antes de corregirlo. |
| Database | Se cargan pedidos sin paginar con orden numérico por CAST y se repite la consulta de procesos activos por pedido. [Controlador](../../app/Http/Controllers/ControlOperativoController.php#L22), [procesos](../../app/Http/Controllers/ControlOperativoController.php#L599), [relaciones](../../app/Models/Pedido.php#L120). | Medir impacto con una copia aislada y verificar unicidad de `control_operativo.pedido_id` antes de cambiar las operaciones de creación. |
| QA | Las rutas revisadas requieren autenticación. La exportación selecciona por ID sin filtrar por usuario y el método de desactivación carece de autorización por recurso. No se localizaron pruebas específicas bajo `tests/`. [Rutas](../../routes/web.php#L131), [exportación](../../app/Http/Controllers/ControlOperativoController.php#L159), [desactivación](../../app/Http/Controllers/ControlOperativoController.php#L384). | Contrastar con la matriz de negocio antes de concluir que hay acceso indebido. |

## Avance, tareas y pruebas

- **Verificado · coordinador:** cuatro informes recibidos y consolidados. Los especialistas no ejecutaron Laravel, no consultaron bases ni escribieron archivos.
- **Pendiente · backend → QA:** confirmar expectativa para comentario y responsable y reproducir las dos rutas en un entorno aislado.
- **Pendiente · QA + backend:** conseguir la matriz de permisos y probar invitado, rol autorizado, rol denegado e ID fuera de alcance.
- **Pendiente · database:** revisar esquema y plan de consulta en una copia autorizada; depende de disponer de un volcado o entorno aislado.
- **Pendiente · frontend + QA:** comprobar el foco del modal y las preferencias con teclado y cuentas de prueba.
- **Verificado · coordinador · 2026-11-11 (`550815a`):** la herramienta expuso y aceptó los cuatro tipos nativos definidos en `.codex/agents/`; los cuatro entregaron informes para ROP-01. El puente entre chats sigue siendo una propuesta de fase 2.

## ROP-01 · Reapertura de pedidos terminados

- **Propuesta pendiente de aprobación:** [reapertura segura en Control Operativo](propuesta-reapertura-pedidos.md), revisión `550815a`, 2026-11-11. El contrato propone permiso por pedido, transición con versión, auditoría atómica, cierre explícito tras retrabajo y clasificación operativa independiente del avance. No se implementó ningún cambio funcional.
- **Verificado · frontend, backend, database y qa:** cuatro informes independientes recibidos y contrastados mediante lectura del repositorio. No hubo ejecución de la aplicación ni consultas a bases de datos.
- **Pendiente · coordinación y negocio:** confirmar roles, cierre tras retrabajo, tratamiento de históricos, Almacén, Ruta Clave e inconsistencias previas. **Pendiente · database:** comprobar el esquema en una copia aislada. **Pendiente · frontend, backend y qa:** confirmar el contrato y ejecutar las pruebas de aceptación después de la aprobación e implementación.

## COORD-03 · Piloto de comunicación entre chats

- **Prototipo local implementado:** [verificaciones previas](resultado-piloto-coord-03.md), revisión base `550815a`, 2026-11-11. App Server respondió por stdio y las pruebas locales de SQLite pasaron. El entorno anterior no detectó una cuenta iniciada. El resultado posterior reportado por el usuario se distingue de las verificaciones locales en la revisión COORD-04.

## COORD-04 · Ampliación a cuatro especialidades

- **Piloto real completado:** cuatro conversaciones distintas, cuatro estados `accepted`, recuperación de Database y un único `qa_acknowledged` con veredicto `criterios_distintos`, corroborados en SQLite de solo lectura. La corrección de citas múltiples pasó 12 pruebas locales. [Evidencia y hash del paquete](resultado-piloto-coord-04.md#cierre-del-piloto-real)
- [Diseño y criterios aprobados](propuesta-coord-04.md). El antecedente de COORD-03 en `acknowledged` con `qa_receipts=1` se conserva como resultado reportado por el usuario.

## COORD-05 · Desarrollo colaborativo controlado

- **Fase 1 local implementada y verificada:** 23 pruebas pasaron y la demostración ficticia generó un paquete con tres parches y un acuse QA local, pendiente de aprobación humana. El piloto real con cuatro chats Codex queda pendiente de autorización. [Resultado local y limitaciones](resultado-coord-05-fase-1.md) · [Diseño](propuesta-coord-05.md)
- **Fase 2 · NO-GO:** la sonda sin inferencia de App Server pudo escribir en una carpeta hermana con las políticas `readOnly` y `workspaceWrite`. El modo Windows explícito rechazó el RPC completo, incluido el control positivo. Se requiere aislamiento verificado y un punto de entrada real antes de solicitar autorización para el piloto. [Auditoría y criterios](auditoria-coord-05-fase-2.md)
- **Fase 3 · diseño pendiente de autorización:** se propone una VM Windows por rol, un coordinador en el host, un canal privado y propuestas de texto validadas antes de generar parches. La causa interna del fallo de App Server sigue abierta. El NO-GO se mantiene hasta comprobar el aislamiento y la recuperación con los criterios establecidos. [Propuesta de aislamiento](propuesta-aislamiento-coord-05.md)
- **Rediseño secuencial autorizado para simuladores:** cuatro identidades persistentes con un cupo global, despacho por dependencias y recuperación sin reenvío automático. El diseño anterior de aislamiento se conserva como referencia. [Propuesta Sequential Worker](propuesta-secuencial-coord-05.md)
- **Sequential Worker local implementado y verificado:** 28 pruebas pasaron y dos folios completaron ocho turnos simulados con un cupo global persistente. La recuperación real y la integración con App Server quedan fuera de esta fase. Se mantiene el NO-GO para agentes reales. [Resultados y comandos](resultado-coord-05-secuencial.md)
- **Auditoría de integración · NO-GO:** el binario instalado es `0.167.0-alpha.4.1`. Su esquema admite salida estructurada. Falta verificar el catálogo efectivo, el bloqueo de despacho de herramientas y su persistencia al reanudar. La auditoría no ejecutó inferencia. [Capacidades, diseño y canarios](auditoria-integracion-codex-coord-05.md)
- **Banco offline para alpha.4.1 implementado · NO-GO:** 36 pruebas automatizadas pasaron. El banco registró 32 escenarios conformes, un fallo de HTTP loopback en Node con permisos y 12 sin medir. La certificación del trabajador App Server y cualquier prueba con inferencia quedan pendientes. [Matriz y comandos de Windows](resultado-banco-canarios-coord-05.md)
- **Perímetro de red · diseño pendiente de aprobación:** el hijo Node 24.15.0 con `--permission` realizó un GET directo al canario loopback. Se propone VM offline sin NIC, bloqueo de sockets del ejecutor dentro del invitado y canal no IP autenticado. La futura inferencia exige una salida separada y acotada. **NO-GO** hasta verificar el perímetro. [Diagnóstico, matriz y pruebas](propuesta-perimetro-red-coord-05.md)


## CL-P1 — Proyectos CutList · 2026-11-19 09:40

Código local implementado, parcialmente verificado. Propietario/Administradorweb; tablas independientes, snapshot/config/peso por proyecto yguardado versionado. Nuevas rutasweb/auth/CSRF sustituyen APIglobal de piezas/hojas; legadointacto, copia explícita soloAdmin. SQL manual preparado NO aplicado; Guardar/Cargar reales requieren esquema ypruebas MySQLaislado.42tests287assertions y146JS; visual conJSONsintético, noMySQL. Informes reales Backend/Frontend/Database/QA recibidos; Coordinación integra. Detalles/evidencias yarchivos en ../evidencias/CL-P1/README.md. SinGitpublicación niInfinityFree.


## CL-C1 — 2026-11-20 10:14
Correcciones locales de motor/prioridades/métricas implementadas;54PHP426aserciones y88JS aprobadas, navegador sintético real escritorio/móvil. Backend/Frontend/QA/Database internos entregaron informes. SinSQL/Gitpublicación/producción. Módulo parcialmente verificado: JSproyectos preexistente ypersistenciaCLP1 pendientes. Inventario/diff/evidencias en ../evidencias/CL-C1/README.md.


## CL-PACK — 2026-11-20 14:43
Paquete local preparado21runtime/3SQL conmanifest/verificadorlocal/ZIP. Nuevavistaautorizadaincluida.55PHP415 y176JS+capturasaisladasPASS; QAinterno parcialporlímite yCoordinacióncerró validación. Destino/schema/MySQLpersistente pendientes, NO publicar aún. SinGitpublicación/SQLreal/producción. LEER_PRIMERO en../../releases/CutList-20261120-01/.


## CL-SEQ1 — 2026-11-20 15:05
Secuenciacortes local implementada,55PHP415/215JS/capturasaisladasPASS. BackendQA/Database informaroncontrato sinDB; Frontendimplementóvista ytest; Rootconsolidó. Se recalcula alOptimizar,noguardarespuesta. ZIP01anterior preservado/sinsecuciónnueva; publicaciónpendientedestino/MySQL. Ver ../evidencias/CL-SEQ1/README.md.


## CL-CUT-ID — 2026-11-21 09:26
Identificacióndecortes localfinalizada:265JS,55PHP415,browserrealaisladoPASS; Frontendimplementó yBackendQA/Database revisaron. Motorconcurrente deprotecciónretalespreservado; prueba acepta nuevotiponodo conservandoárea. SinSQL/publicación/ZIPnuevo. Pendientes generalesdestino/MySQL e interacciónproductiva fuera delencargo. Ver ../evidencias/CL-CUT-ID/README.md.


## CL-CUT-EXPERIMENTO — 2026-11-21 (investigación local)

Solicitud: buscar menos de 15 cortes sin mover 12 piezas ni dos retales de V2. Backend `/root/exp_cortes_backend`, búsqueda `/root/exp_cortes_busqueda` y QA `/root/exp_cortes_qa` entregaron sus informes. Variantes: 17/17/18/15; búsqueda memoizada no mejora 15. Validación independiente: diez árboles válidos, once mutaciones rechazadas; cota matemática 15 para este acomodo y modelo de guillotina sin apilamiento, no para otros acomodos o máquinas. Decisión: conservar V2 sin cambios. Kerf 0.01 cm y geometrías exactas preservados.

Archivos: cinco herramientas `tests/experiments/cutlist_guillotine_*` y evidencias `docs/evidencias/CL-CUT-EXPERIMENTO/`; inventario completo con rutas relativas y absolutas en `archivos.csv`. Pruebas PHP/simulador/validador y capturas reales de Edge aislado satisfactorias; JSON, salidas, límites y demostración en README.md de esa carpeta. Sin SQL, migraciones, acceso a bases reales, cambios de aplicación ni producción. Git desarrollo: índice y cambios anteriores preservados, sin add/commit/push. Estado: investigación concluida; ninguna mejora implementada, sin siguiente slice. Pendiente: revisión del usuario; validación industrial fuera del alcance.
