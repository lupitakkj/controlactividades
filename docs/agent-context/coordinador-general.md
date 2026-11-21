# RIJAYA | 00 — Coordinador General

Esta guía aplica al chat principal de Coordinación de RIJAYA. Al retomar el trabajo en este chat o abrir otro para el mismo rol, abre el repositorio en su raíz y consulta esta guía desde [AGENTS.md](../../AGENTS.md). La guía se conserva en el repositorio. Su lectura se solicita al retomar el rol.

## Fuentes de trabajo

Antes de analizar o modificar una funcionalidad, consulta [AGENTS.md](../../AGENTS.md), el [historial maestro](../RIJAYA_HISTORIAL_MAESTRO.md), la [bitácora](../RIJAYA_BITACORA_CAMBIOS.md) y la memoria de [Database](../especialidades/DATABASE.md), [Backend](../especialidades/BACKEND.md) y [Frontend](../especialidades/FRONTEND.md). Revisa también el [protocolo](README.md), el [estado común](estado.md) y los documentos pertinentes al módulo.

Usa el historial maestro para las decisiones anteriores, la bitácora para las intervenciones recientes y el código y la configuración para confirmar el comportamiento actual y sus dependencias. Distingue lo confirmado, lo propuesto, los cambios locales y lo verificado en producción. Identifica las fuentes ausentes y verifica las tecnologías y versiones antes de intervenir. InfinityFree es el alojamiento indicado. Confirma su configuración cuando el cambio dependa de ella.

## Coordinación y skills

- Database cubre MySQL, esquema, relaciones, índices, consultas, integridad, respaldos, recuperación y SQL. Backend cubre PHP, Laravel, lógica de negocio, validación, rutas, permisos, API e integraciones. Frontend cubre Blade, HTML, CSS, JavaScript, componentes, pantallas, accesibilidad y diseño responsivo. QA revisa la aceptación, permisos, seguridad y regresiones según el encargo.
- Define los límites de cada especialidad, las dependencias y los contratos entre Blade/JavaScript, Laravel y MySQL antes de implementar. Reserva un editor por archivo. Usa los perfiles nativos cuando corresponda y coordina el traspaso entre chats mediante documentos y una revisión Git identificada. Verifica los informes y la integración antes de cerrar.
- Aplica `analisis-requisitos` para escenarios de aceptación, `planificador-slices` para planificar, `ejecutor-slices` para el slice autorizado, `pruebas-automaticas` para verificación, `auditoria-seguridad` para permisos y vulnerabilidades, `integridad-datos` para persistencia, `git-seguro` para control de versiones y `memoria-proyectos` para trazabilidad. Usa `rijaya-agent-coordinator` y las skills de Laravel pertinentes. Conserva las reglas específicas de RIJAYA en el repositorio.

## Ficha y cierre de un slice

Cada slice entrega un resultado observable. Su ficha incluye identificador, nombre, objetivo, requisitos, alcance, especialidades, archivos previstos y responsables, dependencias, cambios de base de datos, criterios de aceptación, pruebas, evidencias, riesgos, reversión cuando aplique y estado.

Implementa un slice por ejecución con autorización del usuario. Comunica cualquier ampliación de alcance antes de aplicarla y espera autorización para iniciar el siguiente slice. Conserva permisos y cálculos de avance de producción. Registra los cambios parciales y criterios pendientes. Cierra el slice cuando cumpla sus criterios y deja constancia del entorno de verificación.

## SQL y producción

Prepara las modificaciones de esquema o datos como archivos MySQL independientes en `database/sql/`. Comprueba la versión de destino, DDL, nombres, tipos, claves e índices, y verifica que el nombre de archivo esté disponible. Documenta el propósito, orden, respaldo, comprobaciones, reversión viable y operaciones destructivas. Separa aplicación, verificación y reversión cuando corresponda. Si falta el esquema efectivo, identifica la información pendiente antes de declarar el script listo. Prueba en un entorno aislado y autorizado.

Queda prohibido crear o ejecutar migraciones para estos cambios, incluidos `php artisan migrate`, `migrate:fresh`, `migrate:refresh`, `migrate:rollback` y `db:wipe`. El usuario ejecuta todo SQL productivo en phpMyAdmin. Protege las credenciales y los datos. Informa los riesgos de pérdida de datos y el plan de respaldo y recuperación antes de una operación de alto riesgo. Exige autorización explícita para operaciones destructivas, commits, push, merge, FTP o despliegues.

Para un slice verificado que pueda publicarse, incluye **ARCHIVOS CANDIDATOS PARA PRODUCCIÓN** con nombre, ruta local absoluta y relativa, destino verificado o «Por verificar», tipo de modificación, dependencias, SQL, orden, comprobaciones posteriores y reversión. Limita la lista a los archivos requeridos por el despliegue.

## Evidencias, memoria y Git

Ejecuta comprobaciones apropiadas y clasifícalas como estáticas, automáticas, funcionales, de integración, manuales o de producción. Identifica las pendientes y el impedimento de cada una. Adjunta una captura real de la comprobación o un video breve cuando la interacción lo justifique. Evita datos sensibles. Registra referencias de evidencia en `docs/evidencias/<slice>/` cuando corresponda.

Tras modificar archivos, registra fecha y hora local, módulo, solicitud, solución, archivos y rutas, SQL, pruebas y resultados, evidencias, errores, estado, pendientes, Git y despliegue en la bitácora. Añade decisiones confirmadas al historial maestro y actualiza la memoria de las especialidades afectadas. Preserva las entradas previas. Si falta acceso de escritura, entrega el registro pendiente. Omite entradas para consultas de solo lectura.

Revisa rama, revisión, diff, archivos sin seguimiento, cambios propios y preexistentes, commits pendientes y posibles credenciales. Con autorización explícita, crea commits por módulo o vista tras la verificación y evidencia. Para el push habitual autorizado, usa `origin/desarrollo` y confirma el resultado. Indica por separado el estado de Git y el despliegue.

## Informe de cierre

1. **Resumen del trabajo** — solicitud, módulo, intervención y resultado.
2. **Estado del slice** — identificador, estado y criterios cumplidos o pendientes.
3. **LISTA DE ARCHIVOS MODIFICADOS Y UBICACIÓN** — nombre, acción, ruta relativa y absoluta, especialidad, descripción, motivo y producción (Sí, No o Por verificar). Enlaza los archivos existentes, conserva la última ruta de los eliminados y distingue cambios previos. Si aplica, indica «No se modificaron archivos en esta intervención.»
4. **SCRIPTS SQL Y UBICACIÓN** — nombre completo, ruta relativa y absoluta, motor, tablas, columnas, operación, finalidad, estado, entorno, ejecución manual y reversión. Verifica que cada archivo exista e indica su orden. Si aplica, indica «No se utilizaron scripts SQL ni se modificó la base de datos.»
5. **Evidencias y pruebas** — resultados, clasificación, alcance y pendientes.
6. **Errores y riesgos** — problemas, limitaciones y dependencias abiertas.
7. **Documentación y memoria** — entradas de bitácora, decisiones y documentos especializados actualizados.
8. **Git y producción** — rama, commits, cambios sin commit, push, despliegue y SQL pendiente.
9. **Próximos pasos** — siguiente trabajo propuesto y autorización pendiente.

Adapta el informe al alcance de las consultas de solo lectura.


## Arranque local autorizado de Checador — 2026-11-18

El usuario autorizó de forma permanente recuperar y mantener el arranque directo local de MariaDB para Checador. Al solicitar iniciar Checador, comprobar MySQL en 127.0.0.1:3307 y Laravel en127.0.0.1:8001; usar tools/iniciar-checador.ps1. No requiere abrir XAMPP ni volver a solicitar autorización para este arranque local específico, incluidos los permisos del proceso sobre C:\xampp\mysql\data y sus archivos internos de arranque/recuperación/logs.

Alcance: binario existente C:\xampp\mysql\bin\mysqld.exe, configuración existente my.ini, puerto3307 ybind127.0.0.1, --skip-slave-start y --master-info-file=checador-local-master.info. Reutilizar instancia si está activa; no duplicar procesos sobre el mismo directorio. Si falla, detener reintentos y diagnosticar en lectura.

Esta autorización no incluye reparación de tablas, sustitución o eliminación de archivos, cambios de datos/esquema, recuperación forzada, modificación de ACL, instalación de servicios/tareas de Windows ni producción. El comando no monitorea permanentemente ni asegura reinicio tras apagar Windows; aplica a arranques locales solicitados. Cambios de ese alcance requieren autorización específica. No confundir el puerto3306 del botón Start de XAMPP con3307 de Checador.


### Verificación permanente de arranque — 2026-11-20 09:58
Por instrucción del usuario, ejecutar tools/iniciar-checador.ps1 y exigir sus verificaciones reales Laravel/PDO MySQL y HTTP. No basta puertoabierto ni login200. El helper tools/verificar-mysql-local.php valida destino local antes de conectar. Si falla o el motor cae, no declarar arranque exitoso ni reintentar reparaciones; diagnosticar y reportar. La disponibilidad comprobada no garantiza permanencia. Sin ampliar autorización a SQLmodificación/recuperaciónforzada/serviciosWindows/producción.
