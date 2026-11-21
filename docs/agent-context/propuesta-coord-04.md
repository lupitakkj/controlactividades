# COORD-04 · Cuatro especialidades en el puente persistente

**Diseño aprobado · 2026-11-11 · base Git `550815a`.** Continúa [COORD-03](resultado-piloto-coord-03.md). La implementación de solo lectura y su estado de verificación se registran en [resultados de COORD-04](resultado-piloto-coord-04.md).

## Evidencia de COORD-03

- **Resultado reportado por el usuario:** turnos independientes de frontend y QA, informe guardado, evento `frontend_resumed`, estado `acknowledged` y `duplicate_rejected` con `qa_receipts=1`. El entorno de revisión no pudo abrir la base persistente en modo lectura; no se corroboraron sus filas ni se ejecutaron turnos nuevos.
- **Reinicio físico, evidencia de código:** [`withServer`](../../tools/rijaya-coordinator/coord.mjs#L131) crea un App Server, ejecuta la etapa y espera `close()` antes de regresar. En un `run` completo [frontend y QA se ejecutan en dos llamadas sucesivas](../../tools/rijaya-coordinator/coord.mjs#L185). [El adaptador](../../tools/rijaya-coordinator/app-server.mjs#L7) usa `spawn`; su [cierre](../../tools/rijaya-coordinator/app-server.mjs#L102) finaliza stdin, espera el cierre del hijo y solicita terminarlo tras el plazo si sigue abierto. Antes de QA, [el coordinador reanuda frontend por ID y compara el resultado del turno con SQLite](../../tools/rijaya-coordinator/coord.mjs#L82). El evento `frontend_resumed` refleja esa recuperación, pero SQLite no guarda identidad del proceso, PID, cierre ni nueva inicialización. El reinicio es el comportamiento previsto por el código; falta evidencia del ciclo de vida de los procesos de la ejecución reportada.
- **Garantías observadas:** [reclamo transaccional](../../tools/rijaya-coordinator/store.mjs#L64), un intento en proceso por mensaje, clave de idempotencia única, exclusión por destinatario activo o bloqueado y [un acuse por mensaje](../../tools/rijaya-coordinator/schema.sql#L32). Confirmar el informe y encolar su entrega sucede en la misma transacción. [`duplicate-check`](../../tools/rijaya-coordinator/coord.mjs#L207) intenta reclamar el mismo mensaje ya confirmado, comprueba que haya un acuse y un `ack_saved`, y registra el rechazo sin emitir RPC. Repetir esa comprobación puede producir más eventos de rechazo, nunca debe sumar acuses.
- **Límites:** la deduplicación cubre el mismo mensaje lógico en la misma base, no dos folios, dos bases ni una ejecución remota exactamente una vez. Una caída entre envío y respuesta puede dejar aceptación remota incierta; COORD-03 no reenvía automáticamente ni reconcilia un intento bloqueado. El adaptador solo admite un turno activo por proceso; el esquema solo admite dos roles y un mensaje de cada tipo por tarea. No se ha probado ejecución paralela de cuatro roles, recuperación automática ni control de escrituras.
- **Repetido en esta revisión:** tres pruebas SQLite con base temporal, todas exitosas: reclamo entre dos procesos y bloqueo ambiguo; persistencia con datos de prueba, acuse único e integridad; límite de reintentos. No son pruebas de turnos reales.

## Arquitectura propuesta

Un supervisor Windows con cuatro trabajadores, uno por especialidad. Cada trabajador maneja un chat raíz persistente e independiente y, cuando se ejecuta, un proceso App Server propio por stdio. Así puede reutilizar el adaptador de un turno activo por proceso. La identidad durable del chat es el `thread_id`, no el PID. Limitar inicialmente a dos trabajadores simultáneos y permitir bajar a uno; validar tres concurrentes antes de elevar el límite. En ningún caso se inicia un segundo turno sobre el mismo chat activo. Los perfiles TOML se cargan como instrucciones versionadas y su hash se registra con la sesión.

1. El supervisor registra una tarea raíz con folio, objetivo, SHA Git, versión de contrato, alcance y lista explícita de fragmentos permitidos. Crea tres tareas hijas de lectura, una por frontend, backend y database. El plan es un grafo sin ciclos; el ejercicio inicial no tiene dependencias entre esas tres tareas.
2. Cada trabajador recibe solo su contexto revisado. Al recibir un turno terminal exitoso y un informe válido, se guardan resultado, evento y avance en una transacción. Si un trabajo futuro requiere otra salida, permanece bloqueado hasta que exista una versión aceptada de su dependencia.
3. Una barrera transaccional exige los tres informes aceptados, del mismo SHA y contrato. Materializa un único paquete inmutable para QA con los IDs y hashes de los informes. Orden fijo: frontend, backend, database. Informes incompletos, contradictorios o fuera de revisión no se sustituyen silenciosamente: los contradictorios válidos se entregan a QA como discrepancias; los inválidos bloquean la barrera.
4. QA recibe el paquete en su chat y responde con un acuse integrado. Se conserva separado de la decisión humana: `qa_acknowledged` no equivale a `verified`. El coordinador revisa las referencias y registra solo hechos y decisiones comprobados en `docs/agent-context/`. Cambiar el contrato o un insumo aceptado genera una revisión nueva del paquete; una revisión vieja no puede cerrar la nueva.

## Contratos y SQLite

| Entidad | Campos y reglas principales |
| --- | --- |
| Tarea raíz y subtareas | UUID estable, folio, rol, objetivo, SHA Git, versión de contrato, estado, política de acceso. Una subtarea de cada rol por revisión. Dependencias explícitas en tabla propia; no despachar si faltan insumos aceptados. |
| Agente y sesión | UUID de agente, alias, UUID local de sesión, `thread_id` único en el almacén, hash del perfil; una sesión activa por rol. El cambio de perfil o rotación de sesión requiere registro explícito. |
| Mensaje e intento | UUID de mensaje, remitente, destinatario, subtarea, tipo, versión, referencias y clave única derivada de tarea, fase, destinatario y revisión de insumos. UUID nuevo por intento; registrar vínculo a sesión, instancia de servidor y `turn_id` en cuanto exista. |
| Informe | Sobre versionado: `task_id`, `message_id`, rol, SHA, `contract_version`, hallazgos acotados con referencias a rutas y líneas, incertidumbres y estado. Validar identidad contra el intento y evidencia contra la lista de lectura. El supervisor calcula hash de JSON canónico. |
| Paquete y acuse QA | El paquete identifica exactamente tres informes por ID/hash. El acuse repite ID de mensaje y hash del paquete, cubre los tres informes, lista discrepancias y propone pruebas con resultados esperados. Un único acuse por paquete; versiones superadas no cambian el estado vigente. |
| Eventos | Secuencia monotónica, fecha UTC, tarea, intento, tipo y metadatos acotados. Incluir inicio, inicialización y salida de App Server con UUID de instancia, PID, código/señal y vínculo al turno. No guardar credenciales, razonamiento ni trazas RPC. |

Usar una base nueva `coord04.sqlite` con esquema versionado; preservar COORD-03. Si más adelante se reutilizan sus chats, exigir una importación explícita, comprobar proveedor, perfil y almacén, y evitar que ambos coordinadores usen el mismo chat a la vez. El primer piloto usa chats propios. Proponer módulos para persistencia, planificación, contratos, trabajadores y trazabilidad bajo `tools/rijaya-coordinator/`, conservando el comando COORD-03 separado.

## Recuperación y archivos

- Reclamación, reserva de chat e intento se confirman en una transacción breve antes del RPC; nunca mantener un bloqueo SQLite durante la llamada. Aceptación, evento y avance de la barrera son atómicos. Una restricción única impide materializar dos paquetes al coincidir los últimos informes. No liberar la reserva únicamente porque expiró un plazo.
- Error comprobado antes del envío o fallo terminal comprobado: reintento acotado con la misma clave lógica y nuevo intento. Si el envío pudo ocurrir, registrar estado ambiguo, no reenviar, recuperar historial por chat/turno o marcador de intento y confirmar solo si la evidencia es inequívoca. Cancelación no reencola. Eventos ajenos, tardíos o duplicados no cierran un intento activo distinto. Si no se puede probar el estado remoto, conservar el bloqueo y escalar al coordinador.
- En el piloto no se conceden escrituras ni se abre MySQL. El supervisor entrega fragmentos revisados desde un SHA fijo, trabaja fuera del repo con sandbox de lectura y sin conectores ni herramientas de publicación. Sin datos de producción, credenciales, archivos de entorno ni exportaciones. Para una fase futura con escrituras aprobadas: worktree por agente y rama de tarea, reserva transaccional de rutas normalizadas de Windows, comprobación de renombres, directorios solapados y enlaces, revisión del diff y un solo editor para el estado compartido. No liberar reservas hasta confirmar que el escritor terminó.

## Ejercicio y criterios de aceptación

Ejercicio: **rastrear cómo se representa y clasifica un pedido terminado en Control Operativo**. Frontend revisa selector, envío y filtros Blade/JS. Backend rastrea ruta, permiso, transición y efectos sobre `fecha_terminado` y Despiece. Database contrasta modelos, relaciones y SQL versionado; indica qué restricciones no se pueden demostrar sin un esquema aislado. QA recibe los tres y contrasta las definiciones por estado, fecha y avance; propone casos y discrepancias con evidencia. No se cambia ningún archivo funcional.

| Prueba propuesta | Resultado esperado |
| --- | --- |
| Cuatro sesiones y ejecución paralela | Cuatro IDs raíz distintos; dos subtareas de lectura muestran intervalos solapados. Cada chat tiene como máximo un turno activo y QA no arranca antes de los tres informes válidos. |
| Reinicio físico controlado | Registrar salida del proceso A, inicio e inicialización del proceso B con distinta identidad de instancia y correlación de PID; reanudar el mismo `thread_id` y recuperar el mismo turno e informe. El PID solo no basta: puede reutilizarse. |
| Barrera y duplicación | Confirmar los últimos informes desde dos conexiones, repetir una entrega y simular notificaciones fuera de orden. Quedan un paquete, un acuse y un evento de aceptación; QA acredita los tres hashes. |
| Fallo, timeout, interrupción y reinicio | Los informes previos sobreviven; QA sigue bloqueado si falta un informe. Reconciliar un envío ambiguo sin segundo RPC automático; reintento solo de fallo conocido. |
| Insumo desfasado y escritura denegada | Rechazar una revisión o versión incorrecta; no despachar con permisos de escritura. Git sin cambios funcionales y SQLite aislado. |

## Fases y riesgos

1. **Revisión del diseño:** acordar contratos, límites de lectura y criterios; decidir si se conserva o recupera evidencia adicional de COORD-03. Estado actual.
2. **Persistencia y planificación:** nueva SQLite, pruebas de restricciones, exclusión, barrera y contratos con datos de prueba, sin inferencia. Mantener el regresivo de COORD-03.
3. **Trabajadores y recuperación:** incorporar trazabilidad de procesos, pruebas locales de cierre y reinicio, y fallos controlados en transporte. Si se usan fixtures RPC, distinguirlos del piloto real.
4. **Piloto real de cuatro chats:** solo con autorización de inferencia y del material a enviar; capturar eventos sanitizados y actualizar el estado común después de verificar los criterios. Escrituras e integración Git quedan para otra aprobación.

Riesgos a revisar: protocolo CLI alpha y límites del proveedor, reutilización accidental de chats por dos coordinadores, duplicados tras una respuesta perdida, bloqueos persistentes tras caída, discrepancias por revisión de código, y filtración de datos en contexto o bitácoras. Mitigaciones: fijar versión, aislar almacenamiento, no autoenviar intentos ambiguos, verificar IDs/hashes, minimizar contexto y usar un entorno separado de producción.
