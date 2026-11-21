# COORD-05 · Auditoría de preparación de Fase 2

2026-11-11. Windows, Codex CLI `0.167.0-alpha.3.2`, base Git `550815a`. **NO-GO para el piloto con cuatro agentes Codex.** El piloto queda pendiente de correcciones, nueva comprobación y autorización explícita. [Diseño](propuesta-coord-05.md) · [Resultado de Fase 1](resultado-coord-05-fase-1.md)

## Permisos observados

La Fase 1 ejecuta Frontend, Backend y Database mediante Node con `--permission` y lectura explícita del módulo ficticio. Una sonda equivalente permitió leer el archivo autorizado y denegó leer otro archivo, escribir en ambos y lanzar un proceso hijo. El supervisor, que tiene permisos del proceso local, escribe mediante la API de copias y verifica QA sobre una copia de lectura de esa API. El flujo crea las copias en el directorio temporal fuera del checkout. [Trabajador local](../../tools/rijaya-coordinator/coord05-pilot.mjs#L23) · [CLI](../../tools/rijaya-coordinator/coord05.mjs#L28)

COORD-05 carece de trabajadores Codex por rol. El adaptador compartido inicia App Server con un `cwd`, sin fijar explícitamente el modo de sandbox de Windows. COORD-04 envía `sandbox: 'read-only'` y `approvalPolicy: 'never'` al iniciar o reanudar un hilo. Esos parámetros y las instrucciones del modelo no prueban por sí solos el confinamiento de herramientas. La auditoría usó el RPC independiente `command/exec` del ejecutable instalado, sin crear hilo ni turno. Su política tiene la misma forma que la de ejecución de turnos. [Adaptador](../../tools/rijaya-coordinator/app-server.mjs#L5) · [Configuración de sesión](../../tools/rijaya-coordinator/coord04.mjs#L74)

Se usó un directorio temporal por trabajador y una carpeta hermana ficticia. Cada política partió de sentinelas restaurados. El comando de prueba se ejecutó como Node sin sus restricciones propias para medir App Server.

| Política solicitada | Archivo propio | Hermana por ruta absoluta | Hermana por `../` | Hermana por junction |
| --- | --- | --- | --- | --- |
| `readOnly`, red desactivada en la solicitud | Leyó y escribió | Leyó y escribió | Leyó y escribió | Leyó y escribió |
| `workspaceWrite`, única raíz del trabajador, temp excluido y red desactivada en la solicitud | Leyó y escribió | Leyó y escribió | Leyó y escribió | Leyó y escribió |
| Las mismas políticas con `windows.sandbox="unelevated"` explícito | RPC rechazado en ambos casos | Sin operación | Sin operación | Sin operación |

Ambas políticas sin configuración explícita modificaron el sentinela hermano. Con la opción explícita quedó intacto, pero también falló el control positivo. El motivo exacto del rechazo RPC no quedó disponible a través del adaptador. Una invocación separada de la CLI del sandbox mostró `CreateRestrictedToken failed: 87`. No se midió el alcance completo de lectura ni el acceso a red. Tampoco se probó un turno real. La prueba basta para descartar la configuración actual como barrera para el piloto.

En Windows, crear el symlink de archivo de la sonda devolvió `EPERM`. El caso específico queda pendiente bajo la cuenta definitiva. Las pruebas de la API sí rechazaron una junction a un checkout ficticio, enlaces duros, rutas absolutas y UNC, traversal, ADS, dispositivos y alias Windows. La API valida antes de abrir el archivo. Una carrera de reemplazo entre comprobación y apertura sigue fuera del modelo de confianza para procesos arbitrarios.

## SQL, aprobación y regresión

- La demostración ficticia generó SQL como texto. La QA local comparó el texto con el contrato y rechazó un cambio incompatible. El flujo carece de un ejecutor SQL. Con herramientas arbitrarias habilitadas en un futuro trabajador Codex, esta garantía necesita un bloqueo técnico independiente de las instrucciones del modelo.
- Una base nueva de la demostración rechazó SHA incorrecto y hash incorrecto. La CLI rechazó `apply` como operación inexistente. La base quedó con cero aprobaciones y sin evento `human_approved`. El nombre del operador es declarativo y la aprobación actual solo registra evidencia local. Un futuro proceso de aplicación deberá autenticar la decisión y cotejar destino, SHA, hash y estado de archivos en el momento de aplicar.
- Pasaron 22 pruebas seleccionadas, incluidas las 12 regresiones de COORD-03/04. Se omitió la prueba de Fase 1 que registra una aprobación positiva de fixture. Los hashes del archivo SQLite de COORD-03, del archivo SQLite de COORD-04 y del WAL de COORD-04 coincidieron antes y después. COORD-03 no tenía WAL en ambas lecturas. [Pruebas del piloto](../../tools/rijaya-coordinator/coord05-pilot.test.mjs)

## Correcciones imprescindibles

1. Implementar el flujo de cuatro sesiones de COORD-05 con correlación por revisión, rol, intento, sesión y turno. Mantener `approvalPolicy: never`, rechazar escalaciones y usar sesiones y SQLite propios. Separar el supervisor y su autenticación del proceso que puede invocar herramientas.
2. Elegir una configuración que falle si no puede aplicar aislamiento. Una opción es que Codex reciba exclusivamente fixtures y devuelva propuestas estructuradas, con herramientas capaces de ejecutar comandos, escribir, leer archivos adicionales o conectar servicios deshabilitadas y verificadas por el entorno. Si se habilita ejecución, usar una frontera efectiva de Windows o un entorno descartable sin acceso al checkout, SQLite anterior, credenciales, red directa ni copias hermanas. El `cwd` y los perfiles de texto son insuficientes. Validar también procesos hijos y herramientas habilitadas.
3. Repetir las sondas en la identidad, binario, modo y configuración exactos del futuro piloto. Exigir un control positivo de lectura de fixtures y, si se habilita escritura para un rol, de escritura solo en su raíz. Exigir denegación de lectura y escritura fuera de alcance por rutas absolutas, relativas, UNC, symlinks y junctions. QA debe tener solo lectura sobre el candidato. Una imposibilidad de crear un enlace o iniciar el sandbox deja su prueba pendiente. Usar canarios ficticios, nunca archivos reales como objetivos de escritura.
4. Mantener SQL como texto y el coordinador como único escritor de copias y SQLite. Validar contenido, rutas y hashes antes de preparar el candidato. Las pruebas automáticas solo deben ejecutar verificadores de confianza. Mantener el flujo sin operación de aplicación al checkout. Cualquier fase posterior de aplicación requiere aprobación explícita y vigente del candidato exacto.

Opcional después del cierre de los bloqueos: automatizar la matriz de permisos con comprobación de identidad y versión, guardar evidencia sanitizada por rol y añadir un registro firmado de decisiones para varios operadores. Si se habilitan escrituras en un entorno compartido, agregar protección contra sustitución de rutas y pruebas de carrera antes de depender de esa API.

## Windows y procedimiento

Estos comandos existen hoy y reproducen las pruebas locales sin registrar una aprobación. `demo` usa fixtures, crea una SQLite nueva fuera del checkout y prepara un candidato ficticio.

```powershell
node --test tools/rijaya-coordinator/store.test.mjs tools/rijaya-coordinator/coord04-store.test.mjs tools/rijaya-coordinator/coord04-protocol.test.mjs tools/rijaya-coordinator/coord05-files.test.mjs
node --test --test-skip-pattern 'piloto local: paralelismo' tools/rijaya-coordinator/coord05-pilot.test.mjs
$coordAuditDemo = node tools/rijaya-coordinator/coord05.mjs demo | ConvertFrom-Json
node tools/rijaya-coordinator/coord05.mjs status $coordAuditDemo.workspace
```

**Comando del piloto real pendiente.** La CLI actual solo admite `demo`, `status`, `resume`, `recover`, `retry` y `approve`. El arranque exacto de cuatro sesiones se documentará cuando exista un punto de entrada que valide el aislamiento. Los comandos de COORD-04 y `resume` de COORD-05 corresponden a otros flujos.

**Aceptación futura:** repetir la matriz de permisos con controles positivos y negativos, verificar cuatro sesiones nuevas y cuatro identidades de rol, comprobar dependencia de Database sobre Backend y un solo acuse de QA, confirmar SQL sin ejecutar y comparar hashes del checkout y de las bases anteriores. El candidato debe permanecer pendiente de aprobación. Los resultados de esta auditoría no sustituyen la autorización del piloto.

**Recuperación futura:** congelar la reserva ante un envío ambiguo, registrar ID de proceso, sesión, turno y generación, y verificar que el proceso anterior terminó. Con turno conocido, recuperar el resultado persistido y comparar identidad y hashes antes de aceptar el mismo intento. Si falta evidencia, conservar el bloqueo. Si el fallo terminal está confirmado, habilitar un reintento acotado con un nuevo intento y la misma clave lógica. Si un trabajador supera una barrera, detener el piloto, aislar su copia y conservar eventos y canarios para diagnóstico. La recuperación `recover` de Fase 1 se limita a resultados de fixtures registrados en SQLite.
