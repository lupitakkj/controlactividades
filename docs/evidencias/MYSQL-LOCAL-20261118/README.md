# Recuperación local de MySQL — 18 de noviembre de 2026

## Alcance y resultado

Servicio MariaDB 10.4.32 local recuperado en 127.0.0.1:3307 para checador_final. No se modificó InfinityFree ni la implementación Laravel. Database /root/mysql_crash_review investigó en solo lectura; Coordinación respaldó, ensayó y aplicó el ajuste local autorizado.

Se agregó a C:\xampp\mysql\bin\my.ini:

```ini
innodb_buffer_pool_load_at_startup=0
```

El arranque funcionó con esa opción. No se afirma que la causa interna exacta esté demostrada. La opción desactiva la precarga de caché, sin sustituir datos ni requerir force_recovery. Parche de configuración: my-ini.patch.

## Preservación

Respaldo permanente fuera del repositorio:

`C:\Users\Ventas1\Documents\Respaldos-RIJAYA\mysql-20261118-72676061e19b4ed98bff5c0762eb9ca4`

- data\: copia física offline de 999 archivos verificados por SHA256 antes de ensayar.
- inventario.csv: listado completo, rutas absolutas, tamaños y hashes de los 999 archivos del respaldo.
- my-original.ini: configuración anterior.
- checador_final-respaldo.sql: volcado lógico de 2,987,231 bytes generado desde la copia, no importado ni ejecutado como restauración. Contiene datos locales; no publicarlo ni incorporarlo a Git.

Copia de trabajo temporal conservada en C:\Users\Ventas1\AppData\Local\Temp\rijaya-mysql-recovery-20261118-72676061e19b4ed98bff5c0762eb9ca4. El ensayo usó puerto33318 y sobrescribió datadir, innodb_data_home_dir, innodb_log_group_home_dir, Aria y temporales hacia la copia. Esa instancia se detuvo limpiamente.

## Verificaciones reales

- Laravel: SELECT 1 correcto; 12 usuarios y 252 pedidos.
- Precarga del buffer comprobada como 0, puerto 3307 y directorio original comprobados.
- mysqlcheck: 79 resultados OK y un aviso adicional en importaciones (MyISAM): un cliente la está usando o no la cerró correctamente. No se ejecutó REPAIR.
- Reinicio comprobado. Un intento inmediato falló al encontrar ibdata1 ocupado; tras finalizar el proceso previo arrancó. No iniciar dos instancias sobre el mismo directorio.
- GET /login: HTTP200; captura acceso.jpg muestra solo disponibilidad de la página de acceso, no una sesión autenticada.
- conexion.txt y comprobacion-tablas.txt contienen salidas reales sin credenciales. verificacion.html es un informe generado a partir de ellas; no es captura de la aplicación ni evidencia simulada. Su apertura mediante file: fue bloqueada por la política del navegador; no se evadió ese bloqueo.
- Git: índice anterior preservado, SHA256 D174C0C6F8A713DB9F0641BD796048506FD3215ABF9167D8B18BC5387BB46948; sin add, commit, push ni despliegue.

## Límites y reversión

Faltan una comprobación funcional autenticada y una prueba de restauración del respaldo en otra instancia. Los checks de tablas no certifican integridad lógica exhaustiva. El aviso de importaciones queda pendiente de diagnóstico separado.

Para revertir únicamente la configuración: detener MySQL limpiamente, esperar su salida completa y restaurar my-original.ini sobre my.ini. Esto recupera la configuración anterior y puede reintroducir el fallo de arranque. No restaurar ni reemplazar archivos de datos para revertir esta opción.

El arranque local conserva los parámetros ya documentados: --port=3307 --bind-address=127.0.0.1 --skip-slave-start --master-info-file=checador-local-master.info. No se cambió el puerto por defecto del my.ini.

Fuentes primarias consultadas: https://mariadb.com/docs/server/server-usage/storage-engines/innodb/innodb-system-variables y https://jira.mariadb.org/browse/MCOL-6062 . El reporte de Jira coincide con el fallo, pero no demuestra que exista la misma causa en esta instalación.
