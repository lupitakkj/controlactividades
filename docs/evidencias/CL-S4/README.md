# CL-S4 — Carrusel de planos CutList

## Ficha

1. Identificador CL-S4.
2. Nombre: carrusel de hojas del resultado.
3. Objetivo: evitar lista larga sin perder planos/cotas/lista de piezas.
4. Requisitos: Anterior/Siguiente, indicador, selector, Ver todas, teclado, móvil.
5. Alcance: presentación de CutList. Mantener cálculos, permisos y resumen fuera del carrusel.
6. Especialidades: Frontend editor único vista; Backend/Database/QA revisión; Coordinación pruebas e integración.
7. Archivos previstos y finales: inventario abajo.
8. Dependencias: DOM/JS y contrato existente estadisticas.detalle_hojas. Sin librerías nuevas.
9. Base de datos: no cambios ni conexiones de prueba.
10. Criterios: una hoja completa; navegación/límites/selector; Ver todas/regreso; conservación selección; cero/una y reinicio; preservación. Aprobados en navegador sintético. Touchfísico/impresiónreal pendientes.
11. Pruebas:36aserciones Node DOM aislado;8scripts parseados;19tests163assertions PHP de regresión. Navegador escritorio/móvil y0/1/3hojas.
12. Evidencias: imágenes reales, snapshots, navegador.json ylogs de comandos. Datos exclusivamente sintéticos.
13. Riesgos: touch probado sintéticamente pero no dispositivo físico; impresiónCSS estática no impresora; integración Laravel/producción pendiente. Seguridad CL-S1 pendiente.
14. Reversión: revisar/invertir únicamente slice.patch respecto copia inicial; no sobrescribir vista completa que contieneCL-S3/cambios anteriores.
15. Estado: implementado localmente, parcialmente verificado por pendientes citadas. Sin despliegue.

## Delegación real

- /root/cl_s4_carousel_frontend: editó únicamente vista;8scripts/3aserciones iniciales aprobadas.
- /root/cl_s4_carousel_backend: revisión de contrato/eventos, sin cambios ni ejecución.
- /root/cl_s4_carousel_database: revisión de ausenciaSQL yfixture sintético; sin cambios ni ejecución.
- /root/cl_s4_carousel_qa: revisión estática inicial y posterior. La primera no comprobó estructuraHTML final; Coordinación descubrió cierreprematuro y Frontend lo corrigió. No ejecución por QA.
- Coordinación: pruebas propias, fixture, navegador, preservación y memoria.

## Comandos y evidencia

```powershell
node tests/cutlist-carousel.test.cjs
php vendor/phpunit/phpunit/phpunit --no-configuration --bootstrap vendor/autoload.php --do-not-cache-result tests/Unit/CutListWeightValidationTest.php tests/Unit/CutListMaterialSummaryTest.php tests/Unit/CutListOptimizerTest.php
php -l tests/fixtures/cutlist-carousel-router.php
git diff --check
```

Node36aserciones: nulo/0/1/3, reutilización, límites, selector, teclado/formularios, gestos horizontales/verticales/SVG, Ver todas, limpiezahover yreinicio. Print se comprueba porCSS, no impresión física. PHPunit19/163 sinbootstrapLaravel/Pest niDB. No librerías añadidas.

Navegador real aislado127.0.0.1:18764 (router CLI loopback, objetos sintéticos, autoload yloggernulo). Casos querycase=many/one/empty, 7piezas/3hojas,3piezas/1hoja yvacío. ResultadoDOMfinal:3tarjetas/3planos dentro/0fuera/1visible; selector3, teclado2, selecciónpieza, Ver todas3/regreso2, extremos yreoptimizar1. Móvil conserva una hoja y controles. navegador.json registra observaciones reales; errores consola vacíos en ejecución observada. Estructura-antes registra el fallo real y estructura-despues la corrección. No simula screenshots. Puerto temporal detenido, viewport restaurado.

## Git y producción

Rama desarrollo; índice previo intacto y modificaciones anteriores preservadas (preservacion.json). Sin add/commit/push/merge/reset/stash/despliegue. Copias temporales en backup-location.txt. No modificarbase ni producción. SinSQL/migraciones.

**ARCHIVOS CANDIDATOS PARA PRODUCCIÓN:** solo resources/views/cutlist/index.blade.php; ruta absoluta en tabla. Destino InfinityFree Por verificar. Dependencia: implementaciónCL-S3 previa para resumen/medidas; sinSQL. Publicar únicamente tras autorización, comprobar0/1/varias, selector yselección. Revertir diff propio revisando cambios posteriores. No publicar pruebas/fixture/documentación como aplicación.

## SCRIPTS SQL Y UBICACIÓN

No se utilizaron scripts SQL ni se modificó la base de datos.

## LISTA DE ARCHIVOS MODIFICADOS Y UBICACIÓN

| Archivo | Acción | Ruta relativa | Ruta absoluta Windows | Especialidad | Descripción y motivo | Producción |
|---|---|---|---|---|---|---|
| index.blade.php | Modificado | resources/views/cutlist/index.blade.php | C:\Users\Ventas1\Documents\checador\checador\resources\views\cutlist\index.blade.php | Frontend | Carrusel y cierre de contenedor por hoja completa | Por verificar |
| cutlist-carousel.test.cjs | Creado | tests/cutlist-carousel.test.cjs | C:\Users\Ventas1\Documents\checador\checador\tests\cutlist-carousel.test.cjs | Coordinación | 36 aserciones DOM aislado y sintaxis8scripts | No |
| cutlist-carousel-router.php | Creado | tests/fixtures/cutlist-carousel-router.php | C:\Users\Ventas1\Documents\checador\checador\tests\fixtures\cutlist-carousel-router.php | Coordinación | Escenarios sintéticos vacío/una/tres hojas | No |
| RIJAYA_BITACORA_CAMBIOS.md | Modificado | docs/RIJAYA_BITACORA_CAMBIOS.md | C:\Users\Ventas1\Documents\checador\checador\docs\RIJAYA_BITACORA_CAMBIOS.md | Coordinación | Registro de implementación y pruebas | No |
| RIJAYA_HISTORIAL_MAESTRO.md | Modificado | docs/RIJAYA_HISTORIAL_MAESTRO.md | C:\Users\Ventas1\Documents\checador\checador\docs\RIJAYA_HISTORIAL_MAESTRO.md | Coordinación | Decisión de presentación confirmada | No |
| FRONTEND.md | Modificado | docs/especialidades/FRONTEND.md | C:\Users\Ventas1\Documents\checador\checador\docs\especialidades\FRONTEND.md | Coordinación | Memoria de interfaz | No |
| backup-location.txt | Creado | docs/evidencias/CL-S4/backup-location.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S4\backup-location.txt | Coordinación | Evidencia real o trazabilidad del slice | No |
| escritorio.jpg | Creado | docs/evidencias/CL-S4/escritorio.jpg | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S4\escritorio.jpg | Coordinación | Evidencia real o trazabilidad del slice | No |
| estructura-antes.txt | Creado | docs/evidencias/CL-S4/estructura-antes.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S4\estructura-antes.txt | Coordinación | Evidencia real o trazabilidad del slice | No |
| estructura-despues.txt | Creado | docs/evidencias/CL-S4/estructura-despues.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S4\estructura-despues.txt | Coordinación | Evidencia real o trazabilidad del slice | No |
| javascript.txt | Creado | docs/evidencias/CL-S4/javascript.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S4\javascript.txt | Coordinación | Evidencia real o trazabilidad del slice | No |
| movil.jpg | Creado | docs/evidencias/CL-S4/movil.jpg | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S4\movil.jpg | Coordinación | Evidencia real o trazabilidad del slice | No |
| navegador.json | Creado | docs/evidencias/CL-S4/navegador.json | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S4\navegador.json | Coordinación | Evidencia real o trazabilidad del slice | No |
| phpunit.txt | Creado | docs/evidencias/CL-S4/phpunit.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S4\phpunit.txt | Coordinación | Evidencia real o trazabilidad del slice | No |
| preservacion.json | Creado | docs/evidencias/CL-S4/preservacion.json | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S4\preservacion.json | Coordinación | Evidencia real o trazabilidad del slice | No |
| slice.patch | Creado | docs/evidencias/CL-S4/slice.patch | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S4\slice.patch | Coordinación | Evidencia real o trazabilidad del slice | No |
| README.md | Creado | docs/evidencias/CL-S4/README.md | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\CL-S4\README.md | Coordinación | Ficha e inventario final | No |
