# USR-S1 — Contraseñas temporales de usuarios

## Ficha autorizada

1. Identificador: USR-S1.
2. Nombre: creación y restablecimiento de contraseñas temporales exclusivos para Administrador.
3. Objetivo: que el Administrador pueda entregar la contraseña realmente guardada, sin recuperar contraseñas actuales.
4. Requisitos: guard web y rol Administrador; creación con contraseña exacta; restablecimiento por cuenta; hash en almacenamiento; sin texto plano persistente; confirmación del cambio.
5. Alcance: módulo Usuarios, dos acciones HTTP, interfaz y pruebas. Sin esquema, roles nuevos ni cambios a Control Operativo.
6. Especialistas: Backend /root/users_backend; Frontend /root/users_frontend; QA /root/users_qa. La asignación de Database fue rechazada por límite de agentes; no se presenta como ejecutada. Coordinación revisó esquema documental e invariantes existentes.
7. Archivos: app/Http/Controllers/UsuarioController.php; routes/web.php; resources/views/usuarios/index.blade.php; tests/Feature/UsuarioPasswordAdministrationTest.php; memorias y esta evidencia.
8. Dependencias: users.password y remember_token existentes, roles Spatie guard web, hash Laravel, CSRF, configuración SMTP existente si se desea correo.
9. Base de datos: sin cambio de esquema ni scripts SQL. La acción del usuario de restablecer sí actualiza hash y remember_token de la cuenta elegida.
10. Aceptación: autorización previa a lectura, coincidencia temporal/hash, confirmación, respuesta no-store, secreto no persistido en sesión/logs, interfaz segura y pruebas sin bases reales.
11. Pruebas: PHPUnit directo sin Pest/RefreshDatabase; conexión sintética cuyo PDO falla; JS/DOM/HTTP sintéticos; revisión real de escritorio y móvil.
12. Evidencias: phpunit.txt, usuarios-escritorio.jpg, usuarios-movil.jpg y cambios-revisables.diff.
13. Riesgos: entrega manual por canal seguro; las sesiones abiertas pueden continuar; no existe expiración automática o cambio obligatorio en próximo inicio; correo depende de SMTP.
14. Reversión: retirar solo los cambios propios usando las copias privadas previas. El diff público está redactado y NO es aplicable como parche. Retirar código no recupera contraseñas anteriores; para una cuenta ya restablecida corresponde otro restablecimiento autorizado.
15. Estado: implementado localmente, parcialmente verificado por límites de persistencia aislada y SMTP real.

## Comportamiento

- Crear envía la contraseña criptográfica de 16 caracteres mostrada en el formulario; el servidor valida ASCII de 12 a 64 y guarda exclusivamente su hash dentro de la transacción de cuenta y rol.
- Restablecer genera otra contraseña de 16 caracteres en el servidor, conserva roles y rota remember_token en una transacción. La ruta usa ID numérico escalar y limita a seis solicitudes por minuto.
- Las respuestas con la contraseña son JSON privado no-store y no se guardan en flash/sesión ni localStorage. La interfaz permite Mostrar/Ocultar, Copiar y Cerrar; limpia el valor al abandonar la página.
- El controlador anterior contenía una credencial SMTP embebida. Se retiró sin reproducirla en evidencia. Solo se usa SMTP configurado: log/array se omiten para no escribir contraseñas. Si falla el correo, la cuenta se conserva y se indica entrega manual.

## Resultados reales — 18 de noviembre de 2026

- Nuevas pruebas: 11 casos y 73 aserciones aprobadas. Incluyen permisos/guard, invitado, validación, hash exacto, reset, rotación de token, inexistente, throttle, fallos transaccionales simulados y SMTP simulado.
- Regresión conjunta con Control Operativo: 29 pruebas y 323 aserciones aprobadas. Sin SQL, migraciones, sockets de bases ni correo real en estas pruebas.
- Frontend: compilación Blade, lint PHP y sintaxis JS correctos; 23 aserciones con DOM y respuestas HTTP sintéticas aprobadas. Verifican contraseña exacta enviada, máscara, copia, confirmación cancelada, doble envío y escape de datos.
- Navegador real: formulario y botones visibles en Administrador, Mostrar/Ocultar y Generar revisados; capturas de escritorio y móvil con contraseñas ocultas; viewport normal restituido. La herramienta redacta valores sensibles, por lo que sus lecturas de longitud no se consideran evidencia del generador.
- Durante la revisión se observó un resultado de restablecimiento y copia para la cuenta Administrador. Se consultó al usuario y confirmó expresamente «Sí, lo hice yo». Se registra como validación manual ejecutada por el usuario, no como prueba automática ni como cambio de cuenta ejecutado deliberadamente por Coordinación. No se leyó ni registró la nueva contraseña.
- La automatización encontró un timeout al probar la confirmación nativa; no se certifica su cancelación en navegador real. La cancelación sin envío sí está cubierta por las pruebas sintéticas. No se crearon cuentas reales por las pruebas.
- No se certifican todavía creación/reversión con MySQL aislado, entrega SMTP real ni inicio de sesión con la nueva contraseña.

## Archivos y preservación

Raíz: C:\Users\Ventas1\Documents\checador\checador.

Las rutas tenían cambios anteriores de CO-S1: Backend agregó únicamente la nueva ruta respecto de su copia inicial. Las copias privadas de controlador/rutas están en C:\Users\Ventas1\AppData\Local\Temp\rijaya-usr-s1-backend-ad091618b6af462da6bc72322f764b00. No publicar sus parches privados: contienen una credencial antigua retirada. La copia previa de la vista es C:\Users\Ventas1\AppData\Local\Temp\rijaya-usr-s1-usuarios-before.blade.php.

Índice Git preservado: SHA256 D174C0C6F8A713DB9F0641BD796048506FD3215ABF9167D8B18BC5387BB46948, 55 archivos preparados anteriores. Rama desarrollo. Sin add, commit, push, merge, reset, stash ni despliegue. InfinityFree no modificado.

## Candidatos para publicación futura

Controlador, rutas y vista Usuarios deben publicarse juntos tras revisión. Destino en servidor por verificar; validar SMTP mediante configuración antes de depender de correos. No requieren SQL de esquema. No publicar pruebas, documentación, evidencias ni copias privadas. Revisión de inicio de sesión y de permisos posterior a despliegue pendiente; no hubo publicación en esta intervención.
