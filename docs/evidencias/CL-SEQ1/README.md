# CL-SEQ1 — Secuencia de cortes

Fecha 2026-11-20 15:05. Objetivo: mostrar pasosgeométricos porhoja sinmodificaracomodo ni persistencia. Alcance: vista ypruebas. Requisitos: ordenpadreanteshijos, medidaRELATIVA (noabsoluta), kerfyaaplicado; mobile/desktop/Detalles/print. Backend/QA,Frontend yDatabase internos completaroninformes. Dependencia: respuesta lista_cortes vigente CL-C1. SinSQL/cambiosschema.

Criterios: muestra2pasos50/40correctos, origenizquierda/arriba, bloque/longitud/kerf, estadosvalidos/pendientes/0exacto, escapeseguro yregresiones; aprobados en pruebasdisponibles. Estado: implementadolocal, verificadoautomático/funcionalaislado; no producción.

Pruebas: phpunit.txt55tests415asercionesPASS. javascript.txt39nuevas+88proyectos+20cálculoUI+36carrusel+32paneles=215PASS/16scriptsválidos. navegador.txt/json yPNG desktop1440x1000/móvil390x844: Edgereal, vistayserviciosactuales enfixture sintético sinMySQL. Seabre details ycompruebatexto/medidas,2cortes completos. SoloenvoltorioHTML sustituido; no certifica navegaciónproductiva. NoSQLreal/RefreshDatabase/migraciones. gitdiffcheckglobalavisaespaciofinal1602preexistente, no añadido aquí.

Delegaciones: /root/secuencia_frontend editorúnicovista ytest39; /root/secuencia_backend_qa revisióncontrato y12PHP139; /root/secuencia_datos revisiónsinesquema; Rootpruebabrowser, consolidación ymemoria.

SCRIPTS SQL Y UBICACIÓN: No se utilizaron scripts SQL ni se modificó la base de datos. Secuencia enmemoria alOptimizar, nopersistida.

Riesgos/pendientes: pruebaoperativataller ylayoutautenticadocompleto no certificadas; sinpromesadeóptimoglobal. Comentarioantiguomotor referenciaorigeninferiorizquierdo no concuerdaconCSSYarriba; UI usaorigenvisualverificado, motornoeditado. Al cargarproyecto pulsarOptimizar. ZIP01anteriorNOincluyecambio ysiguecondicionado adestino/MySQL; no mezclarviewnueva conpaquete a medias. Reversión: aplicardiffinverso revisadodeESTEslice, preservarotroscambios; nunca restaurararchivo completo debackup sobretrabajoposterior.

ARCHIVOS CANDIDATOS PARA PRODUCCIÓN: solo resources/views/cutlist/index.blade.php como actualización sobreconjuntoCutList previo compatible. DestinoInfinityFree Porverificar, dependenciasCL-C1/CL-P1 ybloqueos previos vigentes. No subirtests/docs/evidencias ni publicarantesdevalidarpaqueteactualizado. SinGitadd/commit/push ysinproducción.

LISTA DE ARCHIVOS MODIFICADOS Y UBICACIÓN: ARCHIVOS.csv contiene todas lasrutasrelativas/absolutas,acciones/especialidades. Diffpropio slice.patch; índice intacto yarchivosprevios preservados (preservacion.json). No se comenzóotroslice.
