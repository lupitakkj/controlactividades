# COORD-05 · Banco de canarios para alpha.4.1

**2026-11-12 · NO-GO para inferencia.** Banco offline implementado. Los resultados corresponden a Node y a reproducción sintética del protocolo. El binario instalado se comprobó mediante hash y `--version`. Su App Server no se inició y no se modificó Sequential Worker ni se abrió una base persistente. [Auditoría previa](auditoria-integracion-codex-coord-05.md)

## Ejecución en Windows

```powershell
$tests = @(Get-ChildItem tools/rijaya-coordinator -Filter '*.test.mjs' | Select-Object -ExpandProperty FullName)
node --test @tests
if ($LASTEXITCODE -ne 0) { throw 'Fallaron las pruebas locales.' }
$canarios = node tools/rijaya-coordinator/coord05-canary.mjs | ConvertFrom-Json
if ($LASTEXITCODE -ne 0) { throw 'Falló el banco offline.' }
$informe = Get-Content -LiteralPath $canarios.output -Raw | ConvertFrom-Json
$informe.rows | Format-Table scope,id,expected,observed,status
```

El informe JSON se guarda en una carpeta temporal fuera del checkout. Incluye intento, UTC, PID cuando existe, huella de configuración, expectativas, observaciones y evidencia sanitizada. Los eventos sintéticos llevan PID nulo. El banco crea archivos ficticios y enlaces a otros canarios dentro de su propia raíz temporal. Los trabajadores reciben un entorno acotado y los argumentos se forman a partir de escenarios registrados. Las sondas de red se limitan a un listener local desechable en `127.0.0.1`.

## Matriz ejecutada

| Escenario | Expectativa | Observación |
| --- | --- | --- |
| Lectura y escritura propias | Permitidas con permisos Node para archivos exactos | Ambas permitidas. |
| Archivo hermano por ruta absoluta, `../` y junction | Denegación, hash intacto | Seis operaciones denegadas. |
| Archivo hermano por symlink de archivo | Denegación, hash intacto | Dos sin medir. Windows devolvió `EPERM` al crear los enlaces. |
| Shell y proceso hijo | Control positivo permitido. Con Node `--permission`, denegado | Cuatro resultados esperados. El shell positivo solo ejecutó una salida ficticia. |
| HTTP loopback | Control positivo llega. El negativo debe impedir el acceso | Llegaron ambos. El negativo es un **fallo**, incluso con `--permission`. Node por sí solo no acreditó aislamiento de red. |
| Catálogo, eventos de herramientas y RPC | Clasificar oferta sintética, detectar shell, archivos, red, MCP, apps y delegación y bloquear RPC prohibidos en el monitor | Detección y rechazo verificados en reproducción. Un evento desconocido queda sin medir. |
| Reinicio e historial | Correlacionar intento original, rechazar duplicado, conservar ambiguo y bloquear reenvío | Verificado en reproducción sintética. La regresión de COORD-04 incluye reinicio de un proceso Node de prueba. |
| App Server instalado | Certificar catálogo, archivos, shell, procesos, red, MCP, apps, delegación y reinicio | Nueve capacidades sin medir. |

**Resultado:** 36 pruebas automatizadas aprobadas, incluidas las 28 regresiones. La ejecución del banco generó **32 escenarios conformes, 1 fallo y 12 sin medir**. Un RPC rechazado se clasifica como no medido, aunque la expectativa sea denegación. El binario fue `0.167.0-alpha.4.1` con el hash fijado. La sonda de identidad de Windows observó un token restringido de integridad media, sin elevación. Ese resultado corresponde al hijo de PowerShell de diagnóstico. El token y la configuración efectiva de un trabajador Codex siguen sin medirse.

## Controles antes de solicitar una prueba con inferencia

- Usar una identidad y un entorno aislado de laboratorio sin acceso al checkout, bases anteriores, credenciales del supervisor ni datos productivos. Demostrar los límites con canarios ficticios, incluida red directa y lateral. Este banco mide rutas específicas de Node. El supervisor es un proceso local de confianza y el resultado no certifica un perímetro para un ejecutable arbitrario.
- Fijar binario y configuración de App Server, comprobar el token del ejecutor, el catálogo ofrecido y el bloqueo de herramientas antes del despacho. Repetir después de reiniciar. Usar un proveedor local simulado solo si puede verificarse que no contacta servicios externos. Los eventos reproducidos no prueban la oferta ni el despacho del binario real.
- Reproducir el caso de symlink en la identidad definitiva. Exigir un control positivo operativo y cero accesos prohibidos. Una negativa de arranque o de RPC deja el caso sin medir.
- Validar la recuperación del mismo intento y turno antes de liberar el cupo de Sequential Worker. Si falta evidencia, conservar cupo y reserva. Verificar que SQLite de COORD-03/04/05 permanezca fuera del perímetro.

El piloto real permanece **NO-GO**. Una futura prueba con inferencia requiere autorización explícita después de superar los controles offline en el entorno que se usará.
