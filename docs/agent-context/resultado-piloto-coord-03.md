# COORD-03 · Prototipo local; piloto real pendiente

Fecha: 2026-11-11. Revisión base: `550815a`. Continúa [COORD-02](propuesta-puente-codex.md). El coordinador implementó y el perfil nativo QA revisó de forma independiente los riesgos de reclamación concurrente, fallos ambiguos y retención de información. Ese informe no sustituye el futuro chat raíz de QA.

El [prototipo](../../tools/rijaya-coordinator/README.md) usa JSON-RPC por stdio y [SQLite](../../tools/rijaya-coordinator/schema.sql). Registra agentes, chats, tareas, intentos, mensajes, acuses y eventos. Una transacción de reclamación impide procesar dos veces el mismo mensaje; confirmar un informe y encolar su entrega es atómico. Las claves únicas impiden un segundo acuse. Solo se admiten resultados estructurados de campos acotados; no se guardan trazas RPC, razonamientos internos ni errores crudos. App Server administra su propio historial.

| Verificación | Resultado |
| --- | --- |
| Windows: Codex CLI `0.167.0-alpha.3.2`, Node `24.15.0`, SQLite nativo | Disponibles. `initialize` y `thread/list` funcionaron por stdio. |
| Autenticación | `codex login status` y `account/read` indicaron que no hay cuenta iniciada. La CLI del piloto se detuvo antes de enviar un turno. |
| Operaciones de conversaciones | El esquema local del binario declara `thread/start`, `thread/resume`, `thread/turns/list`, `turn/start` y notificaciones de ítems y de fin de turno. La creación y reanudación persistentes con turnos reales no se probaron. |
| Pruebas locales con SQLite temporal | 3 pasaron: dos procesos Node compitieron por el mismo mensaje; persistencia, acuse único y secuencia de eventos con datos de prueba; un solo reintento de fallo terminal y bloqueo ante resultado ambiguo. Integridad SQLite y claves foráneas correctas. |
| Piloto real frontend → reinicio de App Server → QA | **Pendiente.** No se ejecutó inferencia, no se crearon conversaciones de prueba reales ni se conectó el prototipo a servicios externos. |

El siguiente paso es autenticar la CLI con el flujo oficial descrito en las instrucciones de Windows, cuando se autorice la conexión a Codex y el envío del fragmento. Ejecutar el piloto y comprobar ambos IDs de chat, reanudación del mismo ID de frontend, informe coincidente, acuse único de QA y evento de rechazo de duplicado. Hasta entonces COORD-03 no está validado. No se modificó Laravel, MySQL ni producción; tampoco se hicieron commits, push o despliegue.

## Seguimiento de autenticación · 2026-11-11

El usuario informó que inició sesión correctamente desde su terminal. En el entorno de ejecución disponible para el prototipo se resolvió el mismo binario instalado de Windows (`0.167.0-alpha.3.2`), pero la sesión no estuvo disponible allí. No se inspeccionaron credenciales ni archivos de autenticación.

| Comprobación local | Resultado |
| --- | --- |
| `login status` en el ejecutable que resuelve el prototipo | `Not logged in`, código 1. |
| `node tools/rijaya-coordinator/coord.mjs probe` | `initialize` y `thread/list` correctos; `account/read` sin cuenta iniciada, código 2. |
| Requisitos estáticos | Node 24.15.0 con `node:sqlite`, Git 2.53.0, sintaxis JavaScript válida, perfiles frontend y QA disponibles y fragmento de 12 líneas del selector en `550815a`. |
| Piloto real y deduplicación de una entrega real | **Pendientes.** No se ejecutaron turnos ni se abrió la base persistente del piloto. Las tres pruebas de SQLite de la ronda anterior siguen registradas arriba; no se repitieron porque escriben en una base temporal. |

Para comparar entornos sin copiar credenciales, ejecutar `probe` desde la misma ventana de PowerShell en la que `login status` confirme la sesión, situado en la raíz del repositorio. Si devuelve 0, habrá confirmado presencia de cuenta en ese entorno; el acceso al modelo y el flujo completo todavía requieren una ejecución autorizada del piloto.
