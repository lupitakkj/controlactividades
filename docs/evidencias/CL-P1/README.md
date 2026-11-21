# CL-P1 — Guardar y cargar proyectos privados de CutList

## Resultado y alcance

Código implementado localmente. **PARCIALMENTE VERIFICADO**: SQL preparado pero no aplicado; persistencia/rollback/concurrencia en MySQL aislado siguen pendientes. Guardar/Cargar en la aplicación real responden503 con aviso mientras falte estructura. Optimización de borrador no necesita esas tablas. No se desplegó ni cambió producción.

## Ficha obligatoria

1. Identificador CL-P1 (CL-S3 ya corresponde a área/peso/faltantes).
2. Nombre: Guardar, cargar y copiar proyectos privados.
3. Objetivo: recuperar datos/configuración propios sin mezclar usuarios/proyectos.
4. Requisitos: propietario por sesión; Administrador guardweb gestiona; snapshot piezas/hojas/materiales/pesos/configuración.
5. Alcance: borrador en memoria, guardado manual, copia, listado/búsqueda, carga, versión, CSRF y cierre del CRUDglobal; legado intacto con copia explícita Admin. No eliminación de proyectos ni migración automática.
6. Especialidades: Backend modelos/policy/service/controller/unit; Frontend vista/testNode; Database2SQL; QA revisión; Coordinación rutas/HTTP/fixture/documentación/evidencias.
7. Archivos y responsables: tabla completa abajo.
8. Dependencias: Laravel12/PHP8.2/MySQLInnoDB; sesiónweb existente, tablas nuevas pendientes. Sin librerías añadidas.
9. DB:3CREATE nuevas; ningún ALTER/DML sobre legado. Scriptsmanuales no aplicados.
10. Aceptación: snapshot/copia/dirty/cambio de contexto aprobados en fixtures; privacidad cubierta por policy/HTTPsinSQL yfixtureUI. Atomicidad/lock/version de MySQL requieren prueba real aislada. No dar por cerrado ese criterio.
11. Pruebas:42PHP/287assertions;78proyectosJS+36carrusel+32paneles;13scriptsparseados; lintPHP/Bladecompilada/diff--checkOK.
12. Evidencias: logs, capturas reales con datos sintéticos, DOMsnapshots, JSON de prueba, patch ypreservación.
13. Riesgos: persistencia/DDLsinensayar; servidorMySQLlocal con cierres anteriores no es entorno de pruebas; reintento POST tras respuesta perdida puede duplicar porque nohayclaveidempotente. Busy no garantiza exact-once. Producción por verificar.
14. Reversión: respaldo ypatch exclusivo. No restaurar archivos completos con trabajo previo. No DROP automático ni borrar proyectos. Revertir rutas/vista/controladores como paquete, evitando reabrir datos privados por API.
15. Estado: código preparado yverificado parcialmente; sin Gitpublicación ni producción.

## Delegaciones reales

| Ejecución | Responsable | Estado y resultado |
|---|---|---|
| /root/cl_p1_database | Database | Completada:2SQL estáticos, no ejecución. |
| /root/cl_p1_backend | Backend inicial | Trabajo parcial interrumpido: modelos/policy/servicio inicial. |
| /root/cl_p1_frontend | Frontend inicial | Trabajo parcial interrumpido: adapter e interfaz inicial. |
| /root/cl_p1_backend_finish | Backend reanudado | Completada:controller/servicio coherente/unit13/62; legadoAdmin añadido. |
| /root/cl_p1_frontend_finish | Frontend reanudado | Completada:vista y78aserciones,regresión36/32. |
| /root/cl_p1_qa_finish | QA | Completada:revisión estática, hallazgos corregidos; noejecución. |
| /root | Coordinación | Rutas,HTTP10/62,fixture,navegador,preservación ymemoria. |

No se enviaron mensajes a chats independientes. Los resultados de fixtures no son pruebas MySQL. Responsabilidad única de edición por archivo; las reanudaciones no se solaparon con agentes anteriores.

## Contrato y conservación

Proyectos/cabecera/hijos independientes; usuario_id lo asigna servidor y no se acepta del navegador. IDs recibidos de filas son claveslocales del snapshot, nunca IDs globales para localizar registros ajenos. SQL guarda material_nombre/espesor y peso porhoja; configurar/guardar/cargar no usa localStorage global. UIescapa al renderizar y conserva valores originales.

GET/POST /cutlist/proyectos; GET/PUT /cutlist/proyectos/{proyecto}; POST /cutlist/proyectos/optimizar y /importar-legado. Grupo web/auth/CSRF. CRUDglobal de /api/piezas,/api/hojas y/api/cutlist/optimizar retirado; Bridge conservado. Catálogo compartido /api/materiales bajo web/auth/CSRF, con snapshots históricos independientes.

Los datos anteriores siguen en tablas originales. Solo Administradorweb puede pedir copia explícita a borrador; no modifica ni guarda originales. Material ausente ylímites excedidos se rechazan sin inventar/truncar. Guardar posterior crea proyecto propio según sesión.

## Pruebas reproducibles

```powershell
php vendor/phpunit/phpunit/phpunit --no-configuration --bootstrap vendor/autoload.php --do-not-cache-result tests/Unit/CutListProjectTest.php tests/Unit/CutListOptimizerTest.php tests/Unit/CutListMaterialSummaryTest.php tests/Unit/CutListWeightValidationTest.php tests/Feature/CutListProjectsHttpTest.php
node tests/cutlist-projects.test.cjs
node tests/cutlist-carousel.test.cjs
node tests/cutlist-workspace.test.cjs
git diff --check
```

PHP42/287. FeatureHTTPusa conexiónsintética única con beforeExecuting que lanza excepción ante SQL, sesión/cachearray yauditoría desactivada. NoPest/RefreshDatabase. Verifica401invitado/403legado/404APIretirada/422ownerinyectado/503schema/CSRF419-201/renderBlade200/optimizardraft. Unit13/62 prueba política, validación, DTO yservicios puros; no persistencia.

Visualreal en127.0.0.1:18766 con vista/servicios puros yJSONsintético temporal: Alfa guardado/carga con2piezas/hoja/peso10kgm²/kerf0.4; copia a3unidades dejaoriginal2; Beta no veAlfa; Admin lista con propietarios; guardar versiónobsoleta devuelve409 yconserva borrador. Cancelar/Descartar probados. Móvil390x844 yoptimización1m²/10kg/1hoja. Capturas no contienen datos productivos. Fixture detenido yviewport restaurado. La importación Admin de tablas reales no se ejecutó. Error409 enconsola es esperado del ensayo.

## SCRIPTS SQL Y UBICACIÓN

| Campo | Aplicación | Verificación |
|---|---|---|
| Archivo | 2026-11-18_cl_p1_proyectos_aplicacion.sql | 2026-11-18_cl_p1_proyectos_verificacion.sql |
| Ruta relativa | database/sql/2026-11-18_cl_p1_proyectos_aplicacion.sql | database/sql/2026-11-18_cl_p1_proyectos_verificacion.sql |
| Ruta absoluta | C:\Users\Ventas1\Documents\checador\checador\database\sql\2026-11-18_cl_p1_proyectos_aplicacion.sql | C:\Users\Ventas1\Documents\checador\checador\database\sql\2026-11-18_cl_p1_proyectos_verificacion.sql |
| Motor | MySQL5.7+/MariaDB10.4 propuesto; versión destino por verificar | Mismo destino seleccionado manualmente |
| Tablas | cutlist_proyectos, cutlist_proyecto_piezas, cutlist_proyecto_hojas | Nuevas, users/materiales yconteos piezas/hojas sololectura |
| Columnas | Cabecera id/usuario_id/nombre/descripcion/configuracion/version/fechas; hijosproyecto_id/clave_local/dimensiones/cantidad/materialsnapshot/etiqueta/grano/giro/peso/fechas | Metadatos yconsultas invariantes; no cambios |
| Operación | 3CREATE TABLE InnoDB,FKinternasRESTRICT/índices/CHECK | SELECT/SHOW |
| Finalidad | Estructura independiente de proyectos privados | PreflightA ycomprobaciónB |
| Estado | Preparado yrevisado estáticamente; NO ejecutado | Preparado yrevisado estáticamente; NO ejecutado |
| Entorno | No probado en motor. Metadatos local10.4.32 inspeccionados sin registros | Sin ejecución de este archivo |
| Ejecución manual | Sí, usuario mediante phpMyAdmin tras revisar/probar | Sí, secciónA antes;B después |
| Reversión | Respaldo yrevisión; sinDROPautomático por riesgo deperderproyectos. DDLcommitsimplícitos | No aplica; sololectura |

Orden: respaldo→secciónAverificación→revisión/autorización→aplicación→secciónBverificación. No ejecutarA+Bcompleto antes de crear tablas. Si fallaDDL parcial, detener yrevisar; no borrar/repetir automáticamente. NoFKexternas por motor/esquema destino pendiente; validaciónLaravelobligatoria, CHECKpuedeignorarseantesMySQL8.0.16.

## Git y archivos candidatos para producción

Rama desarrollo; índiceprevio SHA256D174C0C6F8A713DB9F0641BD796048506FD3215ABF9167D8B18BC5387BB46948 intacto. Archivos preexistentes comparados porhash; documentación anterior conservada. Sin add/commit/push/merge/reset/stash/despliegue. Origin/desarrollo...HEAD0/0según referencia local, sinfetchnuevo.

Candidatos: los9archivos de aplicación marcadosPorverificar en tabla; como un paquete. Dependencias previas CutListCL-S2/3/4/5/6/7/materiales existentes. DestinoInfinityFree Porverificar. Primero SQLvalidado ymanual, luego3modelos/policy/service/controller, rutas yvista en ventana controlada. No publicar rutasantesdeclases; no publicar solo parte del paquete. Verificarlogin/owner-admin/noajeno/save-load/config/peso/optimizar. No publicar tests/fixture/docs/evidencias como app. SQLno es migraciónLaravel. Sin despliegue autorizado.

## LISTA DE ARCHIVOS MODIFICADOS Y UBICACIÓN

| Nombre | Acción | Ruta relativa | Ruta absoluta Windows | Especialidad | Descripción y motivo | Producción |
|---|---|---|---|---|---|---|
| CutListProyecto.php | Creado | app/Models/CutListProyecto.php | C:\Users\Ventas1\Documents\checador\checador\app\Models\CutListProyecto.php | Backend | Modelo de proyecto, propietario, configuración y relaciones | Por verificar |
| CutListProyectoPieza.php | Creado | app/Models/CutListProyectoPieza.php | C:\Users\Ventas1\Documents\checador\checador\app\Models\CutListProyectoPieza.php | Backend | Filas propias y snapshots de material | Por verificar |
| CutListProyectoHoja.php | Creado | app/Models/CutListProyectoHoja.php | C:\Users\Ventas1\Documents\checador\checador\app\Models\CutListProyectoHoja.php | Backend | Hojas propias y peso opcional | Por verificar |
| CutListProyectoPolicy.php | Creado | app/Policies/CutListProyectoPolicy.php | C:\Users\Ventas1\Documents\checador\checador\app\Policies\CutListProyectoPolicy.php | Backend | Propietario o Administrador del guard web | Por verificar |
| CutListProjectService.php | Creado | app/Services/CutListProjectService.php | C:\Users\Ventas1\Documents\checador\checador\app\Services\CutListProjectService.php | Backend | Validación, transacciones, carga, versión, DTO y lectura explícita del legado | Por verificar |
| CutListProyectoController.php | Creado | app/Http/Controllers/CutListProyectoController.php | C:\Users\Ventas1\Documents\checador\checador\app\Http\Controllers\CutListProyectoController.php | Backend | Acciones privadas, JSON seguro y errores 503/409 | Por verificar |
| index.blade.php | Modificado | resources/views/cutlist/index.blade.php | C:\Users\Ventas1\Documents\checador\checador\resources\views\cutlist\index.blade.php | Frontend | Borrador independiente y Guardar/Cargar/Copia con CSRF | Por verificar |
| web.php | Modificado | routes/web.php | C:\Users\Ventas1\Documents\checador\checador\routes\web.php | Coordinación | Sesión/auth/CSRF, proyectos y catálogo compartido autenticado | Por verificar |
| api.php | Modificado | routes/api.php | C:\Users\Ventas1\Documents\checador\checador\routes\api.php | Coordinación | Retira CRUD global que permitiría saltar aislamiento; Bridge preservado | Por verificar |
| 2026-11-18_cl_p1_proyectos_aplicacion.sql | Creado | database/sql/2026-11-18_cl_p1_proyectos_aplicacion.sql | C:\Users\Ventas1\Documents\checador\checador\database\sql\2026-11-18_cl_p1_proyectos_aplicacion.sql | Database | Tres tablas nuevas, sin alterar datos heredados | Manual phpMyAdmin |
| 2026-11-18_cl_p1_proyectos_verificacion.sql | Creado | database/sql/2026-11-18_cl_p1_proyectos_verificacion.sql | C:\Users\Ventas1\Documents\checador\checador\database\sql\2026-11-18_cl_p1_proyectos_verificacion.sql | Database | Preflight A y comprobación B; solo lectura | Manual phpMyAdmin |
| CutListProjectTest.php | Creado | tests/Unit/CutListProjectTest.php | C:\Users\Ventas1\Documents\checador\checador\tests\Unit\CutListProjectTest.php | Backend | 13 pruebas puras; sin PDO real | No |
| CutListProjectsHttpTest.php | Creado | tests/Feature/CutListProjectsHttpTest.php | C:\Users\Ventas1\Documents\checador\checador\tests\Feature\CutListProjectsHttpTest.php | Coordinación | HTTP/autenticación/CSRF/legacy/schema; SQL bloqueado | No |
| cutlist-projects.test.cjs | Creado | tests/cutlist-projects.test.cjs | C:\Users\Ventas1\Documents\checador\checador\tests\cutlist-projects.test.cjs | Frontend | 78 aserciones de borrador, guardado y carga | No |
| cutlist-project-router.php | Creado | tests/fixtures/cutlist-project-router.php | C:\Users\Ventas1\Documents\checador\checador\tests\fixtures\cutlist-project-router.php | Coordinación | Servidor visual con JSON sintético temporal; no Laravel/DB | No |
| RIJAYA_BITACORA_CAMBIOS.md | Modificado | docs/RIJAYA_BITACORA_CAMBIOS.md | C:\Users\Ventas1\Documents\checador\checador\docs\RIJAYA_BITACORA_CAMBIOS.md | Coordinación | Registro de implementación, decisiones, pruebas y pendientes | No |
| RIJAYA_HISTORIAL_MAESTRO.md | Modificado | docs/RIJAYA_HISTORIAL_MAESTRO.md | C:\Users\Ventas1\Documents\checador\checador\docs\RIJAYA_HISTORIAL_MAESTRO.md | Coordinación | Registro de implementación, decisiones, pruebas y pendientes | No |
| BACKEND.md | Modificado | docs/especialidades/BACKEND.md | C:\Users\Ventas1\Documents\checador\checador\docs\especialidades\BACKEND.md | Coordinación | Registro de implementación, decisiones, pruebas y pendientes | No |
| FRONTEND.md | Modificado | docs/especialidades/FRONTEND.md | C:\Users\Ventas1\Documents\checador\checador\docs\especialidades\FRONTEND.md | Coordinación | Registro de implementación, decisiones, pruebas y pendientes | No |
| DATABASE.md | Modificado | docs/especialidades/DATABASE.md | C:\Users\Ventas1\Documents\checador\checador\docs\especialidades\DATABASE.md | Coordinación | Registro de implementación, decisiones, pruebas y pendientes | No |
| estado.md | Modificado | docs/agent-context/estado.md | C:\Users\Ventas1\Documents\checador\checador\docs\agent-context\estado.md | Coordinación | Registro de implementación, decisiones, pruebas y pendientes | No |
| administrador-listado.jpg | Creado | docs/evidencias/CL-P1/administrador-listado.jpg | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-P1\administrador-listado.jpg | Coordinación | Evidencia real, salida de prueba o trazabilidad | No |
| backup-location.txt | Creado | docs/evidencias/CL-P1/backup-location.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-P1\backup-location.txt | Coordinación | Evidencia real, salida de prueba o trazabilidad | No |
| conflicto-version.jpg | Creado | docs/evidencias/CL-P1/conflicto-version.jpg | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-P1\conflicto-version.jpg | Coordinación | Evidencia real, salida de prueba o trazabilidad | No |
| consola.json | Creado | docs/evidencias/CL-P1/consola.json | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-P1\consola.json | Coordinación | Evidencia real, salida de prueba o trazabilidad | No |
| estado-sintetico.json | Creado | docs/evidencias/CL-P1/estado-sintetico.json | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-P1\estado-sintetico.json | Coordinación | Evidencia real, salida de prueba o trazabilidad | No |
| javascript-carrusel.txt | Creado | docs/evidencias/CL-P1/javascript-carrusel.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-P1\javascript-carrusel.txt | Coordinación | Evidencia real, salida de prueba o trazabilidad | No |
| javascript-paneles.txt | Creado | docs/evidencias/CL-P1/javascript-paneles.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-P1\javascript-paneles.txt | Coordinación | Evidencia real, salida de prueba o trazabilidad | No |
| javascript-proyectos.txt | Creado | docs/evidencias/CL-P1/javascript-proyectos.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-P1\javascript-proyectos.txt | Coordinación | Evidencia real, salida de prueba o trazabilidad | No |
| movil-proyecto.jpg | Creado | docs/evidencias/CL-P1/movil-proyecto.jpg | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-P1\movil-proyecto.jpg | Coordinación | Evidencia real, salida de prueba o trazabilidad | No |
| movil-resultado.jpg | Creado | docs/evidencias/CL-P1/movil-resultado.jpg | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-P1\movil-resultado.jpg | Coordinación | Evidencia real, salida de prueba o trazabilidad | No |
| navegador-alfa.txt | Creado | docs/evidencias/CL-P1/navegador-alfa.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-P1\navegador-alfa.txt | Coordinación | Evidencia real, salida de prueba o trazabilidad | No |
| navegador-conflicto.txt | Creado | docs/evidencias/CL-P1/navegador-conflicto.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-P1\navegador-conflicto.txt | Coordinación | Evidencia real, salida de prueba o trazabilidad | No |
| phpunit.txt | Creado | docs/evidencias/CL-P1/phpunit.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-P1\phpunit.txt | Coordinación | Evidencia real, salida de prueba o trazabilidad | No |
| preservacion.json | Creado | docs/evidencias/CL-P1/preservacion.json | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-P1\preservacion.json | Coordinación | Evidencia real, salida de prueba o trazabilidad | No |
| proyecto-guardado.jpg | Creado | docs/evidencias/CL-P1/proyecto-guardado.jpg | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-P1\proyecto-guardado.jpg | Coordinación | Evidencia real, salida de prueba o trazabilidad | No |
| slice.patch | Creado | docs/evidencias/CL-P1/slice.patch | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-P1\slice.patch | Coordinación | Evidencia real, salida de prueba o trazabilidad | No |
| sql-estatico.json | Creado | docs/evidencias/CL-P1/sql-estatico.json | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-P1\sql-estatico.json | Coordinación | Evidencia real, salida de prueba o trazabilidad | No |
| usuario-beta-sin-ajenos.jpg | Creado | docs/evidencias/CL-P1/usuario-beta-sin-ajenos.jpg | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-P1\usuario-beta-sin-ajenos.jpg | Coordinación | Evidencia real, salida de prueba o trazabilidad | No |
| README.md | Creado | docs/evidencias/CL-P1/README.md | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-P1\README.md | Coordinación | Ficha, inventario y veredicto del slice | No |
