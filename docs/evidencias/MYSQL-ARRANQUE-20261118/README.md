# Arranque local recuperado y autorización permanente

Usuario autorizó recuperar/mantener el arranque directo local. MariaDB10.4.32 activo en127.0.0.1:3307 con directorioXAMPP existente yparámetros documentados; PHP8.2 Checador8001 iniciado. No necesita abrir XAMPP. No se modificó my.ini, esquema ni registros; solo escrituras internas del motor al iniciar, autorizadas.

Comando reutilizable desde PowerShell en raíz del proyecto:

```powershell
.\tools\iniciar-checador.ps1
```

Pruebas reales: sintaxisPowerShellOK; arranque real yreutilización del mismoPIDMySQL sin duplicado; PDOchecador_finalOK,SELECT1=1,@@port3307; /login y/api/piezasHTTP200. verificacion.txt conserva salida sincredenciales. diff--checkOK eíndice anterior SHA256D174C0C6F8A713DB9F0641BD796048506FD3215ABF9167D8B18BC5387BB46948 intacto. Rama desarrollo; sin commits/push/despliegue. No instalar servicios/tareas ni modificar inicioWindows; no garantiza vigilancia continua o reinicio después de apagarWindows. Autorización para futuros arranques solicitados, no reparación/SQLmutación/producción.

Captura pendiente: navegadorintegrado desconectado/herramienta retirada y alternativaescritorio conactividadusuario; no se simuló imagen. Evidencia disponible textual real. No se volvió a apagar motor para repetir arranque desdecero innecesariamente.

Sin scriptsSQL, migraciones ni SQL de modificación; solo SELECT de diagnóstico. Sin producción. Ningún archivo candidato InfinityFree; son configuración de coordinación y herramientas locales. Reversión del cambio documental mediante retiro solo de entradas nuevas; conservar historial anterior. El script no se registra automáticamente enWindows y puede dejar de usarse sin cambiar la aplicación.

## LISTA DE ARCHIVOS MODIFICADOS Y UBICACIÓN

| Nombre | Acción | Ruta relativa | Ruta absoluta Windows | Especialidad | Descripción y motivo | Producción |
|---|---|---|---|---|---|---|
| iniciar-checador.ps1 | Creado | tools/iniciar-checador.ps1 | C:\Users\Ventas1\Documents\checador\checador\tools\iniciar-checador.ps1 | Coordinación | Comando local MySQL3307 + Checador8001 | No |
| coordinador-general.md | Modificado | docs/agent-context/coordinador-general.md | C:\Users\Ventas1\Documents\checador\checador\docs\agent-context\coordinador-general.md | Coordinación | Autorización permanente y límites | No |
| RIJAYA_HISTORIAL_MAESTRO.md | Modificado | docs/RIJAYA_HISTORIAL_MAESTRO.md | C:\Users\Ventas1\Documents\checador\checador\docs\RIJAYA_HISTORIAL_MAESTRO.md | Coordinación | Decisión confirmada | No |
| RIJAYA_BITACORA_CAMBIOS.md | Modificado | docs/RIJAYA_BITACORA_CAMBIOS.md | C:\Users\Ventas1\Documents\checador\checador\docs\RIJAYA_BITACORA_CAMBIOS.md | Coordinación | Registro de recuperación y pruebas | No |
| DATABASE.md | Modificado | docs/especialidades/DATABASE.md | C:\Users\Ventas1\Documents\checador\checador\docs\especialidades\DATABASE.md | Coordinación | Procedimiento local | No |
| verificacion.txt | Creado | docs/evidencias/MYSQL-ARRANQUE-20261118/verificacion.txt | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\MYSQL-ARRANQUE-20261118\verificacion.txt | Coordinación | Salida real de comprobación | No |
| README.md | Creado | docs/evidencias/MYSQL-ARRANQUE-20261118/README.md | C:\Users\Ventas1\Documents\checador\checador\docs\evidencias\MYSQL-ARRANQUE-20261118\README.md | Coordinación | Inventario y resultado | No |
