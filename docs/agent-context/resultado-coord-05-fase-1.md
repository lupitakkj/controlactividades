# COORD-05 Fase 1 · Resultado local

2026-11-11. Base Git `550815ab75323bca70f1f760afb52690aa76793c`. Implementación autorizada del [diseño COORD-05](propuesta-coord-05.md) para una tarea ficticia local. El coordinador integró la persistencia y el flujo, un agente de implementación preparó las copias y los parches, y QA revisó de forma independiente los límites de aislamiento y recuperación.

| Verificación | Resultado |
| --- | --- |
| Regresión COORD-03/04 | 12 pruebas pasaron. Se conservó el código de ambas versiones y las pruebas usan sus propias bases temporales. |
| Copias y parches | 5 pruebas pasaron. Incluyen rutas Windows, enlaces, control de escritura de QA y `git apply --check` sobre una copia externa. |
| Coordinación y aprobación | 6 pruebas pasaron. Cubren concurrencia, dependencia de Backend, conflictos de rutas y contrato, recuperación desde una segunda conexión, entregas duplicadas, fallo confirmado, integridad y rechazo de SHA/hash incorrectos. Un proceso de prueba con permisos de Node recibió `ERR_ACCESS_DENIED` al intentar escribir en un checkout ficticio. |
| Demostración por CLI | Frontend, Backend, Database y QA quedaron `accepted`. Se verificó `Pedido 42: terminado (100%)` y la propuesta SQL como texto. El paquete contiene tres parches y un manifiesto. Quedó en `awaiting_human_approval`. |
| Piloto real con Codex | **Pendiente de autorización.** Las propuestas y la validación del candidato provienen de fixtures y verificadores locales. |

Evidencia del demo. Revisión `17e75f22-d80b-4977-bee0-2e7548eedb35`. Hash del candidato `f5f0b8cdc6bf8cb0ed7be88db507a0c306b1f3c574b771543530fe00308e9b8d`. El comando `status` leyó el mismo candidato y confirmó que la aprobación seguía vacía. La ubicación temporal se imprime al ejecutar `demo`. [Comandos de Windows](../../tools/rijaya-coordinator/README.md#coord-05-fase-1-windows)

El contrato fija revisión, agente, SHA, entradas, rutas, dependencias y aceptación. SQLite registra reservas, generaciones, mensajes y transiciones. Un resultado incierto se recupera solo si hay salida y resultado verificado persistidos del mismo intento. Si la salida no quedó registrada, se requiere revisión. La deduplicación cubre una base local. La aprobación exige el SHA vigente y el hash exacto de los artefactos reconstruidos, junto al acuse de QA. Las pruebas de aprobación operaron sobre una base temporal distinta de la demostración.

Los procesos locales tienen escritura denegada mediante los permisos de Node y las copias se escriben mediante la API del coordinador. El supervisor es un proceso local de confianza. El prototipo ejecuta únicamente las funciones ficticias incorporadas tras cotejar sus bytes. El piloto real deberá verificar los permisos del trabajador Codex bajo Windows, correlacionar resultados con sesiones y turnos, y probar esa recuperación antes de habilitar propuestas de código general. La etiqueta del operador en SQLite es un registro local y carece de autenticación independiente.
