# CL-S3 — Área, peso opcional y faltantes CutList

## Ficha del slice

1. ID: CL-S3.
2. Nombre: área, peso opcional y faltantes de material.
3. Objetivo: conocer superficie/peso estimado y hojas adicionales necesarias.
4. Requisitos: área automática, peso opcional en kg/hoja o kg/m²; faltantes por material.
5. Alcance: servicio puro nuevo, integración controlador y vista. Sin cambios del motor CL-S2, permisos, avance, esquema o proyectos.
6. Especialidades: Backend servicio/prueba; Frontend vista; Database/QA revisión; Coordinación integración y evidencias. Cada archivo tiene un editor.
7. Archivos: inventario completo abajo.
8. Dependencias: PHP8.2/Laravel12, autoload instalado; navegador con almacenamiento opcional.
9. Base de datos: sin cambios; pesos solo localStorage/configuración de solicitud, aviso explícito.
10. Criterios: área y unidades; peso omitido sin bloqueo; conversión equivalente; faltantes geométricos separados de incompatibles; presupuesto/unknown; preservación. Aprobados por pruebas aisladas. Integración HTTP real pendiente.
11. Pruebas: PHPUnit19/163; JS7scripts/11aserciones; lint5PHP; diff--check; escritorio/móvil con fixtures.
12. Evidencias: capturas reales, snapshots, logs, diff y preservación abajo.
13. Riesgos: aproximación heurística/no mínimo global;5s cooperativos no timeout duro; carga extensa pendiente; seguridad CL-S1 pendiente. Móvil conserva scroll, no rediseño. HTTP422 real no certificado.
14. Reversión: revisar slice.patch e invertir únicamente hunks propios; retirar nuevos archivos solo tras revisar dependencias posteriores. No sobrescribir archivos con cambios previos.
15. Estado: implementado localmente, parcialmente verificado por integración HTTP real y carga/taller pendientes. Sin producción.

## Delegaciones reales recibidas

| Ejecución | Perfil | Resultado |
|---|---|---|
| /root/cl_s3_backend | Backend | Servicio y12tests creados;12tests39assertions OK sinDB. |
| /root/cl_s3_frontend | Frontend | Vista editada;7scripts15aserciones sintéticas informadas OK. |
| /root/cl_s3_database | Database | Revisión estática sin necesidadSQL; sin edición/ejecución. |
| /root/cl_s3_qa | QA | Revisión estática; detectó4incidencias corregidas por editores; no ejecutó app por su perfil. |

## Pruebas reproducibles y límites

```powershell
php vendor/phpunit/phpunit/phpunit --no-configuration --bootstrap vendor/autoload.php --do-not-cache-result tests/Unit/CutListWeightValidationTest.php tests/Unit/CutListMaterialSummaryTest.php tests/Unit/CutListOptimizerTest.php
```

Resultado real19tests163assertions. Sin bootstrap Laravel/Pest/RefreshDatabase, SQL ni conexiones. Validación usa reglas reales del controlador interceptando Request.validate antes de Eloquent;13casos, no respuestaHTTP422. Caso7pendientes geométrico requiere3hojas vs2porárea. Límites y formatos alternativos cubiertos.

Visual: servidor PHP temporal127.0.0.1:18763, exclusivamente tests/fixtures/cutlist-router.php, autoload+datos sintéticos+logger nulo. Renderizó vista real.7piezas/1hoja=>4pendientes,3.76704m²,2hojasadicionales. Peso omitido=>—;10kg/m²=37.21kg/hoja=>9.4176kg/pieza/65.9232kg total. Recarga conserva localmente37.21kg_hoja. Escritorio y móvil390x844 (viewportCSS observado escalado) capturados. Acceso a peso por scroll horizontal, faltantes legibles. Cero errores consola observados. Fixture detenido; no es prueba sobre base real ni producción. Aviso debug preexistente al optimizar se cerró, sin corregir fuera de alcance.

## Git y publicación

Rama desarrollo. Índice intacto; archivos preexistentes comparados por hashes y documentos previos conservados íntegros. Sin add/commit/push/merge/reset/stash/despliegue. Diferencia origin/desarrollo...HEAD0/0 según referencia local, sin fetch nuevo. Copias temporales en backup-location.txt/preservacion.json.

**ARCHIVOS CANDIDATOS PARA PRODUCCIÓN:** CutListMaterialSummary.php, CutListController.php y vista cutlist/index.blade.php juntos; rutas completas abajo, destino InfinityFree «Por verificar», sin SQL. Orden: servicio nuevo, controlador, vista (con ventana controlada). Verificar áreas/pesoomitido/unidades/faltantes tras autorización. Reversión por patch propio. Pruebas, fixture ydocs no se suben como aplicación. CL-S1 pendiente debe revisarse antes de exposición pública.

## SCRIPTS SQL Y UBICACIÓN

No se utilizaron scripts SQL ni se modificó la base de datos.

## LISTA DE ARCHIVOS MODIFICADOS Y UBICACIÓN

| Nombre | Acción | Ruta relativa | Ruta absoluta Windows | Especialidad | Descripción y motivo | Producción |
|---|---|---|---|---|---|---|
| CutListController.php | Modificado | app/Http/Controllers/CutListController.php | C:\Users\Ventas1\Documents\checador\checador\app\Http\Controllers\CutListController.php | Coordinación | Valida pesos opcionales y agrega resumen a respuesta | Por verificar |
| CutListMaterialSummary.php | Creado | app/Services/CutListMaterialSummary.php | C:\Users\Ventas1\Documents\checador\checador\app\Services\CutListMaterialSummary.php | Backend | Calcula área/peso y faltantes geométricos acotados | Por verificar |
| index.blade.php | Modificado | resources/views/cutlist/index.blade.php | C:\Users\Ventas1\Documents\checador\checador\resources\views\cutlist\index.blade.php | Frontend | Columnas, pesos locales opcionales y panel de faltantes | Por verificar |
| CutListMaterialSummaryTest.php | Creado | tests/Unit/CutListMaterialSummaryTest.php | C:\Users\Ventas1\Documents\checador\checador\tests\Unit\CutListMaterialSummaryTest.php | Backend | 12 pruebas puras del resumen | No |
| CutListWeightValidationTest.php | Creado | tests/Unit/CutListWeightValidationTest.php | C:\Users\Ventas1\Documents\checador\checador\tests\Unit\CutListWeightValidationTest.php | Coordinación | 13 escenarios de reglas reales antes de cualquier consulta | No |
| cutlist-router.php | Creado | tests/fixtures/cutlist-router.php | C:\Users\Ventas1\Documents\checador\checador\tests\fixtures\cutlist-router.php | Coordinación | Servidor visual sintético CLI loopback sin Laravel/DB | No |
| RIJAYA_BITACORA_CAMBIOS.md | Modificado | docs/RIJAYA_BITACORA_CAMBIOS.md | C:\Users\Ventas1\Documents\checador\checador\docs\RIJAYA_BITACORA_CAMBIOS.md | Coordinación | Registro detallado de intervención | No |
| RIJAYA_HISTORIAL_MAESTRO.md | Modificado | docs/RIJAYA_HISTORIAL_MAESTRO.md | C:\Users\Ventas1\Documents\checador\checador\docs\RIJAYA_HISTORIAL_MAESTRO.md | Coordinación | Contrato y decisión local confirmados | No |
| BACKEND.md | Modificado | docs/especialidades/BACKEND.md | C:\Users\Ventas1\Documents\checador\checador\docs\especialidades\BACKEND.md | Coordinación | Memoria Backend | No |
| FRONTEND.md | Modificado | docs/especialidades/FRONTEND.md | C:\Users\Ventas1\Documents\checador\checador\docs\especialidades\FRONTEND.md | Coordinación | Memoria Frontend | No |
| DATABASE.md | Modificado | docs/especialidades/DATABASE.md | C:\Users\Ventas1\Documents\checador\checador\docs\especialidades\DATABASE.md | Coordinación | Ausencia de cambios de esquema | No |
| backup-location.txt | Creado | docs/evidencias/CL-S3/backup-location.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S3\backup-location.txt | Coordinación | Evidencia real o trazabilidad de CL-S3 | No |
| escritorio.jpg | Creado | docs/evidencias/CL-S3/escritorio.jpg | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S3\escritorio.jpg | Coordinación | Evidencia real o trazabilidad de CL-S3 | No |
| javascript.txt | Creado | docs/evidencias/CL-S3/javascript.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S3\javascript.txt | Coordinación | Evidencia real o trazabilidad de CL-S3 | No |
| movil-faltantes.jpg | Creado | docs/evidencias/CL-S3/movil-faltantes.jpg | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S3\movil-faltantes.jpg | Coordinación | Evidencia real o trazabilidad de CL-S3 | No |
| movil-peso.jpg | Creado | docs/evidencias/CL-S3/movil-peso.jpg | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S3\movil-peso.jpg | Coordinación | Evidencia real o trazabilidad de CL-S3 | No |
| navegador-escritorio.txt | Creado | docs/evidencias/CL-S3/navegador-escritorio.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S3\navegador-escritorio.txt | Coordinación | Evidencia real o trazabilidad de CL-S3 | No |
| navegador-movil.txt | Creado | docs/evidencias/CL-S3/navegador-movil.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S3\navegador-movil.txt | Coordinación | Evidencia real o trazabilidad de CL-S3 | No |
| phpunit.txt | Creado | docs/evidencias/CL-S3/phpunit.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S3\phpunit.txt | Coordinación | Evidencia real o trazabilidad de CL-S3 | No |
| preservacion.json | Creado | docs/evidencias/CL-S3/preservacion.json | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S3\preservacion.json | Coordinación | Evidencia real o trazabilidad de CL-S3 | No |
| sin-peso.jpg | Creado | docs/evidencias/CL-S3/sin-peso.jpg | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S3\sin-peso.jpg | Coordinación | Evidencia real o trazabilidad de CL-S3 | No |
| slice.patch | Creado | docs/evidencias/CL-S3/slice.patch | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S3\slice.patch | Coordinación | Evidencia real o trazabilidad de CL-S3 | No |
| README.md | Creado | docs/evidencias/CL-S3/README.md | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S3\README.md | Coordinación | Ficha, inventario y resultados | No |
