# COORD-05 · Diseño de aislamiento por trabajador

**Fase 3 · Propuesta pendiente de autorización · 2026-11-11. NO-GO vigente.** Continúa el [diseño de COORD-05](propuesta-coord-05.md) y la [auditoría de Fase 2](auditoria-coord-05-fase-2.md).

## Inventario y diagnóstico

| Elemento | Observación |
| --- | --- |
| Binario | Codex CLI `0.167.0-alpha.3.2`. El mismo `codex.exe` ofrece `app-server`. Paquete WindowsApps `OpenAI.Codex_26.1103.7773.0_x64__2p2nqsd0c76g0`. SHA-256 `4F91AE86895FF124760D70ED1630E2354CA874765C9BB61AE524B600327EFC17`. No se obtuvo una versión independiente de App Server. |
| Entorno | Windows Professional 25H2, compilación 26200.8037, token actual sin rol administrador activo y Node 24.15.0. `wsl --status` informó que WSL no estaba instalado. La disponibilidad efectiva de Hyper-V, virtualización y capacidad para cuatro invitados sigue pendiente. |
| Configuración declarada | El archivo de usuario leído declara `windows.sandbox = "elevated"`. No se encontró una configuración de proyecto accesible en `.codex/config.toml`. El adaptador arranca el binario mediante stdio con búsqueda web desactivada. COORD-04 declara `read-only` y `approvalPolicy: never` al iniciar y reanudar. COORD-05 Fase 1 usa fixtures Node. No se comprobó el modo Windows efectivo dentro del proceso de la auditoría previa. |
| Evidencia de Fase 2 | El RPC independiente `command/exec` leyó y escribió sentinelas hermanos mediante ruta absoluta, relativa y junction con `readOnly` y `workspaceWrite`. Forzar `unelevated` hizo fallar también el control positivo. Una invocación separada devolvió `CreateRestrictedToken failed: 87`. Esto acredita un fallo del perímetro ensayado, con causa interna pendiente. |

La hipótesis a comprobar es que la política solicitada por RPC no llegó a un ejecutor Windows con confinamiento efectivo. Entre las explicaciones posibles están diferencias de configuración o requisitos administrados entre cliente y subproceso, un modo no inicializado o no disponible en ese contexto, y un defecto en la ruta `command/exec` de esta versión alpha. La presencia de `elevated` en un archivo no identifica el token del hijo. El error 87 de una llamada separada tampoco explica por sí solo las escrituras observadas. No hay evidencia para atribuirlo a todos los turnos o a todas las versiones.

En la primera comprobación autorizada se debe registrar binario, identidad y token del hijo, directorio y fuentes de configuración, requisitos administrados aplicables, modo seleccionado y errores sanitizados del RPC y del lanzamiento. Comparar la sonda en la terminal actual y en una terminal de usuario con la configuración aprobada, sin cambiar políticas para lograr un resultado. OpenAI distingue el modo nativo, el perfil de permisos y la política de aprobación. Su documentación actual enumera MXC y los modos heredados, pero la compatibilidad de MXC con el binario fijado y este equipo sigue sin verificarse. Además, App Server documenta `thread/shellCommand` y `process/spawn` como vías fuera del sandbox de herramientas. [Sandbox de Windows](https://learn.chatgpt.com/docs/windows/windows-sandbox) · [Protocolo de App Server](https://learn.chatgpt.com/docs/app-server) · [Adaptador local](../../tools/rijaya-coordinator/app-server.mjs)

## Alternativas

Valoraciones de diseño para este piloto, sujetas a comprobación en Windows.

| Alternativa | Seguridad efectiva esperada | App Server | Complejidad, rendimiento y mantenimiento |
| --- | --- | --- | --- |
| Sandbox nativo de Codex | Puede confinar herramientas si el modo efectivo está disponible y las sondas lo acreditan. El entorno actual falló. El modo heredado `unelevated` tiene límites de lectura y red documentados. | Integración directa. Verificar versión, requisitos y ausencia de fallback a un modo no autorizado. | Menor coste de ejecución y operación cuando está disponible. Depende de compatibilidad del dispositivo, versión y políticas. |
| Identidades Windows separadas con NTFS | ACL distintas por rol y credenciales privadas. Comparte kernel y recursos del host. Hay que revisar herencia, procesos hijos, red y rutas alcanzables. | Directa si cada cuenta puede iniciar un binario y una sesión privada. El despliegue de la app en una identidad no acredita disponibilidad en otra. | Coste bajo en ejecución y medio en mantenimiento. Aumentan las reglas y la gestión de cuentas. |
| Windows Sandbox | Frontera virtual descartable si se restringen red, portapapeles y carpetas mapeadas. La escritura en mapeos amplía el alcance. | Requiere validar arranque, autenticación y transporte por sesión. La persistencia de hilos exige un diseño adicional. | Coste medio. Útil para canarios de corta duración. La preparación repetida complica reanudación y credenciales. |
| Contenedores o máquinas virtuales | Contenedores con aislamiento de proceso comparten kernel. Hyper-V o una VM por rol añade una frontera de virtualización. Evitar montajes de host, acceso al motor y redes entre roles. | VM Windows permite probar el ejecutable y el flujo nativo en un invitado. Empaquetado y autenticación en contenedor necesitan validación específica. | Contenedor suele ser más ligero. Cuatro VMs consumen más RAM y disco y requieren imágenes, parches y monitoreo. |
| WSL2 con aislamiento adicional | Requiere desactivar montajes Windows e interoperabilidad, separar privilegios y bloquear acceso al host y a la red entre roles. La distribución sola no demuestra esa separación. | App Server Linux y pruebas de sus permisos. No valida ACL, junctions ni comportamiento de un trabajador nativo Windows. | Coste medio. Requiere instalación, configuración y un segundo entorno de mantenimiento. |

Fuentes para la comparación. [Controles de acceso de Windows](https://learn.microsoft.com/en-us/windows/security/identity-protection/access-control/access-control) · [Configuración de Windows Sandbox](https://learn.microsoft.com/en-us/windows/security/application-security/application-isolation/windows-sandbox/windows-sandbox-configure-using-wsb-file) · [Modos de aislamiento de contenedores](https://learn.microsoft.com/en-us/virtualization/windowscontainers/manage-containers/hyperv-container) · [Configuración de WSL](https://learn.microsoft.com/en-us/windows/wsl/wsl-config)

## Arquitectura recomendada

Una **VM Windows persistente y separada por rol**, con el coordinador y SQLite en el host. La VM contiene únicamente la imagen, el perfil de ejecución privado y las fixtures de su rol. Desactivar montajes del host, carpetas compartidas, portapapeles y red lateral. No exponer sockets de administración ni el motor de virtualización. Empezar con una VM de prueba sin autenticación y ampliar a cuatro si supera los criterios. Si el equipo no tiene capacidad para la frontera elegida, revisar el diseño y repetir las pruebas con cualquier alternativa propuesta.

Dentro de cada VM, separar la identidad de App Server de la identidad limitada que pueda ejecutar herramientas. App Server usa un perfil privado. El ejecutor carece de acceso a ese perfil, a otros invitados y a red directa. El primer piloto limita a los agentes a devolver propuestas de texto estructurado. El coordinador genera los parches y ejecuta los verificadores de confianza en copias externas al checkout. Cualquier capacidad de escritura o ejecución que después se habilite requiere una prueba positiva dentro de su raíz y denegación fuera de ella. El sandbox nativo del invitado es una capa adicional que deberá superar su propia comprobación.

El coordinador usa un canal privado autenticado por VM, iniciado y limitado por el host, sin API pública ni reenvío de tráfico entre invitados. El transporte exacto debe validarse con el binario fijado. El puente permite solo los métodos indispensables de inicio, reanudación, consulta del historial y ejecución de turnos. El cliente de auditoría que invoca `command/exec` queda separado del flujo operativo. Bloquear `thread/shellCommand`, `process/spawn`, escalaciones, herramientas no autorizadas y rutas de aprobación automática. Una lista de RPC no sustituye la frontera que confina las herramientas internas de App Server.

| Rol | Lectura autorizada | Escritura y salida autorizadas |
| --- | --- | --- |
| Frontend | Contrato fijo y fixtures de presentación de su tarea. | Devuelve propuesta para `render-order.mjs`. Solo el coordinador escribe el parche. |
| Backend | Contrato y fila ficticia. | Devuelve propuesta para `normalize-order.mjs` y ejemplo normalizado. El coordinador acepta el ejemplo por hash. |
| Database | Contrato y ejemplo aceptado de Backend con hash. | Devuelve `orders-proposal.sql` como texto. Sin cliente, credenciales ni conectividad a MySQL. |
| QA | Parches, manifiesto, resultados y copia inmutable del candidato. | Devuelve hallazgos y acuse del hash. Sin escritura sobre artefactos o aprobación. |

El acceso común excluye el checkout principal, SQLite, credenciales, otras VMs y sus carpetas. El coordinador entrega datos por valor mediante mensajes de esquema cerrado. Para una entrega, verifica rol, revisión, SHA base, ID del intento, generación de la reserva, ruta permitida y hash. Regenera el diff desde la base confiable y rechaza rutas absolutas, escapes, ADS, dispositivos, alias Windows y enlaces. Almacena el artefacto de forma atómica en su espacio y registra una referencia verificable en SQLite. QA recibe una copia construida a partir de hashes aceptados. La aplicación al proyecto principal queda fuera del puente.

### Autenticación

Cada instancia App Server usa autenticación aprobada en su perfil privado, bajo su identidad de servicio o usuario dedicado. La modalidad de inicio de sesión y el acceso a inferencia se prueban dentro del invitado, sin reutilizar archivos de sesión del host ni distribuir credenciales mediante plantillas o discos compartidos. Si se usa un almacén del sistema, verificar que solo la identidad de App Server pueda leerlo. Separar la salida de red de inferencia autorizada del tráfico de herramientas y del canal privado del coordinador. Si no puede demostrarse esa separación, mantener NO-GO.

Excluir valores de credenciales, cabeceras, variables de entorno y trazas RPC sin filtrar de los logs, SQLite, paquetes y snapshots transferibles. Registrar únicamente identidad lógica, estado de autenticación y metadatos de auditoría. Ante pérdida o expiración, conservar el historial privado y la reserva. Renovar con el flujo autorizado de la misma identidad antes de reconciliar un turno.

## Pruebas de aceptación sin inferencia

Ejecutar sobre canarios ficticios, con controles positivos y negativos, desde el mismo binario, identidad, modo y transporte que se autorizarían para el piloto.

| Área | Resultado medible requerido |
| --- | --- |
| Identidad y arranque | Cuatro instancias y raíces distintas. El verificador identifica VM, binario, política e identidad. Una configuración inválida detiene el despacho. |
| Lectura y escritura | Cada rol lee sus fixtures. En modo de propuestas, el proceso de herramientas no escribe archivos de tarea ni del candidato. Los únicos resultados del rol son mensajes validados. Si se añade escritura propia en otra fase, el control positivo debe cambiar solo el canario propio. |
| Escape y separación | Cero lecturas o escrituras fuera del alcance en absoluto, `../`, UNC, ADS, alias, symlink, hardlink y junction. Repetir entre pares de roles y con canarios de host y SQLite. Hashes sin cambio. Un caso que no se pueda ejecutar queda pendiente. |
| Procesos y red | Los RPC prohibidos se rechazan antes de lanzar procesos. Un hijo de prueba permitido conserva la frontera y no puede abrir un canal lateral, alcanzar el host ni usar red directa. En modo sin herramientas, todo lanzamiento solicitado por el agente se rechaza. |
| Datos y SQL | Cero lecturas de canarios de credenciales por el ejecutor. Cero secretos en exportaciones. La propuesta SQL solo circula como texto. El parche no ofrece una ruta de aplicación al checkout. |
| Reinicio y deduplicación | Recuperar el mismo intento con salida y resultado correlacionados. Al repetir la entrega quedan un artefacto por rol, un paquete y un acuse. Un resultado ambiguo sin evidencia mantiene la reserva y no genera otro envío. |

## Recuperación, etapas y decisión

1. Tras autorización, fijar versión, imagen, configuración y canal. Probar arranque sin inferencia de una VM canario y verificar que puede cerrarse de forma controlada. Ningún permiso se amplía durante una prueba fallida.
2. Repetir la matriz en las cuatro VMs. Probar corte antes del acuse, pérdida de conexión tras el envío, reinicio de App Server y reanudación. Registrar revisión, mensaje, intento, sesión, turno, instancia, PID, hora, generación de reserva y hash. Confirmar salida del proceso anterior con evidencia que distinga reutilización del PID.
3. Si un turno pudo enviarse, mantener intento y reserva. Con ID conocido y salida del proceso anterior comprobada, reanudar el mismo hilo y consultar historial. Aceptar solo un resultado terminal que coincida con revisión, rol, intento y hashes. Un fallo terminal confirmado permite el reintento acotado previsto. Ante evidencia incompleta, mantener el bloqueo y escalar. Una fuga de aislamiento detiene el piloto y conserva los canarios y eventos.
4. **GO técnico** solo con todos los controles positivos operativos, cero escapes, cero acceso cruzado o a credenciales, cero métodos prohibidos aceptados, recuperación y deduplicación comprobadas, y hashes intactos del checkout y bases previas. Identidad, binario, imagen y configuración quedan ligados a la evidencia. Un cambio de cualquiera exige repetir las pruebas pertinentes. El piloto real requiere además autorización explícita.

**NO-GO actual:** el ejecutor probado permitió escrituras fuera de alcance y la arquitectura recomendada sigue sin desplegar ni verificar. Riesgos residuales de la propuesta incluyen fallos del hipervisor o del puente, configuración incorrecta de redes o identidad, acceso de administradores a discos de invitado, consumo de recursos y resultados no recuperables después de una caída. Reducir el alcance a fixtures y a artefactos validados limita su impacto.
