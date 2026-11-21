# COORD-05 · Desarrollo colaborativo controlado

**Diseño pendiente de revisión y aprobación · 2026-11-11 · base Git `550815a`.** Amplía el [piloto COORD-04 completado](resultado-piloto-coord-04.md#cierre-del-piloto-real) a la preparación de cambios compatibles, su validación en una copia aislada y la entrega de un paquete revisable a la usuaria.

## Arquitectura y flujo

El coordinador fija una revisión de trabajo, asigna tareas y reserva rutas. Frontend, Backend y Database mantienen conversaciones independientes y reciben únicamente su contrato y los archivos necesarios. Cada agente devuelve un parche y referencias a sus pruebas. El coordinador verifica cada propuesta, compone el candidato en una copia desechable y entrega a QA un paquete inmutable. QA revisa ese candidato y emite un resultado asociado a su hash. La usuaria decide si autoriza una integración posterior en el proyecto principal.

Conservar los comandos y las bases de COORD-03/04. Proponer una base separada `coord05.sqlite` que reutilice los mecanismos probados de identificación de sesión y turno, transacciones cortas, exclusión por rol, claves de idempotencia, recuperación desde historial y acuse único. Agregar tablas de tareas, dependencias, reservas, artefactos, candidatos y aprobaciones. Un único coordinador administra cada sesión registrada. Cualquier reutilización de chats de COORD-04 requiere traspaso explícito y exclusión entre versiones. Para el primer piloto, usar sesiones propias de COORD-05.

```mermaid
flowchart LR
  C[Coordinador fija revisión y contrato] --> F[Frontend]
  C --> B[Backend]
  B -->|Salida aceptada| D[Database]
  F --> P[Candidato aislado]
  B --> P
  D --> P
  P --> Q[QA verifica hash y pruebas]
  Q --> H[Decisión de la usuaria]
```

## Contratos y comunicación

| Registro | Campos y reglas |
| --- | --- |
| Revisión | `review_id`, folio, número de revisión, SHA inicial, versión del contrato, hash del conjunto de entradas y alcance. Cambiar el SHA, contrato o una entrada aceptada crea una revisión nueva e invalida los candidatos afectados. |
| Tarea | `task_id`, `review_id`, agente, objetivo, entradas por ID y hash, dependencias, rutas de lectura y escritura, salidas esperadas, criterios de aceptación y pruebas permitidas. Rechazar ciclos y despachar solo cuando estén aceptadas las versiones exactas de las dependencias. |
| Mensaje | `message_id`, clave de idempotencia, revisión, tarea, emisor, destinatario, tipo, versión, fecha UTC, mensaje anterior y referencias a artefactos. Tipos propuestos `contract_proposed`, `contract_accepted`, `dependency_ready`, `blocked`, `decision_recorded`, `artifact_ready`, `qa_receipt`. El coordinador valida y dirige cada mensaje. Su contenido no amplía permisos. |
| Intento | `attempt_id`, número de intento, ID de sesión, instancia App Server, `turn_id`, generación de la reserva y resultado. Un reintento conserva el mensaje lógico y cambia el ID del intento. |
| Entrega | Parche o propuesta SQL, hash SHA-256, base exacta, lista de archivos, artefactos de dependencia, criterios cubiertos y pruebas con resultado. El coordinador verifica los hashes y los cambios por sí mismo. |
| Candidato y QA | Manifiesto con orden de aplicación, hashes de insumos, parches, árbol o archivos resultantes y resultados de pruebas. QA acusa un único candidato por revisión y registra `aprobado`, `requiere_cambios` o `bloqueado`, hallazgos y pruebas. Un acuse duplicado no modifica la decisión. |

Los especialistas proponen cambios en el contrato mediante mensajes. El coordinador resuelve discrepancias, fija la versión acordada y emite el evento de decisión. Frontend y Backend pueden trabajar en paralelo sobre el contrato fijo. Database puede preparar análisis antes de recibir la salida de Backend, pero su entrega dependiente espera el artefacto acordado. Cualquier revisión obsoleta queda registrada y pierde capacidad de avanzar. Los resultados operativos viven en SQLite y los acuerdos verificados se consolidan en `docs/agent-context/`.

## Reservas e aislamiento

Reservar rutas del **destino lógico de integración** aunque los archivos físicos estén en copias distintas. Normalizar rutas relativas conforme a Windows y detectar alias por mayúsculas, separadores, rutas de origen y destino de un renombre, y solapamiento entre ancestro y descendiente. Rechazar rutas absolutas, escapes, flujos alternativos y enlaces o puntos de reanálisis en las copias del piloto. Si dos tareas requieren el mismo archivo, reasignarlo o serializar los cambios con una base explícita.

Adquirir todas las reservas de una tarea y su intento en una transacción. Asociar cada reserva a propietario y generación. Una entrega tardía de una generación revocada no puede registrarse. Un timeout conserva la reserva mientras exista un proceso posiblemente activo. Reasignar solo tras reconciliar el proceso, revocar el escritor anterior y congelar o apartar su copia. El supervisor valida las rutas del parche antes de aceptarlo. Una reserva en SQLite coordina el acceso y necesita controles de escritura en el sistema de archivos.

| Alternativa | Evaluación |
| --- | --- |
| Worktree por agente | Mantiene la base Git y facilita diffs, pero comparte metadatos y referencias con el repo principal. Requiere controles adicionales para impedir operaciones sobre ese repositorio. |
| Clon local independiente | Separa metadatos si evita referencias compartidas, pero copia más historial y puede incluir configuración o contenido innecesario. |
| Copia independiente de archivos permitidos | **Elegida para el piloto.** Exportación mínima por tarea a un directorio temporal fuera del checkout, con manifiesto de rutas y hashes. El trabajador recibe escritura solo sobre su copia autorizada. QA recibe una copia de lectura y usa un área separada para resultados de pruebas. |

El supervisor comprueba que las raíces sean distintas y estén fuera del repo. La ejecución autorizada deberá demostrar que el sandbox o los permisos de Windows impiden escribir fuera del área asignada. Si el aislamiento falla, el piloto se detiene antes de entregar trabajo. La base de los archivos ficticios se fija mediante manifiesto y hashes ligados al SHA de la revisión. Si las fixtures todavía no forman parte de ese SHA, se declaran como una entrada separada con su hash. Los worktrees quedan como opción futura para tareas que necesiten un árbol completo y tengan sus permisos probados.

## Parches, QA y decisión humana

1. Validar cada parche contra la base declarada y cotejar rutas, permisos, hash y contenido. Para el piloto, limitar a texto, rutas previstas y tamaños acotados. Detectar adiciones, eliminaciones, renombres y rutas inesperadas antes de componer. El manifiesto preserva el orden de dependencias. Mantener SQL como artefacto de propuesta con precondiciones, verificación y reversión sugeridas. QA revisa el texto y su contrato sin ejecutar SQL.
2. En una copia de integración desechable, comprobar aplicabilidad y base de cada parche. Detectar colisiones de rutas, hunks incompatibles y dependencias desfasadas. Evitar resolver conflictos automáticamente. Verificar también conflictos semánticos mediante pruebas de contratos y datos ficticios. Una aplicación parcial se descarta junto con la copia y nunca se usa como candidato.
3. Entregar a QA los parches individuales, el diff compuesto, el manifiesto inmutable y los resultados de pruebas. QA verifica la salida integrada sobre una copia asociada al hash del candidato. Si aparecen cambios requeridos, devuelve observaciones al propietario y se prepara otro candidato. El coordinador conserva el historial de versiones y acuses.
4. Presentar a la usuaria el diff, riesgos, resultados, propuesta SQL si existe, SHA base y hash exacto del candidato. Registrar una decisión humana explícita ligada a ese SHA y hash, con alcance y fecha. El prototipo exporta el paquete para revisión. La aplicación al proyecto principal es una acción separada y autorizada. Antes de aplicarla, volver a verificar destino, estado local y hash. Un cambio de base o contenido invalida la aprobación anterior. La aprobación de código no autoriza ejecutar SQL, publicar ni desplegar.

## Estados, fallos y auditoría

| Nivel | Estados y transiciones |
| --- | --- |
| Tarea | `planned → waiting_dependencies → ready → reserved → in_progress → proposed → validated`. Estados alternativos `blocked`, `failed`, `cancelled`, `superseded`. Solo `validated` libera una dependencia. |
| Intento | `claimed → sending → turn_known → received → accepted`. Tras una caída puede pasar a `ambiguous`. `failed_confirmed` permite un reintento acotado. Una cancelación no reencola por sí sola. |
| Candidato | `assembling → qa_pending → qa_accepted → awaiting_approval → approved`. Resultados alternativos `conflict`, `qa_changes_requested`, `rejected`, `stale`. `applied` requiere una acción humana posterior y evidencia de verificación. |

La recepción de un resultado exige estado terminal, identidad y contenido válidos. Una respuesta perdida tras el envío conserva el intento y la reserva. Si el ID del turno se conoce y hay evidencia de salida del proceso anterior, consultar el historial. Aceptar el mismo intento solo si la correlación y su salida son inequívocas. Sin esa evidencia, mantener el bloqueo y elevarlo al coordinador. Reconciliar también los hashes de artefactos tras un reinicio. Guardar archivos de forma atómica antes de publicar su referencia en SQLite y detectar artefactos huérfanos o faltantes antes de continuar.

Registrar secuencia, UTC, actor, revisión, tarea, intento, sesión, turno, instancia/PID y resultado del proceso, estado anterior y nuevo, generación de la reserva, hashes y decisión humana. Confirmar las transiciones críticas y sus eventos en la misma transacción. Evitar guardar credenciales, contenido productivo y trazas RPC completas. Las claves únicas impiden repetir aceptación, paquete y acuse en la misma base. Una operación remota de resultado incierto no se considera ejecutada exactamente una vez.

## Primer piloto y aceptación

**Tarea ficticia:** mostrar un pedido de prueba con estado `terminado` y avance 100. Los nombres siguientes identifican archivos propuestos bajo `tools/rijaya-coordinator/fixtures/coord05/`. Los agentes trabajarían sobre copias externas.

| Agente | Archivo propuesto y contrato |
| --- | --- |
| Frontend | `render-order.mjs` muestra `id`, `estado` y `avance` desde el objeto ficticio acordado. Usa una fixture del contrato y puede comenzar en paralelo con Backend. |
| Backend | `normalize-order.mjs` transforma una fila sintética en `{ id: entero, estado: 'pendiente' o 'terminado', avance: entero de 0 a 100 }`. Entrega un ejemplo aceptado y su hash para Database. |
| Database | `orders-proposal.sql` propone la estructura de una tabla ficticia coherente con la salida de Backend. Registra la dependencia y explica restricciones y reversión. La prueba revisa el SQL como texto. |
| QA | Revisa los tres parches y el candidato. Ejecuta pruebas locales de Node sobre el resultado integrado, compara la propuesta SQL con el contrato y devuelve un acuse por hash. |

| Prueba de aceptación | Resultado esperado |
| --- | --- |
| Plan y comunicación | Frontend y Backend tienen intervalos solapados con rutas disjuntas. Database registra espera y recibe la salida aceptada de Backend. Un insumo de otro SHA o contrato no habilita la tarea. |
| Exclusión y aislamiento | Dos solicitudes simultáneas para la misma ruta, incluyendo un alias de Windows, conceden una reserva. El intento fuera de alcance queda denegado o descartado y el checkout permanece intacto. |
| Composición y conflictos | El candidato válido contiene tres parches y produce la salida esperada para pedidos ficticios. Un hunk incompatible o un cambio de tipo rompe la validación y bloquea QA. La propuesta SQL permanece sin ejecutar. |
| Duplicación y reinicio | Una entrega repetida conserva un solo artefacto aceptado, paquete y acuse. Una caída tras enviar el turno exige reconciliar el intento original sin reenvío automático. Una reserva sigue vigente mientras la salida del escritor sea incierta. |
| Decisión humana | QA puede aceptar el candidato mientras el proyecto principal permanece intacto. Una aprobación para un hash anterior no habilita una versión nueva. El piloto termina con un paquete revisable pendiente de decisión. |

## Fases y riesgos

1. **Revisar el diseño.** Acordar alcance, contrato ficticio y criterios. Este documento corresponde a esa fase.
2. **Construir el núcleo aislado.** Implementar SQLite separado, mensajes, reservas y validación de parches. Probar concurrencia, rutas de Windows, archivos fuera de alcance, datos de prueba y preservación de COORD-03/04.
3. **Probar composición y fallos localmente.** Usar fixtures y procesos de prueba. Verificar aislamiento real, reconciliación, resultados obsoletos, aprobación ligada al hash y checkout intacto.
4. **Ejecutar el piloto con agentes tras autorización.** Guardar evidencia de las tres propuestas, la dependencia, el candidato y el acuse de QA. Presentar el paquete para decisión humana.

Los riesgos principales son rutas de Windows que apuntan al mismo destino, escritores activos tras un timeout, parches semánticamente incompatibles, evidencia obsoleta y filtración de datos a través de contexto o registros. Los controles del piloto son una lista cerrada de archivos ficticios, reservas con generación, comprobación de procesos, validación de contratos, hashes y pruebas reproducibles en la copia aislada.
