# COORD-05 · Sequential Worker

**Diseño pendiente de revisión y autorización · 2026-11-11. NO-GO vigente para el piloto real.** El límite de concurrencia cambia por capacidad del host. Los requisitos de seguridad de la [auditoría](auditoria-coord-05-fase-2.md) y el [diseño de aislamiento](propuesta-aislamiento-coord-05.md) siguen vigentes.

## Arquitectura

El coordinador mantiene un registro persistente con una conversación por rol: Frontend, Backend, Database y QA. Cada registro vincula el ID del agente, el `thread_id` opaco, el almacén de historial, el proveedor y el hash del perfil. Reiniciar el proceso o cambiar de rol conserva los IDs. Los hilos probados de COORD-04 y su evidencia permanecen intactos. Si se pretende usar esos mismos hilos en COORD-05, su traspaso debe autorizarse y comprobar historial, perfil y propietario exclusivo antes de activarlos. Ante un ID inaccesible o un historial incompatible se bloquea el rol, sin crear una conversación sustituta por defecto.

**Un solo trabajador activo para todo el coordinador**, incluso si hay varios folios o dos procesos intentan despachar. Usar una única base de coordinación y un cupo persistente de capacidad uno. En la misma transacción que reclama una tarea, reservar el cupo y sus rutas, vincular intento y generación y registrar el evento. El lanzador es la única vía de despacho y usa esa base canónica. Un bloqueo local de supervisor evita que dos instancias administren el mismo entorno. SQLite no puede imponer este límite si otro lanzador abre una base independiente y ejecuta trabajadores por su cuenta. La transacción termina antes de abrir App Server.

El planificador recalcula qué tareas están listas según el grafo, los hashes de entradas, las reservas y el estado de su revisión. Rechaza ciclos. Entre tareas listas y compatibles usa prioridad y antigüedad, con ID como desempate. Frontend y Backend pueden salir en cualquiera de los dos órdenes. Database requiere la salida aceptada de Backend. QA solo entra cuando los tres informes válidos de la misma revisión forman un paquete inmutable. El resultado de QA acusa el hash exacto y deja el candidato pendiente de decisión humana.

Se abre un único proceso trabajador para la tarea seleccionada. Al finalizar, el coordinador exige un estado terminal y evidencia de cierre del proceso anterior y de sus hijos antes de liberar el cupo. Puede mantenerse una única VM aprobada si la frontera y la separación de perfiles se verifican. Si comparte invitado, el siguiente rol solo recibe su perfil privado y sus entradas tras retirar el acceso anterior. Si eso no es verificable, conservar la opción de entornos separados y encender solo uno a la vez. El ahorro de recursos no cambia los permisos que debe acreditar cada rol.

## Contratos, persistencia y cambios propuestos

| Componente | Cambio para implementación posterior |
| --- | --- |
| `coord05-pilot.mjs` | Sustituir el lote paralelo de fixtures por un bucle que reclama una sola tarea lista. Conservar la demostración offline como regresión y separar el adaptador real. |
| `coord05-store.mjs` y esquema | Añadir en una base nueva el cupo único, las conversaciones por rol, la marca de envío persistida, el identificador de instancia y turno, y el cierre verificado. Conservar reservas por ruta y generación, dependencias por hash, acuse único y auditoría. Preservar las bases existentes. |
| Adaptador App Server | Exponer solo inicialización, inicio o reanudación de hilos, inicio de turno, interrupción controlada y lectura paginada del historial. Registrar identidad de binario, proceso y política efectivos. Bloquear operaciones fuera de esa lista y rechazar solicitudes de escalación. |
| Entregas y QA | Validar campos de revisión, rol, SHA, contrato, mensaje, intento y generación. Cada propuesta lleva entradas por hash y contenido acotado por ruta. Generar parches en el coordinador desde una base confiable y mantener SQL como texto. Encolar QA de forma transaccional una sola vez con los tres IDs y hashes, manifiesto y pruebas. |
| Aprobación | Vincular decisión explícita a SHA, hash de candidato y acuse QA. Una revisión o contenido nuevo invalida la decisión anterior. La modalidad de propuestas carece de una operación de aplicación automática. |

## Salida estructurada y aislamiento

Probar primero una modalidad de propuestas por valor. Cada trabajador recibe solo sus fixtures como texto, responde con JSON validado, y el coordinador escribe el parche en una copia externa. QA recibe el paquete de lectura. Los trabajadores carecen de acceso al checkout, SQLite, archivos de otros roles y credenciales del coordinador. La identidad que ejecuta herramientas, si existe, debe quedar separada de la autenticación y del historial privado de App Server.

El esquema local generado para `0.167.0-alpha.3.2` declara `outputSchema` y `sandboxPolicy` en `TurnStartParams`. La revisión de `TurnStartParams`, `ThreadStartParams` y `ThreadResumeParams` no encontró un campo explícito `toolChoice` o `allowedTools`. Esto no descarta opciones de configuración administrada. `outputSchema` define el formato de salida del turno. Para acreditar la modalidad sin herramientas se debe identificar un control efectivo que impida el despacho de herramientas internas de lectura, escritura, shell, red y conectores. Exigir evidencia del conjunto efectivo de herramientas y rechazo antes de cualquier operación, incluso si el modelo la solicita. No basta observar una respuesta JSON ni bloquear RPC del cliente. El protocolo documenta rutas como `thread/shellCommand` que no heredan el sandbox del hilo. [Protocolo oficial de App Server](https://learn.chatgpt.com/docs/app-server)

Si el binario o la configuración no ofrecen un control verificable, mantener esa modalidad en NO-GO. Una frontera externa podrá evaluarse por separado con acceso mínimo, red de herramientas restringida, perfiles privados y canarios. Las escrituras observadas durante Fase 2 siguen siendo evidencia contra la configuración probada. El cupo único controla simultaneidad. La frontera del sistema controla acceso a recursos.

## Recuperación

Antes del RPC, persistir el intento, clave lógica, revisión, sesión, generación y la transición a `sending`. Al recibir el ID del turno, vincularlo al intento. Al terminar, validar resultado y confirmar artefacto, eventos y dependencias en una transacción. Liberar reservas y cupo solo cuando el estado esté resuelto y conste la salida de la instancia anterior. Un timeout o PID ausente por sí solos no bastan.

Ante una caída con envío posible, conservar el cupo y las reservas. Verificar la identidad y salida del proceso anterior. La consulta de historial se ejecuta bajo el mismo cupo de recuperación y no inicia un turno. Buscar por ID conocido o por marcador único de intento si el protocolo permite correlación inequívoca. Aceptar únicamente el resultado terminal que coincida con sesión, revisión, rol, intento y hashes. Sin evidencia suficiente, mantener el bloqueo y escalar. Solo un fallo confirmado antes del envío o un resultado terminal fallido permite un reintento explícito y acotado. Un reintento usa un nuevo ID de intento y la misma clave lógica. Registrar duplicados sin volver a crear artefactos, paquete ni acuse.

## Plan de pruebas y decisión

| Prueba propuesta | Criterio de aceptación |
| --- | --- |
| Concurrencia y cierre | Dos supervisores y varios folios compiten. Un solo reclamo global. Los intervalos desde arranque hasta cierre comprobado del trabajador no se solapan. Una generación obsoleta no puede publicar. |
| Orden y dependencias | Cambiar prioridades produce al menos dos órdenes válidos de Frontend y Backend. Database espera el hash correcto. QA espera los tres informes. Ciclos, SHA distinto y contratos desfasados se rechazan. |
| Identidad persistente | Cuatro IDs distintos. Reiniciar y rotar roles conserva los cuatro. Un historial inaccesible bloquea la tarea. Los registros anteriores mantienen su integridad. |
| Caídas y repetición | Cortar antes y después de recibir el ID de turno y antes de persistir el resultado. Reconciliar sin un segundo envío automático. Un intento ambiguo conserva el cupo. Repetir la aceptación conserva un artefacto por rol, un paquete y un acuse. |
| Controles de herramientas y acceso | Verificar controles positivos con fixtures y cero operaciones fuera de alcance por rutas absolutas, relativas, UNC, symlink y junction. Confirmar que las herramientas prohibidas no se despachan, que un hijo no escapa y que no se exponen credenciales ni archivos de otra sesión. |
| Paquete y aprobación | Los tres parches son revisables, SQL permanece como texto y QA acusa el hash exacto. SHA, hash o acuse incorrectos bloquean la aprobación. El checkout permanece intacto. |

Primero, después de autorizar la implementación, probar el planificador, almacenamiento y fallos con fixtures locales. Después, certificar sin inferencia el ejecutable, la configuración, las identidades y el perímetro que se usarían. Solo un entorno certificado pasa a consideración para el piloto real de propuestas, previa autorización explícita. Un piloto con capacidad de escritura requiere además pruebas propias de esa capacidad.

**GO técnico** exige un máximo observado de un trabajador, cuatro identidades persistentes, dependencias y recuperación verificadas, y cero accesos o despachos prohibidos en el entorno exacto. **NO-GO actual** por las escrituras fuera de alcance ya observadas y por falta de verificación de una modalidad sin herramientas. La implementación y cualquier piloto real quedan pendientes de revisión y autorización.
