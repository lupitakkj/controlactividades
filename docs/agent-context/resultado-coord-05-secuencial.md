# COORD-05 · Implementación local de Sequential Worker

**2026-11-12. Verificado con simuladores. NO-GO para agentes Codex reales.** Implementación del [diseño secuencial](propuesta-secuencial-coord-05.md) con una base nueva, separada de COORD-03, COORD-04 y la demostración de Fase 1. El coordinador integra el flujo y la prueba independiente de concurrencia usa dos procesos Node reales como supervisores.

## Uso en Windows

Desde la raíz del repositorio, con Node 24 y Git:

```powershell
$tests = @(Get-ChildItem tools/rijaya-coordinator -Filter '*.test.mjs' | Select-Object -ExpandProperty FullName)
node --test @tests
node tools/rijaya-coordinator/coord05-sequential.mjs demo
node tools/rijaya-coordinator/coord05-sequential.mjs status
```

Para preparar folios y avanzar un turno a la vez:

```powershell
node tools/rijaya-coordinator/coord05-sequential.mjs plan secuencial-a
node tools/rijaya-coordinator/coord05-sequential.mjs plan secuencial-b
node tools/rijaya-coordinator/coord05-sequential.mjs step
node tools/rijaya-coordinator/coord05-sequential.mjs status
```

Todas las llamadas de esta CLI bajo la misma cuenta de Windows usan `%USERPROFILE%\AppData\Local\Temp\rijaya-coord05-sequential-v1\scheduler.sqlite`. Cada `step` ejecuta como máximo una tarea. `demo` incorpora dos folios a la cola compartida y exporta sus paquetes después de QA. Las copias de QA y los paquetes quedan fuera del checkout. El directorio temporal debe conservarse para reanudar. La exclusión se limita a supervisores que usan la misma base canónica. Ejecutar otra copia con otra cuenta, otra base o un lanzador ajeno no queda cubierto por ese cupo.

## Ejecución y recuperación

Una transacción `BEGIN IMMEDIATE` reclama el cupo, la tarea y sus reservas. El folio elegible con el evento de alta o despacho más antiguo recibe la siguiente oportunidad. La entrada nueva no se adelanta a folios elegibles ya atendidos. Cada rol tiene un ID de agente y un ID de conversación **simulado**, ambos persistentes. Los IDs reales de COORD-04 se preservan en su base original. El SQL ficticio solo figura como texto y el ejecutable se limita a fixtures incorporadas y verificadores locales.

El cupo pasa por `claimed → sending → terminal → idle`. La aceptación del resultado, el acuse cuando corresponda y la liberación se confirman juntos. Después de tres informes, el coordinador reconstruye y publica el paquete por hash. Si hay un reinicio antes de publicarlo, el siguiente `step` puede reconstruirlo sin duplicarlo. La aprobación humana se vincula al SHA, manifiesto y acuse exactos. Los comandos exportan propuestas y carecen de una vía de aplicación al proyecto.

- `cancel-undispatched <intento>` cancela exclusivamente una reserva en `claimed`. La comparación de estado y el cambio son atómicos. Solo un fallo confirmado permite `retry <folio> <rol>`, que habilita un intento adicional.
- `reconcile <intento>` acepta solo un resultado terminal guardado con hash válido para el intento actual. No reenvía nada. Un intento en `sending` sin ese registro conserva el cupo y sus reservas. La administración puede inspeccionar el estado y no dispone de liberación forzada.
- `export <folio>` reconstruye y coteja el candidato con su acuse QA. `approve <folio> <SHA> <hash> <operador>` registra una decisión explícita en SQLite cuando coincide con el SHA vigente y el paquete verificado. La etiqueta de operador es local.

## Resultados

| Verificación | Resultado |
| --- | --- |
| Regresiones COORD-03/04 y Fase 1 | 23 pruebas aprobadas. La regresión del protocolo usa procesos Node de prueba. |
| Sequential Worker | 5 pruebas aprobadas. Incluyen dos supervisores sobre dos folios, orden sin inanición, un solo trabajador, dependencias, recuperación tras reabrir SQLite, conservación del bloqueo ambiguo, rechazo de liberación insegura y aprobación con identidad incorrecta. |
| Unicidad | Cada revisión de prueba conservó un paquete y un acuse. El resultado repetido y la segunda reconciliación quedaron rechazados. |
| Demostración Windows | `demo-d4df6bd7-a` y `demo-d4df6bd7-b` alternaron ocho turnos simulados. En cada folio Database siguió a Backend y QA recibió un único candidato. Los dos paquetes quedaron pendientes de aprobación humana y el cupo volvió a `idle`. |

## Controles pendientes para agentes reales

El piloto real requiere autorización independiente. Hace falta un adaptador App Server con correlación de sesión, intento y turno reales, una frontera técnica de archivos y procesos acreditada en Windows, y una comprobación de red, credenciales y acceso entre roles. Antes de liberar un cupo real debe constar el cierre del proceso anterior y sus hijos y, si el turno es ambiguo, la evidencia del historial. También se debe verificar el bloqueo efectivo de herramientas no autorizadas. `outputSchema` solo describe la salida. El resultado terminal de una fixture no demuestra el cierre de un trabajador remoto. [Auditoría de Fase 2](auditoria-coord-05-fase-2.md) · [Diseño de aislamiento](propuesta-aislamiento-coord-05.md)
