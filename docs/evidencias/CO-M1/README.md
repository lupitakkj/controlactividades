# CO-M1 — Control Operativo en móvil

- Identificador: CO-M1.
- Objetivo: consultar pedidos desde una tabla móvil compacta con detalle accesible.
- Requisitos: Pedido, Cliente, Estado y Avance como columnas iniciales; Pedido fijo; detalle por pedido; filtros táctiles; escritorio completo; permisos actuales.
- Alcance: presentación de Control Operativo, sin Despiece ni otros módulos.
- Responsables: Frontend /root/co_mobile_frontend (único editor de la vista), Backend /root/co_mobile_backend (contratos), Database /root/co_mobile_database (impacto en datos), QA /root/co_mobile_qa (regresión/revisión), Coordinación (navegador y memoria).
- Archivos previstos: resources/views/control-operativo/index.blade.php; bitácora central; historial maestro; memoria Frontend; evidencias de este directorio.
- Dependencias: dataset y controles de filas actuales; Gates CO-S1; ordenación, filtros y preferencias de columnas existentes.
- Base de datos: sin cambios ni scripts SQL.
- Aceptación: tabla compacta móvil, detalle abre/cierra conservando controles, Pedido fijo, ordenación/filtros conservados, retorno a escritorio sin pérdida de columnas, permisos sin ampliación.
- Pruebas: PHPUnit directo sin Pest ni SQL; compilación Blade y JavaScript; navegador móvil/escritorio sin guardar datos; apertura/cierre, ordenación, filtros y cambio de tamaño.
- Evidencias esperadas: capturas reales móvil/escritorio, parche propio y resultados de pruebas.
- Riesgos: duplicar controles o separar filas de su contexto; interacción con columnas ocultas y filtros. Un único editor de aplicación.
- Reversión: retirar solo el parche CO-M1 comparado con la copia previa, preservando los cambios anteriores. No requiere reversión de datos.
- Estado: implementado localmente. Verificación de interfaz completada con sesión Administrador; repetición visual con Operador pendiente. CO-S1 conserva pendientes de persistencia aislada.

## Resultados reales — 2026-11-17 12:10, Ciudad de México

- Frontend: compilación Blade y lint PHP correctos; sintaxis JavaScript correcta. Parche propio `vista.patch`, 147 inserciones y 1 eliminación respecto de copia temporal previa.
- QA: PHPUnit directo 18 pruebas y 250 aserciones, OK; conexiones reemplazadas por fixture que bloquea SQL. No Pest ni RefreshDatabase. Salida en `phpunit.txt`.
- QA adicional: nuevo script ejecutado en Node/VM con DOM sintético; 15 aserciones correctas, sin base. Verifica nodos originales, contexto de fila, cierre/restauración y ausencia de envío al abrir/cerrar. Informe entregado por /root/co_mobile_qa.
- Navegador local: cuatro encabezados móviles, detalle con datos y actividades, cierre normal y Escape, acceso al formulario de actividad sin enviar, vista completa de 14 encabezados, filtro Buscar, orden ascendente/descendente.
- Sticky comprobado con desplazamiento horizontal de 1261.25px: Pedido y contenedor comparten borde izquierdo 25.234375px.
- Regreso a escritorio: 14 encabezados, 252 filas y 1278 controles, igual que antes del detalle; sin diálogo abierto ni errores de consola. La primera lectura inmediata al resize se adelantó al evento; una observación posterior confirmó el cierre/restauración.
- Capturas reales: `antes-movil.jpg`, `movil-tabla.jpg`, `movil-detalle.jpg`, `escritorio.jpg`. `navegador.json` conserva observaciones de interacción.
- Dimensión móvil solicitada mediante viewport 390x844; ancho CSS efectivo observado 468px por escala del navegador. Escritorio observado 1570px. Se restituyó el viewport al finalizar.
- Límites: no se guardaron pedidos, fechas, surtidos ni actividades; no se probó persistencia en esta intervención. Sesión real Administrador; no se cambiaron roles para obtener captura Operador.
- Git: rama desarrollo, índice previo conservado con SHA256 D174C0C6F8A713DB9F0641BD796048506FD3215ABF9167D8B18BC5387BB46948; 55 archivos preparados preexistentes. Sin add, commit, push, merge, reset, stash ni despliegue.
- Publicación futura: únicamente la vista es candidata de aplicación de este ajuste; depende de la autorización CO-S1 ya existente. Destino InfinityFree por verificar. Documentación/evidencias no se publican automáticamente.
