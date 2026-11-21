# Investigación local: reducción de cortes con retales fijos

Fecha: 2026-11-21. Estado: investigación concluida; V2 conservada sin modificar la aplicación.

## Resultado

No se encontró una mejora sobre 15 cortes. Además, la validación independiente certifica una cota inferior de 15 para este acomodo exacto y el modelo de guillotina de un bloque por operación, sin apilamiento. No es una afirmación universal sobre otros acomodos, máquinas o procedimientos.

Referencia reproducida desde `app/Services/CutListOptimizer.php`, SHA256 `61a93cae8eda9438c11c9382225c474894129e89f9e98d0b4ad656f8eb4ad565`: lámina 305 × 122 cm, kerf 0.01 cm, seis piezas 91.5 × 53 cm y seis 82 × 9.5 cm. Resultado: 12 piezas, 15 cortes y dos retales. Coordenadas completas y configuración efectiva en `referencia-v2.json`.

Se usaron material sintético común, giro permitido, grano indiferente, separación de materiales, prioridad de menor cantidad de tableros y umbral de retales de 10 cm por lado/100 cm². Son supuestos explícitos para parámetros no aportados; reproducen la referencia solicitada.

## Alternativas y validación

| Alternativa | Cortes | Resultado geométrico |
| --- | ---: | --- |
| V2 de referencia | 15 | Válida |
| Vertical ascendente | 17 | Válida |
| Vertical descendente | 17 | Válida |
| Horizontal ascendente | 18 | Válida |
| Horizontal descendente | 15 | Válida |
| Búsqueda memoizada con presupuesto 14 | Sin secuencia | Descartada dentro de su familia de candidatos |
| Búsqueda memoizada con presupuesto 15 | 15 | Válida |

Las cuatro variantes se exportaron del motor y también se reprodujeron experimentalmente. El validador independiente verificó diez árboles completos. Simuló bloques, tramos de corte, kerf, terminales exactos, identidad de cada objeto, conservación de áreas y número de operaciones. Rechazó once mutaciones inválidas, incluidas eliminación, división y cambio de dimensiones de retales.

La búsqueda de 14 inspeccionó 1 estado y 16 coordenadas candidatas: 2 separaciones geométricas posibles podadas por cotas admisibles y 11 rechazos por atravesar objetos. Con presupuesto 15: 31 estados, 107 coordenadas, 28 separaciones, 22 rechazos y 6 podas. No se alcanzaron los límites de 60 segundos o un millón de estados. Sus candidatos provienen de bordes de objetos y compensación de kerf; la búsqueda por sí sola no demuestra optimalidad sobre coordenadas continuas. La demostración siguiente es independiente de esa enumeración.

## Retales antes y después

Origen superior izquierdo; dimensiones en cm. En todas las secuencias válidas las cuatro coordenadas permanecen idénticas.

| Retal | X antes/después | Y antes/después | Largo antes/después | Ancho antes/después | Área exacta cm² |
| --- | ---: | ---: | ---: | ---: | ---: |
| R1 | 246.03 | 106.02 | 28.49 | 15.98 | 455.2702 |
| R2 | 274.53 | 82.01 | 28.52 | 39.99 | 1140.5148 |

Suma geométrica exacta: 1595.785 cm². El motor redondea cada retal a dos decimales (455.27 + 1140.51), dando los 1595.78 cm² de referencia. La diferencia es únicamente de presentación.

## Demostración de la cota para este acomodo

Se necesitan 14 bloques terminales exactos para las 12 piezas y los dos retales indivisibles. Considérese el interior de dos regiones inicialmente libres: A = (303.05, 0, 1.95, 122) y B = (0, 115.52, 246.02, 6.48), en formato X,Y,largo,ancho y cm.

Sus áreas son 237.9 y 1594.2096 cm². Un corte puede consumir por kerf como máximo 305 × 0.01 = 3.05 cm². Catorce cortes consumen como máximo 42.7 cm²: necesariamente sobrevive material de ambas regiones.

R1 queda entre ambas regiones en X y abarca todo el intervalo Y de B. Un único bloque rectangular de desperdicio que contuviera un punto interior superviviente de A y otro de B atravesaría R1 con área positiva. Por tanto, hacen falta al menos dos bloques terminales de desperdicio distintos.

En total se requieren al menos 16 terminales. Una operación divide un solo bloque en como máximo dos; 14 operaciones producen como máximo 15 terminales. Los cortes de borde con un solo hijo tampoco aumentan ese límite. Por contradicción se requieren al menos 15 operaciones. Existe una secuencia de 15 validada independientemente: es el mínimo para este acomodo y este modelo. Los hechos numéricos se comprueban en `validacion.json`, campo `fixed_layout_certificate`.

## Ejecución y evidencia

Comandos locales ejecutados con éxito:

```text
php -l tests/experiments/cutlist_guillotine_export.php
php tests/experiments/cutlist_guillotine_export.php
python tests/experiments/cutlist_guillotine_search.py --self-test
python tests/experiments/cutlist_guillotine_search.py --seconds 60 --max-states 1000000
python tests/experiments/cutlist_guillotine_validate.py
python tests/experiments/cutlist_guillotine_report.py
node tests/experiments/cutlist_guillotine_capture.cjs
```

Salidas en `exportacion.txt`, `self-test.txt`, `busqueda-ejecucion.txt`, `validacion-qa.txt` y `captura-ejecucion.txt`. El validador comprueba el hash de la referencia para impedir aceptar una búsqueda desactualizada.

`comparacion.html` es una visualización experimental autónoma de esos JSON, con selección de alternativa y paso. `comparacion.png` y `certificado.png` son capturas reales de Edge headless, no imágenes simuladas. Se verificaron 14 objetos, paso 15/15, dos regiones testigo y cero errores JavaScript; detalles en `captura-verificacion.json`. Una repetición detectó el puerto 18772 ocupado y se detuvo antes de conectarse; se ajustó exclusivamente el capturador experimental para usar puertos efímeros y la repetición pasó.

## Delegaciones reales

| Identificador interno | Responsabilidad | Resultado recibido |
| --- | --- | --- |
| /root/exp_cortes_backend | Exportar geometría real y variantes V2 | Exportador PHP y referencia JSON; 15 cortes/12 piezas/2 retales |
| /root/exp_cortes_busqueda | Búsqueda experimental sin alterar el motor | Buscador Python, autopruebas y búsqueda JSON |
| /root/exp_cortes_qa | Simulación y validación independiente | Validador Python, once rechazos negativos y certificado de cota |

Coordinación consolidó el informe, la visualización, las capturas y la preservación. Cada especialista tuvo archivos propios. No se enviaron mensajes a chats independientes.

## Riesgos, límites y decisión

Conservar V2. No se implementó mejora definitiva. La prueba no considera recolocación, rotación posterior, retales modificados, cortes simultáneos de varios bloques, apilamiento ni máquinas con trayectorias no guillotina. La capacidad, sujeción y seguridad física de una máquina deben evaluarse aparte. No se hicieron pruebas industriales ni se requiere probar persistencia para esta investigación geométrica.

No se utilizaron scripts SQL ni se modificó la base de datos. No se modificó producción, no se desplegó y no se realizaron operaciones de escritura Git. Ningún archivo experimental es candidato para InfinityFree. Inventario completo con rutas absolutas en `archivos.csv`; preservación de archivos anteriores e índice en `preservacion.json`.

## Comprobación final de Git

Rama `desarrollo`; 55 archivos ya preparados permanecen en el índice, cuyo SHA256 no cambió. `git diff --check` detecta espacio final preexistente en `resources/views/cutlist/index.blade.php:1602` y avisos CRLF/LF; esa vista no fue editada. Las herramientas experimentales nuevas no tienen espacios finales. El inventario incluye 24 archivos: cinco herramientas, quince artefactos de evidencia y cuatro documentos de memoria. No se ejecutaron add, commit, push, merge, reset ni stash.
