# CL-PLANO-LIMPIO — selección única y tabla compacta

## Ficha del slice

- Fecha: 2026-11-21, America/Mexico_City.
- Objetivo: despejar el plano de CutList; mostrar exclusivamente el corte seleccionado en Detalles y reducir el texto de su secuencia.
- Requisitos y alcance: plano inicialmente sin líneas ni números superpuestos; selección desde tabla; solo un corte visible por hoja; tabla legible en escritorio y móvil; conservar referencias físicas necesarias.
- Especialidades: Frontend implementa; Backend revisa contrato en modo lectura; QA verifica navegador aislado; Coordinación integra y documenta. No se requiere intervención de Database: no cambia persistencia ni esquema.
- Propiedad: Frontend edita la vista y los tests unitarios JS de selección/secuencia. QA edita la prueba visual y su entrada compatible. Coordinación edita únicamente documentación y evidencias consolidadas.
- Archivos previstos: `resources/views/cutlist/index.blade.php`, `tests/cutlist-cut-selection.test.cjs`, `tests/cutlist-sequence.test.cjs`, `tests/cutlist-cut-selection-browser.cjs`, nuevo `tests/cutlist-clean-plan-browser.cjs`, memoria y evidencias.
- Dependencias: contrato vigente de `lista_cortes`, clave compuesta hoja/número/paso, panel Detalles y carrusel existentes.
- Cambios de base de datos: ninguno; sin SQL ni migraciones.
- Criterios de aceptación: (1) cero overlays al generar resultado, (2) seleccionar un paso muestra solo su línea/número, (3) cambiar de paso oculta el anterior, (4) tabla compacta con orientación y medida relativa, (5) accesible por teclado y legible en móvil, (6) geometría, kerf, retales y permisos intactos, (7) regenerar resultado limpia selección.
- Pruebas: regresiones JS de CutList, PHPUnit geométrico puro sin configuración Laravel, navegador real con fixture sintético sin MySQL; capturas inicial/selección/escritorio/móvil.
- Evidencias esperadas: salidas de comandos, informe QA, capturas PNG, diff exclusivo, inventario y comprobación de preservación.
- Riesgos: confundir distancia relativa y posición absoluta; ocultar avisos de secuencia incompleta; perder selección al clonar Detalles; superponer controles invisibles; regresión en móvil. Se comprueban en pruebas y revisión.
- Reversión: aplicar inversamente solo el diff propio tras comprobar ausencia de cambios concurrentes; nunca restaurar toda la vista porque contiene trabajo anterior.
- Estado inicial: implementación autorizada; verificación en curso. El cierre más abajo registra el resultado real.

## Contrato confirmado

Backend `/root/plano_limpio_backend` inspeccionó `CutListOptimizer.php:4624–4664` y `:4736–4743`: el motor ya entrega orden, tipo, distancia relativa, extremos absolutos, longitud, kerf, bloque e integridad de la lista. La presentación no debe recalcularlos. No se modifica motor, rutas, controladores, modelos ni datos.

Frontend `/root/plano_limpio_frontend` y QA `/root/plano_limpio_qa` son ejecuciones internas reales; no se enviaron tareas a chats independientes.

## Seguridad de las pruebas

La prueba geométrica utiliza directamente `PHPUnit\Framework\TestCase`, autoload de dependencias y datos sintéticos, sin arranque Laravel. El navegador utiliza el fixture existente de CutList con almacenamiento temporal propio, red local y sin MySQL. No se ejecutan pruebas Feature indiscriminadas: `tests/Pest.php` configura `RefreshDatabase` para ese directorio.

No se autoriza publicación, Git add/commit/push ni despliegue. El paquete ZIP anterior no se actualiza automáticamente.
