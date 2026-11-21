# Arranque local autorizado de RIJAYA. Verifica Laravel/PDO con SELECT de solo lectura.
[CmdletBinding()]
param()
$ErrorActionPreference = 'Stop'
$rijayaRoot = Split-Path -Parent $PSScriptRoot
$rijayaPhp = 'C:\xampp\php82\php.exe'
function Test-RijayaMysqlConnection {
    & $rijayaPhp (Join-Path $PSScriptRoot 'verificar-mysql-local.php')
    if ($LASTEXITCODE -ne 0) {
        throw 'MySQL no paso la verificacion Laravel/PDO. Checador no se declara listo.'
    }
}
function Test-RijayaPort([int]$Port) {
    $client = [System.Net.Sockets.TcpClient]::new()
    try {
        $pending = $client.ConnectAsync('127.0.0.1', $Port)
        if (-not $pending.Wait(600)) { return $false }
        return $client.Connected
    } catch { return $false } finally { $client.Dispose() }
}
function Wait-RijayaPort([int]$Port) {
    $deadline = [DateTime]::UtcNow.AddSeconds(30)
    while ([DateTime]::UtcNow -lt $deadline) {
        if (Test-RijayaPort $Port) { return }
        Start-Sleep -Milliseconds 300
    }
    throw "El puerto local $Port no respondio. Revisar logs; no se intentaron reparaciones."
}
# Rechazar destinos externos antes de iniciar ningun servicio.
& $rijayaPhp (Join-Path $PSScriptRoot 'verificar-mysql-local.php') --configuration-only
if ($LASTEXITCODE -ne 0) { throw 'Configuracion local no autorizada. Arranque detenido.' }
if (-not (Test-RijayaPort 3307)) {
    if (Get-Process mysqld -ErrorAction SilentlyContinue) {
        throw 'Ya existe otro proceso MySQL. No iniciar una segunda instancia; revisar su puerto y directorio.'
    }
    Start-Process -FilePath 'C:\xampp\mysql\bin\mysqld.exe' -ArgumentList '--defaults-file=C:\xampp\mysql\bin\my.ini','--port=3307','--bind-address=127.0.0.1','--skip-slave-start','--master-info-file=checador-local-master.info' -WindowStyle Hidden | Out-Null
    Wait-RijayaPort 3307
}
Test-RijayaMysqlConnection
if (-not (Test-RijayaPort 8001)) {
    Start-Process -FilePath $rijayaPhp -ArgumentList 'artisan','serve','--host=127.0.0.1','--port=8001' -WorkingDirectory $rijayaRoot -WindowStyle Hidden | Out-Null
    Wait-RijayaPort 8001
}
$rijayaResponse = Invoke-WebRequest -Uri 'http://127.0.0.1:8001/login' -UseBasicParsing -TimeoutSec 20
if ([int]$rijayaResponse.StatusCode -ne 200) { throw 'La pantalla de acceso no respondio HTTP 200.' }
# Repetir la conexion tras HTTP y una pausa breve para detectar caidas inmediatas.
Start-Sleep -Seconds 5
Test-RijayaMysqlConnection
Write-Output 'Checador local verificado: http://127.0.0.1:8001 (HTTP 200 y MySQL real conectado)'
Write-Output 'No se ejecutaron migraciones, SQL de modificacion ni reparaciones.'
