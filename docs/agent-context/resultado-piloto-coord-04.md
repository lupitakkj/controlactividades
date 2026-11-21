# COORD-04 · Prototipo de cuatro conversaciones

2026-11-11. Revisión Git base `550815a`. La [propuesta aprobada](propuesta-coord-04.md) se implementó como un comando adicional y una base SQLite separada. Los cuatro perfiles se cargan del SHA fijado para el folio y cada agente conserva su identidad y sesión. El ejercicio usa fragmentos versionados de Control Operativo, Pedidos Terminados, Pedido y Almacén Salidas para contrastar estado, fecha de terminado y avance.

Dos trabajos de lectura pueden estar activos al mismo tiempo. SQLite reserva el rol y registra cada intento antes de enviar el turno. La barrera transaccional genera un paquete con tres informes de la misma revisión, en orden frontend, backend y database. QA devuelve el hash del paquete, los hashes de los tres informes, un veredicto y una matriz de clasificación de tres casos por estado, fecha y avance. El acuse se guarda una sola vez. Los informes guardan el rol y la revisión, con referencias a los fragmentos permitidos. [Instrucciones para Windows](../../tools/rijaya-coordinator/README.md#piloto-coord-04-windows)

| Prueba | Resultado comprobado |
| --- | --- |
| Regresión SQLite de COORD-03 | 3 pruebas pasaron. |
| SQLite COORD-04 | 3 pruebas pasaron. Se comprobaron la exclusión por rol, el límite de concurrencia, el rechazo de cruces de revisión, el paquete y acuse únicos, la recuperación con turno conocido, el bloqueo ambiguo y el límite de reintento. Los informes y acuses de estas pruebas son datos de prueba. |
| Protocolo offline | 3 pruebas pasaron con procesos hijos de Node. Se verificaron notificaciones fuera de orden, cierre físico y arranque de otro proceso con recuperación del turno de prueba, y desconexión antes de confirmar el inicio. |
| App Server instalado | La inicialización local respondió. La consulta de cuenta indicó que el proceso no tenía una sesión iniciada en este entorno. |
| Aceptación de cuatro chats Codex | **Pendiente.** No se ejecutaron turnos de inferencia, ni se verificaron sesiones persistentes reales de COORD-04, solapamiento de turnos reales, ni un acuse integrado emitido por QA. El cierre físico comprobado corresponde al servidor de prueba. |

El registro de procesos guarda hora UTC, UUID de instancia, PID y código o señal de salida. Si se conoce el ID de un turno ambiguo y está registrada la salida anterior, la recuperación consulta el historial sin enviar otro turno. El prototipo conserva el bloqueo si falta ese ID, no consta la salida o no aparece evidencia suficiente en la primera página de historial. El alcance cubre exclusivamente la revisión de lectura. Las reservas de archivos para futuras escrituras quedan fuera del piloto.

## Corrección de citas múltiples

En `control-operativo-04`, el turno original de Database devolvió cuatro hallazgos y cinco citas válidas. Dos citas de `relacion_control_y_partidas` respaldaban las relaciones distintas. El validador anterior exigía una cantidad exacta de citas y rechazó el informe durante la recuperación. Frontend y Backend ya tenían informes aceptados.

El contrato conserva todas las citas válidas y exige al menos una por hallazgo obligatorio. Rechaza códigos desconocidos, hallazgos ausentes, duplicados exactos y citas fuera de los rangos. El orden canónico es hallazgo, ruta y línea. Se mantienen la versión y las comprobaciones de identidad. Los informes con una cita por hallazgo conservan su representación y hash. Los nuevos informes con más citas incluyen todas en el hash.

Pasaron 12 pruebas locales. Las regresiones cubren Frontend, Backend, el informe de cinco citas de Database y el acuse QA. Con SQLite temporal se comprobó que la recuperación usa el intento original y que una entrega repetida conserva un paquete y un acuse. El historial y la base persistente del piloto quedaron intactos durante esta corrección. La recuperación real de Database y la revisión integrada de QA siguen pendientes.

Después de validar la corrección, desde el PowerShell autenticado del piloto y con la misma ubicación de SQLite:

```powershell
node tools/rijaya-coordinator/coord04.mjs recover control-operativo-04 database --allow-codex-inference
node tools/rijaya-coordinator/coord04.mjs status control-operativo-04
```

La recuperación consulta el turno ya completado y no llama a `turn/start`. Verifica que Database figure como `accepted` con cinco citas, el mismo ID de turno, un evento `recovery_completed`, un único `qa_enqueued` y QA en `queued`. Si el historial no contiene el turno o el intento sigue bloqueado, revisa los eventos antes de actuar. Encolar QA no ejecuta su turno.

## Cierre del piloto real

**Piloto completado el 2026-11-11.** La consulta de solo lectura a SQLite confirmó cuatro conversaciones distintas y los estados `accepted` de Frontend, Backend, Database y QA. Esta comprobación posterior corresponde a la ejecución real y actualiza el estado pendiente de las verificaciones anteriores.

| Evidencia | Valor verificado |
| --- | --- |
| Folio y revisión | `control-operativo-04`, `6cfd1585-bbb5-4fbd-9a83-2f6801de5d9c`, contrato 1 y SHA `550815ab75323bca70f1f760afb52690aa76793c`. |
| Eventos de informes y recuperación | Tres `report_saved` (9, 11, 30), `qa_enqueued` (31) y `recovery_completed` (32). |
| Acuse QA | Un único acuse con veredicto `criterios_distintos`. Evento `qa_acknowledged` 38, `2026-11-11T23:41:51.448Z`. |
| Hash del paquete | `4c8f8117b3e1537e2d0192d179001131cbc5c87c66b656bdf90783aeb89637bf`, coincide con el acuse. |

La evidencia original permanece en `coord04.sqlite`. Este registro conserva los metadatos necesarios para identificar el piloto y verificar el acuse sin copiar los informes ni las conversaciones. La comprobación de cierre no incluyó una repetición real de la entrega. Las pruebas locales de deduplicación se conservan en la sección anterior.
