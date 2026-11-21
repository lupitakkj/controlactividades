# CL-C1 — Correcciones del cálculo CutList

Fecha local: 2026-11-20 10:14. Raíz: `C:\Users\Ventas1\Documents\checador\checador`.

Objetivo: corregir secuencia física, prioridades y métricas; autorizado por usuario. Estado: correcciones verificadas en entorno sintético, módulo parcialmente verificado. Alcance exclusivo: motor/DTO/vista y pruebas/documentación. No ampliar búsqueda, roles ni datos. Especialidades: Backend, Frontend, Database y QA; informes internos recibidos. Dependencias: trabajo previo CL-S2–CL-S7/CL-P1 conservado. Sin cambios de BD.

## Criterios de aceptación
- Pieza50x40 en hoja100x100 produce2cortes completos; exact100x100 produce0. Aprobado.
- Elección evita hoja200x100 innecesaria; prioridades tienen rankings distintos. Aprobado.
- Umbrales y porcentajes de retal/desperdicio coherentes. Aprobado.
- Configuración validada, carga compatible sin prioridad anterior, datos ajenos intactos. Aprobado estático/puro.
- Pruebas puras/HTTP/JS/capturas reales.54PHP426 y88JS aprobadas; regresión JSproyectos previa fallida, pendiente fuera de cálculo.

## Pruebas y evidencias
phpunit.txt:54 pruebas426 aserciones aprobadas. phpunit-inicial.txt conserva primer fallo del fixtureHTTP, corregido sin desactivar SQL/auth/CSRF. javascript.txt:20+36+32 aprobadas/13scripts válidos. javascript-proyectos-pendiente.txt: fallo71 preexistente; archivo original intacto. navegador.json/txt y PNG: navegador Edge real con fixture y servicios puros, sin MySQL; viewport1440x1000/390x844; solo envoltorio HTML sustituido por documento viewport, no layoutautenticado. Caso:20%piezas/0.45%irrecuperable/79.55%retales;2cortes yhojapequeña. No producción ni información sensible.

## Delegaciones reales
| Ejecución | Responsabilidad | Resultado |
|---|---|---|
| /root/cl_c1_motor | Motor único editor | Completado,19regresiones163 más caso corregido |
| /root/cl_c1_frontend | Vista yJSnuevo | Completado,20+36+32; testproyectos original preservado |
| /root/cl_c1_qa | PruebaPHPnueva/fixtureHTTP | Completado,12nuevas139 y10HTTP62 |
| /root/cl_c1_database | CompatibilidadJSON sin conexiones | Completado estático, sin esquema nuevo |
| Coordinación | DTO, navegador, integración/documentación | Consolidado54PHP426, capturas ypreservación |

## LISTA DE ARCHIVOS MODIFICADOS Y UBICACIÓN
Acción respecto al inicio de esta intervención; archivos anteriores ya tenían cambios locales. Ninguno se publicó.
| Nombre | Acción | Ruta relativa | Ruta absoluta Windows | Especialidad | Descripción y motivo | Producción |
|---|---|---|---|---|---|---|
| CutListOptimizer.php | Modificado | app/Services/CutListOptimizer.php | C:\Users\Ventas1\Documents\checador\checador\app\Services\CutListOptimizer.php | Backend | Árbol, objetivos y métricas corregidos | Por verificar |
| CutListProjectService.php | Modificado | app/Services/CutListProjectService.php | C:\Users\Ventas1\Documents\checador\checador\app\Services\CutListProjectService.php | Coordinación | Enum y default de prioridad | Por verificar |
| index.blade.php | Modificado | resources/views/cutlist/index.blade.php | C:\Users\Ventas1\Documents\checador\checador\resources\views\cutlist\index.blade.php | Frontend | Prioridades e indicadores coherentes | Por verificar |
| CutListCalculationCorrectionTest.php | Creado | tests/Unit/CutListCalculationCorrectionTest.php | C:\Users\Ventas1\Documents\checador\checador\tests\Unit\CutListCalculationCorrectionTest.php | QA | Regresiones puras y fixtureHTTP sinSQL | No |
| CutListProjectsHttpTest.php | Modificado | tests/Feature/CutListProjectsHttpTest.php | C:\Users\Ventas1\Documents\checador\checador\tests\Feature\CutListProjectsHttpTest.php | QA | Regresiones puras y fixtureHTTP sinSQL | No |
| cutlist-calculation-ui.test.cjs | Creado | tests/cutlist-calculation-ui.test.cjs | C:\Users\Ventas1\Documents\checador\checador\tests\cutlist-calculation-ui.test.cjs | Frontend | Regresión configuración y renderer | No |
| cutlist-calculation-browser.cjs | Creado | tests/cutlist-calculation-browser.cjs | C:\Users\Ventas1\Documents\checador\checador\tests\cutlist-calculation-browser.cjs | Coordinación | Navegador real sintético y capturas | No |
| RIJAYA_BITACORA_CAMBIOS.md | Modificado | docs/RIJAYA_BITACORA_CAMBIOS.md | C:\Users\Ventas1\Documents\checador\checador\docs\RIJAYA_BITACORA_CAMBIOS.md | Coordinación | Evidencia/documentación y trazabilidad | No |
| RIJAYA_HISTORIAL_MAESTRO.md | Modificado | docs/RIJAYA_HISTORIAL_MAESTRO.md | C:\Users\Ventas1\Documents\checador\checador\docs\RIJAYA_HISTORIAL_MAESTRO.md | Coordinación | Evidencia/documentación y trazabilidad | No |
| BACKEND.md | Modificado | docs/especialidades/BACKEND.md | C:\Users\Ventas1\Documents\checador\checador\docs\especialidades\BACKEND.md | Coordinación | Evidencia/documentación y trazabilidad | No |
| FRONTEND.md | Modificado | docs/especialidades/FRONTEND.md | C:\Users\Ventas1\Documents\checador\checador\docs\especialidades\FRONTEND.md | Coordinación | Evidencia/documentación y trazabilidad | No |
| DATABASE.md | Modificado | docs/especialidades/DATABASE.md | C:\Users\Ventas1\Documents\checador\checador\docs\especialidades\DATABASE.md | Coordinación | Evidencia/documentación y trazabilidad | No |
| estado.md | Modificado | docs/agent-context/estado.md | C:\Users\Ventas1\Documents\checador\checador\docs\agent-context\estado.md | Coordinación | Evidencia/documentación y trazabilidad | No |
| escritorio.png | Creado | docs/evidencias/CL-C1/escritorio.png | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-C1\escritorio.png | Coordinación | Evidencia/documentación y trazabilidad | No |
| javascript-proyectos-pendiente.txt | Creado | docs/evidencias/CL-C1/javascript-proyectos-pendiente.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-C1\javascript-proyectos-pendiente.txt | Coordinación | Evidencia/documentación y trazabilidad | No |
| javascript.txt | Creado | docs/evidencias/CL-C1/javascript.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-C1\javascript.txt | Coordinación | Evidencia/documentación y trazabilidad | No |
| movil-indicadores.png | Creado | docs/evidencias/CL-C1/movil-indicadores.png | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-C1\movil-indicadores.png | Coordinación | Evidencia/documentación y trazabilidad | No |
| movil.png | Creado | docs/evidencias/CL-C1/movil.png | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-C1\movil.png | Coordinación | Evidencia/documentación y trazabilidad | No |
| navegador.json | Creado | docs/evidencias/CL-C1/navegador.json | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-C1\navegador.json | Coordinación | Evidencia/documentación y trazabilidad | No |
| navegador.txt | Creado | docs/evidencias/CL-C1/navegador.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-C1\navegador.txt | Coordinación | Evidencia/documentación y trazabilidad | No |
| phpunit-inicial.txt | Creado | docs/evidencias/CL-C1/phpunit-inicial.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-C1\phpunit-inicial.txt | Coordinación | Evidencia/documentación y trazabilidad | No |
| phpunit.txt | Creado | docs/evidencias/CL-C1/phpunit.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-C1\phpunit.txt | Coordinación | Evidencia/documentación y trazabilidad | No |
| preservacion.json | Creado | docs/evidencias/CL-C1/preservacion.json | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-C1\preservacion.json | Coordinación | Evidencia/documentación y trazabilidad | No |
| slice.patch | Creado | docs/evidencias/CL-C1/slice.patch | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-C1\slice.patch | Coordinación | Evidencia/documentación y trazabilidad | No |
| README.md | Creado | docs/evidencias/CL-C1/README.md | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-C1\README.md | Coordinación | Evidencia/documentación y trazabilidad | No |

## SCRIPTS SQL Y UBICACIÓN
No se utilizaron scripts SQL ni se modificó la base de datos. La inspección del SQL CL-P1 previo fue solo lectura de archivo; no se aplicó. JSON existente admite la clave, sin migraciones.

## Riesgos, pendientes y reversión
Heurística con límites de búsqueda originales; no demuestra óptimo global. Falta banco amplio/rendimiento y verificación física del taller. JSproyectos:expectativa dirty sinmutación falla y diagnóstico de importLegacydirty pendiente CL-P1, no corregidos aquí. PersistenciaMySQL realCLP1 y su esquema siguen pendientes anteriores. No certificar layoutautenticado integral por capturas de vista aislada. Revertir exclusivamente slice.patch revisado contra backup, nunca restaurar archivos completos ni borrar proyectos; vigilar cambios concurrentes.

## ARCHIVOS CANDIDATOS PARA PRODUCCIÓN
Solo app/Services/CutListOptimizer.php, app/Services/CutListProjectService.php y resources/views/cutlist/index.blade.php. Rutas locales en tabla; destino InfinityFree Por verificar. No publicar todavía: dependen del conjunto CL-P1 existente y su esquema manual pendiente; revisar paquete íntegro. Ningún SQL nuevo por CL-C1. Orden: servicios compatibles yvista coordinados tras validar dependencias. Verificar optimización, prioridades ysecuencia, luego monitorearerrores. No subir tests/docs/evidencias.

## Git y preservación
Rama desarrollo; índice previo intacto. Sinadd/commit/push/merge/reset/stash/despliegue. Comparación de todas las huellas previas en preservacion.json, sin cambios ajenos al alcance. Diff exclusivo slice.patch. Producción no modificada. No comenzar siguiente slice sin revisión del usuario.
