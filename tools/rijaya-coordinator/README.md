# Piloto COORD-03 (Windows)

Para la versión de cuatro especialidades, consulta [COORD-04](#piloto-coord-04-windows).

Requiere Node.js 24 con `node:sqlite`, Git y Codex App Server en PATH. Si Codex no está en PATH, establecer `RIJAYA_CODEX_EXE` a la ruta absoluta del ejecutable. No hay dependencias npm ni acceso a Laravel o MySQL. Ejecutar desde la raíz del repo:

```powershell
node --test tools/rijaya-coordinator/store.test.mjs
codex login status
node tools/rijaya-coordinator/coord.mjs probe
```

`probe` verifica la conexión stdio, el inventario local y la presencia de una cuenta sin pedir refresco; devuelve código 2 si no hay cuenta. Si falta autenticación y está autorizado el uso de la cuenta y la conexión a Codex, iniciar sesión con `codex login` mediante el flujo oficial de navegador. Volver a ejecutar `codex login status` y `probe` desde la misma cuenta de Windows. No pegar credenciales en la terminal, el chat, el proyecto ni SQLite. Una cuenta presente no confirma acceso al modelo hasta que un turno finalice.

El piloto real requiere inferencia de Codex y envía un fragmento versionado de doce líneas de Blade (1129–1140), instrucciones de los perfiles y resultados estructurados. Ejecutarlo únicamente cuando se autorice ese envío y se haya revisado el fragmento en la revisión actual. Usar una configuración de Codex sin conectores/MCP de terceros; el prototipo desactiva búsqueda web, usa un directorio de trabajo temporal y pide no usar herramientas. La restricción de solo lectura no equivale a aislar todos los archivos legibles de Windows. Codex administra su propio historial fuera del prototipo; SQLite no captura el flujo RPC ni guarda texto libre de los agentes.

```powershell
node tools/rijaya-coordinator/coord.mjs run coord03-piloto --allow-codex-inference
node tools/rijaya-coordinator/coord.mjs duplicate-check coord03-piloto
node tools/rijaya-coordinator/coord.mjs status coord03-piloto
```

La base está en `%LOCALAPPDATA%\Rijaya\CodexCoordinator\coord03.sqlite`. `RIJAYA_COORDINATOR_STATE` permite elegir un directorio absoluto local fuera del repo. Usar el mismo directorio y la misma configuración de Codex al reanudar. El primer proceso guarda informe y encola la entrega en una transacción; otro App Server reanuda frontend, coteja el turno persistido con SQLite y entrega a un chat raíz independiente de QA. La repetición de la entrega se somete a la cola: debe rechazarse antes de iniciar un segundo turno y mantener un solo evento `ack_saved` y un solo acuse.

Un fallo terminal permite un reintento manual: `node tools/rijaya-coordinator/coord.mjs retry coord03-piloto review` (o `report`), seguido del mismo comando `run`. Una pérdida de conexión deja el intento bloqueado; una caída abrupta puede dejarlo en `processing`. Ambos estados impiden un segundo envío; este piloto no los libera ni reconcilia automáticamente. Conservar la base y el historial para revisión. No editar SQLite para forzar el reenvío. El prototipo está diseñado para una cola de piloto por folio, no un servicio general de despacho FIFO.

## Piloto COORD-04 (Windows)

Desde la raíz del repositorio, usa Node.js 24, Git y el mismo ejecutable de Codex de COORD-03. Ejecuta estas pruebas locales antes de abrir chats de inferencia.

```powershell
node --test tools/rijaya-coordinator/store.test.mjs tools/rijaya-coordinator/coord04-store.test.mjs tools/rijaya-coordinator/coord04-protocol.test.mjs
node tools/rijaya-coordinator/coord04.mjs probe
```

Si `probe` informa que falta una cuenta, repítelo desde la sesión de PowerShell donde funciona `codex login status`. La cuenta detectada permite probar el siguiente paso. El turno real confirma el acceso al modelo. Usa un perfil de Codex sin conectores de terceros. Revisa los rangos de código de `coord04-contract.mjs` para el SHA de la prueba. El comando de ejecución envía esos fragmentos versionados, los perfiles TOML y el paquete QA a la inferencia de Codex.

```powershell
node tools/rijaya-coordinator/coord04.mjs run control-operativo-04 --allow-codex-inference
node tools/rijaya-coordinator/coord04.mjs status control-operativo-04
node tools/rijaya-coordinator/coord04.mjs duplicate-check control-operativo-04
```

El primer `run` fija el SHA, contrato y hash del contexto del folio. Se guardan en `coord04.sqlite`, al lado de la base de COORD-03 y con la misma opción de directorio. Frontend y backend se ejecutan en paralelo, database ocupa el siguiente turno disponible del lote, y QA recibe los tres informes. Usa el mismo folio para continuar y uno nuevo para otra revisión. `status` muestra las sesiones y turnos vinculados, el hash del paquete, el acuse integrado y los eventos de cada instancia de App Server. Verifica cuatro IDs de conversación distintos, tres eventos `report_saved` antes de `qa_enqueued`, un único `qa_acknowledged` y un `duplicate_rejected` después de la comprobación. El acuse integrado requiere una revisión humana de la evidencia citada.

Para un fallo confirmado, ejecuta `node tools/rijaya-coordinator/coord04.mjs retry control-operativo-04 frontend` y repite `run`. La recuperación de un intento bloqueado con ID de turno y salida previa del proceso registrada usa `node tools/rijaya-coordinator/coord04.mjs recover control-operativo-04 frontend --allow-codex-inference`. Esta operación abre otro App Server, reanuda la sesión y consulta el historial. Si la evidencia basta, acepta la respuesta persistida con el intento original. Un turno desconocido, historial insuficiente o caída del supervisor sin salida registrada requiere revisión manual y conserva el bloqueo. No hay reenvío automático.

## COORD-05 Fase 1 (Windows)

Desde la raíz del repo, con Node.js 24 y Git:

```powershell
$coordTests = @(Get-ChildItem tools/rijaya-coordinator -Filter '*.test.mjs' | Select-Object -ExpandProperty FullName)
node --test @coordTests
if ($LASTEXITCODE -ne 0) { throw 'Fallaron las pruebas del coordinador.' }
$coordDemo = node tools/rijaya-coordinator/coord05.mjs demo | ConvertFrom-Json
if ($LASTEXITCODE -ne 0) { throw 'Falló la demostración COORD-05.' }
node tools/rijaya-coordinator/coord05.mjs status $coordDemo.workspace
Get-ChildItem -LiteralPath $coordDemo.output
```

`demo` crea una base nueva y un paquete externo bajo la carpeta temporal de Windows. El paquete incluye tres parches y `candidate.json`. Frontend y Backend usan procesos independientes con el modelo de permisos de Node. Database recibe el ejemplo aceptado de Backend y devuelve SQL como texto. QA revisa una copia de lectura y registra un acuse ligado al manifiesto. Los cuatro roles usan fixtures locales. La salida final es `awaiting_human_approval`.

En una base del piloto, `recover <espacio> <rol>` recupera un intento únicamente si SQLite conserva su resultado validado y el evento de salida del trabajador. `retry <espacio> <rol>` habilita un reintento ante un fallo confirmado. `resume <espacio>` continúa el flujo local con las tareas listas. Un resultado incierto sin evidencia conserva su reserva. Usa el mismo directorio del piloto en cada comando.

Si la usuaria decide registrar una aprobación del candidato revisado, el comando es `approve <espacio> <SHA-base> <hash-candidato> <operador>`. Exige que coincidan el SHA actual, el hash del candidato reconstruido y el acuse de QA. El nombre del operador es una etiqueta local y la aprobación solo se registra en SQLite. La herramienta termina con el paquete para revisión y carece de una operación para aplicarlo al checkout. El piloto con Codex requiere autorización posterior y una prueba de aislamiento del trabajador real.
