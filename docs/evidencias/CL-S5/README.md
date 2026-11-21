# CL-S5 — Configuración compacta y resultados amplios

## Ficha del slice

1. ID CL-S5.
2. Nombre: distribución de paneles CutList.
3. Objetivo: configuración pequeña a izquierda, resultados grandes a derecha.
4. Requisitos:30/70aproximado, scrollindependiente, botónOptimizar accesible, plegables, móvilpestañas.
5. Alcance: vista, pruebas ymemoria. Conservar edición, pesos, carrusel, modales y cálculo.
6. Especialidades: Frontend únicoeditorvista; Backend/Database revisión completada; QA revisiónparcial; Coordinación pruebas/integración/documentación.
7. Archivos yresponsables exactos abajo.
8. Dependencias: PHP8.2/Laravel12, JS/DOMexistentes; sin libreríasnuevas.
9. Base de datos: no cambios, SQL ni migraciones. Fixture guarda JSONsintético temporal.
10. Criterios: escritorio30/70, editores/peso/modal yoptimización aprobados visualmente; pestañas/plegables por32aserciones. Visualmóvil yregresiónzoom no cerrados.
11. Pruebas:19PHP/163assertions;36asercionescarrusel;32workspace.12scriptscombinados y9solosCL-S5 sinerrorsintaxis. diff--check ylintfixtureOK.
12. Evidencias: modal-material.jpg real; observaciones-visuales.json derivado deobservacionesCUA, noexportautomático; estadoJSONsintético/logs/parches.
13. Riesgos: móvilvisual, zoomCL-S6, impresión yHTTP real pendientes. SeguridadCL-S1 pendiente. Cambiosconcurrentes enmisma vista requieren revisiónconjunta antespublicar.
14. Reversión: usar hunkspropios de vista-exclusiva.patch/slice.patch; nunca restaurararchivoentero quecontieneotroscambios.
15. Estado: implementado local/parcialmenteverificado; sin producción.

## Delegaciones reales

- /root/cl_s5_frontend: cambios de vista aplicados yavance entregado; agotó límite antes informe final, no marcarcompletado.
- /root/cl_s5_qa: revisiónestática ymatriz entregadas; agotólímite antes informe final, no ejecutóapp.
- /root/cl_s5_backend: revisión contrato/selectorescompletada, sin edición/ejecución.
- /root/cl_s5_database: revisión sinSQL/DB yfixturecompletada, sin edición/ejecución.
- Coordinación: verificaciónpropia yconsolidación; no sobrescribióvista.

## Pruebas reproducibles

```powershell
node tests/cutlist-workspace.test.cjs
node tests/cutlist-carousel.test.cjs
php vendor/phpunit/phpunit/phpunit --no-configuration --bootstrap vendor/autoload.php --do-not-cache-result tests/Unit/CutListWeightValidationTest.php tests/Unit/CutListMaterialSummaryTest.php tests/Unit/CutListOptimizerTest.php
php -l tests/fixtures/cutlist-workspace-router.php
git diff --check
```

PHPsinbootstrapLaravel/Pest/DB; JSconDOMsintético. Workspace32aserciones comprueba tabs/foco/teclado/plegado/preservaciónnodos/printCSS. Carrusel36aserciones. VistaCL-S5aislada reconstruida en temporal excluyendo bloquesmateriales/CL-S6/7:9scripts y32asercionesOK; no se escribe sobre vistaactual.

Navegador realaislado127.0.0.1:18765: desktop1600x900, configuración469.2px yresultado1078.83px, fondo886.02<900 yOptimizar874.77. Edición8piezas/2hojas,10kg/m²=>75.3408kg; optimización2hojas/2pendientes/1adicional. Modal fuera contenedor, alta yrenombradomaterialsoloJSONsintético. No se creó material real. Guardatemp exige carpetadirectaensys_get_temp_dir, prefijorijaya-cl-s5-,realpathyelmarcador. realpathdeltmp raíz devolvía false enesteentorno: guardacorregida a compararpadrecanonicalcontempnormalizado. No relajar destino a carpetasreales.

## Concurrencia y límites

Usuario confirmó conservar materiales,CL-S6zoom yCL-S7filascompactas provenientes deotrochat. Se detectaron MaterialController.php, routes/api.php ybloquesnuevosenmisma vista; no son implementaciónCL-S5. Comparación dehashes preserva suscontenidos. Publicar únicamente tras revisar paqueteconjunto. No ejecutar cambiosproductivos deotrasconversaciones por inferencia.

Navegadorintegrado se desconectó y herramienta fue retirada durante ensayozoom: desenlace desconocido. Alternativadeescritorio detectó actividadusuario, se detuvo sincontinuar sobre sunavegación. No hay capturadeescritoriocompleta archivada ni visualmóvil; captura realdisponible esmodal-material.jpg. No afirmar verificaciónvisualmóvil/zoom/impresiónreal. Puerto18765 sinlistener comprobado alfinal. Sin producción.

## Git y publicación

Rama desarrollo; índice intacto, docs anteriores conservados, hashes enpreservacion.json. Sin add/commit/push/merge/reset/stash/despliegue. Copias temporales enbackup-location.txt. Referenciaremota local noactualizada porfetch.

**ARCHIVOS CANDIDATOS PARA PRODUCCIÓN:** vistaCutList, rutaen tabla; destinoInfinityFree Por verificar. La versiónactualtambién incluyeotroscambiosmateriales/CL-S6/7 yrequiere susdependencias/revisión, porloque no seafirma paquetecompletoparapublicar. CL-S5noSQL. Revertir solo patchpropio. No subirfixtures/tests/evidencias/docscomoaplicación.

## SCRIPTS SQL Y UBICACIÓN

No se utilizaron scripts SQL ni se modificó la base de datos. Las pruebas escribieron exclusivamente JSONsintético temporal.

## LISTA DE ARCHIVOS MODIFICADOS Y UBICACIÓN

| Archivo | Acción | Ruta relativa | Ruta absoluta Windows | Especialidad | Descripción y motivo | Producción |
|---|---|---|---|---|---|---|
| index.blade.php | Modificado | resources/views/cutlist/index.blade.php | C:\Users\Ventas1\Documents\checador\checador\resources\views\cutlist\index.blade.php | Frontend | Distribución CL-S5, IDs, fichas, plegables y pestañas; conserva cambios concurrentes | Por verificar |
| cutlist-carousel.test.cjs | Modificado | tests/cutlist-carousel.test.cjs | C:\Users\Ventas1\Documents\checador\checador\tests\cutlist-carousel.test.cjs | Coordinación | Busca script por inicializador en vez de posición; conserva36aserciones | No |
| cutlist-workspace.test.cjs | Creado | tests/cutlist-workspace.test.cjs | C:\Users\Ventas1\Documents\checador\checador\tests\cutlist-workspace.test.cjs | Coordinación | 32aserciones de pestañas, foco, plegado yCSS | No |
| cutlist-workspace-router.php | Creado | tests/fixtures/cutlist-workspace-router.php | C:\Users\Ventas1\Documents\checador\checador\tests\fixtures\cutlist-workspace-router.php | Coordinación | Fixture loopback con JSONtemporal sintético para edición/materiales | No |
| RIJAYA_BITACORA_CAMBIOS.md | Modificado | docs/RIJAYA_BITACORA_CAMBIOS.md | C:\Users\Ventas1\Documents\checador\checador\docs\RIJAYA_BITACORA_CAMBIOS.md | Coordinación | Registro intervención y límites | No |
| RIJAYA_HISTORIAL_MAESTRO.md | Modificado | docs/RIJAYA_HISTORIAL_MAESTRO.md | C:\Users\Ventas1\Documents\checador\checador\docs\RIJAYA_HISTORIAL_MAESTRO.md | Coordinación | Decisión distribución paneles | No |
| FRONTEND.md | Modificado | docs/especialidades/FRONTEND.md | C:\Users\Ventas1\Documents\checador\checador\docs\especialidades\FRONTEND.md | Coordinación | Memoria especializada | No |
| backup-location.txt | Creado | docs/evidencias/CL-S5/backup-location.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S5\backup-location.txt | Coordinación | Evidencia o trazabilidad propia deCL-S5 | No |
| estado-sintetico.json | Creado | docs/evidencias/CL-S5/estado-sintetico.json | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S5\estado-sintetico.json | Coordinación | Evidencia o trazabilidad propia deCL-S5 | No |
| javascript-carousel.txt | Creado | docs/evidencias/CL-S5/javascript-carousel.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S5\javascript-carousel.txt | Coordinación | Evidencia o trazabilidad propia deCL-S5 | No |
| javascript-solo-cl-s5.txt | Creado | docs/evidencias/CL-S5/javascript-solo-cl-s5.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S5\javascript-solo-cl-s5.txt | Coordinación | Evidencia o trazabilidad propia deCL-S5 | No |
| javascript-workspace.txt | Creado | docs/evidencias/CL-S5/javascript-workspace.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S5\javascript-workspace.txt | Coordinación | Evidencia o trazabilidad propia deCL-S5 | No |
| modal-material.jpg | Creado | docs/evidencias/CL-S5/modal-material.jpg | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S5\modal-material.jpg | Coordinación | Evidencia o trazabilidad propia deCL-S5 | No |
| observaciones-visuales.json | Creado | docs/evidencias/CL-S5/observaciones-visuales.json | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S5\observaciones-visuales.json | Coordinación | Evidencia o trazabilidad propia deCL-S5 | No |
| phpunit.txt | Creado | docs/evidencias/CL-S5/phpunit.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S5\phpunit.txt | Coordinación | Evidencia o trazabilidad propia deCL-S5 | No |
| preservacion.json | Creado | docs/evidencias/CL-S5/preservacion.json | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S5\preservacion.json | Coordinación | Evidencia o trazabilidad propia deCL-S5 | No |
| slice.patch | Creado | docs/evidencias/CL-S5/slice.patch | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S5\slice.patch | Coordinación | Evidencia o trazabilidad propia deCL-S5 | No |
| vista-exclusiva.patch | Creado | docs/evidencias/CL-S5/vista-exclusiva.patch | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S5\vista-exclusiva.patch | Coordinación | Evidencia o trazabilidad propia deCL-S5 | No |
| README.md | Creado | docs/evidencias/CL-S5/README.md | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S5\README.md | Coordinación | Ficha, inventario yresultados | No |
