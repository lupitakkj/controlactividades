# RIJAYA · Frontend

**Corte documental:** 13 de noviembre de 2026 · **Revisión de código:** `c86149f`. El chat **RIJAYA | 03 - Frontend** mantiene esta memoria y da continuidad al análisis, diseño y desarrollo por slices.

## Fuentes y alcance

- Se revisaron [AGENTS.md](../../AGENTS.md), el [historial maestro](../RIJAYA_HISTORIAL_MAESTRO.md), la [bitácora central](../RIJAYA_BITACORA_CAMBIOS.md), el [estado de coordinación](../agent-context/estado.md), las memorias de [Backend](BACKEND.md) y [Database](DATABASE.md), las vistas Blade, JS, CSS, rutas, controladores y el historial Git de `resources/`.
- Se leyeron turnos paginados del host local, incluidos **Revisa y describe el proyecto** (67 turnos), **Unir conversación del proyecto** (46), **Implementa el primer slice** (11), **Analiza reapertura segura de pedidos** (19), **Registra intervenciones de RIJAYA**, **RIJAYA | 00 - Coordinación**, **RIJAYA | 01 - Database**, **RIJAYA | 02 - Backend** y seis conversaciones de los pilotos COORD-03/04. Las dos consultas archivadas sobre Linear y GitHub aportaron el encargo inicial, sin resultado de interfaz recuperable. El alcance se limita a los turnos devueltos por Codex y a la documentación local. Parte de las intervenciones históricas ocurrió en otra copia del Checador.
- **Presente** significa que hay código en la revisión inspeccionada. **Antecedente** conserva el contexto y las pruebas reportadas en su momento. Las propuestas y comprobaciones pendientes se registran aparte. Esta recuperación no ejecutó la aplicación ni comprobó el estado del alojamiento.

## Estructura y componentes

- [Layout autenticado](../../resources/views/layouts/app.blade.php) y [layout de acceso](../../resources/views/layouts/guest.blade.php) cargan los puntos de entrada de [Vite](../../vite.config.js). El primero integra el [menú lateral](../../resources/views/layouts/navigation.blade.php) y el Resumen semanal cuando corresponde. Usa Figtree y Font Awesome externos. El menú alterna navegación lateral y móvil, resalta la ruta activa y aplica reglas de visibilidad por rol.
- [CSS global](../../resources/css/app.css) usa Tailwind y estilos propios, entre ellos el efecto de acceso y el Kanban. Los módulos grandes también tienen estilos y scripts inline. [app.js](../../resources/js/app.js) inicializa Alpine, carga [bootstrap.js](../../resources/js/bootstrap.js) para Axios e importa Dashboard y Agenda. Las dependencias se declaran en [package.json](../../package.json).
- [Componentes Blade](../../resources/views/components) de logo, enlaces adaptables, dropdowns, botones, etiquetas, inputs, errores, estado de sesión y diálogo reutilizable. El modal Alpine maneja Escape, navegación de foco y bloqueo del scroll. Kanban usa tarjeta y columna propias. Hay diálogos específicos en varios módulos. Los formularios combinan errores Laravel, validaciones HTML y feedback JS según cada flujo.

## Pantallas e interacciones presentes

| Pantalla | Interacción y dependencia |
| --- | --- |
| Acceso, perfil y usuarios | [Auth](../../resources/views/auth) contiene acceso, recuperación y restablecimiento de contraseña, confirmación y verificación. [Perfil](../../resources/views/profile) edita datos, contraseña y baja con confirmación. [Usuarios](../../resources/views/usuarios/index.blade.php) administra altas y datos según sus acciones Laravel. Existe plantilla de registro público, pero [las rutas de autenticación](../../routes/auth.php) carecen de `/register`. [Welcome](../../resources/views/welcome.blade.php) es una plantilla presente. |
| Actividades | [Dashboard](../../resources/views/dashboard.blade.php) con columnas y tarjetas Kanban, arrastre con SortableJS, formulario de alta con adjuntos, planificación y asignación. El [detalle](../../resources/views/modals/detalle-actividad.blade.php) y [dashboard.js](../../resources/js/dashboard.js) cubren edición, subtareas, comentarios, archivos, inicio, pausa con motivo, reanudación, cierre e historial de pausas. Hay animaciones Lottie y feedback de guardado. ActividadController entrega datos y persiste las acciones. |
| Agenda y reportes | [Agenda](../../resources/views/agenda/index.blade.php) y [agenda.js](../../resources/js/agenda.js) usan FullCalendar, locale español, vista mensual y alternativas de semana/día/lista. Incluyen selección de fechas, alta y detalle de eventos. [Reportes](../../resources/views/reportes/index.blade.php) combina filtros, gráficas Chart.js, detalle y exportación XLSX. Dependen de AgendaController y ReporteController. |
| Control Operativo | [Vista principal](../../resources/views/control-operativo/index.blade.php) con agenda plegable, tarjetas semanales, tabla con encabezado y columnas Pedido/Cliente fijos, orden, filtros, tamaños ajustables y selección de columnas. Usa `localStorage` para preferencias y exporta los pedidos visibles con Pedido, Cliente y Fecha Producción. Los filtros de Prioridad y Pedido interno siguen disponibles. Estado, abastecimiento y fecha de producción muestran guardado o error. Hay edición de actividades, diálogo de surtido con motivos y un flujo directo para Entregado. Depende de [ControlOperativoController](../../app/Http/Controllers/ControlOperativoController.php) y de pedidos, control operativo y actividades. |
| Tarjetas de Control Operativo | Cinco accesos abren el detalle semanal de total, terminados, en proceso, por iniciar y atrasados. El modal muestra pedido, cliente, estado, fecha y avance. Puede localizar y resaltar el pedido en la tabla, despejando los filtros si ocultan la fila. Escape cierra el diálogo y se devuelve el foco al disparador al cerrar. |
| Dashboard de Producción | [Vista ejecutiva](../../resources/views/dashboard-produccion.blade.php) con indicadores, periodos, tablas y detalle de pedidos. [DashboardEjecutivoController](../../app/Http/Controllers/DashboardEjecutivoController.php) entrega semanas operativas, pedidos y agregados. |
| Dashboard Dirección | [Vista](../../resources/views/dashboard-direccion/index.blade.php) con resumen, proyección semanal, planeación, meta mensual y modales de detalle. Los controles actualizan secciones mediante peticiones parciales. Los periodos se identifican con etiquetas. Planeación distingue «Meta alcanzada» de «Programado terminado». La meta mensual muestra entregado y programado según el periodo, y el detalle entregado incluye pedido, cliente, fecha e importe. [DashboardDireccionController](../../app/Http/Controllers/DashboardDireccionController.php) define semanas, rezago, periodos y métricas. |
| Resumen semanal transversal | [Modal](../../resources/views/resumen-semanal/modal.blade.php) y [contenido](../../resources/views/resumen-semanal/contenido.blade.php) del layout autenticado. Apertura automática en la semana para los roles habilitados, carga de cierre, pendientes y rezago mediante HTTP y registro de lectura por usuario y semana. Contrato en [ResumenSemanalController](../../app/Http/Controllers/ResumenSemanalController.php). |
| Despiece, Terminados y producción por producto | [Despiece](../../resources/views/despiece/index.blade.php) lista pedidos, partidas y procesos, admite captura de cantidades y N/A y exportación XLSX mensual con estado. [Terminados](../../resources/views/pedidos-terminados) presenta historial y detalle de avance, partidas y procesos desplegables. [Producción por producto](../../resources/views/produccion-producto/index.blade.php) muestra el análisis por producto. Dependen de los controladores homónimos y de pedidos, partidas y procesos. |
| Rutas de fabricación | [Vistas](../../resources/views/rutas-fabricacion) de listado, formulario con secuencia dinámica de procesos, regla por clave, previsualización de sincronización, excepciones por partida y seguimiento. RutaFabricacionController y RutaClaveController controlan acceso y persistencia. La vista previa depende del plan de cambios generado en Laravel. |
| Importaciones y calidad | [Importación de pedidos](../../resources/views/importaciones/index.blade.php) con formulario y resultado de carga. [Calidad](../../resources/views/tickets-calidad) con listado, alta y modal de detalle con archivos y cambio de estado mediante JSON. [Rutas web](../../routes/web.php) aplican permisos de vista, creación/importación y atención según el caso. |
| Compras y entradas | [Vistas de Compras](../../resources/views/compras) para proveedores, almacenes, listado/búsqueda y alta/edición de órdenes con renglones dinámicos, lectura de PDF y detalle. La recepción permite cantidades parciales con evidencia. El cierre con faltantes exige justificación y autorización. Reporte de entradas filtrable por fecha, almacén y proveedor, con exportación. Laravel valida cantidades, roles y evidencias. |
| Salidas de almacén | [Vistas](../../resources/views/almacen-salidas) para registro con selección de materiales/pedidos, historial, detalle, notificaciones, entrega, solicitud y resolución de cancelación. AlmacenSalidaController valida stock y roles. La cancelación de salidas tiene su propio flujo. El listado tiene exportación en el controlador. |
| Catálogo, existencias y Cutlist | [Catálogo](../../resources/views/catalogo-materiales/index.blade.php) busca materiales y registra cambios por fetch. [Existencias](../../resources/views/existencias/consulta.blade.php) solicita consulta por clave y hace sondeo por UUID, con estados del Bridge. [Cutlist](../../resources/views/cutlist/index.blade.php) permite editar piezas y hojas, configurar cortes, optimizar y visualizar planos SVG con cotas. La configuración del navegador se guarda en `localStorage`; el resto depende de [API](../../routes/api.php) y controladores. Las rutas web de Existencias y Cutlist están fuera del grupo principal `auth`. |

## Diseño responsivo y validaciones

- El menú lateral cambia a controles móviles alrededor de 768 px. El detalle de actividad adapta el diálogo y su contenido a 640/1024 px. El Dashboard de Producción tiene reglas a 1100, 900 y 640 px.
- Despiece tiene un recorrido móvil a 768 px de pedido → partidas → procesos. Terminados presenta tarjetas en móvil y tabla en escritorio. Control Operativo conserva una tabla con desplazamiento horizontal, columnas fijas y ajustes de tamaño. En compras y almacén se observan rejillas y controles adaptables, con scroll para tablas anchas.
- Cutlist incluye puntos de quiebre de 900, 700 y 600 px. Existencias ajusta la presentación a 380 px. Estos puntos describen el CSS presente. Quedan por verificar visualmente en los dispositivos y ventanas de cada slice, junto con teclado, foco, errores y estados vacíos.

## Correcciones e hitos recuperados

| Periodo | Antecedente y contraste |
| --- | --- |
| Julio–octubre | Git registra la evolución del modal de actividades (`1360d02`, `29e4618`, `c90290c`), la vista móvil de Despiece (`ac4673a`), ajustes en Control Operativo y salidas (`ea46292`, `aecf9c2`), el detalle desplegable de Terminados (`b929a60`) y la exportación mensual de Despiece (`305bd08`). Los componentes y flujos siguen visibles en las vistas actuales. |
| 3–10 de noviembre | Rutas de fabricación y reasignación (`79c432c`), tabla/exportación/surtido de Control Operativo (`a7028eb`), mejoras del optimizador y resultados Cutlist (`4405b81`) y menú unificado con sección activa y restauración del tema oscuro (`407289e`, `9530073`). |
| Control Operativo en los chats históricos | Se reportaron correcciones para Entrega de información comprimida, selects y fecha que desbordaban celdas, anchos desalineados, agenda demasiado alta y columnas ocultas poco visibles. La vista actual tiene tiradores, anchos sincronizados, scroll, agenda plegable y selector de columnas. Abastecimiento evolucionó para representar el surtido interno. Los chats registran el cambio de «Faltante MP» a «Pendiente», «Ninguno» separado de «—» y actividad completada al entregar. También se reportó un error de ruta `control-operativo.abastecimiento` en el servidor cuando la copia desplegada no ofrecía la ruta usada por Blade. La ruta existe en el código inspeccionado. |
| Detalle semanal de Control Operativo | Los chats registran el alta de la tarjeta En proceso, correcciones de pertenencia y formato del porcentaje, navegación al pedido y decisión de mantener el modal sin buscador dado su volumen habitual. La vista contiene las cinco categorías, el formato y la navegación. La antigua comprobación de 16 columnas corresponde a la vista anterior a quitar Prioridad y Pedido interno de la tabla. |
| Dirección, 10–11 de noviembre | Los chats describen el uso de mes calendario y la reparación de una variable de periodo no disponible. La vista actual usa `$inicioMes`. Git registra el ajuste del rezago y de la barra semanal (`2e72525`, `76feef0`, `0427b7a`), el detalle de entregados (`6411b19`), navegación y actualizaciones parciales (`759cc29`, `163ccdc`, `095c53f`), meses cerrados sin pendientes (`5c8ca95`), jerarquía y etiquetas de periodo (`434b008`, `63549a9`) y aclaración de porcentajes mensuales (`4b1b9cd`). |
| Resumen y cierre, 11 de noviembre | `ef98ee5` incorporó el Resumen semanal con lectura por usuario. `c983c33` completó los procesos activos de Despiece al marcar un pedido Terminado. Se conserva la distinción entre avance, estado operativo y fecha de cierre, corroborada en COORD-03/04 y en [la propuesta de reapertura](../agent-context/propuesta-reapertura-pedidos.md). |
| Entorno local, 13 de noviembre | La bitácora registra HTTP 500 de acceso por falta de la tabla de auditoría y fallo del Dashboard de Producción por semanas y pedidos ausentes. Después de recuperar el respaldo se reportaron login HTTP 200 y render del dashboard mediante Laravel. El inicio de sesión completo y el recorrido desde navegador con una cuenta autorizada quedaron pendientes. |

Las pruebas históricas de navegador, compilación Blade, descarga XLSX y render Laravel pertenecen a los turnos y copias que las reportaron. No constituyen una nueva prueba funcional de esta revisión.

## Pendientes y dependencias

- **Reapertura explícita · propuesta ROP-01.** Acción por pedido, diálogo con motivo, protección contra doble envío y manejo de permisos, validación y versión obsoleta. Depende de Backend para autorización y respuesta canónica y de Database para estado, fecha, versión y auditoría atómica. Acordar el efecto en listados, KPIs, almacén y rutas sin modificar las fórmulas de avance.
- **Cancelación explícita · propuesta.** El selector actual ya admite `Cancelado`. Los tres slices propuestos cubren acción y bloqueo de reactivación indirecta, clasificación y contadores, y motivo con historial. Antes de desarrollar, definir estados de origen, autorización por pedido y ediciones que conserva un cancelado.
- **Contratos por comprobar.** Los PATCH de comentario y responsable de Control Operativo y la exportación individual de salidas apuntan a métodos ausentes en los controladores inspeccionados. Reproducir en entorno aislado y acordar resultado esperado. [Rutas](../../routes/web.php) declara dos registros para Dashboard de Producción y repite varias rutas de salidas. La exportación individual carece de enlace en las vistas revisadas. Confirmar también el destino de registro y la matriz de acceso de servidor por recurso. La visibilidad del menú por sí sola no determina acceso HTTP.
- **Agenda.** FullCalendar declara `editable: true` sin un manejador de persistencia para arrastre/redimensión. Verificar qué interacción se debe ofrecer. [AgendaController](../../app/Http/Controllers/AgendaController.php) captura errores del alta con `dd()`; reproducir la respuesta a una solicitud inválida y definir el feedback.
- **Compras y Existencias.** La nueva orden lee PDF con texto en el navegador mediante PDF.js y avisa que los escaneos requieren OCR. La vista registra como antecedente un HTTP 403 con la lectura del servidor, cuya ruta sigue declarada. Existencias usa una API externa para alta y sondeo por UUID. Laravel ofrece además una ruta pública de estado por UUID. Confirmar el contrato del servicio si un slice toca esa pantalla.
- **QA de interfaz.** Verificar Tab dentro del diálogo semanal de Control Operativo y preferencias con dos cuentas en el mismo navegador, ya que las claves de `localStorage` son fijas. Probar viewport móvil, teclado, errores y respuestas vacías por flujo. Queda por comprobar la experiencia de Despiece con muchas columnas y la calidad de soluciones de Cutlist en lotes representativos. Las [pruebas del repositorio](../../tests) cubren principalmente autenticación, perfil y auditoría.

## Trabajo por slices

Usar `analisis-requisitos` para definir aceptación y `planificador-slices` para ordenar entregas. Aplicar `ejecutor-slices` al implementar una entrega autorizada y `pruebas-automaticas` para verificarla. Acordar con Backend ruta, método, campos, formato de respuesta, errores y permisos antes de depender del contrato. Incluir a Database si la interfaz cambia persistencia, integridad o consultas.

En cada intervención con cambios, registrar todos los archivos, cambios visuales y funcionales, pruebas con resultados, evidencia y dependencias pendientes. Actualizar este documento y la bitácora central con `memoria-proyectos`, y el historial maestro cuando se confirme una decisión. Omite las consultas de solo lectura en la bitácora. Los commits, el push y las acciones en producción requieren autorización explícita.


### CO-S1 — Lectura y edición

El menú de Control Operativo usa el Gate de lectura. Los controles de edición, actividades, Ventas, exportación y captura de Despiece usan sus respectivas capacidades. El estado Cancelado se muestra como valor fijo.


### CO-S1-C2 — Despiece cancelado

Despiece muestra el estado Cancelado y bloquea los controles y el envío de captura en escritorio y móvil para esas filas.

### 2026-11-17 — Control Operativo en consulta
Sin Gate editar, Abastecimiento y Fecha producción se renderizan como texto; sin Gate ventas, Entrega información también. Se conserva ordenación y controles autorizados. Evidencia: docs/evidencias/CO-S1-consulta-operador/. Regresión18 pruebas250 aserciones; visual local verificado; móvil específico pendiente.

### 2026-11-17 — Ordenación y exportación opcional
El registro del evento exportar comprueba que el botón exista. Evita interrumpir ordenación cuando el rol no exporta.24 comprobaciones navegador correctas para12 encabezados visibles;2 ocultos pendientes. Evidencia en docs/evidencias/CO-S1-ordenacion/.

### 2026-11-17 — CO-M1 móvil
Control Operativo ≤768px: cuatro columnas principales y detalle accesible por pedido con nodos originales, cierre/Escape/resize y tabla completa opcional. Pedido fijo, filtros táctiles; escritorio conserva columnas y permisos CO-S1. Única vista modificada resources/views/control-operativo/index.blade.php.18 pruebas250 aserciones y15 aserciones JS correctas; navegador real Administrador verificado, Operador visual pendiente. Ficha, parche ycapturas en docs/evidencias/CO-M1/.

### 2026-11-17 — Corrección de resize del menú
El layout y navegación comparten viewportMovil reactivo; evita conservar margen móvil al volver a escritorio. Control Operativo verificado con menú contraído64px y expandido256px, móvil y regreso sin recarga. Evidencia docs/evidencias/CO-M1-menu/. Regresión18 pruebas250 aserciones OK. Otros módulos pendientes de revisión visual; permisos sin cambios.

### 2026-11-17 — Capas del menú móvil
Layout .app-content encapsula las capas internas (relative,z-index0); menú50 y fondo40 quedan por encima. Eliminada regla duplicada que ocultaba fondo móvil. Navegador confirmó8 enlaces tocables, cierre exterior y navegación aDespiece/regreso, detalle yNueva actividad sin enviar.18 pruebas250 aserciones OK. Evidencias docs/evidencias/CO-M1-menu-movil/. Permisos ydatos sin cambios; revisión global de otros módulos pendiente.

### 2026-11-18 — USR-S1
Usuarios muestra generación criptográfica de16 caracteres, resultado identificado con Mostrar/Ocultar/Copiar/Cerrar y confirmación explícita por fila para restablecer. Solo Administrador web. Contratos JSON acordados con Backend; sin localStorage, logs de secretos ni HTML de usuario interpolado.23 aserciones sintéticas y compilación correctas; capturas reales escritorio/móvil con secretos ocultos. Restablecimiento manual confirmado por usuario; cancelación nativa real no certificada por timeout. Evidencia y límites en docs/evidencias/USR-S1/.


### 2026-11-18 11:45 — CL-S3 CutList

CutList muestra área unitaria/total y peso estimado de piezas/hojas. Peso opcional kg/hoja o kg/m² en localStorage explícito. Panel faltantes seguro con textContent; móviles mantienen scroll. Capturas reales de vista con fixtures sintéticos; recarga y equivalencia unidades probadas. Sin datos reales. Evidencias, responsables y límites en docs/evidencias/CL-S3/README.md. No producción ni publicación.


### 2026-11-18 13:29 — CL-S4: carrusel CutList

Vista cutlist/index.blade.php agrupa hoja completa (encabezado/plano/lista) y muestra una por vez. Navegación accesible, selector, Ver todas, flechas y swipe neutro; impresiónCSS conserva todas. Editor /root/cl_s4_carousel_frontend; QA/Backend/Database revisaron sineditar. Coordinación verificóDOMreal escritorio/móvil y36aserciones sintéticas; regresiónPHP19/163OK. Primera prueba encontró cierreHTMLprematuro, corregido antes de repetir. Evidencias/rutas/diff y límites en docs/evidencias/CL-S4/README.md. SinSQL/producción; impresión física ytouch físico pendientes.


### 2026-11-18 16:37 — CL-S5 paneles CutList

Frontend /root/cl_s5_frontend aplicó paneles30/70, fichas yplegables, botónfijo ytabs<=900px; IDsestables para loaders. Agente yQA agotaronlímite antesinforme; Coordinaciónverificódesktop/edición/pesos/modalconfixtureJSONsintético y32asercionespestañas+36carrusel.19tests163assertionsregresiónOK. Cambiosconcurrentes materiales/CL-S6/CL-S7 conservados porconfirmaciónusuario. Móvilvisual/zoom/impresiónreal pendientesporcorteherramienta. Evidencias/parches/rutas en docs/evidencias/CL-S5/README.md. SinSQL/producción.


### 2026-11-19 09:40 — CL-P1 guardar/cargar proyectos

Guardar/Cargar/Copia/Nuevo, proyecto activo/propietario, cambios sin guardar ydiálogo Guardar/Descartar/Cancelar; peso/config por proyecto sin localStorageglobal. Adapter de borrador local conserva editores, paneles yplanos. Copia de legado explícita Admin.78aserciones nuevas yregresión36/32; visual sintético escritorio/móvil verificado por Coordinación. SQL aún no aplicado. Inventario, contratos, responsables ylímites: docs/evidencias/CL-P1/README.md. Sin publicación ni producción.


### 2026-11-20 10:14 — CL-C1
Selectorprioridad integrado en config/load/dirty; desperdicioirrecuperable yretales separados, warning secuencia incompleta.20JSnuevas+36carrusel+32panelesPASS; Edgeheadless sintético escritorio/móvil con captura real, sin layoutautenticado. JSproyectos preexistente falla71sinmutación; original intacto, importlegacydirty pendiente. Ver ../evidencias/CL-C1/README.md.


### 2026-11-20 14:43 — PaqueteCutList
importedDraftNeedsSave evita perder aviso;borrador guardado/load/newlimpia. Usuario incluyó vista concurrentereciente condiálogometadatos ytablas;preservada. Testssimulanconfirmaciónreal ytimeout,176JS/16scriptsPASS. Capturasrealesfixtureensobreescritorio/móvil; layoutcandidatogeneradoHEAD+CutList+shellsinCOgates. No navegaciónproductivaverificada. Ver ../../releases/CutList-20261120-01/LEER_PRIMERO.md.


### 2026-11-20 15:05 — CL-SEQ1
Editor /root/secuencia_frontend: details.cutlist-cut-sequence porhoja ypanelDetalles, tablaresponsive/caption yprint. Orden/tipo/medida relativa/bloque/longitud/kerf; estadosincompleto/ausente/malformado y0exacto.39nuevas+176regresiónJS aprobadas; Root55PHP415 ybrowserrealaislado capturado. Solo cambiavista más2tests; motor/paqueteZIP intactos. Ver ../evidencias/CL-SEQ1/README.md.


### 2026-11-20 15:15 — Secuencia en Detalles
Secuenciafuera delplano; enpanelDetallesdesktop yDetallesdeestahoja móvil. Tarjetasadaptadasa panelestrecho.222JS/16scripts ybrowserrealaisladoPASS; capturas en ../evidencias/CL-SEQ1-DETALLES. SoloUI/tests; sinmotorSQLGitpublicación.


### 2026-11-21 09:26 — CL-CUT-ID
Botones28pxsobreplano conbadgeN yaria-pressed, colorselección ymensajeCorteN; pasosDetallesactivanlinea yviceversa. Teclado/mobile, resetyhojasindependientes.43JSnuevas+222regresiones=265PASS;browserrealaislado2hojas/Enter/ida-vueltaPASS. Etiqueta hidden!important yrestauraciónfoco nointrusiva. CoordenadasABS,sinmotor/DB. Rootcerrótrasarranqueintermedio. Ver ../evidencias/CL-CUT-ID/README.md.
