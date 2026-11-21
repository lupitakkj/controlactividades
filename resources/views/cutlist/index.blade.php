{{-- CutList embedded inside the RIJAYA authenticated layout; existing JS behaviors retained. --}}
<x-app-layout>
    <style>
.cutlist-root, .cutlist-root * {
            box-sizing: border-box;
        }
.cutlist-root {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f8;
            color: #1f2937;
        }
.cutlist-root .topbar {
            height: 64px;
            background: #111827;
            color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
        }
.cutlist-root .logo {
            font-size: 22px;
            font-weight: 700;
            letter-spacing: .3px;
        }
.cutlist-root .logo span {
            color: #60a5fa;
        }
.cutlist-root .topbar-right {
            font-size: 13px;
            color: #d1d5db;
        }
.cutlist-root .container {
            max-width: 1450px;
            margin: 0 auto;
            padding: 28px;
        }
.cutlist-root .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }
.cutlist-root .page-header h1 {
            margin: 0;
            font-size: 28px;
        }
.cutlist-root .page-header p {
            margin: 6px 0 0;
            color: #6b7280;
            font-size: 14px;
        }
.cutlist-root .options {
            display: flex;
            gap: 10px;
        }
.cutlist-root button {
            border: none;
            border-radius: 8px;
            padding: 10px 16px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
.cutlist-root .btn-secondary {
            background: white;
            color: #374151;
            border: 1px solid #d1d5db;
        }
.cutlist-root .btn-primary {
            background: #2563eb;
            color: white;
        }
.cutlist-root .btn-primary:hover {
            background: #1d4ed8;
        }
.cutlist-root .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            margin-bottom: 22px;
            overflow: hidden;
        }
.cutlist-root .card-header {
            padding: 17px 20px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
.cutlist-root .card-title {
            font-size: 17px;
            font-weight: 700;
        }
.cutlist-root .card-subtitle {
            font-size: 12px;
            color: #6b7280;
            margin-top: 3px;
        }
.cutlist-root .btn-add {
            background: #eff6ff;
            color: #2563eb;
            border: 1px solid #bfdbfe;
        }
.cutlist-root .table-wrapper {
            overflow-x: auto;
        }
.cutlist-root table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px;
        }
.cutlist-root th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .4px;
            text-align: left;
            padding: 13px 16px;
            border-bottom: 1px solid #e5e7eb;
        }
.cutlist-root td {
            padding: 13px 16px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }
.cutlist-root tr:last-child td {
            border-bottom: none;
        }
.cutlist-root .number {
            font-variant-numeric: tabular-nums;
        }
.cutlist-root .material {
            display: inline-flex;
            align-items: center;
            padding: 5px 9px;
            border-radius: 6px;
            background: #f3f4f6;
            font-size: 12px;
            font-weight: 600;
        }
.cutlist-root .grain {
            font-size: 18px;
            font-weight: bold;
        }
.cutlist-root .actions {
            text-align: right;
        }
.cutlist-root .delete {
            color: #dc2626;
            background: transparent;
            padding: 5px 8px;
        }
.cutlist-root .optimization-options {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            padding: 20px;
        }
.cutlist-root .option {
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 15px;
        }
.cutlist-root .option label {
            display: block;
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 8px;
        }
.cutlist-root .option input, .cutlist-root .option select {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            padding: 9px 10px;
            font-size: 14px;
            background: white;
        }
.cutlist-root .checks {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
.cutlist-root .check {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
        }
.cutlist-root .check input {
            width: auto;
        }
.cutlist-root .optimize-area {
            display: flex;
            justify-content: center;
            padding: 8px 0 30px;
        }
.cutlist-root .btn-optimize {
            min-width: 230px;
            padding: 14px 24px;
            font-size: 16px;
            background: #2563eb;
            color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(37, 99, 235, .18);
        }
.cutlist-root .btn-optimize:hover {
            background: #1d4ed8;
        }
.cutlist-root .empty-result {
            padding: 45px 20px;
            text-align: center;
            color: #9ca3af;
        }
@media (max-width: 900px) {.cutlist-root .optimization-options {
                grid-template-columns: repeat(2, 1fr);
            }
.cutlist-root .page-header {
                align-items: flex-start;
                gap: 15px;
                flex-direction: column;
            }}
@media (max-width: 600px) {.cutlist-root .container {
                padding: 15px;
            }
.cutlist-root .optimization-options {
                grid-template-columns: 1fr;
            }
.cutlist-root .topbar {
                padding: 0 15px;
            }}
.cutlist-root .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.55);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
.cutlist-root .modal-overlay.active {
            display: flex;
        }
.cutlist-root .modal {
            width: 100%;
            max-width: 650px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
.cutlist-root .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding: 20px 24px;
            border-bottom: 1px solid #e5e7eb;
        }
.cutlist-root .modal-header h2 {
            margin: 0;
            font-size: 20px;
        }
.cutlist-root .modal-header p {
            margin: 5px 0 0;
            font-size: 13px;
            color: #6b7280;
        }
.cutlist-root .modal-close {
            background: transparent;
            color: #6b7280;
            font-size: 28px;
            line-height: 1;
            padding: 0 5px;
        }
.cutlist-root .modal-close:hover {
            color: #111827;
        }
.cutlist-root .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            padding: 22px 24px 10px;
        }
.cutlist-root .form-group {
            display: flex;
            flex-direction: column;
        }
.cutlist-root .form-group.full {
            grid-column: 1 / -1;
        }
.cutlist-root .form-group label, .cutlist-root .section-label {
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 7px;
        }
.cutlist-root .form-group input, .cutlist-root .form-group select {
            width: 100%;
            padding: 10px 11px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            background: white;
        }
.cutlist-root .form-group input:focus, .cutlist-root .form-group select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
.cutlist-root .form-section {
            padding: 10px 24px;
        }
.cutlist-root .grain-options {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
        }
.cutlist-root .grain-option {
            border: 1px solid #e5e7eb;
            border-radius: 9px;
            padding: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-size: 13px;
        }
.cutlist-root .grain-option:hover {
            border-color: #93c5fd;
        }
.cutlist-root .grain-option input {
            margin: 0;
        }
.cutlist-root .grain-symbol {
            font-size: 20px;
            font-weight: 600;
        }
.cutlist-root .check-option {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 14px;
            cursor: pointer;
        }
.cutlist-root .check-option input {
            width: 16px;
            height: 16px;
        }
.cutlist-root .form-message {
            margin: 5px 24px 0;
            padding: 10px 12px;
            border-radius: 7px;
            font-size: 13px;
            display: none;
        }
.cutlist-root .form-message.error {
            display: block;
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }
.cutlist-root .form-message.success {
            display: block;
            background: #f0fdf4;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }
.cutlist-root .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding: 20px 24px;
            margin-top: 10px;
            border-top: 1px solid #e5e7eb;
        }
@media (max-width: 600px) {.cutlist-root .form-grid {
                grid-template-columns: 1fr;
            }
.cutlist-root .form-group.full {
                grid-column: auto;
            }
.cutlist-root .grain-options {
                grid-template-columns: 1fr;
            }}
.cutlist-root .pieza-editable {
            cursor: text;
            position: relative;
        }
.cutlist-root .pieza-editable:hover {
            background: #f8fafc;
        }
.cutlist-root .pieza-editable input, .cutlist-root .pieza-editable select {
            width: 100%;
            min-width: 80px;
            box-sizing: border-box;
            padding: 6px 8px;
            border: 1px solid #2563eb;
            border-radius: 5px;
            outline: none;
            font-size: inherit;
            background: white;
        }
.cutlist-root .pieza-editable input:focus, .cutlist-root .pieza-editable select:focus {
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.12);
        }
.cutlist-root .guardando-pieza {
            opacity: 0.6;
        }
.cutlist-root .pieza-error {
            background: #fef2f2 !important;
        }
.cutlist-root .pieza-check {
            width: 17px;
            height: 17px;
            cursor: pointer;
        }
.cutlist-root .hoja-editable {
            cursor: text;
            position: relative;
        }
.cutlist-root .hoja-editable:hover {
            background: #f8fafc;
        }
.cutlist-root .hoja-editable input, .cutlist-root .hoja-editable select {
            width: 100%;
            min-width: 80px;
            box-sizing: border-box;
            padding: 6px 8px;
            border: 1px solid #2563eb;
            border-radius: 5px;
            outline: none;
            font-size: inherit;
            background: white;
        }
.cutlist-root .hoja-editable input:focus, .cutlist-root .hoja-editable select:focus {
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.12);
        }
.cutlist-root .resultado-resumen {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(min(150px, 100%), 1fr));
            gap: 16px;
            padding: 20px;
        }
.cutlist-root .resultado-indicador {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 18px;
            text-align: center;
            background: #f8fafc;
        }
.cutlist-root .resultado-valor {
            font-size: 28px;
            font-weight: 700;
            color: #2563eb;
        }
.cutlist-root .resultado-label {
            margin-top: 5px;
            font-size: 13px;
            color: #64748b;
        }
.cutlist-root .resultado-hoja {
            margin: 0 20px 20px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            overflow: hidden;
            background: white;
        }
.cutlist-root .resultado-hoja-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px 18px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }
.cutlist-root .resultado-hoja-titulo {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
        }
.cutlist-root .resultado-hoja-subtitulo {
            margin-top: 4px;
            font-size: 13px;
            color: #64748b;
        }
.cutlist-root .resultado-hoja-aprovechamiento {
            font-size: 22px;
            font-weight: 700;
            color: #2563eb;
        }
.cutlist-root .resultado-hoja-datos {
            display: flex;
            gap: 30px;
            padding: 14px 18px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 13px;
            color: #64748b;
        }
.cutlist-root .resultado-hoja-datos strong {
            color: #1e293b;
        }
.cutlist-root .resultado-piezas {
            padding: 16px 18px 18px;
        }
.cutlist-root .resultado-piezas-titulo {
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 8px;
        }
.cutlist-root .resultado-piezas-lista {
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            overflow: hidden;
        }
.cutlist-root .resultado-pieza {
            display: grid;
            grid-template-columns: 1fr 180px 180px 30px;
            gap: 10px;
            padding: 10px 12px;
            font-size: 13px;
            border-bottom: 1px solid #f1f5f9;
        }
.cutlist-root .resultado-pieza:last-child {
            border-bottom: none;
        }
@media (max-width: 700px) {.cutlist-root .resultado-resumen {
                grid-template-columns: 1fr;
            }
.cutlist-root .resultado-hoja-datos {
                flex-direction: column;
                gap: 6px;
            }
.cutlist-root .resultado-pieza {
                grid-template-columns: 1fr;
            }}
.cutlist-root .plano-hoja {
            padding: 18px;
            border-bottom: 1px solid #e2e8f0;
        }
.cutlist-root .plano-hoja-titulo {
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 12px;
        }
.cutlist-root .plano-contenedor {
            width: 100%;
            overflow-x: auto;
        }
.cutlist-root .plano-acotado {
            position: relative;
            width: 100%;
            max-width: 1040px;
            margin: 0 auto;
            padding: 0 40px 34px 0;
            box-sizing: border-box;
        }
.cutlist-root .plano-acotado .plano {
            position: relative;
            width: 100%;
            max-width: none;
            margin: 0;
            overflow: visible;
        }
.cutlist-root .plano-cota-tablero {
            position: absolute;
            color: #ef2929;
            font-size: 16px;
            font-weight: 600;
            line-height: 1;
            pointer-events: none;
            z-index: 30;
        }
.cutlist-root .plano-acotado.cotas-elemento-activo .plano-cota-tablero {
            opacity: 0;
            visibility: hidden;
        }
.cutlist-root .plano-cota-tablero {
            transition: opacity .12s ease, visibility .12s ease;
        }
.cutlist-root .plano-cota-tablero-horizontal {
            left: 0;
            right: 40px;
            bottom: 0;
            height: 22px;
        }
.cutlist-root .plano-cota-tablero-horizontal::before {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: 5px;
            border-top: 1.5px solid #ef2929;
        }
.cutlist-root .plano-cota-tablero-horizontal::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            top: 1px;
            height: 9px;
            background:
                linear-gradient(#ef2929, #ef2929) left center / 1.5px 9px no-repeat,
                linear-gradient(#ef2929, #ef2929) right center / 1.5px 9px no-repeat;
        }
.cutlist-root .plano-cota-tablero-horizontal span {
            position: absolute;
            left: 50%;
            top: 9px;
            transform: translateX(-50%);
            padding: 0 5px;
            background: #fff;
            white-space: nowrap;
        }
.cutlist-root .plano-cota-tablero-vertical {
            top: 0;
            bottom: 34px;
            right: 0;
            width: 28px;
        }
.cutlist-root .plano-cota-tablero-vertical::before {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: 5px;
            border-left: 1.5px solid #ef2929;
        }
.cutlist-root .plano-cota-tablero-vertical::after {
            content: "";
            position: absolute;
            top: 0;
            bottom: 0;
            left: 1px;
            width: 9px;
            background:
                linear-gradient(#ef2929, #ef2929) center top / 9px 1.5px no-repeat,
                linear-gradient(#ef2929, #ef2929) center bottom / 9px 1.5px no-repeat;
        }
.cutlist-root .plano-cota-tablero-vertical span {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translate(-50%, -50%) rotate(-90deg);
            padding: 0 5px;
            background: #fff;
            white-space: nowrap;
        }
.cutlist-root .plano {
            position: relative;
            width: 100%;
            max-width: 1000px;
            margin: 0 auto;

            background: #f8fafc;
            border: 2px solid #334155;

            box-sizing: border-box;
            overflow: hidden;
        }
.cutlist-root .plano-retal {
            position: absolute;
            box-sizing: border-box;
            border: 1px dashed #16a34a;
            background: rgba(220, 252, 231, 0.72);
            color: #166534;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            overflow: hidden;
            padding: 2px;
            z-index: 2;
            pointer-events: auto;
            cursor: crosshair;
        }
.cutlist-root .plano-retal-no-recuperable { background: rgba(226,232,240,.75); border-color: #64748b; color: #475569; }
.cutlist-root .plano-retal-nombre {
            font-size: 10px;
            font-weight: 700;
            white-space: nowrap;
        }
.cutlist-root .plano-retal-medida {
            font-size: 9px;
            white-space: nowrap;
        }
.cutlist-root .plano-pieza {
            position: absolute;
            z-index: 1;

            box-sizing: border-box;

            border: 1px solid #2563eb;
            background: #dbeafe;

            display: flex;
            flex-direction: column;

            align-items: center;
            justify-content: center;

            text-align: center;

            overflow: hidden;

            padding: 4px;
        }
.cutlist-root .plano-pieza {
            cursor: pointer;
            transition: background .15s ease, outline .15s ease, box-shadow .15s ease;
        }
.cutlist-root .plano-pieza:hover {
            background: #bfdbfe;
            outline: 2px solid #60a5fa;
            outline-offset: -2px;
        }
.cutlist-root .plano-pieza.seleccionada {
            z-index: 5;
            background: #fef3c7;
            border: 2px solid #d97706;
            outline: 2px solid #f59e0b;
            box-shadow: 0 0 0 2px rgba(245, 158, 11, .18);
        }
.cutlist-root .resultado-pieza {
            cursor: pointer;
            transition: background .15s ease;
        }
.cutlist-root .resultado-pieza:hover {
            background: #eff6ff;
        }
.cutlist-root .resultado-pieza.seleccionada {
            background: #fffbeb;
            box-shadow: inset 4px 0 0 #d97706;
        }
.cutlist-root .plano-cotas {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 8;
            overflow: visible;
            pointer-events: none;
        }
.cutlist-root .plano-cotas-linea {
            stroke: #ef2929;
            stroke-width: 2.2;
            fill: none;
            vector-effect: non-scaling-stroke;
        }
.cutlist-root .plano-cotas-texto {
            fill: #ef2929;
            font-size: 25px;
            font-weight: 700;
            text-anchor: middle;
            paint-order: stroke;
            stroke: #ffffff;
            stroke-width: 5px;
            stroke-linejoin: round;
        }
.cutlist-root .plano-cotas-hover {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 50;
            overflow: visible;
            pointer-events: none;
            display: block;
        }
.cutlist-root .plano-cotas-hover-linea {
            stroke: #ef2929;
            stroke-width: 0.65;
            fill: none;
            vector-effect: non-scaling-stroke;
        }
.cutlist-root .plano-cotas-hover-texto {
            fill: #ef2929;
            font-size: 3.8px;
            font-weight: 700;
            text-anchor: middle;
            dominant-baseline: middle;
            paint-order: stroke;
            stroke: #ffffff;
            stroke-width: 0.9px;
            stroke-linejoin: round;
        }
.cutlist-root .plano-seleccion-detalle {
            margin-top: 12px;
            padding: 12px 14px;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            background: #eff6ff;
            color: #1e3a8a;
            font-size: 13px;
        }
.cutlist-root .plano-seleccion-detalle strong {
            color: #1e40af;
        }
.cutlist-root .plano-seleccion-detalle.vacio {
            color: #64748b;
            background: #f8fafc;
            border-color: #e2e8f0;
        }
.cutlist-root .plano-pieza-nombre {
            font-size: 12px;
            font-weight: 700;
            color: #1e3a8a;

            max-width: 100%;

            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
.cutlist-root .plano-pieza-medida {
            font-size: 10px;
            color: #334155;

            white-space: nowrap;
        }
.cutlist-root .plano-pieza-rotada {
            position: absolute;

            top: 3px;
            right: 5px;

            font-size: 13px;
            font-weight: 700;
        }
.cutlist-root .plano-medidas {
            text-align: center;

            margin-top: 8px;

            font-size: 12px;
            color: #64748b;
        }
.cutlist-root .cutlist-measure-cell { min-width: 140px; white-space: nowrap; }
.cutlist-root .cutlist-measure-cell small { display: block; color: #64748b; margin-top: 4px; }
.cutlist-root .cutlist-weight-fields { display: flex; flex-wrap: wrap; gap: 6px; align-items: center; }
.cutlist-root .cutlist-weight-fields input { width: 90px; }
.cutlist-root .cutlist-weight-fields select { width: 115px; }
.cutlist-root .cutlist-weight-fields input, .cutlist-root .cutlist-weight-fields select {
            min-height: 36px; padding: 6px; border: 1px solid #cbd5e1; border-radius: 6px; background: white;
        }
.cutlist-root .cutlist-material-notice { margin: 12px 0; padding: 14px; border: 1px solid #cbd5e1; border-radius: 10px; background: #f8fafc; }
.cutlist-root .cutlist-material-notice h3 { margin: 0 0 8px; }
.cutlist-root .cutlist-material-notice p { margin: 6px 0; }
.cutlist-root .cutlist-material-warning { border-color: #f59e0b; background: #fffbeb; }
.cutlist-root .cutlist-carousel { margin-top: 18px; border-radius: 10px; }
.cutlist-root .cutlist-carousel:focus-visible { outline: 3px solid #2563eb; outline-offset: 4px; }
.cutlist-root .cutlist-carousel-controls { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; padding: 12px; margin-bottom: 14px; background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 10px; }
.cutlist-root .cutlist-carousel-controls button, .cutlist-root .cutlist-carousel-controls select { min-height: 44px; padding: 8px 12px; border: 1px solid #94a3b8; border-radius: 7px; background: white; color: #1e293b; font: inherit; }
.cutlist-root .cutlist-carousel-controls button { cursor: pointer; }
.cutlist-root .cutlist-carousel-controls button:disabled { opacity: .45; cursor: default; }
.cutlist-root .cutlist-carousel-controls button:focus-visible, .cutlist-root .cutlist-carousel-controls select:focus-visible { outline: 3px solid #2563eb; outline-offset: 2px; }
.cutlist-root .cutlist-carousel-status { font-weight: 700; min-width: 105px; }
.cutlist-root .cutlist-carousel-picker { display: flex; align-items: center; gap: 8px; }
.cutlist-root .cutlist-carousel-hint { margin: 0 0 12px; color: #64748b; font-size: 12px; }
.cutlist-root .cutlist-carousel .resultado-hoja[hidden] { display: none !important; }
@media (max-width: 600px) {.cutlist-root .cutlist-carousel-controls { gap: 8px; }
.cutlist-root .cutlist-carousel-status { flex: 1; text-align: center; min-width: 95px; }
.cutlist-root .cutlist-carousel-picker { flex: 1 1 auto; }
.cutlist-root .cutlist-carousel-picker select { flex: 1; min-width: 0; }
.cutlist-root .cutlist-carousel-toggle { flex: 1 1 auto; }}
@media print {.cutlist-root .cutlist-carousel-controls, .cutlist-root .cutlist-carousel-hint { display: none !important; }
.cutlist-root .cutlist-carousel .resultado-hoja[hidden] { display: block !important; }
.cutlist-root .cutlist-carousel .resultado-hoja { break-inside: avoid; }}
.cutlist-root .cutlist-material-actions { display: flex; flex-wrap: wrap; gap: 7px; margin-top: 8px; }
.cutlist-root .cutlist-material-action { padding: 5px 0; background: transparent; color: #1d4ed8; font-size: 12px; }
.cutlist-root .cutlist-material-action:hover { text-decoration: underline; }
.cutlist-root .cutlist-material-editor { padding: 10px; margin-top: 8px; border: 1px solid #bfdbfe; border-radius: 8px; background: #eff6ff; }
.cutlist-root .cutlist-material-editor[hidden] { display: none !important; }
.cutlist-root .cutlist-material-editor label { display: block; margin-bottom: 6px; }
.cutlist-root .cutlist-material-editor button { padding: 7px 10px; font-size: 12px; }
.cutlist-root #mensajeEditorMaterialHoja { font-size: 12px; margin-top: 7px; }
.cutlist-root { height: 100dvh; display: flex; flex-direction: column; overflow: hidden; }
.cutlist-root .topbar { height: 48px; min-height: 48px; padding: 0 20px; flex-shrink: 0; }
.cutlist-root .container { max-width: none; width: 100%; padding: 14px 18px; flex: 1; min-height: 0; display: flex; flex-direction: column; }
.cutlist-root .page-header { margin-bottom: 12px; flex-shrink: 0; gap: 12px; }
.cutlist-root .page-header h1 { font-size: 23px; }
.cutlist-root .page-header p { margin-top: 3px; font-size: 12px; }
.cutlist-root .page-header .btn-secondary { padding: 8px 12px; font-size: 12px; }
.cutlist-root .cutlist-workspace { display: grid; grid-template-columns: minmax(300px, 30%) minmax(0, 1fr); gap: 16px; flex: 1; min-height: 0; }
.cutlist-root #cutlist-config-panel { min-width: 0; min-height: 0; display: flex; flex-direction: column; border: 1px solid #dbe3ee; background: #f8fafc; border-radius: 12px; overflow: hidden; }
.cutlist-root .cutlist-config-scroll { min-height: 0; flex: 1; overflow: auto; padding: 10px; overscroll-behavior: contain; }
.cutlist-root #cutlist-config-panel .card { margin-bottom: 10px; }
.cutlist-root #cutlist-config-panel .card-header { padding: 10px; gap: 6px; align-items: flex-start; }
.cutlist-root #cutlist-config-panel .card-title { font-size: 14px; }
.cutlist-root #cutlist-config-panel .card-subtitle { font-size: 11px; line-height: 1.4; }
.cutlist-root #cutlist-config-panel .btn-add { font-size: 11px; padding: 7px; white-space: nowrap; }
.cutlist-root .cutlist-section-toggle { border: 1px solid #cbd5e1; background: #fff; border-radius: 6px; min-width: 32px; min-height: 32px; padding: 4px; color: #334155; flex-shrink: 0; }
.cutlist-root .cutlist-section-content[hidden] { display: none !important; }
.cutlist-root #cutlist-config-panel .table-wrapper { overflow: visible; }
.cutlist-root #cutlist-config-panel table { min-width: 0 !important; width: 100%; display: block; table-layout: auto; }
.cutlist-root #cutlist-config-panel thead { display: none; }
.cutlist-root #cutlist-config-panel tbody { display: block; }
.cutlist-root #cutlist-config-panel tbody tr { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); gap: 8px; padding: 10px; border-bottom: 1px solid #e2e8f0; }
.cutlist-root #cutlist-config-panel tbody td { display: block; border: 0; padding: 0; min-width: 0; font-size: 12px; white-space: normal; overflow-wrap: anywhere; }
.cutlist-root #cutlist-config-panel tbody td::before { content: attr(data-label); display: block; color: #64748b; font-size: 10px; margin-bottom: 4px; font-weight: 600; text-transform: uppercase; }
.cutlist-root #cutlist-config-panel tbody td:last-child { grid-column: 1 / -1; text-align: right; }
.cutlist-root #cutlist-config-panel tbody td:last-child::before { display: none; }
.cutlist-root #cutlist-config-panel tbody td[colspan] { grid-column: 1 / -1; }
.cutlist-root #cutlist-config-panel tbody td[colspan]::before { display: none; }
.cutlist-root #cutlist-config-panel .cutlist-measure-cell { min-width: 0; }
.cutlist-root #cutlist-config-panel .cutlist-weight-fields { gap: 4px; }
.cutlist-root #cutlist-config-panel .cutlist-weight-fields input, .cutlist-root #cutlist-config-panel .cutlist-weight-fields select { width: 100%; max-width: 100%; font-size: 12px; }
.cutlist-root #cutlist-config-panel td input:not([type="checkbox"]), .cutlist-root #cutlist-config-panel td select { max-width: 100%; }
.cutlist-root #cutlist-config-panel .optimization-options { display: grid; grid-template-columns: 1fr; padding: 10px; gap: 8px; }
.cutlist-root #cutlist-config-panel .option { padding: 10px; min-width: 0; }
.cutlist-root #cutlist-config-panel .optimize-area { margin: 0; padding: 10px; border-top: 1px solid #dbe3ee; background: #fff; flex-shrink: 0; }
.cutlist-root #cutlist-config-panel #btnOptimizar { width: 100%; min-height: 44px; padding: 10px; }
.cutlist-root #cutlist-results-panel { min-width: 0; min-height: 0; margin-bottom: 0; overflow: auto; overscroll-behavior: contain; }
.cutlist-root #cutlist-results-panel > .card-header { padding: 12px 16px; }
.cutlist-root #cutlist-results-panel .cutlist-carousel { margin-top: 12px; }
.cutlist-root #cutlist-results-panel .resultado-hoja { margin-left: 10px; margin-right: 10px; }
.cutlist-root #cutlist-results-panel .cutlist-material-notice { padding: 10px; margin: 8px 0; font-size: 12px; }
.cutlist-root #cutlist-results-panel .resultado-hoja-header { padding: 12px; }
.cutlist-root .cutlist-mobile-tabs { display: none; }
@media (max-width: 900px) {.cutlist-root .container { padding: 10px; }
.cutlist-root .page-header { align-items: flex-start; margin-bottom: 10px; }
.cutlist-root .page-header h1 { font-size: 19px; }
.cutlist-root .page-header p { font-size: 11px; }
.cutlist-root .page-header .options { gap: 5px; flex-wrap: wrap; }
.cutlist-root .page-header .btn-secondary { font-size: 11px; padding: 6px 8px; }
.cutlist-root .cutlist-mobile-tabs { display: grid; grid-template-columns: 1fr 1fr; gap: 6px; margin-bottom: 10px; flex-shrink: 0; }
.cutlist-root .cutlist-mobile-tabs button { min-height: 44px; padding: 8px; border: 1px solid #cbd5e1; background: #fff; color: #334155; }
.cutlist-root .cutlist-mobile-tabs button[aria-selected="true"] { background: #2563eb; color: #fff; border-color: #2563eb; }
.cutlist-root .cutlist-workspace { display: block; }
.cutlist-root #cutlist-config-panel, .cutlist-root #cutlist-results-panel { height: 100%; }
.cutlist-root .cutlist-workspace[data-active-panel="configuration"] #cutlist-results-panel, .cutlist-root .cutlist-workspace[data-active-panel="results"] #cutlist-config-panel { display: none; }
.cutlist-root #cutlist-config-panel .card-title { font-size: 15px; }
.cutlist-root #cutlist-results-panel .resultado-hoja { margin-left: 0; margin-right: 0; }}
@media print {.cutlist-root, .cutlist-root .container, .cutlist-root .cutlist-workspace, .cutlist-root #cutlist-results-panel { display: block !important; height: auto !important; max-height: none !important; overflow: visible !important; }
.cutlist-root .topbar, .cutlist-root .page-header, .cutlist-root #cutlist-config-panel, .cutlist-root .cutlist-mobile-tabs { display: none !important; }
.cutlist-root #cutlist-results-panel { width: 100% !important; }}
.cutlist-root .plano-hoja { min-width: 0; }
.cutlist-root .plano-hoja-toolbar { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; justify-content: space-between; margin-bottom: 10px; }
.cutlist-root .plano-hoja-toolbar .plano-hoja-titulo { margin: 0; }
.cutlist-root .cutlist-plan-actions { display: flex; gap: 5px; align-items: center; flex-wrap: wrap; }
.cutlist-root .cutlist-plan-actions button { background: #fff; color: #334155; padding: 7px 9px; font-size: 12px; border: 1px solid #cbd5e1; border-radius: 6px; min-height: 34px; }
.cutlist-root .cutlist-plan-actions button:focus-visible { outline: 2px solid #2563eb; outline-offset: 2px; }
.cutlist-root .cutlist-zoom-label { color: #475569; font-size: 12px; min-width: 43px; text-align: center; }
.cutlist-root .plano-contenedor { overflow: auto; overscroll-behavior: contain; }
.cutlist-root .plano-acotado { width: var(--cutlist-plan-width, 1040px); max-width: none; }
.cutlist-root .plano-hoja.cutlist-plan-expanded { position: fixed; inset: 12px; z-index: 3000; margin: 0; padding: 16px; overflow: auto; background: white; border: 1px solid #94a3b8; border-radius: 12px; box-shadow: 0 0 0 100vmax rgba(15,23,42,.78); }
.cutlist-root .plano-hoja.cutlist-plan-expanded .plano-contenedor { max-height: none; }
body.cutlist-plan-open { overflow: hidden !important; }
@media (max-width: 600px) {.cutlist-root .plano-hoja.cutlist-plan-expanded { inset: 4px; padding: 8px; }
.cutlist-root .cutlist-plan-actions button { padding: 6px; }}
@media print {.cutlist-root .cutlist-plan-actions { display: none !important; }
.cutlist-root .plano-hoja.cutlist-plan-expanded { position: static; box-shadow: none; border: 0; overflow: visible; }
.cutlist-root .plano-acotado { width: 100% !important; }}
.cutlist-root #cutlist-config-panel .cutlist-compact-enabled tbody tr {
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 6px 10px;
            padding: 9px 10px;
            align-items: start;
        }
.cutlist-root #cutlist-config-panel .cutlist-compact-enabled tbody td {
            font-size: 12px;
            line-height: 1.3;
            min-width: 0;
        }
.cutlist-root #cutlist-config-panel .cutlist-compact-enabled tbody td::before {
            font-size: 9px;
            margin-bottom: 2px;
        }
.cutlist-root #cutlist-config-panel .cutlist-compact-enabled tbody tr:not(.cutlist-row-expanded) > td:nth-child(n/**/+5):not(:last-child) {
            display: none;
        }
.cutlist-root #cutlist-config-panel .cutlist-compact-enabled tbody td:last-child {
            display: flex;
            grid-column: 1 / -1;
            justify-content: flex-end;
            align-items: center;
            gap: 6px;
            padding-top: 1px;
        }
.cutlist-root #cutlist-config-panel .cutlist-row-detail-toggle {
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #bfdbfe;
            border-radius: 6px;
            padding: 5px 9px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
            min-height: 30px;
        }
.cutlist-root #cutlist-config-panel .cutlist-row-detail-toggle:hover { background: #dbeafe; }
.cutlist-root #cutlist-config-panel .cutlist-row-detail-toggle:focus-visible { outline: 2px solid #2563eb; outline-offset: 2px; }
.cutlist-root #cutlist-config-panel .cutlist-compact-enabled tbody tr.cutlist-row-expanded { background: #f8fafc; }
.cutlist-root #cutlist-config-panel .cutlist-compact-enabled tbody tr.cutlist-row-expanded > td:nth-child(n/**/+5):not(:last-child) {
            display: block;
        }
.cutlist-root #cutlist-config-panel .cutlist-compact-enabled .cutlist-weight-fields input, .cutlist-root #cutlist-config-panel .cutlist-compact-enabled .cutlist-weight-fields select { min-width: 0; }
.cutlist-root .cutlist-project-bar { display: flex; flex-wrap: wrap; gap: 8px 14px; align-items: end; margin-bottom: 10px; flex-shrink: 0; font-size: 12px; }
.cutlist-root .cutlist-project-bar label { display: grid; gap: 3px; flex: 1 1 180px; }
.cutlist-root .cutlist-project-bar input { min-height: 34px; border: 1px solid #cbd5e1; border-radius: 6px; padding: 6px 8px; width: 100%; }
.cutlist-root #cutlist-project-state { display: block; color: #475569; margin-top: 4px; }
.cutlist-root #cutlist-project-message { flex-basis: 100%; color: #b91c1c; margin: 0; }
.cutlist-root #cutlist-project-message:empty { display: none; }
.cutlist-root .cutlist-project-dialog { margin: auto; padding: 20px; border: 1px solid #cbd5e1; border-radius: 10px; max-width: min(550px,95vw); width: 100%; }
.cutlist-root .cutlist-project-dialog::backdrop { background: #0f172a99; }
.cutlist-root .cutlist-project-dialog select { display: block; width: 100%; margin: 12px 0; min-height: 44px; }
.cutlist-root .cutlist-project-dialog-actions { display: flex; flex-wrap: wrap; gap: 8px; justify-content: end; margin-top: 14px; }
.cutlist-root .cutlist-project-dialog button { min-height: 40px; padding: 8px 12px; border: 1px solid #94a3b8; border-radius: 6px; background: #fff; color: #1e293b; }
.cutlist-root #cutlist-project-conflict-copy { padding: 8px; border: 1px solid #f59e0b; border-radius: 5px; background: #fffbeb; }
@media print {.cutlist-root .cutlist-project-bar, .cutlist-root .cutlist-project-dialog { display: none !important; }}
/* CutList checkbox controls: override conflicting application form styles. */
.cutlist-root .option label.check {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 0;
    cursor: pointer;
}
.cutlist-root .option input[type="checkbox"] {
    -webkit-appearance: checkbox;
    appearance: auto;
    width: 16px;
    height: 16px;
    min-width: 16px;
    padding: 0;
    margin: 0;
    border: initial;
    background: initial;
    accent-color: #2563eb;
    cursor: pointer;
}
/* RIJAYA embedding: keep the entire CutList in the app content area. */
.cutlist-root { margin: 0; padding: 0; height: calc(100dvh - 20px); min-height: 440px; width: 100%; min-width: 0; background: #f4f6f8; color: #1f2937; isolation: isolate; }
.cutlist-root > .container { width: 100%; min-width: 0; }
@media (max-width: 900px) { .cutlist-root {height: calc(100dvh - 12px); min-height: 360px;} }
@media print { .cutlist-root {height:auto !important; min-height:0 !important; overflow:visible !important;} }


/* CL-S4 escritorio: refinamiento visual sin alterar la distribución 30/70. */
@media (min-width: 901px) {
    .cutlist-root .cutlist-workspace { grid-template-columns: minmax(300px, 30%) minmax(0, 1fr); gap: 12px; }
    .cutlist-root .container { padding: 12px 15px; }
    .cutlist-root .page-header { margin-bottom: 8px; }
    .cutlist-root .cutlist-project-bar { margin-bottom: 8px; padding: 9px 11px; background: #fff; border: 1px solid #dbe3ee; border-radius: 10px; align-items: center; }
    .cutlist-root .cutlist-project-bar label { gap: 5px; }
    .cutlist-root .cutlist-project-bar input { background: #fbfdff; }
    .cutlist-root .page-header .options { flex-wrap: wrap; justify-content: flex-end; }
    .cutlist-root #cutlist-project-save { background: #2563eb; color: #fff; border-color: #2563eb; }
    .cutlist-root #cutlist-project-save:hover { background: #1d4ed8; }
    .cutlist-root #cutlist-config-panel .cutlist-config-scroll { padding: 8px; }
    .cutlist-root #cutlist-config-panel .card { margin-bottom: 8px; border-radius: 9px; }
    .cutlist-root #cutlist-config-panel .card-header { padding: 9px 10px; align-items: center; }
    .cutlist-root #cutlist-config-panel .cutlist-compact-enabled tbody tr { gap: 4px 9px; padding: 7px 9px; }
    .cutlist-root #cutlist-config-panel .cutlist-compact-enabled tbody td { font-size: 12px; }
    .cutlist-root #cutlist-config-panel .cutlist-compact-enabled tbody td::before { font-size: 9px; margin-bottom: 1px; }
    .cutlist-root #cutlist-config-panel .cutlist-compact-enabled tbody td:last-child { padding: 0; }
    .cutlist-root #cutlist-config-panel .cutlist-compact-enabled tbody td .material { padding: 3px 6px; font-size: 11px; line-height: 1.3; }
    .cutlist-root #cutlist-config-panel .cutlist-row-detail-toggle { min-height: 27px; padding: 4px 8px; }
    .cutlist-root #cutlist-config-panel .cutlist-compact-enabled tbody td:last-child .delete { font-size: 11px; padding: 4px 7px; }
    .cutlist-root #cutlist-results-panel > .card-header { padding: 10px 14px; position: sticky; top: 0; z-index: 3; background: #fff; }
    .cutlist-root #cutlist-results-panel .resultado-resumen { grid-template-columns: repeat(4, minmax(0, 1fr)); padding: 11px 13px; gap: 9px; }
    .cutlist-root #cutlist-results-panel .resultado-indicador { padding: 11px 7px; background: #fff; border-color: #dbe3ee; }
    .cutlist-root #cutlist-results-panel .resultado-valor { font-size: clamp(17px, 1.7vw, 24px); }
    .cutlist-root #cutlist-results-panel .resultado-label { font-size: 11px; }
    .cutlist-root #cutlist-results-panel .cutlist-carousel-controls { padding: 7px 9px; gap: 7px; margin-bottom: 7px; }
    .cutlist-root #cutlist-results-panel .cutlist-carousel-controls button,
    .cutlist-root #cutlist-results-panel .cutlist-carousel-controls select { min-height: 35px; padding: 5px 9px; font-size: 12px; }
    .cutlist-root #cutlist-results-panel .cutlist-carousel-hint { margin-bottom: 7px; font-size: 11px; }
    .cutlist-root #cutlist-results-panel .resultado-hoja { margin-bottom: 12px; }
    .cutlist-root #cutlist-results-panel .resultado-hoja-datos { gap: 12px; flex-wrap: wrap; padding: 9px 12px; font-size: 11px; }
    .cutlist-root #cutlist-results-panel .plano-hoja { padding: 12px; }
    .cutlist-root #cutlist-results-panel .resultado-piezas { padding: 10px 12px; }
    .cutlist-root #cutlist-results-panel .resultado-pieza { grid-template-columns: minmax(0,1fr) 155px 120px 22px; padding: 7px 9px; font-size: 12px; }
}
/* Resumen de materiales posterior a las métricas, plegable cuando no hay faltantes. */
.cutlist-root .cutlist-material-details { margin: 0 13px 10px; border: 1px solid #dbe3ee; border-radius: 9px; background: #fff; overflow: hidden; }
.cutlist-root .cutlist-material-details > summary { cursor: pointer; padding: 10px 12px; font-size: 12px; font-weight: 700; color: #334155; background: #f8fafc; }
.cutlist-root .cutlist-material-details > summary:focus-visible { outline: 2px solid #2563eb; outline-offset: -2px; }
.cutlist-root .cutlist-material-details .cutlist-material-notice { margin: 8px 10px; border-radius: 7px; }
@media (max-width: 1100px) and (min-width: 901px) {
    .cutlist-root #cutlist-results-panel .resultado-resumen { grid-template-columns: repeat(2, minmax(0,1fr)); }
    .cutlist-root #cutlist-results-panel .resultado-pieza { grid-template-columns: minmax(0,1fr) 110px 95px 16px; }
}
@media (max-width: 900px) { .cutlist-root .cutlist-material-details { margin: 0 8px 9px; } }
@media print { .cutlist-root .cutlist-material-details { break-inside: avoid; } .cutlist-root .cutlist-material-details > summary { display: none; } .cutlist-root .cutlist-material-details > .cutlist-material-notice { display: block !important; } }


/* CL-S4: jerarquía visual de la navegación de hojas y herramientas del plano. */
.cutlist-root #cutlist-results-panel .cutlist-navigation-v2 {
    display: grid;
    grid-template-columns: minmax(125px,1fr) auto minmax(190px,1fr);
    align-items: center;
    gap: 12px;
    margin: 12px 12px 8px;
    padding: 9px 12px;
    background: #f8fafc;
    border: 1px solid #dbe3ee;
    border-radius: 10px;
}
.cutlist-root .cutlist-navigation-title {
    font-size: 12px;
    font-weight: 700;
    color: #334155;
    letter-spacing: .1px;
}
.cutlist-root .cutlist-navigation-main,
.cutlist-root .cutlist-navigation-tools {
    display: flex;
    align-items: center;
    gap: 7px;
    min-width: 0;
}
.cutlist-root .cutlist-navigation-main { justify-content: center; }
.cutlist-root .cutlist-navigation-tools { justify-content: flex-end; }
.cutlist-root #cutlist-results-panel .cutlist-navigation-main .cutlist-carousel-prev,
.cutlist-root #cutlist-results-panel .cutlist-navigation-main .cutlist-carousel-next {
    display: inline-grid;
    place-items: center;
    flex: 0 0 34px;
    width: 34px;
    height: 34px;
    min-height: 34px;
    padding: 0;
    font-size: 23px;
    line-height: 1;
    background: #fff;
    color: #1e40af;
    border: 1px solid #bfdbfe;
}
.cutlist-root #cutlist-results-panel .cutlist-navigation-main button:not(:disabled):hover { background: #eff6ff; }
.cutlist-root .cutlist-navigation-main .cutlist-carousel-status {
    min-width: 94px;
    padding: 0 5px;
    text-align: center;
    font-size: 12px;
    color: #0f172a;
    font-weight: 700;
    white-space: nowrap;
}
.cutlist-root .cutlist-navigation-tools .cutlist-carousel-picker {
    display: flex;
    gap: 6px;
    align-items: center;
    white-space: nowrap;
    font-size: 12px;
    color: #475569;
}
.cutlist-root #cutlist-results-panel .cutlist-navigation-tools select {
    width: auto;
    min-width: 96px;
    height: 34px;
    min-height: 34px;
    background: #fff;
}
.cutlist-root #cutlist-results-panel .cutlist-navigation-tools .cutlist-carousel-toggle {
    height: 34px;
    min-height: 34px;
    padding: 5px 10px;
    white-space: nowrap;
    color: #1d4ed8;
    background: #fff;
    border-color: #bfdbfe;
}
.cutlist-root #cutlist-results-panel .cutlist-carousel-hint {
    margin: 0 14px 8px;
    color: #64748b;
    font-size: 10px;
    line-height: 1.4;
}
.cutlist-root #cutlist-results-panel .plano-hoja-toolbar {
    padding-bottom: 8px;
    margin-bottom: 10px;
    border-bottom: 1px solid #eef2f7;
    gap: 10px;
}
.cutlist-root #cutlist-results-panel .cutlist-plan-actions {
    gap: 4px;
    padding: 3px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: #f8fafc;
}
.cutlist-root #cutlist-results-panel .cutlist-plan-actions button {
    min-height: 30px;
    padding: 5px 8px;
    background: #fff;
}
.cutlist-root #cutlist-results-panel .cutlist-zoom-label { padding: 0 4px; }
@media (max-width: 1280px) and (min-width: 901px) {
    .cutlist-root #cutlist-results-panel .cutlist-navigation-v2 { grid-template-columns: auto 1fr; }
    .cutlist-root .cutlist-navigation-title { display: none; }
    .cutlist-root .cutlist-navigation-main { justify-content: flex-start; }
}
@media (max-width: 650px) {
    .cutlist-root #cutlist-results-panel .cutlist-navigation-v2 {
        grid-template-columns: minmax(0, 1fr);
        gap: 8px;
        margin: 8px;
        padding: 8px;
    }
    .cutlist-root .cutlist-navigation-title { display: none; }
    .cutlist-root .cutlist-navigation-main,
    .cutlist-root .cutlist-navigation-tools { justify-content: center; flex-wrap: wrap; }
    .cutlist-root #cutlist-results-panel .cutlist-carousel-hint { display: none; }
    .cutlist-root #cutlist-results-panel .plano-hoja-toolbar { align-items: flex-start; }
}
@media print {
    .cutlist-root #cutlist-results-panel .cutlist-navigation-v2,
    .cutlist-root #cutlist-results-panel .cutlist-carousel-hint { display: none !important; }
}


/* CL-S4: tablas de piezas y hojas al estilo de listas de taller.
   Solo para escritorio: en móvil siguen las tarjetas accesibles existentes.
   Se mantienen todas las celdas editables y botones originales. */
@media screen and (min-width: 901px) {
    .cutlist-root #cutlist-config-panel #cutlist-pieces .table-wrapper,
    .cutlist-root #cutlist-config-panel #cutlist-sheets .table-wrapper {
        overflow-x: auto;
        overflow-y: hidden;
        max-width: 100%;
        scrollbar-width: thin;
        scrollbar-color: #a9b9ce #f2f6fa;
        border-top: 1px solid #dbe3ee;
    }
    .cutlist-root #cutlist-config-panel #cutlist-pieces table,
    .cutlist-root #cutlist-config-panel #cutlist-sheets table {
        display: table;
        width: 100%;
        min-width: 910px !important;
        border-collapse: separate;
        border-spacing: 0;
        table-layout: fixed;
        background: #fff;
    }
    .cutlist-root #cutlist-config-panel #cutlist-pieces thead,
    .cutlist-root #cutlist-config-panel #cutlist-sheets thead { display: table-header-group; }
    .cutlist-root #cutlist-config-panel #cutlist-pieces tbody,
    .cutlist-root #cutlist-config-panel #cutlist-sheets tbody { display: table-row-group; }
    .cutlist-root #cutlist-config-panel #cutlist-pieces tbody tr,
    .cutlist-root #cutlist-config-panel #cutlist-sheets tbody tr,
    .cutlist-root #cutlist-config-panel #cutlist-pieces .cutlist-compact-enabled tbody tr,
    .cutlist-root #cutlist-config-panel #cutlist-sheets .cutlist-compact-enabled tbody tr {
        display: table-row;
        background: #fff;
    }
    .cutlist-root #cutlist-config-panel #cutlist-pieces tbody tr:nth-child(even),
    .cutlist-root #cutlist-config-panel #cutlist-sheets tbody tr:nth-child(even) { background: #f8fafc; }
    .cutlist-root #cutlist-config-panel #cutlist-pieces tbody tr:hover,
    .cutlist-root #cutlist-config-panel #cutlist-sheets tbody tr:hover { background: #eff6ff; }
    .cutlist-root #cutlist-config-panel #cutlist-pieces th,
    .cutlist-root #cutlist-config-panel #cutlist-sheets th {
        display: table-cell;
        padding: 9px 8px;
        text-transform: none;
        letter-spacing: normal;
        font-size: 11px;
        font-weight: 700;
        color: #334155;
        background: #e9f0f7;
        border-bottom: 1px solid #cbd5e1;
        border-right: 1px solid #dbe3ee;
        white-space: nowrap;
        vertical-align: middle;
    }
    .cutlist-root #cutlist-config-panel #cutlist-pieces tbody td,
    .cutlist-root #cutlist-config-panel #cutlist-sheets tbody td,
    .cutlist-root #cutlist-config-panel #cutlist-pieces .cutlist-compact-enabled tbody td,
    .cutlist-root #cutlist-config-panel #cutlist-sheets .cutlist-compact-enabled tbody td {
        display: table-cell !important;
        grid-column: auto;
        padding: 7px 8px;
        border: 0;
        border-right: 1px solid #e2e8f0;
        border-bottom: 1px solid #e2e8f0;
        text-align: left;
        font-size: 11px;
        line-height: 1.4;
        vertical-align: middle;
        overflow-wrap: normal;
        white-space: nowrap;
    }
    .cutlist-root #cutlist-config-panel #cutlist-pieces tbody td::before,
    .cutlist-root #cutlist-config-panel #cutlist-sheets tbody td::before,
    .cutlist-root #cutlist-config-panel #cutlist-pieces .cutlist-compact-enabled tbody td::before,
    .cutlist-root #cutlist-config-panel #cutlist-sheets .cutlist-compact-enabled tbody td::before { display: none !important; }
    /* Un usuario puede acceder a cualquier dato y editarlo: no ocultar columnas 5+. */
    .cutlist-root #cutlist-config-panel #cutlist-pieces .cutlist-compact-enabled tbody tr:not(.cutlist-row-expanded) > td:nth-child(n+5):not(:last-child),
    .cutlist-root #cutlist-config-panel #cutlist-sheets .cutlist-compact-enabled tbody tr:not(.cutlist-row-expanded) > td:nth-child(n+5):not(:last-child) { display: table-cell !important; }
    .cutlist-root #cutlist-config-panel #cutlist-pieces tbody td:last-child,
    .cutlist-root #cutlist-config-panel #cutlist-sheets tbody td:last-child,
    .cutlist-root #cutlist-config-panel #cutlist-pieces .cutlist-compact-enabled tbody td:last-child,
    .cutlist-root #cutlist-config-panel #cutlist-sheets .cutlist-compact-enabled tbody td:last-child {
        display: table-cell !important;
        grid-column: auto;
        text-align: center;
        padding: 5px 8px;
        white-space: nowrap;
    }
    .cutlist-root #cutlist-config-panel #cutlist-pieces .cutlist-row-detail-toggle,
    .cutlist-root #cutlist-config-panel #cutlist-sheets .cutlist-row-detail-toggle { display: none !important; }
    .cutlist-root #cutlist-config-panel #cutlist-pieces .material,
    .cutlist-root #cutlist-config-panel #cutlist-sheets .material {
        max-width: 200px;
        padding: 4px 6px;
        overflow: hidden;
        text-overflow: ellipsis;
        vertical-align: middle;
        white-space: nowrap;
        font-size: 11px;
    }
    .cutlist-root #cutlist-config-panel #cutlist-pieces .pieza-editable,
    .cutlist-root #cutlist-config-panel #cutlist-sheets .hoja-editable { cursor: text; }
    .cutlist-root #cutlist-config-panel #cutlist-pieces .pieza-editable:focus-within,
    .cutlist-root #cutlist-config-panel #cutlist-sheets .hoja-editable:focus-within { background: #dbeafe; }
    .cutlist-root #cutlist-config-panel #cutlist-pieces td input:not([type=checkbox]),
    .cutlist-root #cutlist-config-panel #cutlist-sheets td input:not([type=checkbox]),
    .cutlist-root #cutlist-config-panel #cutlist-pieces td select,
    .cutlist-root #cutlist-config-panel #cutlist-sheets td select { min-width: 80px; max-width: 190px; }
    .cutlist-root #cutlist-config-panel #cutlist-pieces .pieza-check { width: 16px; height: 16px; }
    .cutlist-root #cutlist-config-panel #cutlist-pieces td .delete,
    .cutlist-root #cutlist-config-panel #cutlist-sheets td .delete { padding: 4px 6px; font-size: 11px; }
    .cutlist-root #cutlist-config-panel #cutlist-pieces th:nth-child(1),
    .cutlist-root #cutlist-config-panel #cutlist-sheets th:nth-child(1) { width: 92px; }
    .cutlist-root #cutlist-config-panel #cutlist-pieces th:nth-child(2),
    .cutlist-root #cutlist-config-panel #cutlist-sheets th:nth-child(2) { width: 92px; }
    .cutlist-root #cutlist-config-panel #cutlist-pieces th:nth-child(3),
    .cutlist-root #cutlist-config-panel #cutlist-sheets th:nth-child(3) { width: 70px; }
    .cutlist-root #cutlist-config-panel #cutlist-pieces th:nth-child(4),
    .cutlist-root #cutlist-config-panel #cutlist-sheets th:nth-child(4) { width: 200px; }
    .cutlist-root #cutlist-config-panel #cutlist-pieces th:nth-child(5),
    .cutlist-root #cutlist-config-panel #cutlist-sheets th:nth-child(5) { width: 110px; }
    .cutlist-root #cutlist-config-panel #cutlist-pieces th:last-child,
    .cutlist-root #cutlist-config-panel #cutlist-sheets th:last-child { width: 80px; }
    .cutlist-root #cutlist-config-panel .cutlist-measure-cell { min-width: 100px; }
    .cutlist-root #cutlist-config-panel .cutlist-measure-cell small { margin-top: 1px; }
    .cutlist-root #cutlist-config-panel .cutlist-weight-fields { min-width: 100px; }
    .cutlist-root #cutlist-config-panel .cutlist-weight-fields input,
    .cutlist-root #cutlist-config-panel .cutlist-weight-fields select { width: 92px; }
}


/* CL-S4 FIX: encabezados legibles y alineados aun con columnas opcionales ocultas.
   Mantener el desplazamiento horizontal SOLO en la tabla. */
@media screen and (min-width: 901px) {
    .cutlist-root #cutlist-config-panel #cutlist-pieces .table-wrapper,
    .cutlist-root #cutlist-config-panel #cutlist-sheets .table-wrapper {
        position: relative;
        overflow-x: auto;
        overflow-y: auto;
        max-height: min(310px, 45vh);
        isolation: isolate;
    }
    .cutlist-root #cutlist-config-panel #cutlist-pieces table,
    .cutlist-root #cutlist-config-panel #cutlist-sheets table {
        display: table;
        width: max-content;
        min-width: 100% !important;
        table-layout: auto;
        border-collapse: separate;
        border-spacing: 0;
    }
    .cutlist-root #cutlist-config-panel #cutlist-pieces table thead,
    .cutlist-root #cutlist-config-panel #cutlist-sheets table thead {
        display: table-header-group !important;
        visibility: visible !important;
    }
    .cutlist-root #cutlist-config-panel #cutlist-pieces table thead tr,
    .cutlist-root #cutlist-config-panel #cutlist-sheets table thead tr {
        display: table-row !important;
    }
    .cutlist-root #cutlist-config-panel #cutlist-pieces table thead th:not(.cutlist-column-hidden),
    .cutlist-root #cutlist-config-panel #cutlist-sheets table thead th:not(.cutlist-column-hidden) {
        display: table-cell !important;
        position: sticky;
        top: 0;
        z-index: 4;
        visibility: visible;
        opacity: 1;
        height: 35px;
        min-width: 65px;
        padding: 8px 9px;
        background: #dce8f4 !important;
        color: #22344c !important;
        font-size: 11px;
        line-height: 1.3;
        white-space: nowrap;
        border-bottom: 2px solid #94acc8;
    }
    .cutlist-root #cutlist-config-panel #cutlist-pieces table tbody td:not(.cutlist-column-hidden),
    .cutlist-root #cutlist-config-panel #cutlist-sheets table tbody td:not(.cutlist-column-hidden) {
        min-width: 65px;
    }
    .cutlist-root #cutlist-config-panel #cutlist-pieces table thead th:last-child,
    .cutlist-root #cutlist-config-panel #cutlist-sheets table thead th:last-child {
        min-width: 85px;
    }
}

    /* CL-S4: selector de columnas; sólo presentación, no cambia datos. */
    .cutlist-root #cutlist-config-panel #cutlist-pieces th.cutlist-column-hidden,
    .cutlist-root #cutlist-config-panel #cutlist-pieces td.cutlist-column-hidden,
    .cutlist-root #cutlist-config-panel #cutlist-sheets th.cutlist-column-hidden,
    .cutlist-root #cutlist-config-panel #cutlist-sheets td.cutlist-column-hidden { display: none !important; }
    .cutlist-root .cutlist-columns-control { position: relative; flex: 0 0 auto; }
    .cutlist-root .cutlist-columns-button { min-height: 32px; padding: 6px 9px; font-size: 11px; color: #334155; background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; white-space: nowrap; }
    .cutlist-root .cutlist-columns-button:hover { background: #eff6ff; border-color: #93c5fd; }
    .cutlist-root .cutlist-columns-button:focus-visible { outline: 2px solid #2563eb; outline-offset: 2px; }
    .cutlist-root .cutlist-columns-menu { position: absolute; right: 0; top: calc(100% + 5px); z-index: 60; width: 220px; max-width: min(220px, 80vw); max-height: min(380px, 65vh); overflow-y: auto; background: #fff; border: 1px solid #cbd5e1; border-radius: 9px; box-shadow: 0 12px 28px rgba(15,23,42,.18); padding: 10px; }
    .cutlist-root .cutlist-columns-menu[hidden] { display: none !important; }
    .cutlist-root .cutlist-columns-menu-title { font-size: 12px; font-weight: 700; margin: 0 0 7px; color: #0f172a; }
    .cutlist-root .cutlist-columns-menu label { display: flex; align-items: center; gap: 8px; padding: 5px 3px; font-size: 12px; color: #334155; cursor: pointer; }
    .cutlist-root .cutlist-columns-menu label input[type=checkbox] { appearance: auto; -webkit-appearance: checkbox; accent-color: #2563eb; width: 16px; height: 16px; padding: 0; margin: 0; flex-shrink: 0; cursor: pointer; }
    .cutlist-root .cutlist-columns-menu .cutlist-columns-actions { display: flex; justify-content: flex-end; margin-top: 7px; padding-top: 7px; border-top: 1px solid #e2e8f0; }
    .cutlist-root .cutlist-columns-menu .cutlist-columns-reset { font-size: 11px; color: #1d4ed8; background: transparent; padding: 5px 2px; border: 0; }


    /* CL-S4: jerarquía visual compacta por hoja. No modifica datos ni eventos. */
    .cutlist-root #cutlist-results-panel .resultado-hoja {
        border-color: #d9e3ef;
        box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
    }
    .cutlist-root #cutlist-results-panel .resultado-hoja-header {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 8px 16px;
        padding: 10px 14px;
        background: #f8fafc;
    }
    .cutlist-root #cutlist-results-panel .resultado-hoja-header > div:first-child { min-width: 0; flex: 1 1 240px; }
    .cutlist-root #cutlist-results-panel .resultado-hoja-titulo { font-size: 15px; line-height: 1.3; }
    .cutlist-root #cutlist-results-panel .resultado-hoja-subtitulo {
        margin-top: 3px;
        font-size: 11px;
        line-height: 1.45;
        overflow-wrap: anywhere;
    }
    .cutlist-root #cutlist-results-panel .resultado-hoja-aprovechamiento {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 94px;
        padding: 6px 10px;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 20px;
        line-height: 1.1;
        font-variant-numeric: tabular-nums;
    }
    .cutlist-root #cutlist-results-panel .resultado-hoja-datos {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 7px;
        align-items: stretch;
        padding: 8px 12px;
        background: white;
    }
    .cutlist-root #cutlist-results-panel .resultado-hoja-datos > div {
        min-width: 0;
        padding: 8px 9px;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        background: #f8fafc;
        color: #64748b;
        line-height: 1.35;
        font-size: 11px;
        overflow-wrap: anywhere;
    }
    .cutlist-root #cutlist-results-panel .resultado-hoja-datos strong {
        display: block;
        margin-bottom: 3px;
        font-size: 13px;
        font-variant-numeric: tabular-nums;
        color: #172554;
    }
    .cutlist-root #cutlist-results-panel .plano-hoja {
        padding: 10px 12px 12px;
    }
    .cutlist-root #cutlist-results-panel .plano-hoja-toolbar { margin-bottom: 6px; }
    .cutlist-root #cutlist-results-panel .resultado-piezas { padding: 10px 12px 12px; }
    @media (max-width: 1250px) {
        .cutlist-root #cutlist-results-panel .resultado-hoja-datos { grid-template-columns: repeat(3, minmax(0, 1fr)); }
    }
    @media (max-width: 900px) {
        .cutlist-root #cutlist-results-panel .resultado-hoja-datos { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 460px) {
        .cutlist-root #cutlist-results-panel .resultado-hoja-header { padding: 9px 10px; }
        .cutlist-root #cutlist-results-panel .resultado-hoja-aprovechamiento { font-size: 17px; min-width: 80px; }
        .cutlist-root #cutlist-results-panel .resultado-hoja-datos { padding: 7px; gap: 6px; }
        .cutlist-root #cutlist-results-panel .resultado-hoja-datos > div { padding: 7px; }
    }
    @media print {
        .cutlist-root #cutlist-results-panel .resultado-hoja-datos { grid-template-columns: repeat(5, minmax(0,1fr)); }
        .cutlist-root #cutlist-results-panel .resultado-hoja-aprovechamiento { print-color-adjust: exact; }
    }


    /* CL-S4: proyectos con una sola línea de contexto y acciones jerarquizadas. */
    .cutlist-root .cutlist-clean-header { align-items: center; gap: 16px; }
    .cutlist-root .cutlist-primary-actions { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 8px; }
    .cutlist-root .cutlist-primary-actions button { min-height: 36px; padding: 8px 13px; font-size: 12px; white-space: nowrap; }
    .cutlist-root .cutlist-primary-actions #cutlist-project-save { background: #2563eb; color: #fff; border: 1px solid #2563eb; }
    .cutlist-root .cutlist-project-summary { display: grid; grid-template-columns: minmax(170px, 1.4fr) minmax(120px, 1.3fr) auto auto; gap: 6px 18px; align-items: center; padding: 10px 13px; }
    .cutlist-root .cutlist-project-identity { min-width: 0; display: flex; flex-direction: column; gap: 3px; }
    .cutlist-root .cutlist-project-identity strong { font-size: 13px; color: #0f172a; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
    .cutlist-root #cutlist-project-owner { color: #64748b; font-size: 11px; overflow: hidden; white-space: nowrap; text-overflow: ellipsis; }
    .cutlist-root .cutlist-project-description-text { min-width: 0; font-size: 12px; color: #475569; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .cutlist-root .cutlist-project-status { white-space: nowrap; font-size: 11px; }
    .cutlist-root .cutlist-project-secondary-actions { display: flex; align-items: center; justify-content: flex-end; gap: 7px; }
    .cutlist-root .cutlist-project-secondary-actions > button { padding: 7px 10px; font-size: 11px; white-space: nowrap; }
    .cutlist-root .cutlist-project-more { position: relative; }
    .cutlist-root .cutlist-project-more > summary { list-style: none; cursor: pointer; display: inline-flex; align-items: center; min-height: 33px; border: 1px solid #cbd5e1; padding: 6px 10px; border-radius: 6px; background: #fff; color: #334155; font-size: 11px; font-weight: 600; white-space: nowrap; }
    .cutlist-root .cutlist-project-more > summary::-webkit-details-marker { display: none; }
    .cutlist-root .cutlist-project-more > summary::after { content: ' ▾'; margin-left: 5px; }
    .cutlist-root .cutlist-project-more-content { position: absolute; z-index: 110; right: 0; top: calc(100% + 5px); width: min(280px, 75vw); background: #fff; box-shadow: 0 12px 28px rgba(15,23,42,.18); border: 1px solid #cbd5e1; border-radius: 9px; padding: 8px; display: grid; gap: 5px; }
    .cutlist-root .cutlist-project-more-content button { text-align: left; background: #fff; color: #334155; padding: 8px; font-size: 12px; border: 0; }
    .cutlist-root .cutlist-project-more-content button:hover { background: #eff6ff; }
    .cutlist-root .cutlist-project-more-content small { display: block; padding: 5px 8px; color: #64748b; font-size: 10px; line-height: 1.4; }
    .cutlist-root .cutlist-project-summary #cutlist-project-message { grid-column: 1 / -1; margin: 0; white-space: normal; }
    .cutlist-root .cutlist-project-summary #cutlist-project-message:not(:empty) { padding-top: 5px; }
    .cutlist-root .cutlist-project-dialog { max-height: min(85dvh, 650px); overflow-y: auto; }
    .cutlist-root #cutlist-project-metadata h2 { font-size: 20px; margin: 0 0 6px; }
    .cutlist-root .cutlist-metadata-help { font-size: 12px; color: #64748b; margin: 0 0 16px; line-height: 1.5; }
    .cutlist-root .cutlist-metadata-field { display: grid; gap: 7px; font-weight: 600; font-size: 12px; margin-bottom: 15px; }
    .cutlist-root .cutlist-metadata-field input, .cutlist-root .cutlist-metadata-field textarea { width: 100%; min-height: 41px; border: 1px solid #cbd5e1; border-radius: 7px; padding: 10px; font: inherit; font-weight: 400; resize: vertical; }
    .cutlist-root #cutlist-project-metadata-error { margin: 0; color: #b91c1c; font-size: 12px; }
    .cutlist-root #cutlist-project-metadata-confirm { background: #2563eb; color: #fff; border-color: #2563eb; }
    @media (max-width: 1180px) { .cutlist-root .cutlist-project-summary { grid-template-columns: minmax(170px,1fr) minmax(130px,1fr) auto; } .cutlist-root .cutlist-project-secondary-actions { grid-column: 1 / -1; justify-content: flex-start; } }
    @media (max-width: 900px) { .cutlist-root .cutlist-clean-header { align-items: flex-start; } .cutlist-root .cutlist-project-summary { grid-template-columns: minmax(0,1fr) auto; } .cutlist-root .cutlist-project-description-text { grid-column: 1 / -1; } .cutlist-root .cutlist-project-secondary-actions { grid-column: 1 / -1; } }
    @media (max-width: 560px) { .cutlist-root .cutlist-primary-actions { width: 100%; display: grid; grid-template-columns: 1fr 1fr; } .cutlist-root .cutlist-primary-actions #cutlist-project-save { grid-column: 1 / -1; grid-row: 1; } .cutlist-root .cutlist-project-summary { gap: 8px; } }
    @media print { .cutlist-root .cutlist-project-more, .cutlist-root #cutlist-project-metadata { display: none !important; } }

    /* CL-S4: cargar proyectos sin texto administrativo ni ayudas redundantes. */
    .cutlist-root #cutlist-project-picker { max-width: min(470px, 94vw); padding: 22px; }
    .cutlist-root #cutlist-project-picker h2 { font-size: 19px; font-weight: 700; margin: 0 0 20px; color: #172033; }
    .cutlist-root #cutlist-project-picker .cutlist-picker-label { display: block; font-size: 12px; font-weight: 600; color: #475569; margin: 0 0 7px; }
    .cutlist-root #cutlist-project-picker .cutlist-picker-search { display: flex; align-items: stretch; gap: 8px; margin: 0 0 18px; }
    .cutlist-root #cutlist-project-picker .cutlist-picker-search input { flex: 1; min-width: 0; min-height: 42px; border: 1px solid #cbd5e1; border-radius: 7px; padding: 9px 11px; font: inherit; font-size: 13px; }
    .cutlist-root #cutlist-project-picker .cutlist-picker-search button { flex: 0 0 auto; margin: 0; min-height: 42px; }
    .cutlist-root #cutlist-project-picker #cutlist-project-list { margin: 0; width: 100%; min-height: 44px; border: 1px solid #cbd5e1; border-radius: 7px; background: #fff; padding: 9px 10px; font: inherit; font-size: 13px; }
    .cutlist-root #cutlist-project-picker .cutlist-picker-message { margin: 8px 0 0; color: #64748b; font-size: 12px; min-height: 0; }
    .cutlist-root #cutlist-project-picker .cutlist-picker-message:empty { display: none; }
    .cutlist-root #cutlist-project-picker .cutlist-project-dialog-actions { margin-top: 20px; }
    .cutlist-root #cutlist-project-picker .cutlist-picker-open { background: #2563eb; color: #fff; border-color: #2563eb; }
    .cutlist-root #cutlist-project-picker .cutlist-picker-open:disabled { opacity: .5; cursor: not-allowed; }
    @media (max-width: 500px) { .cutlist-root #cutlist-project-picker { padding: 16px; } }

    /* CL-S4: centrar el estado vacío del resultado, sin afectar los planos generados. */
    .cutlist-root #resultado-optimizacion:has(> .cutlist-empty-placeholder) {
        min-height: max(300px, calc(100dvh - 270px));
        display: grid;
        place-items: center;
        padding: 24px;
    }
    .cutlist-root .cutlist-empty-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        max-width: 420px;
        margin: auto;
        text-align: center;
        color: #64748b;
    }
    .cutlist-root .cutlist-empty-placeholder-icon {
        display: grid;
        place-items: center;
        width: 58px;
        height: 58px;
        border-radius: 16px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 29px;
        line-height: 1;
    }
    .cutlist-root .cutlist-empty-placeholder strong {
        font-size: 18px;
        color: #334155;
        font-weight: 700;
    }
    .cutlist-root .cutlist-empty-placeholder p {
        margin: 0;
        font-size: 13px;
        line-height: 1.55;
    }
    @media (max-width: 900px) {
        .cutlist-root #resultado-optimizacion:has(> .cutlist-empty-placeholder) {
            min-height: max(220px, calc(100dvh - 245px));
        }
    }
    
/* CL-S4: resultados con información progresiva (sin cambiar cálculos). */
.cutlist-root #cutlist-results-panel .resultado-resumen.cutlist-simple-summary {
    display:grid; grid-template-columns:repeat(3,minmax(0,1fr)); gap:9px;
    padding:10px 12px 6px;
}
.cutlist-root #cutlist-results-panel .cutlist-simple-summary .resultado-indicador { padding:12px 7px; }
.cutlist-root .cutlist-overall-breakdown,
.cutlist-root .cutlist-sheet-technical,
.cutlist-root .cutlist-sheet-pieces { border-top:1px solid #e2e8f0; }
.cutlist-root .cutlist-overall-breakdown { margin:0 12px 9px; border:1px solid #e2e8f0; border-radius:8px; background:#fff; }
.cutlist-root .cutlist-overall-breakdown > summary,
.cutlist-root .cutlist-sheet-technical > summary,
.cutlist-root .cutlist-sheet-pieces > summary {
    cursor:pointer; color:#475569; font-size:12px; font-weight:600; padding:9px 12px;
    list-style-position:inside; user-select:none;
}
.cutlist-root .cutlist-overall-breakdown > summary:hover,
.cutlist-root .cutlist-sheet-technical > summary:hover,
.cutlist-root .cutlist-sheet-pieces > summary:hover { background:#f8fafc; }
.cutlist-root .cutlist-overall-breakdown-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:8px; padding:0 12px 11px; }
.cutlist-root .cutlist-overall-breakdown-grid > div { display:grid; gap:3px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:7px; padding:9px; }
.cutlist-root .cutlist-overall-breakdown-grid strong { font-size:16px; color:#1d4ed8; }
.cutlist-root .cutlist-overall-breakdown-grid span { font-size:11px; color:#64748b; }
.cutlist-root #cutlist-results-panel .cutlist-sheet-technical .resultado-hoja-datos { margin:0; border-top:1px solid #e2e8f0; }
.cutlist-root #cutlist-results-panel .cutlist-sheet-pieces { padding:0; }
.cutlist-root #cutlist-results-panel .cutlist-sheet-pieces .resultado-piezas-lista { margin:0 12px 12px; }
.cutlist-root #cutlist-results-panel .plano-seleccion-detalle.vacio { display:none; }
.cutlist-root #cutlist-results-panel .cutlist-carousel-hint { position:absolute; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0; }
@media (max-width:650px) { .cutlist-root .cutlist-overall-breakdown-grid {grid-template-columns:1fr;} }
@media print {
  .cutlist-root .cutlist-overall-breakdown > summary, .cutlist-root .cutlist-sheet-technical > summary, .cutlist-root .cutlist-sheet-pieces > summary { display:none; }
  .cutlist-root .cutlist-overall-breakdown > *, .cutlist-root .cutlist-sheet-technical > *, .cutlist-root .cutlist-sheet-pieces > * { display:block!important; }
}


/* CL-S4: tercer panel de consulta. El panel central conserva los planos y sus eventos. */
@media screen and (min-width: 901px) {
  .cutlist-root .cutlist-workspace { position: relative; }
  .cutlist-root .cutlist-workspace.cutlist-details-open {
    grid-template-columns: minmax(300px,30%) minmax(0,1fr) minmax(255px,20%);
    gap: 10px;
  }
  .cutlist-root #cutlist-details-panel {
    display: none; min-width:0; min-height:0; overflow:auto;
    overscroll-behavior: contain; background:#fff; border:1px solid #dbe3ee;
    border-radius:10px;
  }
  .cutlist-root .cutlist-workspace.cutlist-details-open #cutlist-details-panel { display:flex; flex-direction:column; }
  /* Con Detalles abierto, el plano ocupa el centro y el resumen se consulta a la derecha. */
  .cutlist-root .cutlist-workspace.cutlist-details-open #cutlist-results-panel .resultado-resumen.cutlist-simple-summary,
  .cutlist-root .cutlist-workspace.cutlist-details-open #cutlist-results-panel .cutlist-navigation-v2 {
    display: none !important;
  }
  .cutlist-root #cutlist-details-panel .cutlist-detail-overview {
    display:grid; grid-template-columns:1fr; gap:6px;
  }
  .cutlist-root #cutlist-details-panel .cutlist-detail-overview .resultado-indicador {
    display:flex; align-items:center; justify-content:space-between;
    gap:8px; padding:9px; background:#f8fafc;
    border:1px solid #dbe3ee; border-radius:7px; text-align:left;
  }
  .cutlist-root #cutlist-details-panel .cutlist-detail-overview .resultado-valor {
    order:2; font-size:19px; white-space:nowrap;
  }
  .cutlist-root #cutlist-details-panel .cutlist-detail-overview .resultado-label {
    order:1; margin:0; font-size:11px;
  }
  .cutlist-root #cutlist-details-panel .cutlist-detail-navigation {
    display:flex; flex-wrap:wrap; align-items:center; gap:7px;
  }
  .cutlist-root #cutlist-details-panel .cutlist-detail-navigation .cutlist-navigation-title { display:none; }
  .cutlist-root #cutlist-details-panel .cutlist-detail-navigation .cutlist-navigation-main,
  .cutlist-root #cutlist-details-panel .cutlist-detail-navigation .cutlist-navigation-tools {
    display:flex; align-items:center; gap:6px; flex-wrap:wrap; justify-content:flex-start;
  }
  .cutlist-root #cutlist-details-panel .cutlist-detail-navigation button,
  .cutlist-root #cutlist-details-panel .cutlist-detail-navigation select {
    min-height:32px; padding:5px 8px; font-size:11px; border:1px solid #cbd5e1;
    border-radius:6px; background:#fff; color:#1e40af;
  }
  .cutlist-root #cutlist-details-panel .cutlist-detail-navigation button:disabled { opacity:.45; }
  .cutlist-root #cutlist-details-panel .cutlist-detail-navigation .cutlist-carousel-status {
    font-size:12px; font-weight:700; min-width:82px; text-align:center;
  }
  .cutlist-root #cutlist-details-panel .cutlist-detail-navigation select { max-width:145px; }
  .cutlist-root #cutlist-details-panel .cutlist-detail-navigation button:focus-visible,
  .cutlist-root #cutlist-details-panel .cutlist-detail-navigation select:focus-visible {
    outline:2px solid #2563eb; outline-offset:2px;
  }
  .cutlist-root #cutlist-results-panel .cutlist-material-details:not(.cutlist-show-warning),
  .cutlist-root #cutlist-results-panel .cutlist-overall-breakdown,
  .cutlist-root #cutlist-results-panel .cutlist-sheet-technical,
  .cutlist-root #cutlist-results-panel .cutlist-sheet-pieces { display:none!important; }
  .cutlist-root #cutlist-details-panel .cutlist-detail-section { border-bottom:1px solid #e2e8f0; padding:10px; }
  .cutlist-root #cutlist-details-panel .cutlist-detail-section h3 { font-size:12px; font-weight:700; color:#334155; margin:0 0 9px; }
  .cutlist-root #cutlist-details-panel .cutlist-detail-section .cutlist-material-notice { font-size:11px; margin:0; padding:9px; }
  .cutlist-root #cutlist-details-panel .cutlist-detail-section .cutlist-overall-breakdown-grid { grid-template-columns:1fr; padding:0; }
  .cutlist-root #cutlist-details-panel .resultado-hoja-datos { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:6px; padding:0; border:0; }
  .cutlist-root #cutlist-details-panel .resultado-hoja-datos > div { padding:7px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:6px; font-size:10px; white-space:normal; }
  .cutlist-root #cutlist-details-panel .resultado-piezas-lista { border:1px solid #e2e8f0; }
  .cutlist-root #cutlist-details-panel .resultado-pieza { display:grid; grid-template-columns:minmax(0,1fr) auto; gap:4px; padding:8px; font-size:11px; cursor:pointer; white-space:normal; }
  .cutlist-root #cutlist-details-panel .resultado-pieza > span:first-child { font-weight:600; overflow-wrap:anywhere; }
  .cutlist-root #cutlist-details-panel .resultado-pieza > span:nth-child(n+3) { font-size:10px; color:#64748b; }
  .cutlist-root #cutlist-details-panel .resultado-pieza.seleccionada { background:#fffbeb; }
  .cutlist-root .cutlist-details-toggle { display:inline-flex; align-items:center; gap:6px; background:#fff; color:#1d4ed8; border:1px solid #bfdbfe; min-height:32px; padding:6px 10px; font-size:12px; }
  .cutlist-root .cutlist-details-toggle[aria-expanded="true"] { background:#eff6ff; }
  .cutlist-root #cutlist-details-panel .cutlist-details-heading { display:flex; justify-content:space-between; align-items:center; gap:8px; padding:12px; border-bottom:1px solid #dbe3ee; position:sticky; top:0; z-index:2; background:#fff; }
  .cutlist-root #cutlist-details-panel .cutlist-details-heading strong { font-size:14px; }
  .cutlist-root #cutlist-details-panel .cutlist-details-close { font-size:11px; background:#fff; border:1px solid #cbd5e1; padding:5px 9px; min-height:30px; }
  .cutlist-root #cutlist-details-panel .cutlist-details-empty { font-size:12px; color:#64748b; padding:20px 12px; }
  .cutlist-root #cutlist-details-panel .cutlist-selection-card { border:1px solid #bfdbfe; background:#eff6ff; border-radius:7px; padding:9px; font-size:11px; overflow-wrap:anywhere; }
  /* Evitar duplicar Materiales: con el lateral abierto, el detalle vive solo allí. */
  .cutlist-root .cutlist-workspace.cutlist-details-open #cutlist-results-panel .cutlist-material-details,
  .cutlist-root .cutlist-workspace.cutlist-details-open #cutlist-results-panel .cutlist-material-details.cutlist-show-warning { display:none!important; }
  .cutlist-root #cutlist-results-panel .cutlist-material-details.cutlist-show-warning { display:block!important; }
  .cutlist-root #cutlist-material-alert[hidden] { display:none!important; }
  .cutlist-root #cutlist-material-alert {
    margin:8px 13px; padding:9px 12px; border-radius:7px;
    border:1px solid #f59e0b; background:#fffbeb; color:#92400e;
    font-size:12px; line-height:1.45;
  }
}
@media screen and (min-width: 901px) and (max-width: 1400px) {
  .cutlist-root .cutlist-workspace.cutlist-details-open { grid-template-columns:minmax(300px,30%) minmax(0,1fr); }
  .cutlist-root .cutlist-workspace.cutlist-details-open #cutlist-details-panel {
    display:flex; position:absolute; right:0; top:0; bottom:0; width:min(350px,70vw);
    z-index:11; box-shadow:-10px 3px 30px rgba(15,23,42,.18);
  }
}
@media screen and (max-width:900px) { .cutlist-root #cutlist-details-panel, .cutlist-root .cutlist-details-toggle { display:none!important; } }
@media print {
  .cutlist-root #cutlist-details-panel, .cutlist-root .cutlist-details-toggle { display:none!important; }
  .cutlist-root #cutlist-results-panel .cutlist-material-details,
  .cutlist-root #cutlist-results-panel .cutlist-overall-breakdown,
  .cutlist-root #cutlist-results-panel .cutlist-sheet-technical,
  .cutlist-root #cutlist-results-panel .cutlist-sheet-pieces { display:block!important; }
  .cutlist-root .cutlist-workspace.cutlist-details-open { display:block!important; }
}


/* CL-S4: botón Detalles alineado a la derecha del encabezado Resultados. */
.cutlist-root #cutlist-results-panel > .card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}
.cutlist-root #cutlist-results-panel > .card-header > div:first-child { min-width: 0; }
.cutlist-root #cutlist-results-panel > .card-header .cutlist-details-toggle {
    margin-left: auto;
    flex-shrink: 0;
    white-space: nowrap;
}
/* Secuencia física por hoja: conserva la lectura de pasos en escritorio y móvil. */
.cutlist-root .cutlist-cut-sequence { margin: 10px 12px; border: 1px solid #cbd5e1; border-radius: 9px; background: #fff; }
.cutlist-root .cutlist-cut-sequence > summary { padding: 12px; cursor: pointer; font-size: 13px; font-weight: 700; color: #1e40af; }
.cutlist-root .cutlist-cut-sequence > summary:focus-visible { outline: 2px solid #2563eb; outline-offset: 2px; }
.cutlist-root .cutlist-cut-sequence-body { padding: 0 12px 12px; font-size: 12px; }
.cutlist-root .cutlist-sequence-note { color: #475569; line-height: 1.5; margin: 0 0 10px; }
.cutlist-root .cutlist-sequence-state { padding: 9px; margin-bottom: 10px; background: #ecfdf5; color: #065f46; border-radius: 6px; }
.cutlist-root .cutlist-sequence-state.is-incomplete { background: #fffbeb; color: #92400e; border: 1px solid #f59e0b; }
.cutlist-root .cutlist-sequence-table { width: 100%; border-collapse: collapse; font-size: 12px; }
.cutlist-root .cutlist-sequence-table caption { text-align: left; padding-bottom: 8px; color: #475569; }
.cutlist-root .cutlist-sequence-table th, .cutlist-root .cutlist-sequence-table td { padding: 9px; text-align: left; vertical-align: top; border: 1px solid #e2e8f0; white-space: normal; }
.cutlist-root .cutlist-sequence-table th { background: #f1f5f9; color: #334155; }
.cutlist-root .cutlist-sequence-table small { display: block; margin-top: 4px; color: #64748b; line-height: 1.4; overflow-wrap: anywhere; }
.cutlist-root .cutlist-sequence-step { display: inline-flex; min-width: 25px; min-height: 25px; align-items: center; justify-content: center; border-radius: 50%; background: #dbeafe; color: #1e40af; font-weight: 700; }
.cutlist-root button.cutlist-cut-step { border: 1px solid #93c5fd; border-radius: 6px; cursor: pointer; min-width: 30px; min-height: 30px; padding: 3px 7px; }
.cutlist-root .cutlist-sequence-table tr.is-cut-selected { background: #fff7ed; outline: 2px solid #ea580c; outline-offset: -2px; }
.cutlist-root .cutlist-cut-step.is-cut-selected { background: #ea580c; color: white; border-color: #9a3412; }
.cutlist-root .cutlist-cut-selected-label[hidden] { display: none !important; }
/* La línea usa coordenadas absolutas del motor; el botón amplía solo el área táctil. */
.cutlist-root .cutlist-cut-overlay { position: absolute; z-index: 6; pointer-events: none; }
.cutlist-root .cutlist-cut-overlay[hidden] { display: none !important; }
.cutlist-root .cutlist-cut-overlay::after { content: ''; position: absolute; inset: 0; pointer-events: none; }
.cutlist-root .cutlist-cut-overlay.is-vertical::after { border-left: 2px dashed #1d4ed8; }
.cutlist-root .cutlist-cut-overlay.is-horizontal::after { border-top: 2px dashed #1d4ed8; }
.cutlist-root .cutlist-cut-overlay.is-cut-selected { z-index: 7; }
.cutlist-root .cutlist-cut-overlay.is-cut-selected::after { border-color: #ea580c; border-style: solid; border-width: 3px; }
.cutlist-root .cutlist-cut-overlay.is-vertical.is-cut-selected::after { border-width: 0 0 0 3px; }
.cutlist-root .cutlist-cut-overlay.is-horizontal.is-cut-selected::after { border-width: 3px 0 0; }
.cutlist-root .cutlist-cut-line { position: absolute; padding: 0; margin: 0; border: 0; background: transparent; cursor: pointer; pointer-events: auto; touch-action: manipulation; }
.cutlist-root .is-vertical > .cutlist-cut-line { left: 0; top: 0; width: 28px; min-width: 28px; height: 100%; min-height: 28px; transform: translateX(-50%); }
.cutlist-root .is-horizontal > .cutlist-cut-line { left: 0; top: 0; width: 100%; min-width: 28px; height: 28px; min-height: 28px; transform: translateY(-50%); }
.cutlist-root .cutlist-cut-number { position: absolute; display: flex; align-items: center; justify-content: center; min-width: 26px; height: 26px; padding: 0 3px; border-radius: 50%; color: white; background: #1d4ed8; border: 2px solid white; font: 700 12px Arial,sans-serif; box-shadow: 0 1px 4px #33415580; }
.cutlist-root .is-vertical .cutlist-cut-number { left: 1px; top: 3px; }
.cutlist-root .is-horizontal .cutlist-cut-number { left: 3px; top: 1px; }
.cutlist-root .cutlist-cut-line.is-cut-selected .cutlist-cut-number { background: #ea580c; }
.cutlist-root .cutlist-cut-line:focus-visible, .cutlist-root .cutlist-cut-step:focus-visible { outline: 3px solid #7c3aed; outline-offset: 2px; }
.cutlist-root .cutlist-cut-selection-message { margin: 8px 0 0; padding: 8px; color: #1e40af; background: #eff6ff; border-radius: 6px; font-size: 12px; }
.cutlist-root .cutlist-sequence-empty { margin: 8px 0; line-height: 1.5; }
/* Tabla compacta también en el panel estrecho y en móvil. */
.cutlist-root #cutlist-details-panel .cutlist-cut-sequence-body { padding: 0; }
.cutlist-root .cutlist-sequence-table { table-layout: fixed; min-width: 0; width: 100%; }
.cutlist-root .cutlist-sequence-table th, .cutlist-root .cutlist-sequence-table td { padding: 7px 5px; overflow-wrap: anywhere; font-size: 12px; letter-spacing: 0; }
.cutlist-root .cutlist-sequence-table th:first-child { width: 45px; white-space: nowrap; }
.cutlist-root .cutlist-sequence-table th:last-child { width: 100px; }
.cutlist-root .cutlist-sequence-table caption { text-align: left; padding-bottom: 7px; font-size: 11px; }
.cutlist-root .cutlist-sequence-reference > summary { cursor: pointer; color: #64748b; font-size: 11px; margin-top: 3px; }
.cutlist-root .cutlist-sequence-reference small { margin-top: 3px; }
.cutlist-root .cutlist-sequence-note { font-size: 11px; margin-bottom: 7px; }
.cutlist-root .cutlist-cut-selected-label { font-size: 10px; }
/* CL-CUT-UI: la secuencia debe caber en el panel lateral de 255 px,
   sin obligar a desplazar horizontalmente la tabla. */
.cutlist-root #cutlist-details-panel .cutlist-detail-section:has(.cutlist-cut-sequence) {
  min-width: 0;
  padding: 8px 6px;
}
.cutlist-root #cutlist-details-panel .cutlist-cut-sequence {
  min-width: 0;
  max-width: 100%;
  margin: 0;
  overflow: hidden;
}
.cutlist-root #cutlist-details-panel .cutlist-cut-sequence > summary {
  padding: 9px 7px;
  font-size: 11px;
  overflow-wrap: anywhere;
}
.cutlist-root #cutlist-details-panel .cutlist-cut-sequence-body {
  min-width: 0;
  padding: 0 5px 8px;
}
.cutlist-root #cutlist-details-panel .cutlist-sequence-table {
  display: table;
  width: 100%;
  max-width: 100%;
  min-width: 0 !important;
  table-layout: fixed;
  border-collapse: collapse;
}
.cutlist-root #cutlist-details-panel .cutlist-sequence-table th,
.cutlist-root #cutlist-details-panel .cutlist-sequence-table td {
  display: table-cell;
  box-sizing: border-box;
  min-width: 0;
  padding: 6px 3px;
  font-size: 10px;
  line-height: 1.35;
  vertical-align: middle;
  overflow-wrap: anywhere;
  word-break: normal;
}
.cutlist-root #cutlist-details-panel .cutlist-sequence-table th:nth-child(1) { width: 36px; }
.cutlist-root #cutlist-details-panel .cutlist-sequence-table th:nth-child(2) { width: auto; }
.cutlist-root #cutlist-details-panel .cutlist-sequence-table th:nth-child(3) { width: 77px; }
.cutlist-root #cutlist-details-panel .cutlist-sequence-table td strong { font-size: 10px; }
.cutlist-root #cutlist-details-panel .cutlist-sequence-table td small {
  font-size: 9px;
  line-height: 1.25;
  overflow-wrap: anywhere;
}
.cutlist-root #cutlist-details-panel .cutlist-sequence-table button.cutlist-cut-step {
  min-width: 26px;
  min-height: 28px;
  padding: 2px 3px;
  font-size: 11px;
}
.cutlist-root #cutlist-details-panel .cutlist-sequence-note,
.cutlist-root #cutlist-details-panel .cutlist-sequence-state,
.cutlist-root #cutlist-details-panel .cutlist-sequence-table caption {
  font-size: 10px;
  line-height: 1.4;
}
.cutlist-root #cutlist-details-panel .cutlist-sequence-reference > summary { font-size: 9px; }
/* CL-CUT-UI: el botón y el resaltado de fila bastan para indicar selección.
   Conservar el texto en el DOM para lectores de pantalla, sin romper la celda. */
.cutlist-root .cutlist-sequence-table .cutlist-cut-selected-label:not([hidden]) {
  position: absolute !important;
  width: 1px !important;
  height: 1px !important;
  padding: 0 !important;
  margin: -1px !important;
  overflow: hidden !important;
  clip: rect(0, 0, 0, 0) !important;
  white-space: nowrap !important;
  border: 0 !important;
}
.cutlist-root #cutlist-details-panel .cutlist-sequence-table tr.is-cut-selected td {
  background: #fff7ed;
}
.cutlist-root #cutlist-details-panel .cutlist-sequence-table tr.is-cut-selected td:first-child {
  box-shadow: inset 3px 0 0 #ea580c;
}

@media (max-width: 700px) {
  .cutlist-root .cutlist-cut-sequence { margin: 8px; }
}
@media print {
  .cutlist-root .cutlist-cut-sequence > summary { display: block; color: #000; }
  .cutlist-root .cutlist-cut-sequence > .cutlist-cut-sequence-body { display: block !important; }
  .cutlist-root .cutlist-sequence-table tr { break-inside: avoid; }
}
/* CL-CUT-FOCUS: la fila naranja y la línea activa bastan.
   Ocultar las dos tarjetas informativas del plano durante una selección de corte. */
.cutlist-root .resultado-hoja[data-selected-cut-key]:not([data-selected-cut-key=""]) .cutlist-cut-selection-message,
.cutlist-root .resultado-hoja[data-selected-cut-key]:not([data-selected-cut-key=""]) .plano-seleccion-detalle {
    display: none !important;
}

/* CL-PRINT-02: agrupación exclusiva de la impresión, sin alterar la pantalla. */
.cutlist-root .cutlist-print-repeat-note { display:none; }
@media print {
  .cutlist-root .resultado-hoja.cutlist-print-duplicate,
  .cutlist-root .cutlist-carousel .resultado-hoja.cutlist-print-duplicate,
  .cutlist-root .cutlist-carousel .resultado-hoja.cutlist-print-duplicate[hidden] {
    display:none!important;
  }
  .cutlist-root .cutlist-print-repeat-note {
    display:block!important; margin:2mm 0 4mm; padding:2.5mm 3mm;
    border:1px solid #64748b; border-radius:2mm; color:#111827;
    font-weight:700; font-size:11px; break-inside:avoid;
  }
}

/* CL-PRINT-01: salida de fabricación independiente del estado visual de selección. */
.cutlist-root .cutlist-print-heading { display: none; }
@page { size: A4 landscape; margin: 9mm; }
@media print {
  html, body, body.cutlist-plan-open { height:auto!important; min-height:0!important; overflow:visible!important; }
  .cutlist-root { color:#111827!important; background:#fff!important; isolation:auto!important; }
  .cutlist-root .container { padding:0!important; display:block!important; }
  .cutlist-root .page-header, .cutlist-root .cutlist-project-bar,
  .cutlist-root .cutlist-mobile-tabs, .cutlist-root #cutlist-config-panel,
  .cutlist-root #cutlist-details-panel, .cutlist-root #cutlist-results-panel > .card-header,
  .cutlist-root #cutlist-material-alert, .cutlist-root .cutlist-carousel-controls,
  .cutlist-root .cutlist-navigation-v2, .cutlist-root .cutlist-carousel-hint,
  .cutlist-root .cutlist-plan-actions, .cutlist-root .cutlist-cut-selection-message,
  .cutlist-root .plano-seleccion-detalle, .cutlist-root .cutlist-sheet-pieces,
  .cutlist-root .cutlist-sheet-technical > summary, .cutlist-root .cutlist-cut-sequence > summary,
  .cutlist-root .cutlist-material-details, .cutlist-root .cutlist-overall-breakdown,
  .cutlist-root .resultado-resumen { display:none!important; }
  .cutlist-root #cutlist-results-panel, .cutlist-root #resultado-optimizacion,
  .cutlist-root .cutlist-workspace, .cutlist-root .cutlist-carousel,
  .cutlist-root .cutlist-carousel-slides { display:block!important; width:100%!important; height:auto!important; max-height:none!important; border:0!important; margin:0!important; padding:0!important; overflow:visible!important; }
  .cutlist-root .cutlist-print-heading { display:flex!important; flex-direction:column; gap:2px; margin:0 0 8mm; padding:0 0 3mm; border-bottom:1px solid #94a3b8; font-size:10px; }
  .cutlist-root .cutlist-print-heading strong { font-size:17px; }
  .cutlist-root .cutlist-print-heading span:empty { display:none; }
  .cutlist-root .cutlist-carousel .resultado-hoja,
  .cutlist-root .cutlist-carousel .resultado-hoja[hidden],
  .cutlist-root .cutlist-carousel-slides .resultado-hoja[hidden] { display:block!important; visibility:visible!important; }
  .cutlist-root .resultado-hoja { margin:0!important; padding:0!important; border:0!important; break-before:page; page-break-before:always; break-inside:auto; }
  .cutlist-root .resultado-hoja:first-child { break-before:auto; page-break-before:auto; }
  .cutlist-root .resultado-hoja-header { padding:4mm 0 2mm!important; background:#fff!important; }
  .cutlist-root .resultado-hoja-aprovechamiento { font-size:16px!important; }
  .cutlist-root .cutlist-sheet-technical { display:block!important; margin:0!important; border:0!important; }
  .cutlist-root .cutlist-sheet-technical > .resultado-hoja-datos { display:none!important; }
  .cutlist-root .cutlist-cut-sequence { display:block!important; margin:3mm 0 0!important; border:0!important; break-inside:auto; }
  .cutlist-root .cutlist-cut-sequence-body { display:block!important; padding:0!important; }
  .cutlist-root .cutlist-sequence-state { padding:2mm!important; margin:0 0 2mm!important; font-size:9px!important; }
  .cutlist-root .cutlist-sequence-note { margin:1mm 0 2mm!important; font-size:9px!important; }
  .cutlist-root .cutlist-sequence-table { display:table!important; width:100%!important; table-layout:fixed!important; border-collapse:collapse!important; font-size:9px!important; }
  .cutlist-root .cutlist-sequence-table thead { display:table-header-group!important; }
  .cutlist-root .cutlist-sequence-table th, .cutlist-root .cutlist-sequence-table td { padding:2mm!important; font-size:9px!important; border:1px solid #cbd5e1!important; vertical-align:top!important; }
  .cutlist-root .cutlist-sequence-table th:first-child { width:13mm!important; }
  .cutlist-root .cutlist-sequence-table th:last-child { width:35mm!important; }
  .cutlist-root .cutlist-sequence-table tr { break-inside:avoid; page-break-inside:avoid; }
  .cutlist-root .cutlist-sequence-table tr.is-cut-selected, .cutlist-root .cutlist-sequence-table tr.is-cut-selected td { background:transparent!important; outline:0!important; box-shadow:none!important; }
  .cutlist-root .cutlist-sequence-table button { color:#111827!important; background:#fff!important; border:0!important; box-shadow:none!important; padding:0!important; }
  .cutlist-root .cutlist-sequence-reference > summary { display:none!important; }
  .cutlist-root .cutlist-sequence-reference > small { display:block!important; font-size:8px!important; }
  .cutlist-root .plano-hoja { padding:0!important; border:0!important; break-inside:avoid; page-break-inside:avoid; }
  .cutlist-root .plano-hoja-toolbar { display:none!important; }
  .cutlist-root .plano-hoja-titulo { margin:2mm 0!important; }
  .cutlist-root .plano-contenedor, .cutlist-root .plano-acotado, .cutlist-root .plano { overflow:visible!important; max-height:none!important; }
  .cutlist-root .plano-acotado { width:min(100%,245mm)!important; max-width:245mm!important; margin:0 auto!important; padding-right:12mm!important; padding-bottom:9mm!important; }
  .cutlist-root .plano { width:100%!important; border:1px solid #1e293b!important; }
  .cutlist-root .plano-pieza.seleccionada { background:#dbeafe!important; border:1px solid #2563eb!important; outline:0!important; box-shadow:none!important; }
  .cutlist-root .cutlist-cut-overlay, .cutlist-root .cutlist-cut-overlay[hidden] { display:block!important; visibility:visible!important; }
  .cutlist-root .cutlist-cut-overlay::after { border-color:#334155!important; border-style:dashed!important; border-width:1px!important; }
  .cutlist-root .cutlist-cut-overlay.is-cut-selected::after { border-color:#334155!important; border-style:dashed!important; border-width:1px!important; }
  .cutlist-root .cutlist-cut-overlay.is-vertical.is-cut-selected::after { border-width:0 0 0 1px!important; }
  .cutlist-root .cutlist-cut-overlay.is-horizontal.is-cut-selected::after { border-width:1px 0 0!important; }
  .cutlist-root .cutlist-cut-overlay.is-vertical::after { border-width:0 0 0 1px!important; }
  .cutlist-root .cutlist-cut-overlay.is-horizontal::after { border-width:1px 0 0!important; }
  .cutlist-root .cutlist-cut-number, .cutlist-root .cutlist-cut-line.is-cut-selected .cutlist-cut-number { background:#334155!important; color:#fff!important; border:1px solid #fff!important; box-shadow:none!important; min-width:14px!important; height:14px!important; font-size:8px!important; }
  .cutlist-root .cutlist-cut-line { pointer-events:none!important; }
  .cutlist-root .plano-medidas { display:none!important; }
  .cutlist-root .plano-cota-tablero { color:#d21e1e!important; font-size:11px!important; }
  .cutlist-root .plano-pieza, .cutlist-root .plano-retal { -webkit-print-color-adjust:exact; print-color-adjust:exact; }
}


/* CL-PRINT-03: RIJAYA no forma parte del documento de fabricación.
   Durante la impresión se traslada temporalmente CutList al nivel superior del body. */
@media print {
  body.cutlist-print-isolated > :not(.cutlist-root) { display: none !important; }
  html, body.cutlist-print-isolated {
    margin: 0 !important; padding: 0 !important;
    width: 100% !important; height: auto !important; min-height: 0 !important;
    overflow: visible !important; background: #fff !important;
  }
  body.cutlist-print-isolated > .cutlist-root {
    display: block !important; position: static !important;
    width: 100% !important; max-width: none !important;
    height: auto !important; min-height: 0 !important;
    margin: 0 !important; padding: 0 !important;
    overflow: visible !important;
  }
}


/* CL-PRINT-04: contorno completo de la tabla de cortes en páginas impresas.
   Bordes por celda: el borde del elemento table no se repite bien al paginar. */
@media print {
  .cutlist-root .cutlist-sequence-table {
    box-sizing: border-box !important;
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    table-layout: fixed !important;
    border-collapse: separate !important;
    border-spacing: 0 !important;
    border: 0 !important;
    margin: 0 !important;
    overflow: visible !important;
  }
  .cutlist-root .cutlist-sequence-table thead { display: table-header-group !important; }
  .cutlist-root .cutlist-sequence-table tbody { display: table-row-group !important; }
  .cutlist-root .cutlist-sequence-table tr {
    break-inside: avoid !important;
    page-break-inside: avoid !important;
  }
  .cutlist-root .cutlist-sequence-table th,
  .cutlist-root .cutlist-sequence-table td {
    box-sizing: border-box !important;
    border-top: 0 !important;
    border-right: 0 !important;
    border-bottom: 1px solid #94a3b8 !important;
    border-left: 1px solid #94a3b8 !important;
    overflow-wrap: anywhere !important;
  }
  .cutlist-root .cutlist-sequence-table thead th {
    border-top: 1px solid #94a3b8 !important;
  }
  .cutlist-root .cutlist-sequence-table th:last-child,
  .cutlist-root .cutlist-sequence-table td:last-child {
    border-right: 1px solid #94a3b8 !important;
  }
  .cutlist-root .cutlist-sequence-table th:first-child { width: 13mm !important; }
  .cutlist-root .cutlist-sequence-table th:last-child { width: 35mm !important; }
}


/* CL-PRINT-05: tabla de operaciones compacta y autocontenida.
   Corrige el ancho sobrante y el fragmentado de filas observado en plano(1).pdf.
   No cambia el plano, la secuencia ni las medidas. */
@media print {
  .cutlist-root .cutlist-cut-sequence,
  .cutlist-root .cutlist-cut-sequence-body {
    width: 100% !important;
    max-width: 100% !important;
    min-width: 0 !important;
    overflow: visible !important;
  }
  /* Cabe en A4 y Carta incluso si el diálogo de impresión usa vertical. */
  .cutlist-root .cutlist-sequence-table {
    display: table !important;
    width: 174mm !important;
    max-width: 100% !important;
    min-width: 0 !important;
    margin: 2mm 0 0 !important;
    table-layout: fixed !important;
    border-collapse: collapse !important;
    border: 1px solid #64748b !important;
    box-sizing: border-box !important;
    font-size: 7.5px !important;
    line-height: 1.12 !important;
  }
  .cutlist-root .cutlist-sequence-table col { display: table-column !important; }
  .cutlist-root .cutlist-sequence-table th,
  .cutlist-root .cutlist-sequence-table td {
    display: table-cell !important;
    padding: 1mm 1.5mm !important;
    font-size: 7.5px !important;
    line-height: 1.12 !important;
    border: 1px solid #94a3b8 !important;
    vertical-align: top !important;
    white-space: normal !important;
    overflow-wrap: anywhere !important;
    box-sizing: border-box !important;
  }
  .cutlist-root .cutlist-sequence-table th:first-child,
  .cutlist-root .cutlist-sequence-table td:first-child { width: 12mm !important; }
  .cutlist-root .cutlist-sequence-table th:last-child,
  .cutlist-root .cutlist-sequence-table td:last-child { width: 31mm !important; border-right: 1px solid #64748b !important; }
  .cutlist-root .cutlist-sequence-table tr:last-child td { border-bottom: 1px solid #64748b !important; }
  .cutlist-root .cutlist-sequence-table thead { display: table-header-group !important; }
  .cutlist-root .cutlist-sequence-table tbody { display: table-row-group !important; }
  .cutlist-root .cutlist-sequence-table tr {
    break-inside: avoid !important;
    page-break-inside: avoid !important;
  }
  .cutlist-root .cutlist-sequence-table th { background: #f1f5f9 !important; font-weight: 700 !important; }
  .cutlist-root .cutlist-sequence-table td strong,
  .cutlist-root .cutlist-sequence-table td small,
  .cutlist-root .cutlist-sequence-table .cutlist-sequence-reference,
  .cutlist-root .cutlist-sequence-table .cutlist-sequence-reference small {
    font-size: 7.3px !important;
    line-height: 1.1 !important;
    margin: 0 !important;
    padding: 0 !important;
  }
  .cutlist-root .cutlist-sequence-table .cutlist-sequence-reference > summary { display:none !important; }
  .cutlist-root .cutlist-sequence-table .cutlist-sequence-reference > small { display:block !important; }
  .cutlist-root .cutlist-sequence-table caption { font-size: 8px !important; padding: 0 0 1mm !important; }
  .cutlist-root .cutlist-sequence-note,
  .cutlist-root .cutlist-sequence-state { font-size: 8px !important; line-height:1.2 !important; }
}



/* CL-PRINT-06: documento de fabricación separado: plano completo primero,
   secuencia en página posterior. El contenido interactivo nunca se imprime. */
.cutlist-root #cutlist-print-document { display:none; }
@media print {
  @page { size:A4 landscape; margin:10mm; }
  .cutlist-root > .container { display:none!important; }
  .cutlist-root #cutlist-print-document { display:block!important; width:100%!important; margin:0!important; padding:0!important; font-family:Arial,Helvetica,sans-serif; color:#172033; }
  .cutlist-root #cutlist-print-document * { box-sizing:border-box; }
  .cutlist-root #cutlist-print-document .cutlist-print-page { display:block!important; position:relative!important; width:100%!important; height:auto!important; min-height:0!important; max-height:none!important; padding:0!important; margin:0!important; overflow:visible!important; border:0!important; background:#fff!important; break-before:page; page-break-before:always; }
  .cutlist-root #cutlist-print-document .cutlist-print-page:first-child { break-before:auto; page-break-before:auto; }
  .cutlist-root #cutlist-print-document .cutlist-print-header { display:block; border-bottom:1px solid #94a3b8; padding:0 0 3mm; margin:0 0 5mm; }
  .cutlist-root #cutlist-print-document .cutlist-print-header h1 { margin:0 0 2mm; font-size:16pt; line-height:1.15; }
  .cutlist-root #cutlist-print-document .cutlist-print-header p { margin:1mm 0; font-size:10pt; }
  .cutlist-root #cutlist-print-document .cutlist-print-summary { display:flex; gap:7mm; flex-wrap:wrap; font-size:9pt; padding:2mm 0 5mm; }
  .cutlist-root #cutlist-print-document .cutlist-print-repeat { font-size:12pt; font-weight:700; padding:3mm; border:1px solid #64748b; margin-bottom:4mm; }
  .cutlist-root #cutlist-print-document .cutlist-print-plan-one { display:block!important; width:100%!important; max-width:265mm!important; margin:0 auto!important; overflow:visible!important; break-inside:avoid!important; page-break-inside:avoid!important; }
  .cutlist-root #cutlist-print-document .plano-acotado { width:100%!important; max-width:260mm!important; margin:0 auto!important; padding:0 12mm 10mm 0!important; overflow:visible!important; }
  .cutlist-root #cutlist-print-document .plano { width:100%!important; border:1px solid #334155!important; overflow:hidden!important; aspect-ratio: var(--print-ratio, 2.5) !important; }
  .cutlist-root #cutlist-print-document .plano-pieza.seleccionada { background:#dbeafe!important; border:1px solid #2563eb!important; outline:0!important; box-shadow:none!important; }
  .cutlist-root #cutlist-print-document .cutlist-cut-overlay, .cutlist-root #cutlist-print-document .cutlist-cut-overlay[hidden] { display:block!important; visibility:visible!important; }
  .cutlist-root #cutlist-print-document .cutlist-cut-overlay::after, .cutlist-root #cutlist-print-document .cutlist-cut-overlay.is-cut-selected::after { border-color:#334155!important; border-style:dashed!important; }
  .cutlist-root #cutlist-print-document .cutlist-cut-overlay.is-vertical::after { border-width:0 0 0 1px!important; }
  .cutlist-root #cutlist-print-document .cutlist-cut-overlay.is-horizontal::after { border-width:1px 0 0!important; }
  .cutlist-root #cutlist-print-document .cutlist-cut-number { background:#334155!important; color:#fff!important; }
  .cutlist-root #cutlist-print-document .cutlist-cut-line { pointer-events:none!important; }
  .cutlist-root #cutlist-print-document .plano-cota-tablero { color:#b91c1c!important; }
  .cutlist-root #cutlist-print-document .plano-pieza, .cutlist-root #cutlist-print-document .plano-retal { print-color-adjust:exact; -webkit-print-color-adjust:exact; }
  .cutlist-root #cutlist-print-document .cutlist-print-page-caption { margin-top:4mm; font-size:9pt; }
  .cutlist-root #cutlist-print-document .cutlist-print-table-title { font-size:12pt; margin:0 0 2mm; }
  .cutlist-root #cutlist-print-document .cutlist-print-table-note { font-size:8pt; margin:0 0 2mm; }
  .cutlist-root #cutlist-print-document .cutlist-sequence-table { display:table!important; width:100%!important; max-width:100%!important; min-width:0!important; table-layout:fixed!important; border-collapse:collapse!important; margin:0!important; border:1px solid #64748b!important; font-size:9pt!important; }
  .cutlist-root #cutlist-print-document .cutlist-sequence-table thead { display:table-header-group!important; }
  .cutlist-root #cutlist-print-document .cutlist-sequence-table tbody { display:table-row-group!important; }
  .cutlist-root #cutlist-print-document .cutlist-sequence-table tr { break-inside:avoid!important; page-break-inside:avoid!important; }
  .cutlist-root #cutlist-print-document .cutlist-sequence-table th, .cutlist-root #cutlist-print-document .cutlist-sequence-table td { display:table-cell!important; border:1px solid #94a3b8!important; padding:1.6mm 2mm!important; font-size:8pt!important; line-height:1.12!important; vertical-align:top!important; overflow-wrap:anywhere!important; }
  .cutlist-root #cutlist-print-document .cutlist-sequence-table th:first-child, .cutlist-root #cutlist-print-document .cutlist-sequence-table td:first-child { width:17mm!important; }
  .cutlist-root #cutlist-print-document .cutlist-sequence-table th:last-child, .cutlist-root #cutlist-print-document .cutlist-sequence-table td:last-child { width:45mm!important; }
  .cutlist-root #cutlist-print-document .cutlist-sequence-table button { display:inline!important; padding:0!important; border:0!important; background:transparent!important; color:#111827!important; font:inherit!important; }
  .cutlist-root #cutlist-print-document .cutlist-sequence-table caption { display:none!important; }
  .cutlist-root #cutlist-print-document .cutlist-sequence-table .cutlist-sequence-reference > summary { display:none!important; }
  .cutlist-root #cutlist-print-document .cutlist-sequence-table .cutlist-sequence-reference > small { display:block!important; font-size:6.5pt!important; line-height:1.02!important; }
  .cutlist-root #cutlist-print-document .cutlist-sequence-table tr.is-cut-selected, .cutlist-root #cutlist-print-document .cutlist-sequence-table tr.is-cut-selected td { background:#fff!important; box-shadow:none!important; outline:0!important; }
  .cutlist-root #cutlist-print-document .cutlist-cut-selected-label { display:none!important; }
}


/* CL-PRINT-07: una tabla de fabricación por patrón, compacta, legible y sin
   estructuras interactivas heredadas. Conserva todos los valores técnicos. */
@media print {
  .cutlist-root #cutlist-print-document .cutlist-print-operations {
    display:table!important; width:100%!important; min-width:0!important;
    border-collapse:collapse!important; table-layout:fixed!important;
    border:1px solid #475569!important; margin:3mm 0 0!important;
    font:8pt/1.14 Arial,Helvetica,sans-serif!important;
  }
  .cutlist-root #cutlist-print-document .cutlist-print-operations thead {display:table-header-group!important;}
  .cutlist-root #cutlist-print-document .cutlist-print-operations tbody {display:table-row-group!important;}
  .cutlist-root #cutlist-print-document .cutlist-print-operations tr {break-inside:avoid!important;page-break-inside:avoid!important;}
  .cutlist-root #cutlist-print-document .cutlist-print-operations th,
  .cutlist-root #cutlist-print-document .cutlist-print-operations td {
    display:table-cell!important; background:#fff!important; color:#172033!important;
    border:1px solid #94a3b8!important; padding:0.7mm 1.4mm!important;
    font:7.7pt/1.15 Arial,Helvetica,sans-serif!important;
    text-align:left!important; vertical-align:middle!important;
    overflow-wrap:break-word!important; word-break:normal!important;
    white-space:normal!important;
  }
  .cutlist-root #cutlist-print-document .cutlist-print-operations th {background:#edf2f7!important; font-weight:bold!important;}
  .cutlist-root #cutlist-print-document .cutlist-print-operations th:nth-child(1),
  .cutlist-root #cutlist-print-document .cutlist-print-operations td:nth-child(1) {width:12mm!important;text-align:center!important;font-weight:bold!important;}
  .cutlist-root #cutlist-print-document .cutlist-print-operations th:nth-child(2),
  .cutlist-root #cutlist-print-document .cutlist-print-operations td:nth-child(2) {width:26mm!important;}
  .cutlist-root #cutlist-print-document .cutlist-print-operations th:nth-child(3),
  .cutlist-root #cutlist-print-document .cutlist-print-operations td:nth-child(3) {width:38mm!important;}
  .cutlist-root #cutlist-print-document .cutlist-print-operations td:nth-child(3) strong {display:block;font-size:8.2pt;}
  .cutlist-root #cutlist-print-document .cutlist-print-operations td:nth-child(3) small {display:block;font-size:6.9pt;color:#475569;}
  .cutlist-root #cutlist-print-document .cutlist-print-operations .cutlist-print-ref {
    white-space:pre-line!important; font-size:6.8pt!important; line-height:1.13!important;
  }
  .cutlist-root #cutlist-print-document .cutlist-print-sequence-page .cutlist-print-header {margin-bottom:3mm!important;padding-bottom:2mm!important;}
  .cutlist-root #cutlist-print-document .cutlist-print-sequence-page .cutlist-print-header h1 {font-size:13pt!important;}
  .cutlist-root #cutlist-print-document .cutlist-print-sequence-page .cutlist-print-header p {font-size:8pt!important;}
  .cutlist-root #cutlist-print-document .cutlist-print-sequence-page .cutlist-print-table-title {font-size:11pt!important;margin-bottom:2mm!important;}
  .cutlist-root #cutlist-print-document .cutlist-print-sequence-page .cutlist-print-table-note {font-size:8pt!important;margin-bottom:3mm!important;}
}

</style>
    <script>
    // CL-P1: borrador privado en memoria; nunca usa las tablas globales de piezas/hojas.
    (() => {
        const originalFetch = window.fetch.bind(window);
        const defaults = { kerf: .3, separar_materiales: true, considerar_grano: true, permitir_rotacion: true, lado_minimo_retal_cm: 10, area_minima_retal_cm2: 100, prioridad_optimizacion: 'menor_cantidad_tableros' };
        const clone = value => JSON.parse(JSON.stringify(value));
        const escapeText = value => String(value ?? '').replace(/[&<>"']/g, char => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[char]));
        let draft = { id: null, nombre: '', descripcion: '', version: null, configuracion: clone(defaults), piezas: [], hojas: [] };
        let materials = [];
        let nextLocal = { piezas: 1, hojas: 1 };
        let dirty = false, busy = false, loading = false;
        let cleanSnapshot = null;
        let importedDraftNeedsSave = false;
        let mutationEpoch = 0;
        const pending = new Set();
        const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content || '';
        const json = (data, status = 200) => new Response(JSON.stringify(data), { status, headers: {'Content-Type':'application/json'} });
        const field = id => document.getElementById(id);
        function message(text, conflict = false) {
            const node = field('cutlist-project-message'); if (node) node.textContent = text;
            const copy = field('cutlist-project-conflict-copy'); if (copy) copy.hidden = !conflict;
        }
        function render() {
            if (!field('cutlist-project-state')) return;
            for (const id of ['cutlist-project-name','cutlist-project-description']) field(id).disabled = busy;
            const panel = field('cutlist-config-panel');
            if (panel) { panel.inert = busy; panel.setAttribute('aria-busy',String(busy)); }
            field('cutlist-project-state').textContent = busy ? 'Procesando…' : dirty ? 'Cambios sin guardar' : draft.id ? `Guardado · versión ${draft.version}` : 'Proyecto nuevo sin guardar';
            field('cutlist-project-active').textContent = draft.nombre || 'Proyecto sin nombre';
            field('cutlist-project-owner').textContent = draft.id
                ? `Proyecto ${draft.id}${draft.propietario?.nombre ? ` · ${draft.propietario.nombre}` : ''}`
                : 'Nuevo proyecto';
            field('cutlist-project-description-display').textContent = draft.descripcion || 'Sin descripción';
            field('cutlist-project-save').textContent = draft.id ? 'Guardar cambios' : 'Guardar proyecto';
            for (const id of ['cutlist-project-save','cutlist-project-copy','cutlist-project-load','cutlist-project-new','cutlist-project-import-legacy','cutlist-project-conflict-copy','cutlist-project-edit-metadata']) {
                if (field(id)) field(id).disabled = busy;
            }
        }
        // Comparar los datos efectivos, no solo si ocurrió un evento de edición.
        // Así no se pide confirmación cuando el borrador coincide con lo cargado.
        function currentSnapshot() {
            const data = payload();
            delete data.version;
            return JSON.stringify(data);
        }
        function synchronizeDirty() {
            dirty = importedDraftNeedsSave || (cleanSnapshot !== null && currentSnapshot() !== cleanSnapshot);
            render();
            return dirty;
        }
        function changed() {
            if (!loading) {
                mutationEpoch++;
                synchronizeDirty();
            }
        }
        function viewRow(row) {
            const output = clone(row);
            output.material = { id: row.material_id, nombre: row.material_nombre, espesor: row.material_espesor ?? null };
            output.activo = true;
            return output;
        }
        function payload() {
            const result = clone(draft);
            result.nombre = field('cutlist-project-name')?.value.trim() ?? result.nombre;
            result.descripcion = field('cutlist-project-description')?.value.trim() ?? result.descripcion;
            result.configuracion = window.obtenerConfiguracionCutList?.() || result.configuracion;
            const weights = window.obtenerPesosHojasCutList?.() || {};
            result.hojas.forEach(sheet => {
                const value = weights[sheet.id];
                sheet.peso_valor = value ? Number(value.valor) : null;
                sheet.peso_unidad = value?.unidad ?? null;
            });
            return { nombre: result.nombre, descripcion: result.descripcion || null, configuracion: result.configuracion,
                piezas: result.piezas, hojas: result.hojas, ...(result.version === null ? {} : {version: result.version}) };
        }
        async function request(url, options = {}) {
            const headers = new Headers(options.headers || {});
            headers.set('Accept','application/json');
            if (options.body) headers.set('Content-Type','application/json');
            if ((options.method || 'GET').toUpperCase() !== 'GET') headers.set('X-CSRF-TOKEN',csrf());
            const response = await originalFetch(url,{...options,headers,credentials:'same-origin'});
            let result;
            try { result = await response.json(); } catch (_) { throw new Error('Respuesta no válida. Comprueba la sesión y vuelve a intentar; el borrador sigue abierto.'); }
            if (!response.ok || result.success === false) {
                const error = new Error(response.status === 401 || response.status === 419
                    ? 'La sesión venció. Conserva el borrador y vuelve a iniciar sesión en otra pestaña.'
                    : Object.values(result.errors || {}).flat().join(' ') || result.message || 'No se pudo completar la operación.');
                error.status = response.status; throw error;
            }
            return result;
        }
        async function refreshRows() {
            // Las dos funciones usan exclusivamente el adaptador local instalado abajo.
            await window.cargarHojas?.();
            await window.cargarPiezas?.();
        }
        async function adopt(project) {
            loading = true;
            try {
                draft = clone(project);
                draft.piezas ||= []; draft.hojas ||= [];
                nextLocal = Object.fromEntries(['piezas','hojas'].map(type=>[type,Math.max(0,...draft[type].map(row=>Number(row.id)))+1]));
                field('cutlist-project-name').value = draft.nombre || '';
                field('cutlist-project-description').value = draft.descripcion || '';
                window.aplicarConfiguracionProyectoCutList?.(draft.configuracion || defaults);
                const weights = {};
                draft.hojas.forEach(sheet => { if (sheet.peso_valor !== null && sheet.peso_valor !== undefined && sheet.peso_unidad) weights[sheet.id] = {valor:Number(sheet.peso_valor),unidad:sheet.peso_unidad}; });
                window.setCutlistProjectWeights?.(weights);
                const result = field('resultado-optimizacion');
                if (result) {
                    result.replaceChildren();
                    const placeholder = document.createElement('div');
                    placeholder.className = 'cutlist-empty-placeholder';
                    const icon = document.createElement('span');
                    icon.className = 'cutlist-empty-placeholder-icon';
                    icon.setAttribute('aria-hidden', 'true');
                    icon.textContent = '▦';
                    const title = document.createElement('strong');
                    title.textContent = 'Proyecto cargado';
                    const subtitle = document.createElement('p');
                    subtitle.textContent = 'Optimiza para generar tus planos de corte.';
                    placeholder.append(icon, title, subtitle);
                    result.append(placeholder);
                    delete result._cutlistCarousel;
                }
                document.body.classList.remove('cutlist-plan-open');
                await refreshRows();
                cleanSnapshot = currentSnapshot();
                importedDraftNeedsSave = false;
                dirty = false; mutationEpoch++; message(''); render();
            } finally { loading = false; }
        }
        // Nombre y descripción se editan fuera del panel de trabajo.
        // En un proyecto nuevo se solicitan al guardar por primera vez.
        function editProjectMetadata() {
            const dialog = field('cutlist-project-metadata');
            const name = field('cutlist-project-metadata-name');
            const description = field('cutlist-project-metadata-description');
            const error = field('cutlist-project-metadata-error');
            name.value = field('cutlist-project-name').value;
            description.value = field('cutlist-project-description').value;
            error.textContent = '';
            field('cutlist-project-metadata-title').textContent = draft.id ? 'Editar datos del proyecto' : 'Guardar proyecto';
            field('cutlist-project-metadata-confirm').textContent = draft.id ? 'Aplicar cambios' : 'Continuar y guardar';
            return new Promise(resolve => {
                const form = field('cutlist-project-metadata-form');
                const cancel = field('cutlist-project-metadata-cancel');
                const onSubmit = event => {
                    event.preventDefault();
                    const nombre = name.value.trim();
                    if (!nombre) { error.textContent = 'Escribe el nombre del proyecto.'; name.focus(); return; }
                    field('cutlist-project-name').value = nombre;
                    field('cutlist-project-description').value = description.value.trim();
                    changed();
                    dialog.close('confirm');
                };
                const onCancelClick = () => dialog.close('cancel');
                const onClose = () => {
                    form.removeEventListener('submit', onSubmit);
                    cancel.removeEventListener('click', onCancelClick);
                    dialog.removeEventListener('close', onClose);
                    resolve(dialog.returnValue === 'confirm');
                };
                form.addEventListener('submit', onSubmit);
                cancel.addEventListener('click', onCancelClick);
                dialog.addEventListener('close', onClose);
                dialog.showModal();
                name.focus();
            });
        }
        async function save(asCopy = false) {
            if (busy) return false;
            // El primer guardado pide los datos; después solo actualiza el mismo ID.
            if (!draft.id) {
                if (!await editProjectMetadata()) return false;
            }
            busy = true; message(''); render();
            try {
                await Promise.all([...pending]);
                const data = payload();
                if (!data.nombre) { message('Escribe un nombre para guardar el proyecto.'); return false; }
                if (asCopy) { data.nombre = `${data.nombre.slice(0,141)} (copia)`; delete data.version; }
                const epoch = mutationEpoch;
                const endpoint = draft.id && !asCopy ? `/cutlist/proyectos/${draft.id}` : '/cutlist/proyectos';
                const result = await request(endpoint,{method:draft.id && !asCopy ? 'PUT' : 'POST',body:JSON.stringify(data)});
                // No reemplazar cambios hechos mientras la red estaba guardando.
                const unchanged = mutationEpoch === epoch;
                if (unchanged) await adopt(result.data);
                else { draft.id=result.data.id; draft.version=result.data.version; draft.propietario=result.data.propietario; dirty=true; }
                message(unchanged ? 'Proyecto guardado.' : 'Se guardó la versión enviada; hay cambios posteriores pendientes.');
                return true;
            } catch (error) {
                message(error.status === 409 ? 'Otra pestaña guardó una versión más reciente. Puedes cancelar, cargar la versión actual o guardar tus cambios como copia.' : error.message,error.status === 409);
                return false;
            } finally { busy = false; render(); }
        }
        async function allowLeave() {
            if (busy) return false;
            try { await Promise.all([...pending]); }
            catch (error) { message(error.message || 'Termina la edición pendiente antes de cambiar proyecto.'); return false; }
            // Antes de mostrar el aviso, comprobar diferencias reales respecto
            // al último proyecto cargado/guardado.
            if (!synchronizeDirty()) return true;
            const dialog = field('cutlist-project-unsaved');
            const choice = await new Promise(resolve => {
                const close = value => { dialog.close(); dialog.removeEventListener('click',click); dialog.removeEventListener('cancel',cancel); resolve(value); };
                const click = event => { const button=event.target.closest('[data-project-choice]'); if(button) close(button.dataset.projectChoice); };
                const cancel = event => {event.preventDefault(); close('cancel');};
                dialog.addEventListener('click',click); dialog.addEventListener('cancel',cancel); dialog.showModal();
            });
            return choice === 'discard' || (choice === 'save' && await save() && !dirty);
        }
        async function loadSelected() {
            if (busy) return;
            const picker = field('cutlist-project-picker');
            const id = field('cutlist-project-list').value;
            if (!id) return;
            picker.close();
            if (!await allowLeave()) return;
            busy=true; render();
            try { const result=await request(`/cutlist/proyectos/${encodeURIComponent(id)}`); await adopt(result.data); }
            catch(error){message(error.message);}
            finally{busy=false;render();}
        }
        let listEpoch = 0;
        async function refreshPicker() {
            const epoch = ++listEpoch;
            const list=field('cutlist-project-list');
            list.replaceChildren(); field('cutlist-project-picker-message').textContent='Cargando…';
            field('cutlist-project-picker-open').disabled=true;
            try {
                const search = field('cutlist-project-search').value.trim();
                const result=await request('/cutlist/proyectos'+(search ? '?q='+encodeURIComponent(search) : ''));
                if (epoch !== listEpoch) return;
                for(const project of result.data || []) {
                    const option=document.createElement('option');option.value=String(project.id);
                    option.textContent=`${project.nombre} · ${project.propietario?.nombre || 'Propietario'} · v${project.version}`;list.append(option);
                }
                field('cutlist-project-picker-message').textContent=list.options.length ? '' : 'No se encontraron proyectos.';
                field('cutlist-project-picker-open').disabled=!list.options.length;
            } catch(error){if(epoch === listEpoch){field('cutlist-project-picker-message').textContent=error.message;field('cutlist-project-picker-open').disabled=true;}}
        }
        async function showPicker() {
            if (busy || field('cutlist-project-picker').open) return;
            field('cutlist-project-search').value='';
            field('cutlist-project-picker').showModal();
            await refreshPicker();
        }
        async function importLegacy() {
            if (busy || !await allowLeave()) return;
            busy=true; message(''); render();
            try {
                const result=await request('/cutlist/proyectos/importar-legado',{method:'POST'});
                await adopt(result.data);
                importedDraftNeedsSave = true;
                changed();
                message('Datos anteriores copiados al borrador. Revisa y pulsa Guardar proyecto para conservar esta copia; los originales no se modificaron.');
            } catch(error) { message(error.status === 403 ? 'Esta acción está disponible únicamente para Administrador. El borrador se conserva.' : error.message); }
            finally { busy=false; render(); }
        }
        async function catalog() {
            if (!materials.length) { const response=await originalFetch('/api/materiales',{headers:{Accept:'application/json'},credentials:'same-origin'}); const result=await response.json(); if(!response.ok)throw Error('No se pudo consultar el catálogo de materiales.');materials=result.data||[]; }
            return materials;
        }
        async function editLocal(type,id,method,input) {
            if (busy && method !== 'GET') return json({success:false,message:'Espera a que termine el guardado o la carga del proyecto.'},423);
            const list=draft[type]; const existing=list.find(row=>Number(row.id)===id);
            if(method==='GET')return json({success:true,data:id===null?list.map(viewRow):existing?viewRow(existing):null},id!==null&&!existing?404:200);
            if(method==='DELETE') {if(!existing)return json({success:false,message:'Fila no encontrada.'},404);draft[type]=list.filter(row=>row!==existing);changed();return json({success:true});}
            if(!['POST','PUT'].includes(method))return json({success:false},405);
            if(method==='PUT'&&!existing)return json({success:false,message:'Fila no encontrada.'},404);
            const row={...(existing||{}),...input};
            const materialId=Number(row.material_id);
            if(!existing || Number(existing.material_id)!==materialId) {
                const material=(await catalog()).find(item=>Number(item.id)===materialId);
                if(!material)return json({success:false,message:'Selecciona un material válido.'},422);
                row.material_id=materialId;row.material_nombre=material.nombre;row.material_espesor=material.espesor??null;
            }
            for(const name of ['largo','ancho','cantidad']) {
                row[name]=Number(row[name]);
                if(!Number.isFinite(row[name])||row[name]<=0||(name==='cantidad'&&!Number.isInteger(row[name])))return json({success:false,message:'Dimensiones y cantidad deben ser positivas.'},422);
            }
            row.etiqueta=String(row.etiqueta??'');
            row.id=existing?.id ?? nextLocal[type]++;
            if(type==='piezas'){row.permitir_rotacion=Boolean(row.permitir_rotacion);row.direccion_grano ||= 'indiferente';}
            delete row.material; delete row.activo;
            if(existing)list[list.indexOf(existing)]=row;else list.push(row);
            changed();return json({success:true,data:viewRow(row)},method==='POST'?201:200);
        }
        window.fetch = async (resource,options={}) => {
            const url=new URL(typeof resource==='string'?resource:resource.url,window.location.href);
            if(url.origin!==window.location.origin)return originalFetch(resource,options);
            const method=(options.method||resource?.method||'GET').toUpperCase();
            const match=url.pathname.match(/^\/api\/(piezas|hojas)(?:\/(\d+))?\/?$/);
            if(match) {
                let input={};try{input=options.body?JSON.parse(options.body):{};}catch(_){return json({success:false,message:'Datos inválidos.'},422);}
                const work=editLocal(match[1],match[2]?Number(match[2]):null,method,input);
                if(method!=='GET'){pending.add(work);work.then(()=>pending.delete(work),()=>pending.delete(work));}
                return work;
            }
            if(url.pathname==='/api/cutlist/optimizar') {
                await Promise.all([...pending]);
                try { const result=await request('/cutlist/proyectos/optimizar',{method:'POST',body:JSON.stringify(payload())});
                    // El renderer heredado usa innerHTML. Escapar solo su copia de presentación.
                    const present = value => typeof value === 'string' ? escapeText(value) : Array.isArray(value) ? value.map(present) : value && typeof value === 'object' ? Object.fromEntries(Object.entries(value).map(([key,item])=>[key,present(item)])) : value;
                    return json({...result,resultado:{...present(result.resultado),resumen_materiales:result.resultado?.resumen_materiales}}); }
                catch(error){return json({success:false,message:error.message},error.status||500);}
            }
            const headers=new Headers(options.headers||{});
            if(!['GET','HEAD'].includes(method))headers.set('X-CSRF-TOKEN',csrf());
            const response=await originalFetch(resource,{...options,headers,credentials:'same-origin'});
            if(url.pathname==='/api/materiales' && method==='GET' && response.ok){try{const result=await response.clone().json();materials=result.data||[];}catch(_){}}
            return response;
        };
        window.cutlistProjects = {changed, payload, save, adopt, state:()=>clone(draft), isDirty:()=>dirty, escapeText};
        window.addEventListener('beforeunload',event=>{if(synchronizeDirty()){event.preventDefault();event.returnValue='';}});
        document.addEventListener('DOMContentLoaded',()=>{
            cleanSnapshot = currentSnapshot();
            field('cutlist-project-save').addEventListener('click',()=>save());
            field('cutlist-project-edit-metadata').addEventListener('click',async()=>{ if (!busy) await editProjectMetadata(); });
            field('cutlist-project-copy').addEventListener('click',()=>save(true));
            field('cutlist-project-conflict-copy').addEventListener('click',()=>save(true));
            field('cutlist-project-load').addEventListener('click',showPicker);
            field('cutlist-project-import-legacy').addEventListener('click',importLegacy);
            field('cutlist-project-new').addEventListener('click',async()=>{if(await allowLeave())await adopt({id:null,nombre:'',descripcion:'',version:null,configuracion:clone(defaults),piezas:[],hojas:[]});});
            field('cutlist-project-name').addEventListener('input',changed);field('cutlist-project-description').addEventListener('input',changed);
            field('cutlist-project-picker-cancel').addEventListener('click',()=>field('cutlist-project-picker').close());
            field('cutlist-project-picker-open').addEventListener('click',loadSelected);
            field('cutlist-project-search-button').addEventListener('click',refreshPicker);
            field('cutlist-project-search').addEventListener('keydown',event=>{if(event.key==='Enter'){event.preventDefault();refreshPicker();}});
            render();
        });
    })();
    </script>
    <div class="cutlist-root">
<main class="container">

        <div class="page-header cutlist-clean-header">
            <div class="cutlist-page-heading">
                <h1>Optimización de cortes</h1>
                <p>Configura las piezas y hojas para generar los planos.</p>
            </div>
            <div class="options cutlist-primary-actions">
                <button class="btn-secondary" id="cutlist-project-new" type="button">Nuevo</button>
                <button class="btn-secondary" id="cutlist-project-load" type="button">Cargar proyecto</button>
                <button class="btn-secondary cutlist-print-action" id="cutlist-print-project" type="button" title="Imprimir o guardar los planos como PDF">Imprimir / PDF</button>
                <button class="btn-primary" id="cutlist-project-save" type="button">Guardar proyecto</button>
            </div>
        </div>

        <section class="cutlist-project-bar cutlist-project-summary" aria-label="Proyecto activo">
            <input type="hidden" id="cutlist-project-name" maxlength="150">
            <input type="hidden" id="cutlist-project-description" maxlength="2000">
            <div class="cutlist-project-identity">
                <strong id="cutlist-project-active">Proyecto sin nombre</strong>
                <span id="cutlist-project-owner">Nuevo proyecto</span>
            </div>
            <div class="cutlist-project-description-text" id="cutlist-project-description-display">Sin descripción</div>
            <div class="cutlist-project-status"><span id="cutlist-project-state" role="status">Sin guardar</span></div>
            <div class="cutlist-project-secondary-actions">
                <button class="btn-secondary" id="cutlist-project-edit-metadata" type="button">Editar datos</button>
                <details class="cutlist-project-more">
                    <summary aria-label="Más acciones del proyecto">Más opciones</summary>
                    <div class="cutlist-project-more-content">
                        <button id="cutlist-project-copy" type="button">Guardar copia</button>
                        <button id="cutlist-project-import-legacy" type="button" aria-describedby="cutlist-project-import-note">Copiar datos anteriores (Administrador)</button>
                        <small id="cutlist-project-import-note">Solo Administrador: importa los datos a un borrador privado.</small>
                    </div>
                </details>
            </div>
            <p id="cutlist-project-message" role="alert"></p>
            <button id="cutlist-project-conflict-copy" type="button" hidden>Guardar mis cambios como copia</button>
        </section>
        <div class="cutlist-mobile-tabs" role="tablist" aria-label="Panel de optimización">
            <button id="cutlist-tab-configuration" type="button" role="tab" aria-selected="true" aria-controls="cutlist-config-panel">Configuración</button>
            <button id="cutlist-tab-results" type="button" role="tab" aria-selected="false" aria-controls="cutlist-results-panel" tabindex="-1">Resultados</button>
        </div>
        <div class="cutlist-workspace" id="cutlist-workspace" data-active-panel="configuration">
        <aside id="cutlist-config-panel" role="tabpanel" aria-labelledby="cutlist-tab-configuration">
        <div class="cutlist-config-scroll">
        <!-- PIEZAS -->

        <section class="card" id="cutlist-pieces">

            <div class="card-header">

                <div>
                    <div class="card-title">
                        Piezas
                    </div>

                    <div class="card-subtitle">
                        Piezas que necesitas fabricar
                    </div>
                </div>

                <button class="btn-add" id="btnAgregarPieza">
                    + Agregar pieza
                </button>

            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>Largo</th>
                            <th>Ancho</th>
                            <th>Cantidad</th>
                            <th>Material</th>
                            <th>Etiqueta</th>
                            <th>Grano</th>
                            <th>Rotación</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td class="number">80.00 cm</td>
                            <td class="number">40.00 cm</td>
                            <td>2</td>
                            <td>
                                <span class="material">
                                    MDF 15 mm
                                </span>
                            </td>
                            <td>Nicholas</td>
                            <td class="grain">↔</td>
                            <td>✓</td>
                            <td class="actions">
                                <button class="delete">Eliminar</button>
                            </td>
                        </tr>

                        <tr>
                            <td class="number">70.00 cm</td>
                            <td class="number">40.00 cm</td>
                            <td>1</td>
                            <td>
                                <span class="material">
                                    MDF 15 mm
                                </span>
                            </td>
                            <td>Austin</td>
                            <td class="grain">↔</td>
                            <td>✓</td>
                            <td class="actions">
                                <button class="delete">Eliminar</button>
                            </td>
                        </tr>

                        <tr>
                            <td class="number">66.80 cm</td>
                            <td class="number">35.00 cm</td>
                            <td>2</td>
                            <td>
                                <span class="material">
                                    MDF 15 mm
                                </span>
                            </td>
                            <td>Daniel</td>
                            <td class="grain">↔</td>
                            <td>✓</td>
                            <td class="actions">
                                <button class="delete">Eliminar</button>
                            </td>
                        </tr>

                        <tr>
                            <td class="number">70.00 cm</td>
                            <td class="number">30.00 cm</td>
                            <td>1</td>
                            <td>
                                <span class="material">
                                    MDF 18 mm
                                </span>
                            </td>
                            <td>Amanda</td>
                            <td class="grain">↔</td>
                            <td>✓</td>
                            <td class="actions">
                                <button class="delete">Eliminar</button>
                            </td>
                        </tr>

                        <tr>
                            <td class="number">100.00 cm</td>
                            <td class="number">30.00 cm</td>
                            <td>1</td>
                            <td>
                                <span class="material">
                                    MDF 18 mm
                                </span>
                            </td>
                            <td>Jim</td>
                            <td class="grain">↔</td>
                            <td>✓</td>
                            <td class="actions">
                                <button
                                    class="delete btn-eliminar-pieza"
                                    type="button"
                                    data-id="${pieza.id}">
                                    Eliminar
                                </button>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </section>


        <!-- HOJAS -->

        <section class="card" id="cutlist-sheets">

            <div class="card-header">

                <div>
                    <div class="card-title">
                        Hojas disponibles
                    </div>

                    <div class="card-subtitle">
                        Material disponible para realizar los cortes
                    </div>
                </div>

                <button class="btn-add" id="btnAgregarHoja">
                    + Agregar hoja
                </button>

            </div>

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>Largo</th>
                            <th>Ancho</th>
                            <th>Cantidad</th>
                            <th>Material</th>
                            <th>Etiqueta</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody>

                        <tr>
                            <td class="number">244.00 cm</td>
                            <td class="number">122.00 cm</td>
                            <td>1</td>

                            <td>
                                <span class="material">
                                    MDF 15 mm
                                </span>
                            </td>

                            <td>Charlie</td>

                            <td class="actions">
                                <button class="delete">
                                    Eliminar
                                </button>
                            </td>
                        </tr>

                        <tr>
                            <td class="number">244.00 cm</td>
                            <td class="number">122.00 cm</td>
                            <td>1</td>

                            <td>
                                <span class="material">
                                    MDF 18 mm
                                </span>
                            </td>

                            <td>Trevor</td>

                            <td class="actions">
                                <button class="delete">
                                    Eliminar
                                </button>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

        </section>


        <!-- OPCIONES -->

        <section class="card" id="cutlist-options">

            <div class="card-header">

                <div>
                    <div class="card-title">
                        Opciones de optimización
                    </div>

                    <div class="card-subtitle">
                        Configura las condiciones que debe respetar el optimizador
                    </div>
                </div>

            </div>

            <div class="optimization-options">

                <div class="option">
                    <label for="opcionPrioridadOptimizacion">Prioridad de optimización</label>
                    <select id="opcionPrioridadOptimizacion" aria-describedby="cutlist-priority-help">
                        <option value="menor_cantidad_tableros">Menor cantidad de tableros</option>
                        <option value="menor_desperdicio">Menor desperdicio irrecuperable</option>
                        <option value="mejores_retales">Mejores retales reutilizables</option>
                    </select>
                    <small id="cutlist-priority-help" style="display:block;margin-top:7px;color:#64748b">Siempre se prioriza colocar las piezas. La búsqueda es aproximada; no garantiza el mínimo global.</small>
                </div>

                <div class="option">

                    <label>
                        Espesor de corte / Kerf (cm)
                    </label>

                    <input
                        type="number"
                        id="opcionKerf"
                        value="0.30"
                        min="0"
                        step="0.01">

                </div>


                <div class="option">
                    <label for="opcionLadoMinimoRetal">Lado mínimo del retal recuperable (cm)</label>
                    <input type="number" id="opcionLadoMinimoRetal" value="10" min="0" max="100000" step="0.01">
                    <label for="opcionAreaMinimaRetal" style="margin-top:9px">Área mínima recuperable (cm²)</label>
                    <input type="number" id="opcionAreaMinimaRetal" value="100" min="0" max="10000000000" step="0.01">
                    <small style="display:block;margin-top:7px;color:#64748b">Estos mínimos se usan para elegir el acomodo y clasificar los retales. Los sobrantes menores cuentan como desperdicio irrecuperable.</small>
                </div>

                <div class="option">

                    <label>
                        Considerar material
                    </label>

                    <div class="checks">

                        <label class="check">
                            <input type="checkbox" id="opcionSepararMateriales" checked>
                            Separar materiales
                        </label>

                    </div>

                </div>


                <div class="option">

                    <label>
                        Dirección de grano
                    </label>

                    <div class="checks">

                        <label class="check">
                            <input type="checkbox" id="opcionConsiderarGrano" checked>
                            Considerar grano
                        </label>

                    </div>

                </div>


                <div class="option">

                    <label>
                        Rotación
                    </label>

                    <div class="checks">

                        <label class="check">
                            <input type="checkbox" id="opcionPermitirRotacion" checked>
                            Permitir rotación
                        </label>

                    </div>

                </div>

            </div>

        </section>


        </div><!-- configuración desplazable -->
        <!-- OPTIMIZAR -->

        <div class="optimize-area">

            <button
                class="btn-optimize"
                id="btnOptimizar">
                🔵 Optimizar cortes
            </button>

        </div>


        </aside>
        <!-- RESULTADOS -->

        <section class="card" id="cutlist-results-panel" role="tabpanel" aria-labelledby="cutlist-tab-results">

            <div class="card-header">

                <div>
                    <div class="card-title">
                        Resultado
                    </div>

                    <div class="card-subtitle">
                        Aquí aparecerá el resultado de la optimización
                    </div>
                </div>

                <button id="cutlist-details-toggle" class="cutlist-details-toggle" type="button" aria-expanded="false" aria-controls="cutlist-details-panel">Detalles <span aria-hidden="true">▸</span></button>
            </div>

            <div id="cutlist-print-heading" class="cutlist-print-heading" aria-hidden="true"><strong id="cutlist-print-project-title"></strong><span id="cutlist-print-project-description"></span><span>Plano de fabricación · Medidas en centímetros</span></div>
            <div id="resultado-optimizacion">

                <div class="cutlist-empty-placeholder">
                    <span class="cutlist-empty-placeholder-icon" aria-hidden="true">▦</span>
                    <strong>Sin resultados todavía</strong>
                    <p>Agrega tus piezas y hojas, y presiona «Optimizar cortes».</p>
                </div>

            </div>

        </section>

        <aside id="cutlist-details-panel" aria-label="Detalles de cortes" aria-hidden="true">
          <div class="cutlist-details-heading"><strong>Detalles del corte</strong><button class="cutlist-details-close" type="button" id="cutlist-details-close">Cerrar</button></div>
          <div id="cutlist-details-content"><p class="cutlist-details-empty">Optimiza un proyecto para consultar materiales, retales y piezas colocadas.</p></div>
        </aside>

        </div><!-- espacio de trabajo -->
    </main>
    <section id="cutlist-print-document" aria-hidden="true"></section>

    <dialog id="cutlist-project-metadata" class="cutlist-project-dialog" aria-labelledby="cutlist-project-metadata-title">
        <form id="cutlist-project-metadata-form">
            <h2 id="cutlist-project-metadata-title">Guardar proyecto</h2>
            <p class="cutlist-metadata-help">Los datos del proyecto se guardan junto con las piezas, hojas y opciones de optimización.</p>
            <label class="cutlist-metadata-field" for="cutlist-project-metadata-name">Nombre del proyecto
                <input id="cutlist-project-metadata-name" maxlength="150" autocomplete="off" required placeholder="Ej. Estantería C.22">
            </label>
            <label class="cutlist-metadata-field" for="cutlist-project-metadata-description">Descripción (opcional)
                <textarea id="cutlist-project-metadata-description" maxlength="2000" rows="3" placeholder="Detalles para identificar este corte"></textarea>
            </label>
            <p id="cutlist-project-metadata-error" role="alert"></p>
            <div class="cutlist-project-dialog-actions">
                <button id="cutlist-project-metadata-cancel" type="button">Cancelar</button>
                <button id="cutlist-project-metadata-confirm" class="btn-primary" type="submit">Continuar y guardar</button>
            </div>
        </form>
    </dialog>
    <dialog id="cutlist-project-picker" class="cutlist-project-dialog" aria-labelledby="cutlist-project-picker-title">
        <h2 id="cutlist-project-picker-title">Abrir proyecto</h2>
        <label class="cutlist-picker-label" for="cutlist-project-search">Buscar proyecto</label>
        <div class="cutlist-picker-search">
            <input id="cutlist-project-search" type="search" maxlength="150" autocomplete="off" placeholder="Escribe el nombre del proyecto">
            <button id="cutlist-project-search-button" type="button">Buscar</button>
        </div>
        <label class="cutlist-picker-label" for="cutlist-project-list">Proyectos disponibles</label>
        <select id="cutlist-project-list"></select>
        <p id="cutlist-project-picker-message" class="cutlist-picker-message" role="status" aria-live="polite"></p>
        <div class="cutlist-project-dialog-actions"><button id="cutlist-project-picker-cancel" type="button">Cancelar</button><button id="cutlist-project-picker-open" class="cutlist-picker-open" type="button">Abrir proyecto</button></div>
    </dialog>
    <dialog id="cutlist-project-unsaved" class="cutlist-project-dialog" aria-labelledby="cutlist-project-unsaved-title">
        <h2 id="cutlist-project-unsaved-title">Cambios sin guardar</h2>
        <p>Guarda el proyecto antes de cambiar o descarta los cambios del borrador.</p>
        <div class="cutlist-project-dialog-actions"><button data-project-choice="cancel" type="button">Cancelar</button><button data-project-choice="discard" type="button">Descartar</button><button data-project-choice="save" type="button">Guardar</button></div>
    </dialog>
    <script>
        document.addEventListener('DOMContentLoaded', async function() {

            const tbody = document.querySelector('#cutlist-pieces tbody');

            try {
                const respuesta = await fetch('/api/piezas');

                if (!respuesta.ok) {
                    throw new Error('Error al consultar la API de piezas');
                }

                const resultado = await respuesta.json();

                if (!resultado.success) {
                    throw new Error('La API no devolvió los datos correctamente');
                }

                tbody.innerHTML = '';

                resultado.data.forEach(pieza => {

                    const fila = document.createElement('tr');

                    let grano = '*';

                    if (pieza.direccion_grano === 'horizontal') {
                        grano = '↔';
                    } else if (pieza.direccion_grano === 'vertical') {
                        grano = '↕';
                    } else if (pieza.direccion_grano === 'indiferente') {
                        grano = '*';
                    }

                    const rotacion = pieza.permitir_rotacion ?
                        '✓' :
                        '—';

                    fila.innerHTML = `
                <td class="number">${Number(pieza.largo).toFixed(2)} cm</td>

                <td class="number">${Number(pieza.ancho).toFixed(2)} cm</td>

                <td>${pieza.cantidad}</td>

                <td>
                    <span class="material">
                        ${window.cutlistProjects.escapeText(pieza.material ? pieza.material.nombre : 'Sin material')}
                    </span>
                </td>

                <td>
                    ${window.cutlistProjects.escapeText(pieza.etiqueta ?? '')}
                </td>

                <td class="grain">
                    ${grano}
                </td>

                <td>
                    ${rotacion}
                </td>

                <td class="actions">
                    <button class="delete">
                        Eliminar
                    </button>
                </td>
            `;

                    fila.dataset.cutlistPieza = JSON.stringify(pieza);
                    tbody.appendChild(fila);
                });

            } catch (error) {

                console.error('Error CutList:', error);

                tbody.innerHTML = `
            <tr>
                <td colspan="10" style="text-align:center; color:#dc2626; padding:25px;">
                    No se pudieron cargar las piezas.
                </td>
            </tr>
        `;
            }

        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const tarjetas = [document.getElementById('cutlist-pieces'), document.getElementById('cutlist-sheets')];

            // La segunda tarjeta corresponde a Hojas
            const tablaHojas = tarjetas[1];
            const tbodyHojas = tablaHojas.querySelector('tbody');


            // ==========================================
            // CARGAR HOJAS
            // ==========================================

            async function cargarHojas() {

                try {

                    const respuesta = await fetch('/api/hojas');

                    if (!respuesta.ok) {
                        throw new Error('No se pudieron cargar las hojas');
                    }

                    const resultado = await respuesta.json();

                    if (!resultado.success) {
                        throw new Error(
                            'La API de hojas devolvió un error'
                        );
                    }

                    tbodyHojas.innerHTML = '';

                    resultado.data.forEach(hoja => {

                        const fila = document.createElement('tr');

                        fila.dataset.id = hoja.id;

                        fila.innerHTML = `

                    <td
                        class="hoja-editable"
                        data-campo="largo"
                        data-valor="${hoja.largo}"
                    >
                        ${Number(hoja.largo).toFixed(2)} cm
                    </td>

                    <td
                        class="hoja-editable"
                        data-campo="ancho"
                        data-valor="${hoja.ancho}"
                    >
                        ${Number(hoja.ancho).toFixed(2)} cm
                    </td>

                    <td
                        class="hoja-editable"
                        data-campo="cantidad"
                        data-valor="${hoja.cantidad}"
                    >
                        ${hoja.cantidad}
                    </td>

                    <td
                        class="hoja-editable"
                        data-campo="material_id"
                        data-valor="${hoja.material_id}"
                    >
                        <span class="material">
                            ${window.cutlistProjects.escapeText(hoja.material ? hoja.material.nombre : 'Sin material')}
                        </span>
                    </td>

                    <td
                        class="hoja-editable"
                        data-campo="etiqueta"
                        data-valor="${window.cutlistProjects.escapeText(hoja.etiqueta ?? '')}"
                    >
                        ${window.cutlistProjects.escapeText(hoja.etiqueta ?? '')}
                    </td>

                    <td class="actions">

                        <button
                            class="delete btn-eliminar-hoja"
                            type="button"
                            data-id="${hoja.id}"
                        >
                            Eliminar
                        </button>

                    </td>

                `;

                        fila.dataset.cutlistHoja = JSON.stringify(hoja);
                        tbodyHojas.appendChild(fila);

                    });

                } catch (error) {

                    console.error(
                        'Error al cargar hojas:',
                        error
                    );

                    tbodyHojas.innerHTML = `
                <tr>
                    <td
                        colspan="8"
                        style="text-align:center; color:#dc2626; padding:25px;"
                    >
                        No se pudieron cargar las hojas.
                    </td>
                </tr>
            `;

                }

            }
            window.cargarHojas = cargarHojas;

            // ==========================================
            // CLICK EN CELDA DE HOJA
            // ==========================================

            tbodyHojas.addEventListener('click', function(event) {

                const celda =
                    event.target.closest('.hoja-editable');

                if (!celda) {
                    return;
                }

                if (celda.querySelector('input, select')) {
                    return;
                }

                editarHoja(celda);

            });


            // ==========================================
            // EDITAR HOJA
            // ==========================================

            async function editarHoja(celda) {

                const campo = celda.dataset.campo;
                const valorOriginal = celda.dataset.valor;

                const fila = celda.closest('tr');
                const hojaId = fila.dataset.id;


                // ======================================
                // MATERIAL
                // ======================================

                if (campo === 'material_id') {

                    const select =
                        document.createElement('select');

                    select.innerHTML = `
                <option value="">
                    Cargando...
                </option>
            `;

                    celda.innerHTML = '';
                    celda.appendChild(select);

                    try {

                        const respuesta =
                            await fetch('/api/materiales');

                        const resultado =
                            await respuesta.json();

                        if (!resultado.success) {
                            throw new Error(
                                'No se pudieron cargar los materiales.'
                            );
                        }

                        select.innerHTML = '';

                        resultado.data.forEach(material => {

                            const option =
                                document.createElement('option');

                            option.value = material.id;

                            option.textContent =
                                material.nombre;

                            if (
                                String(material.id) ===
                                String(valorOriginal)
                            ) {
                                option.selected = true;
                            }

                            select.appendChild(option);

                        });

                        select.focus();

                        select.addEventListener(
                            'change',
                            async function() {

                                await guardarHoja(
                                    celda,
                                    hojaId,
                                    campo,
                                    select.value
                                );

                            }
                        );

                        select.addEventListener(
                            'blur',
                            function() {

                                if (
                                    String(select.value) ===
                                    String(valorOriginal)
                                ) {
                                    cargarHojas();
                                }

                            }
                        );

                    } catch (error) {

                        console.error(error);

                        cargarHojas();

                    }

                    return;
                }


                // ======================================
                // LARGO / ANCHO / CANTIDAD / ETIQUETA
                // ======================================

                const input =
                    document.createElement('input');

                input.type =
                    campo === 'etiqueta' ?
                    'text' :
                    'number';


                if (campo !== 'etiqueta') {

                    input.step =
                        campo === 'cantidad' ?
                        '1' :
                        '0.01';

                    input.min =
                        campo === 'cantidad' ?
                        '1' :
                        '0.01';

                }


                input.value = valorOriginal;

                celda.innerHTML = '';

                celda.appendChild(input);

                input.focus();

                input.select();


                let guardado = false;


                async function guardar() {

                    if (guardado) {
                        return;
                    }

                    const nuevoValor =
                        input.value.trim();


                    if (
                        nuevoValor ===
                        valorOriginal
                    ) {

                        cargarHojas();

                        return;
                    }


                    if (!nuevoValor) {

                        alert(
                            'El valor no puede estar vacío.'
                        );

                        input.focus();

                        return;
                    }


                    if (
                        campo !== 'etiqueta' &&
                        Number(nuevoValor) <= 0
                    ) {

                        alert(
                            'El valor debe ser mayor que cero.'
                        );

                        input.focus();

                        return;
                    }


                    guardado = true;

                    await guardarHoja(
                        celda,
                        hojaId,
                        campo,
                        nuevoValor
                    );

                }


                input.addEventListener(
                    'keydown',
                    function(event) {

                        if (event.key === 'Enter') {

                            event.preventDefault();

                            guardar();

                        }

                        if (event.key === 'Escape') {

                            cargarHojas();

                        }

                    }
                );


                input.addEventListener(
                    'blur',
                    function() {

                        guardar();

                    }
                );

            }


            // ==========================================
            // GUARDAR HOJA EN API
            // ==========================================

            async function guardarHoja(
                celda,
                hojaId,
                campo,
                nuevoValor
            ) {

                try {

                    // Obtener datos actuales
                    const respuestaActual =
                        await fetch(
                            `/api/hojas/${hojaId}`
                        );

                    if (!respuestaActual.ok) {
                        throw new Error(
                            'No se pudo obtener la hoja.'
                        );
                    }

                    const resultadoActual =
                        await respuestaActual.json();

                    const hoja =
                        resultadoActual.data;


                    const datos = {

                        largo: Number(hoja.largo),

                        ancho: Number(hoja.ancho),

                        cantidad: Number(hoja.cantidad),

                        material_id: Number(hoja.material_id),

                        etiqueta: hoja.etiqueta ?? ''

                    };


                    // Sustituir el campo modificado

                    if (campo === 'largo') {

                        datos.largo =
                            Number(nuevoValor);

                    }

                    if (campo === 'ancho') {

                        datos.ancho =
                            Number(nuevoValor);

                    }

                    if (campo === 'cantidad') {

                        datos.cantidad =
                            Number(nuevoValor);

                    }

                    if (campo === 'material_id') {

                        datos.material_id =
                            Number(nuevoValor);

                    }

                    if (campo === 'etiqueta') {

                        datos.etiqueta =
                            nuevoValor;

                    }


                    celda.classList.add(
                        'guardando-pieza'
                    );


                    const respuesta =
                        await fetch(
                            `/api/hojas/${hojaId}`, {
                                method: 'PUT',

                                headers: {
                                    'Content-Type': 'application/json',

                                    'Accept': 'application/json'
                                },

                                body: JSON.stringify(datos)
                            }
                        );


                    const resultado =
                        await respuesta.json();


                    if (!respuesta.ok) {

                        let mensaje =
                            resultado.message ||
                            'No se pudo actualizar la hoja.';

                        if (resultado.errors) {

                            mensaje =
                                Object.values(
                                    resultado.errors
                                )
                                .flat()
                                .join(' ');

                        }

                        throw new Error(mensaje);

                    }


                    if (!resultado.success) {

                        throw new Error(
                            resultado.message ||
                            'No se pudo actualizar la hoja.'
                        );

                    }


                    // Recargar datos reales

                    await cargarHojas();


                } catch (error) {

                    console.error(
                        'Error al actualizar hoja:',
                        error
                    );

                    alert(error.message);

                    await cargarHojas();

                } finally {

                    celda.classList.remove(
                        'guardando-pieza'
                    );

                }

            }


            // ==========================================
            // ELIMINAR HOJA
            // ==========================================

            document.addEventListener(
                'click',
                async function(event) {

                    const boton =
                        event.target.closest(
                            '.btn-eliminar-hoja'
                        );

                    if (!boton) {
                        return;
                    }


                    const hojaId =
                        boton.dataset.id;


                    const fila =
                        boton.closest('tr');


                    const etiquetaCelda =
                        fila.querySelector(
                            '[data-campo="etiqueta"]'
                        );


                    const etiqueta =
                        etiquetaCelda?.dataset.valor || '';


                    const confirmar =
                        confirm(
                            `¿Eliminar la hoja${
                        etiqueta
                            ? ` "${etiqueta}"`
                            : ''
                    }?`
                        );


                    if (!confirmar) {
                        return;
                    }


                    boton.disabled = true;

                    boton.textContent =
                        'Eliminando...';


                    try {

                        const respuesta =
                            await fetch(
                                `/api/hojas/${hojaId}`, {
                                    method: 'DELETE',

                                    headers: {
                                        'Accept': 'application/json'
                                    }
                                }
                            );


                        const resultado =
                            await respuesta.json();


                        if (
                            !respuesta.ok ||
                            !resultado.success
                        ) {

                            throw new Error(
                                resultado.message ||
                                'No se pudo eliminar la hoja.'
                            );

                        }


                        await cargarHojas();


                    } catch (error) {

                        console.error(
                            'Error al eliminar hoja:',
                            error
                        );

                        alert(error.message);

                        boton.disabled = false;

                        boton.textContent =
                            'Eliminar';

                    }

                }
            );


            // ==========================================
            // INICIAR
            // ==========================================

            cargarHojas();

        });
    </script>

    <!-- MODAL AGREGAR PIEZA -->

    <div id="modalPieza" class="modal-overlay">

        <div class="modal">

            <div class="modal-header">
                <div>
                    <h2>Agregar pieza</h2>
                    <p>Introduce las características de la pieza.</p>
                </div>

                <button type="button" class="modal-close" id="cerrarModalPieza">
                    ×
                </button>
            </div>

            <form id="formPieza">

                <div class="form-grid">

                    <div class="form-group">
                        <label for="piezaLargo">
                            Largo (cm)
                        </label>

                        <input
                            type="number"
                            id="piezaLargo"
                            min="0.01"
                            step="0.01"
                            required>
                    </div>


                    <div class="form-group">
                        <label for="piezaAncho">
                            Ancho (cm)
                        </label>

                        <input
                            type="number"
                            id="piezaAncho"
                            min="0.01"
                            step="0.01"
                            required>
                    </div>


                    <div class="form-group">
                        <label for="piezaCantidad">
                            Cantidad
                        </label>

                        <input
                            type="number"
                            id="piezaCantidad"
                            min="1"
                            step="1"
                            value="1"
                            required>
                    </div>


                    <div class="form-group">
                        <label for="piezaMaterial">
                            Material
                        </label>

                        <select id="piezaMaterial" required>
                            <option value="">
                                Cargando materiales...
                            </option>
                        </select>
                    </div>


                    <div class="form-group full">
                        <label for="piezaEtiqueta">
                            Etiqueta
                        </label>

                        <input
                            type="text"
                            id="piezaEtiqueta"
                            maxlength="150"
                            placeholder="Ej. Nicholas">
                    </div>

                </div>


                <div class="form-section">

                    <label class="section-label">
                        Dirección del grano
                    </label>

                    <div class="grain-options">

                        <label class="grain-option">
                            <input
                                type="radio"
                                name="direccion_grano"
                                value="horizontal"
                                checked>

                            <span class="grain-symbol">↔</span>

                            <span>
                                Horizontal
                            </span>
                        </label>


                        <label class="grain-option">
                            <input
                                type="radio"
                                name="direccion_grano"
                                value="vertical">

                            <span class="grain-symbol">↕</span>

                            <span>
                                Vertical
                            </span>
                        </label>


                        <label class="grain-option">
                            <input
                                type="radio"
                                name="direccion_grano"
                                value="indiferente">

                            <span class="grain-symbol">＊</span>

                            <span>
                                Indiferente
                            </span>
                        </label>

                    </div>

                </div>


                <div class="form-section">

                    <label class="check-option">

                        <input
                            type="checkbox"
                            id="piezaRotacion"
                            checked>

                        <span>
                            Permitir rotación de la pieza
                        </span>

                    </label>

                </div>


                <div id="mensajePieza" class="form-message"></div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn-secondary"
                        id="cancelarPieza">
                        Cancelar
                    </button>

                    <button
                        type="submit"
                        class="btn-primary"
                        id="guardarPieza">
                        Agregar pieza
                    </button>

                </div>

            </form>

        </div>

    </div>
    <!-- MODAL AGREGAR HOJA -->

    <div id="modalHoja" class="modal-overlay">

        <div class="modal">

            <div class="modal-header">

                <div>
                    <h2>Agregar hoja</h2>
                    <p>Introduce las características de la hoja disponible.</p>
                </div>

                <button
                    type="button"
                    class="modal-close"
                    id="cerrarModalHoja">
                    ×
                </button>

            </div>


            <form id="formHoja">

                <div class="form-grid">

                    <!-- LARGO -->

                    <div class="form-group">

                        <label for="hojaLargo">
                            Largo (cm)
                        </label>

                        <input
                            type="number"
                            id="hojaLargo"
                            min="0.01"
                            step="0.01"
                            required>

                    </div>


                    <!-- ANCHO -->

                    <div class="form-group">

                        <label for="hojaAncho">
                            Ancho (cm)
                        </label>

                        <input
                            type="number"
                            id="hojaAncho"
                            min="0.01"
                            step="0.01"
                            required>

                    </div>


                    <!-- CANTIDAD -->

                    <div class="form-group">

                        <label for="hojaCantidad">
                            Cantidad
                        </label>

                        <input
                            type="number"
                            id="hojaCantidad"
                            min="1"
                            step="1"
                            value="1"
                            required>

                    </div>


                    <!-- MATERIAL -->

                    <div class="form-group">

                        <label for="hojaMaterial">
                            Material
                        </label>

                        <select
                            id="hojaMaterial"
                            required>

                            <option value="">
                                Selecciona un material
                            </option>

                        </select>
                        <div class="cutlist-material-actions">
                            <button type="button" id="btnNuevoMaterialHoja" class="cutlist-material-action">+ Nuevo material</button>
                            <button type="button" id="btnEditarMaterialHoja" class="cutlist-material-action">Editar seleccionado</button>
                        </div>
                        <div id="editorMaterialHoja" class="cutlist-material-editor" hidden>
                            <label for="nombreMaterialHoja" id="tituloEditorMaterialHoja">Nombre del material</label>
                            <input id="nombreMaterialHoja" type="text" maxlength="100" autocomplete="off" placeholder="Ej. Lámina galvanizada calibre 18">
                            <div id="grupoEspesorMaterialHoja" style="margin-top:8px" hidden>
                                <label for="espesorMaterialHoja">Espesor (usa la misma unidad que tu catálogo actual)</label>
                                <input id="espesorMaterialHoja" type="number" min="0.01" step="0.01" placeholder="Ej. 1.20">
                            </div>
                            <div class="cutlist-material-actions">
                                <button type="button" id="btnGuardarMaterialHoja" class="btn-primary">Guardar material</button>
                                <button type="button" id="btnCancelarMaterialHoja" class="btn-secondary">Cancelar</button>
                            </div>
                            <div id="mensajeEditorMaterialHoja" role="status" aria-live="polite"></div>
                        </div>

                    </div>


                    <!-- ETIQUETA -->

                    <div class="form-group full">

                        <label for="hojaEtiqueta">
                            Etiqueta
                        </label>

                        <input
                            type="text"
                            id="hojaEtiqueta"
                            maxlength="150"
                            placeholder="Ej. Charlie">

                    </div>

                </div>


                <div
                    id="mensajeHoja"
                    class="form-message">
                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn-secondary"
                        id="cancelarHoja">
                        Cancelar
                    </button>

                    <button
                        type="submit"
                        class="btn-primary"
                        id="guardarHoja">
                        Agregar hoja
                    </button>

                </div>

            </form>

        </div>

    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const modal = document.getElementById('modalPieza');

            const btnAgregar = document.getElementById('btnAgregarPieza');

            const btnCerrar = document.getElementById('cerrarModalPieza');

            const btnCancelar = document.getElementById('cancelarPieza');

            const form = document.getElementById('formPieza');

            const selectMaterial = document.getElementById('piezaMaterial');

            const mensaje = document.getElementById('mensajePieza');


            // ==========================================
            // ABRIR MODAL
            // ==========================================

            btnAgregar.addEventListener('click', async function() {

                modal.classList.add('active');

                mensaje.className = 'form-message';
                mensaje.textContent = '';

                await cargarMateriales();

            });


            // ==========================================
            // CERRAR MODAL
            // ==========================================

            function cerrarModal() {

                modal.classList.remove('active');

                form.reset();

                document.getElementById('piezaCantidad').value = 1;

                document.getElementById('piezaRotacion').checked = true;

                document.querySelector(
                    'input[name="direccion_grano"][value="horizontal"]'
                ).checked = true;

                mensaje.className = 'form-message';
                mensaje.textContent = '';
            }


            btnCerrar.addEventListener('click', cerrarModal);

            btnCancelar.addEventListener('click', cerrarModal);


            modal.addEventListener('click', function(event) {

                if (event.target === modal) {
                    cerrarModal();
                }

            });


            // ==========================================
            // CARGAR MATERIALES
            // ==========================================

            async function cargarMateriales() {

                try {

                    selectMaterial.innerHTML = `
                <option value="">
                    Cargando materiales...
                </option>
            `;

                    const respuesta = await fetch('/api/materiales');

                    if (!respuesta.ok) {
                        throw new Error('No se pudieron cargar los materiales');
                    }

                    const resultado = await respuesta.json();

                    if (!resultado.success) {
                        throw new Error('La API de materiales devolvió un error');
                    }

                    selectMaterial.innerHTML = `
                <option value="">
                    Selecciona un material
                </option>
            `;

                    resultado.data.forEach(material => {

                        const option = document.createElement('option');

                        option.value = material.id;

                        option.textContent = material.nombre;

                        selectMaterial.appendChild(option);

                    });

                } catch (error) {

                    console.error(error);

                    selectMaterial.innerHTML = `
                <option value="">
                    Error al cargar materiales
                </option>
            `;

                    mostrarMensaje(
                        'No se pudieron cargar los materiales.',
                        'error'
                    );

                }

            }


            // ==========================================
            // GUARDAR PIEZA
            // ==========================================

            form.addEventListener('submit', async function(event) {

                event.preventDefault();


                const largo = document.getElementById('piezaLargo').value;

                const ancho = document.getElementById('piezaAncho').value;

                const cantidad = document.getElementById('piezaCantidad').value;

                const material_id = selectMaterial.value;

                const etiqueta = document.getElementById('piezaEtiqueta').value;

                const permitir_rotacion =
                    document.getElementById('piezaRotacion').checked;


                const direccion_grano =
                    document.querySelector(
                        'input[name="direccion_grano"]:checked'
                    ).value;


                if (!material_id) {

                    mostrarMensaje(
                        'Selecciona un material.',
                        'error'
                    );

                    return;
                }


                const boton = document.getElementById('guardarPieza');

                boton.disabled = true;

                boton.textContent = 'Guardando...';


                try {

                    const respuesta = await fetch('/api/piezas', {

                        method: 'POST',

                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },

                        body: JSON.stringify({

                            largo: Number(largo),

                            ancho: Number(ancho),

                            cantidad: Number(cantidad),

                            material_id: Number(material_id),

                            etiqueta: etiqueta,

                            permitir_rotacion: permitir_rotacion,

                            direccion_grano: direccion_grano

                        })

                    });


                    const resultado = await respuesta.json();


                    if (!respuesta.ok) {

                        let mensajeError =
                            resultado.message ||
                            'No se pudo guardar la pieza.';

                        if (resultado.errors) {

                            const errores =
                                Object.values(resultado.errors)
                                .flat()
                                .join(' ');

                            mensajeError = errores;

                        }

                        throw new Error(mensajeError);

                    }


                    if (!resultado.success) {

                        throw new Error(
                            resultado.message ||
                            'No se pudo guardar la pieza.'
                        );

                    }


                    mostrarMensaje(
                        'Pieza agregada correctamente.',
                        'success'
                    );


                    // Actualizar tabla

                    await cargarPiezas();


                    // Cerrar después de un momento

                    setTimeout(function() {

                        cerrarModal();

                    }, 700);


                } catch (error) {

                    console.error(
                        'Error al guardar pieza:',
                        error
                    );

                    mostrarMensaje(
                        error.message,
                        'error'
                    );

                } finally {

                    boton.disabled = false;

                    boton.textContent = 'Agregar pieza';

                }

            });


            // ==========================================
            // MENSAJES
            // ==========================================

            function mostrarMensaje(texto, tipo) {

                mensaje.textContent = texto;

                mensaje.className =
                    'form-message ' + tipo;

            }


            // ==========================================
            // RECARGAR PIEZAS
            // ==========================================

            async function cargarPiezas() {

                try {

                    const respuesta = await fetch('/api/piezas');

                    if (!respuesta.ok) {
                        throw new Error('No se pudieron cargar las piezas');
                    }

                    const resultado = await respuesta.json();

                    if (!resultado.success) {
                        throw new Error('La API de piezas devolvió un error');
                    }

                    const tarjetas = [document.getElementById('cutlist-pieces'), document.getElementById('cutlist-sheets')];

                    const tbody = tarjetas[0].querySelector('tbody');

                    tbody.innerHTML = '';

                    resultado.data.forEach(pieza => {

                        let grano = '*';

                        if (pieza.direccion_grano === 'horizontal') {
                            grano = '↔';
                        } else if (pieza.direccion_grano === 'vertical') {
                            grano = '↕';
                        }

                        const fila = document.createElement('tr');

                        fila.dataset.id = pieza.id;

                        fila.innerHTML = `

                <td
                    class="pieza-editable"
                    data-campo="largo"
                    data-valor="${pieza.largo}"
                >
                    ${Number(pieza.largo).toFixed(2)} cm
                </td>

                <td
                    class="pieza-editable"
                    data-campo="ancho"
                    data-valor="${pieza.ancho}"
                >
                    ${Number(pieza.ancho).toFixed(2)} cm
                </td>

                <td
                    class="pieza-editable"
                    data-campo="cantidad"
                    data-valor="${pieza.cantidad}"
                >
                    ${pieza.cantidad}
                </td>

                <td
                    class="pieza-editable"
                    data-campo="material_id"
                    data-valor="${pieza.material_id}"
                >
                    <span class="material">
                        ${window.cutlistProjects.escapeText(pieza.material ? pieza.material.nombre : 'Sin material')}
                    </span>
                </td>

                <td
                    class="pieza-editable"
                    data-campo="etiqueta"
                    data-valor="${window.cutlistProjects.escapeText(pieza.etiqueta ?? '')}"
                >
                    ${window.cutlistProjects.escapeText(pieza.etiqueta ?? '')}
                </td>

                <td
                    class="pieza-editable"
                    data-campo="direccion_grano"
                    data-valor="${pieza.direccion_grano}"
                    style="text-align:center;"
                >
                    ${grano}
                </td>

                <td style="text-align:center;">
                    <input
                        type="checkbox"
                        class="pieza-check"
                        data-id="${pieza.id}"
                        data-valor="${pieza.permitir_rotacion ? 1 : 0}"
                        ${pieza.permitir_rotacion ? 'checked' : ''}
                    >
                </td>

                <td class="actions">

                    <button
        class="delete btn-eliminar-pieza"
        type="button"
        data-id="${pieza.id}"
        >
        Eliminar
        </button>

                </td>

            `;

                        fila.dataset.cutlistPieza = JSON.stringify(pieza);
                        tbody.appendChild(fila);

                    });

                } catch (error) {

                    console.error(
                        'Error al cargar piezas:',
                        error
                    );

                }

            }
            // ==========================================
            // EDICIÓN DIRECTA DE PIEZAS
            // ==========================================

            const tablaPiezas = document.getElementById('cutlist-pieces');

            const tbodyPiezas = tablaPiezas.querySelector('tbody');


            // ==========================================
            // CLICK EN UNA CELDA
            // ==========================================

            tbodyPiezas.addEventListener('click', function(event) {

                const celda = event.target.closest('.pieza-editable');

                if (!celda) {
                    return;
                }

                if (celda.querySelector('input, select')) {
                    return;
                }

                editarCelda(celda);

            });


            // ==========================================
            // EDITAR CELDA
            // ==========================================

            async function editarCelda(celda) {

                const campo = celda.dataset.campo;

                const valorOriginal = celda.dataset.valor;

                const fila = celda.closest('tr');

                const piezaId = fila.dataset.id;


                // ======================================
                // MATERIAL
                // ======================================

                if (campo === 'material_id') {

                    const select = document.createElement('select');

                    select.innerHTML = `
            <option value="">Cargando...</option>
        `;

                    celda.innerHTML = '';

                    celda.appendChild(select);

                    try {

                        const respuesta =
                            await fetch('/api/materiales');

                        const resultado =
                            await respuesta.json();

                        select.innerHTML = '';

                        resultado.data.forEach(material => {

                            const option =
                                document.createElement('option');

                            option.value = material.id;

                            option.textContent = material.nombre;

                            if (
                                String(material.id) ===
                                String(valorOriginal)
                            ) {
                                option.selected = true;
                            }

                            select.appendChild(option);

                        });

                        select.focus();

                        select.addEventListener(
                            'change',
                            async function() {

                                await guardarCelda(
                                    celda,
                                    piezaId,
                                    campo,
                                    select.value,
                                    valorOriginal
                                );

                            }
                        );

                        select.addEventListener(
                            'blur',
                            function() {

                                if (
                                    String(select.value) ===
                                    String(valorOriginal)
                                ) {

                                    cargarPiezas();

                                }

                            }
                        );

                    } catch (error) {

                        console.error(error);

                        cargarPiezas();

                    }

                    return;
                }


                // ======================================
                // DIRECCIÓN DE GRANO
                // ======================================

                if (campo === 'direccion_grano') {

                    const select = document.createElement('select');

                    select.innerHTML = `

            <option value="horizontal">
                ↔ Horizontal
            </option>

            <option value="vertical">
                ↕ Vertical
            </option>

            <option value="indiferente">
                * Indiferente
            </option>

        `;

                    select.value = valorOriginal;

                    celda.innerHTML = '';

                    celda.appendChild(select);

                    select.focus();

                    select.addEventListener(
                        'change',
                        async function() {

                            await guardarCelda(
                                celda,
                                piezaId,
                                campo,
                                select.value,
                                valorOriginal
                            );

                        }
                    );

                    select.addEventListener(
                        'blur',
                        function() {

                            if (
                                select.value ===
                                valorOriginal
                            ) {

                                cargarPiezas();

                            }

                        }
                    );

                    return;
                }


                // ======================================
                // LARGO / ANCHO / CANTIDAD / ETIQUETA
                // ======================================

                const input =
                    document.createElement('input');


                input.type =
                    campo === 'etiqueta' ?
                    'text' :
                    'number';


                if (campo !== 'etiqueta') {

                    input.step =
                        campo === 'cantidad' ?
                        '1' :
                        '0.01';

                    input.min =
                        campo === 'cantidad' ?
                        '1' :
                        '0.01';

                }


                input.value = valorOriginal;

                celda.innerHTML = '';

                celda.appendChild(input);

                input.focus();

                input.select();


                let guardado = false;


                async function guardar() {

                    if (guardado) {
                        return;
                    }

                    const nuevoValor =
                        input.value.trim();


                    if (
                        nuevoValor ===
                        valorOriginal
                    ) {

                        cargarPiezas();

                        return;

                    }


                    if (!nuevoValor) {

                        alert('El valor no puede estar vacío.');

                        input.focus();

                        return;

                    }


                    if (
                        campo !== 'etiqueta' &&
                        Number(nuevoValor) <= 0
                    ) {

                        alert('El valor debe ser mayor que cero.');

                        input.focus();

                        return;

                    }


                    guardado = true;


                    await guardarCelda(
                        celda,
                        piezaId,
                        campo,
                        nuevoValor,
                        valorOriginal
                    );

                }


                input.addEventListener(
                    'keydown',
                    function(event) {

                        if (event.key === 'Enter') {

                            event.preventDefault();

                            guardar();

                        }

                        if (event.key === 'Escape') {

                            cargarPiezas();

                        }

                    }
                );


                input.addEventListener(
                    'blur',
                    function() {

                        guardar();

                    }
                );

            }


            // ==========================================
            // GUARDAR EN API
            // ==========================================

            async function guardarCelda(
                celda,
                piezaId,
                campo,
                nuevoValor,
                valorOriginal
            ) {

                const fila =
                    celda.closest('tr');


                // Obtener todos los valores actuales
                // de la fila

                const celdas =
                    fila.querySelectorAll(
                        '.pieza-editable'
                    );


                const datos = {

                    largo: Number(
                        celdas[0].dataset.valor
                    ),

                    ancho: Number(
                        celdas[1].dataset.valor
                    ),

                    cantidad: Number(
                        celdas[2].dataset.valor
                    ),

                    material_id: Number(
                        celdas[3].dataset.valor
                    ),

                    etiqueta: celdas[4].dataset.valor,

                    direccion_grano: celdas[5].dataset.valor,

                    permitir_rotacion: fila.querySelector(
                        '.pieza-check'
                    ).checked

                };


                // Sustituir el valor que estamos editando

                if (campo === 'largo') {

                    datos.largo =
                        Number(nuevoValor);

                }

                if (campo === 'ancho') {

                    datos.ancho =
                        Number(nuevoValor);

                }

                if (campo === 'cantidad') {

                    datos.cantidad =
                        Number(nuevoValor);

                }

                if (campo === 'material_id') {

                    datos.material_id =
                        Number(nuevoValor);

                }

                if (campo === 'etiqueta') {

                    datos.etiqueta =
                        nuevoValor;

                }

                if (campo === 'direccion_grano') {

                    datos.direccion_grano =
                        nuevoValor;

                }


                celda.classList.add(
                    'guardando-pieza'
                );


                try {

                    const respuesta =
                        await fetch(
                            `/api/piezas/${piezaId}`, {
                                method: 'PUT',

                                headers: {
                                    'Content-Type': 'application/json',

                                    'Accept': 'application/json'
                                },

                                body: JSON.stringify(datos)
                            }
                        );


                    const resultado =
                        await respuesta.json();


                    if (!respuesta.ok) {

                        let mensaje =
                            resultado.message ||
                            'No se pudo actualizar la pieza.';


                        if (resultado.errors) {

                            mensaje =
                                Object.values(
                                    resultado.errors
                                )
                                .flat()
                                .join(' ');

                        }

                        throw new Error(mensaje);

                    }


                    if (!resultado.success) {

                        throw new Error(
                            resultado.message ||
                            'No se pudo actualizar la pieza.'
                        );

                    }


                    // Volvemos a consultar la API
                    // para mostrar el dato actualizado

                    await cargarPiezas();


                } catch (error) {

                    console.error(
                        'Error al actualizar pieza:',
                        error
                    );

                    celda.classList.add(
                        'pieza-error'
                    );

                    alert(error.message);

                    await cargarPiezas();


                } finally {

                    celda.classList.remove(
                        'guardando-pieza'
                    );

                }

            }

            window.cargarPiezas = cargarPiezas;
            cargarPiezas();


            // ==========================================
            // CAMBIAR ROTACIÓN DIRECTAMENTE
            // ==========================================

            document.addEventListener('click', async function(event) {

                const checkbox = event.target.closest('.pieza-check');

                if (!checkbox) {
                    return;
                }

                const piezaId = checkbox.dataset.id;

                const nuevoValor = checkbox.checked;

                checkbox.disabled = true;

                try {

                    // Obtener datos actuales de la pieza
                    const respuestaActual = await fetch(
                        `/api/piezas/${piezaId}`
                    );

                    if (!respuestaActual.ok) {
                        throw new Error(
                            'No se pudo obtener la pieza.'
                        );
                    }

                    const resultadoActual =
                        await respuestaActual.json();

                    const pieza =
                        resultadoActual.data;


                    // Mantener todos los datos actuales
                    const datos = {

                        largo: Number(pieza.largo),

                        ancho: Number(pieza.ancho),

                        cantidad: Number(pieza.cantidad),

                        material_id: Number(pieza.material_id),

                        etiqueta: pieza.etiqueta ?? '',

                        direccion_grano: pieza.direccion_grano,

                        permitir_rotacion: nuevoValor

                    };


                    // Actualizar
                    const respuesta = await fetch(
                        `/api/piezas/${piezaId}`, {
                            method: 'PUT',

                            headers: {
                                'Content-Type': 'application/json',

                                'Accept': 'application/json'
                            },

                            body: JSON.stringify(datos)
                        }
                    );


                    const resultado =
                        await respuesta.json();


                    if (!respuesta.ok) {

                        throw new Error(
                            resultado.message ||
                            'No se pudo actualizar la rotación.'
                        );

                    }


                    // Recargar tabla con los datos reales
                    await cargarPiezas();


                } catch (error) {

                    console.error(
                        'Error al cambiar rotación:',
                        error
                    );

                    alert(error.message);

                    // Recuperar estado anterior
                    checkbox.checked = !nuevoValor;


                } finally {

                    checkbox.disabled = false;

                }

            });

            // ==========================================
            // ELIMINAR PIEZA
            // ==========================================

            document.addEventListener('click', async function(event) {

                const boton = event.target.closest('.btn-eliminar-pieza');

                if (!boton) {
                    return;
                }

                const piezaId = boton.dataset.id;

                const fila = boton.closest('tr');

                const celdaEtiqueta =
                    fila.querySelectorAll('.pieza-editable')[4];

                const etiqueta =
                    celdaEtiqueta?.dataset.valor || '';

                const confirmar = confirm(
                    `¿Eliminar la pieza${etiqueta ? ` "${etiqueta}"` : ''}?`
                );

                if (!confirmar) {
                    return;
                }

                boton.disabled = true;
                boton.textContent = 'Eliminando...';

                try {

                    const respuesta = await fetch(
                        `/api/piezas/${piezaId}`, {
                            method: 'DELETE',
                            headers: {
                                'Accept': 'application/json'
                            }
                        }
                    );

                    const resultado = await respuesta.json();

                    if (!respuesta.ok || !resultado.success) {

                        throw new Error(
                            resultado.message ||
                            'No se pudo eliminar la pieza.'
                        );

                    }

                    await cargarPiezas();

                } catch (error) {

                    console.error(
                        'Error al eliminar pieza:',
                        error
                    );

                    alert(error.message);

                    boton.disabled = false;
                    boton.textContent = 'Eliminar';

                }

            });
        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const modal =
                document.getElementById('modalHoja');

            const btnAgregar =
                document.getElementById('btnAgregarHoja');

            const btnCerrar =
                document.getElementById('cerrarModalHoja');

            const btnCancelar =
                document.getElementById('cancelarHoja');

            const form =
                document.getElementById('formHoja');

            const selectMaterial =
                document.getElementById('hojaMaterial');

            const mensaje =
                document.getElementById('mensajeHoja');


            // ==========================================
            // ABRIR MODAL
            // ==========================================

            btnAgregar.addEventListener(
                'click',
                async function() {

                    modal.classList.add('active');

                    mensaje.className =
                        'form-message';

                    mensaje.textContent = '';

                    await cargarMaterialesHoja();

                }
            );


            // ==========================================
            // CERRAR MODAL
            // ==========================================

            function cerrarModalHoja() {

                modal.classList.remove('active');

                form.reset();

                document.getElementById(
                    'hojaCantidad'
                ).value = 1;

                mensaje.className =
                    'form-message';

                mensaje.textContent = '';

            }


            btnCerrar.addEventListener(
                'click',
                cerrarModalHoja
            );

            btnCancelar.addEventListener(
                'click',
                cerrarModalHoja
            );


            modal.addEventListener(
                'click',
                function(event) {

                    if (event.target === modal) {

                        cerrarModalHoja();

                    }

                }
            );


            // ==========================================
            // CARGAR MATERIALES
            // ==========================================

            async function cargarMaterialesHoja() {

                try {

                    selectMaterial.innerHTML = `
                <option value="">
                    Cargando materiales...
                </option>
            `;


                    const respuesta =
                        await fetch('/api/materiales');


                    if (!respuesta.ok) {

                        throw new Error(
                            'No se pudieron cargar los materiales.'
                        );

                    }


                    const resultado =
                        await respuesta.json();


                    if (!resultado.success) {

                        throw new Error(
                            'La API de materiales devolvió un error.'
                        );

                    }


                    selectMaterial.innerHTML = `
                <option value="">
                    Selecciona un material
                </option>
            `;


                    resultado.data.forEach(
                        material => {

                            const option =
                                document.createElement(
                                    'option'
                                );

                            option.value =
                                material.id;

                            option.textContent =
                                material.nombre;

                            selectMaterial.appendChild(
                                option
                            );

                        }
                    );


                } catch (error) {

                    console.error(
                        'Error al cargar materiales:',
                        error
                    );


                    selectMaterial.innerHTML = `
                <option value="">
                    Error al cargar materiales
                </option>
            `;


                    mostrarMensajeHoja(
                        error.message,
                        'error'
                    );

                }

            }


            // ==========================================
            // GUARDAR HOJA
            // ==========================================

            form.addEventListener(
                'submit',
                async function(event) {

                    event.preventDefault();


                    const largo =
                        document.getElementById(
                            'hojaLargo'
                        ).value;


                    const ancho =
                        document.getElementById(
                            'hojaAncho'
                        ).value;


                    const cantidad =
                        document.getElementById(
                            'hojaCantidad'
                        ).value;


                    const material_id =
                        selectMaterial.value;


                    const etiqueta =
                        document.getElementById(
                            'hojaEtiqueta'
                        ).value;


                    // Validar material

                    if (!material_id) {

                        mostrarMensajeHoja(
                            'Selecciona un material.',
                            'error'
                        );

                        return;

                    }


                    const boton =
                        document.getElementById(
                            'guardarHoja'
                        );


                    boton.disabled = true;

                    boton.textContent =
                        'Guardando...';


                    try {

                        const respuesta =
                            await fetch(
                                '/api/hojas', {
                                    method: 'POST',

                                    headers: {
                                        'Content-Type': 'application/json',

                                        'Accept': 'application/json'
                                    },

                                    body: JSON.stringify({

                                        largo: Number(largo),

                                        ancho: Number(ancho),

                                        cantidad: Number(cantidad),

                                        material_id: Number(material_id),

                                        etiqueta: etiqueta

                                    })

                                }
                            );


                        const resultado =
                            await respuesta.json();


                        if (!respuesta.ok) {

                            let mensajeError =
                                resultado.message ||
                                'No se pudo guardar la hoja.';


                            if (resultado.errors) {

                                mensajeError =
                                    Object.values(
                                        resultado.errors
                                    )
                                    .flat()
                                    .join(' ');

                            }


                            throw new Error(
                                mensajeError
                            );

                        }


                        if (!resultado.success) {

                            throw new Error(
                                resultado.message ||
                                'No se pudo guardar la hoja.'
                            );

                        }


                        mostrarMensajeHoja(
                            'Hoja agregada correctamente.',
                            'success'
                        );

                        // Actualizar tabla

                        await window.cargarHojas();


                        // Cerrar modal

                        setTimeout(
                            function() {

                                cerrarModalHoja();

                            },
                            700
                        );


                    } catch (error) {

                        console.error(
                            'Error al guardar hoja:',
                            error
                        );


                        mostrarMensajeHoja(
                            error.message,
                            'error'
                        );


                    } finally {

                        boton.disabled = false;

                        boton.textContent =
                            'Agregar hoja';

                    }

                }
            );


            // ==========================================
            // MENSAJES
            // ==========================================

            function mostrarMensajeHoja(
                texto,
                tipo
            ) {

                mensaje.textContent =
                    texto;

                mensaje.className =
                    'form-message ' + tipo;

            }


        });
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // ==========================================
            // ELEMENTOS
            // ==========================================

            const kerf =
                document.getElementById('opcionKerf');

            const separarMateriales =
                document.getElementById(
                    'opcionSepararMateriales'
                );

            const considerarGrano =
                document.getElementById(
                    'opcionConsiderarGrano'
                );

            const permitirRotacion =
                document.getElementById(
                    'opcionPermitirRotacion'
                );
            const ladoMinimoRetal = document.getElementById('opcionLadoMinimoRetal');
            const areaMinimaRetal = document.getElementById('opcionAreaMinimaRetal');
            const prioridadOptimizacion = document.getElementById('opcionPrioridadOptimizacion');


            // ==========================================
            // CONFIGURACIÓN PREDETERMINADA
            // ==========================================

            const configuracionPredeterminada = {

                kerf: 0.30,

                separar_materiales: true,

                considerar_grano: true,

                permitir_rotacion: true,
                lado_minimo_retal_cm: 10,
                area_minima_retal_cm2: 100,
                prioridad_optimizacion: 'menor_cantidad_tableros'

            };


            // ==========================================
            // LEER CONFIGURACIÓN
            // ==========================================

            function cargarConfiguracion() {
                aplicarConfiguracion(configuracionPredeterminada);
            }

            // ==========================================
            // APLICAR CONFIGURACIÓN A LA PANTALLA
            // ==========================================

            function aplicarConfiguracion(
                configuracion
            ) {

                kerf.value =
                    configuracion.kerf ?? 0.30;


                separarMateriales.checked =
                    configuracion.separar_materiales ??
                    true;


                considerarGrano.checked =
                    configuracion.considerar_grano ??
                    true;


                permitirRotacion.checked =
                    configuracion.permitir_rotacion ??
                    true;
                ladoMinimoRetal.value = configuracion.lado_minimo_retal_cm ?? 10;
                areaMinimaRetal.value = configuracion.area_minima_retal_cm2 ?? 100;
                prioridadOptimizacion.value = ['menor_cantidad_tableros', 'menor_desperdicio', 'mejores_retales'].includes(configuracion.prioridad_optimizacion)
                    ? configuracion.prioridad_optimizacion : 'menor_cantidad_tableros';

            }


            // ==========================================
            // OBTENER CONFIGURACIÓN ACTUAL
            // ==========================================

            function obtenerConfiguracion() {

                return {

                    kerf: Number(kerf.value),

                    separar_materiales: separarMateriales.checked,

                    considerar_grano: considerarGrano.checked,

                    permitir_rotacion: permitirRotacion.checked,
                    lado_minimo_retal_cm: Number(ladoMinimoRetal.value),
                    area_minima_retal_cm2: Number(areaMinimaRetal.value),
                    prioridad_optimizacion: prioridadOptimizacion.value

                };

            }


            // ==========================================
            // GUARDAR CONFIGURACIÓN
            // ==========================================

            function guardarConfiguracion() {
                window.cutlistProjects?.changed();
            }

            // ==========================================
            // CAMBIOS
            // ==========================================

            kerf.addEventListener(
                'change',
                function() {

                    if (Number(kerf.value) < 0) {

                        kerf.value = 0;

                    }

                    guardarConfiguracion();

                }
            );


            for (const campo of [ladoMinimoRetal, areaMinimaRetal]) {
                campo.addEventListener('change', guardarConfiguracion);
            }

            separarMateriales.addEventListener(
                'change',
                guardarConfiguracion
            );


            considerarGrano.addEventListener(
                'change',
                guardarConfiguracion
            );


            permitirRotacion.addEventListener(
                'change',
                guardarConfiguracion
            );
            prioridadOptimizacion.addEventListener('change', guardarConfiguracion);


            // ==========================================
            // CARGAR AL ABRIR LA PÁGINA
            // ==========================================

            cargarConfiguracion();


            // ==========================================
            // HACER DISPONIBLE PARA EL OPTIMIZADOR
            // ==========================================

            window.obtenerConfiguracionCutList = obtenerConfiguracion;
            window.aplicarConfiguracionProyectoCutList = aplicarConfiguracion;

        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const botonOptimizar =
                document.getElementById('btnOptimizar');


            // ==========================================
            // OPTIMIZAR
            // ==========================================

            botonOptimizar.addEventListener(
                'click',
                async function() {

                    botonOptimizar.disabled = true;

                    botonOptimizar.textContent =
                        'Optimizando...';


                    try {

                        // ==================================
                        // OBTENER CONFIGURACIÓN
                        // ==================================

                        const configuracion = {
                            ...window.obtenerConfiguracionCutList(),
                            pesos_hojas: window.obtenerPesosHojasCutList?.() || {}
                        };


                        console.log(
                            'Configuración:',
                            configuracion
                        );


                        // ==================================
                        // ENVIAR A LARAVEL
                        // ==================================

                        const respuesta =
                            await fetch(
                                '/api/cutlist/optimizar', {
                                    method: 'POST',

                                    headers: {
                                        'Content-Type': 'application/json',

                                        'Accept': 'application/json'
                                    },

                                    body: JSON.stringify(
                                        configuracion
                                    )
                                }
                            );


                        const resultado =
                            await respuesta.json();

                        console.log(
                            'Respuesta del optimizador:',
                            resultado
                        );

                        // ==================================
                        // COMPROBAR RESPUESTA
                        // ==================================

                        if (!respuesta.ok) {

                            let mensaje =
                                resultado.message ||
                                'Error al ejecutar la optimización.';


                            if (resultado.errors) {

                                mensaje =
                                    Object.values(
                                        resultado.errors
                                    )
                                    .flat()
                                    .join(' ');

                            }


                            throw new Error(
                                mensaje
                            );

                        }


                        if (!resultado.success) {

                            throw new Error(
                                resultado.message ||
                                'La optimización no pudo ejecutarse.'
                            );

                        }


                        mostrarResultadoCutList(resultado);
                        window.cutlistWorkspace?.show('results');

                        // ==================================
                        // MOSTRAR EN CONSOLA
                        // ==================================

                        console.log(
                            'Respuesta del optimizador:',
                            resultado
                        );


                        console.log(
                            'Configuración recibida:',
                            resultado.resultado.configuracion
                        );

                        console.log(
                            '=== ORIENTACIONES VÁLIDAS ==='
                        );

                        console.log(
                            '===== RESPUESTA COMPLETA ====='
                        );

                        console.log(resultado);

                        console.log(
                            '===== RESULTADO ====='
                        );

                        console.log(
                            resultado.resultado
                        );

                        console.log(
                            '===== COLOCACION ====='
                        );

                        console.log(
                            resultado.resultado?.colocacion
                        );

                        console.log(
                            '===== COLOCADAS ====='
                        );

                        console.log(
                            resultado.resultado?.colocacion?.colocadas
                        );

                        console.log(
                            'VALIDACIÓN:',
                            resultado.resultado.validacion
                        );

                        console.log(
                            '===== NO COLOCADAS ====='
                        );

                        console.log(
                            resultado.resultado?.colocacion?.no_colocadas
                        );

                        resultado.resultado.estadisticas.detalle_hojas
                            .forEach(hoja => {

                                console.log(
                                    `HOJA: ${hoja.etiqueta}`
                                );

                                console.log(
                                    'Material:',
                                    hoja.material
                                );

                                console.log(
                                    'Área hoja:',
                                    hoja.area_hoja
                                );

                                console.log(
                                    'Área piezas:',
                                    hoja.area_piezas
                                );

                                console.log(
                                    'Desperdicio:',
                                    hoja.area_desperdicio
                                );

                                console.log(
                                    'Aprovechamiento:',
                                    hoja.porcentaje_aprovechamiento + '%'
                                );

                                console.table(
                                    hoja.piezas
                                );
                            });

                        console.log(
                            'Hojas:',
                            resultado.resultado.hojas
                        );

                        console.log(
                            '===== ESTADÍSTICAS ====='
                        );

                        console.log(
                            resultado.resultado.estadisticas
                        );

                        console.log(
                            '===== ESTADÍSTICAS POR HOJA ====='
                        );

                        console.table(
                            resultado.resultado.estadisticas.detalle_hojas
                        );



                    } catch (error) {

                        console.error(
                            'Error al optimizar:',
                            error
                        );


                        alert(
                            error.message
                        );


                    } finally {

                        botonOptimizar.disabled = false;

                        botonOptimizar.textContent =
                            '🔵 Optimizar cortes';

                    }

                }
            );

            function mostrarResultadoCutList(resultado) {

                const contenedor =
                    document.getElementById(
                        'resultado-optimizacion'
                    );

                if (!contenedor) {
                    console.error(
                        'No se encontró #resultado-optimizacion'
                    );
                    return;
                }


                // ==========================================
                // VALIDAR RESPUESTA
                // ==========================================

                if (
                    !resultado ||
                    !resultado.resultado ||
                    !resultado.resultado.estadisticas
                ) {

                    console.error(
                        'La respuesta no contiene estadísticas:',
                        resultado
                    );

                    return;
                }


                const estadisticas =
                    resultado.resultado.estadisticas;

                const detalleHojas =
                    estadisticas.detalle_hojas || [];
                const listasCortes = resultado.resultado.lista_cortes || [];
                // Solo presenta el contrato del motor: no recalcula posiciones ni kerf.
                const renderizarSecuenciaCortes = lista => {
                    const escape = value => String(value ?? '').replace(/[&<>"']/g, character => ({
                        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
                    })[character]);
                    const finite = value => value !== null && value !== '' && Number.isFinite(Number(value));
                    const measure = value => finite(value)
                        ? Number(value).toLocaleString('es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' cm'
                        : '—';
                    const cortes = Array.isArray(lista?.cortes) ? lista.cortes : [];
                    const datosValidos = Array.isArray(lista?.cortes)
                        && Number.isInteger(lista.cantidad_cortes) && lista.cantidad_cortes === cortes.length
                        && cortes.every((corte, index) => corte && corte.orden === index + 1
                            && ['vertical', 'horizontal'].includes(corte.tipo)
                            && finite(corte.distancia_borde_bloque) && Number(corte.distancia_borde_bloque) >= 0
                            && finite(corte.longitud) && Number(corte.longitud) > 0
                            && finite(corte.kerf) && Number(corte.kerf) >= 0
                            && ['x', 'y', 'largo', 'ancho'].every(key => finite(corte.bloque?.[key]))
                            && Number(corte.bloque.largo) > 0 && Number(corte.bloque.ancho) > 0);
                    const completa = lista?.lista_completa === true && datosValidos;
                    const filas = cortes.map((corte, index) => {
                        corte = corte && typeof corte === 'object' ? corte : {};
                        const vertical = corte.tipo === 'vertical';
                        const direccion = vertical ? 'Vertical' : corte.tipo === 'horizontal' ? 'Horizontal' : 'Por revisar';
                        // El adaptador de resultados ya escapa rutas internas del árbol.
                        const ruta = String(corte.ruta ?? 'Bloque sin referencia').replace(/&gt;/g, '>');
                        const cutKey = `${Number(lista.hoja_id)}:${Number(lista.hoja_numero)}:${index + 1}`;
                        return `<tr data-cut-key="${cutKey}">
                          <td data-label="Paso"><button type="button" class="cutlist-sequence-step cutlist-cut-step" data-cut-key="${cutKey}" aria-pressed="false"${completa ? '' : ' disabled'} aria-label="Identificar corte ${index + 1} en el plano">${index + 1}</button></td>
                          <td data-label="Corte"><strong>${direccion}</strong><details class="cutlist-sequence-reference"><summary>Referencia</summary><small>${escape(ruta)}<br>Bloque: ${measure(corte.bloque?.largo)} × ${measure(corte.bloque?.ancho)}<br>Origen: X ${measure(corte.bloque?.x)} · Y ${measure(corte.bloque?.y)}<br>Longitud: ${measure(corte.longitud)} · Kerf: ${measure(corte.kerf)}</small></details></td>
                          <td data-label="Medida desde el bloque"><strong>${measure(corte.distancia_borde_bloque)}</strong><small>${vertical ? 'Desde izquierda' : corte.tipo === 'horizontal' ? 'Desde arriba' : 'Por revisar'}</small></td>
                        </tr>`;
                    }).join('');
                    return `<details class="cutlist-cut-sequence">
                      <summary>Secuencia de cortes · ${cortes.length} ${cortes.length === 1 ? 'paso' : 'pasos'}${completa ? '' : ' · Pendiente de revisión'}</summary>
                      <div class="cutlist-cut-sequence-body">
                        <div class="cutlist-sequence-state${completa ? '' : ' is-incomplete'}"${completa ? '' : ' role="alert"'}>${completa ? 'Secuencia verificada' : 'Secuencia incompleta. No utilizar estos pasos como procedimiento completo de corte.'}</div>
                        <p class="cutlist-sequence-note">Selecciona un paso para verlo en el plano. Sigue el orden; mide desde el <strong>bloque actual</strong>. Kerf incluido: <strong>no lo sumes a la medida</strong>.</p>
                        ${cortes.length ? `<table class="cutlist-sequence-table"><caption>Medidas en cm · desde el bloque actual</caption><thead><tr><th scope="col">Paso</th><th scope="col">Corte</th><th scope="col">Medida</th></tr></thead><tbody>${filas}</tbody></table>` : `<p class="cutlist-sequence-empty">${completa ? 'No se requieren cortes: la pieza coincide con las dimensiones de la hoja.' : 'No hay pasos de corte verificados para mostrar.'}</p>`}
                      </div>
                    </details>`;
                };

                // CL-CUT-SELECT: dibuja únicamente cortes completos y coordenadas verificables.
                const renderizarLineasCorte = (lista, hoja) => {
                    const finite = value => typeof value === 'number' && Number.isFinite(value);
                    const length = Number(hoja.largo), width = Number(hoja.ancho);
                    const cuts = Array.isArray(lista?.cortes) ? lista.cortes : [];
                    if (lista?.lista_completa !== true || !Number.isInteger(Number(hoja.hoja_id)) || Number(hoja.hoja_id) <= 0
                        || !Number.isInteger(Number(hoja.hoja_numero)) || Number(hoja.hoja_numero) <= 0 || !Number.isInteger(lista.cantidad_cortes)
                        || lista.cantidad_cortes !== cuts.length || !(length > 0 && width > 0)) return '';
                    const valid = cuts.every((cut, index) => {
                        if (!cut || cut.orden !== index + 1 || !['vertical', 'horizontal'].includes(cut.tipo)
                            || !['desde_x', 'desde_y', 'hasta_x', 'hasta_y', 'distancia_borde_bloque'].every(key => finite(cut[key]))) return false;
                        const {desde_x:x1, desde_y:y1, hasta_x:x2, hasta_y:y2} = cut;
                        return x1 >= 0 && y1 >= 0 && x2 <= length + 0.000001 && y2 <= width + 0.000001
                            && x2 >= x1 && y2 >= y1 && cut.distancia_borde_bloque >= 0
                            && (cut.tipo === 'vertical' ? Math.abs(x2-x1) < 0.000001 && y2 > y1 : Math.abs(y2-y1) < 0.000001 && x2 > x1);
                    });
                    if (!valid) return '';
                    return cuts.map(cut => {
                        const key = `${Number(hoja.hoja_id)}:${Number(hoja.hoja_numero)}:${cut.orden}`;
                        const vertical = cut.tipo === 'vertical';
                        const label = `Corte ${cut.orden}: ${vertical ? 'Vertical' : 'Horizontal'}, a ${cut.distancia_borde_bloque.toFixed(2)} cm desde el borde ${vertical ? 'izquierdo' : 'superior'} del bloque`;
                        return `<div class="cutlist-cut-overlay ${vertical ? 'is-vertical' : 'is-horizontal'}" data-cut-key="${key}" hidden style="left:${cut.desde_x/length*100}%;top:${cut.desde_y/width*100}%;width:${(cut.hasta_x-cut.desde_x)/length*100}%;height:${(cut.hasta_y-cut.desde_y)/width*100}%">
                          <button type="button" class="cutlist-cut-line" data-cut-key="${key}" data-cut-description="${label}" aria-label="${label}" title="${label}" aria-pressed="false"><span class="cutlist-cut-number">${cut.orden}</span></button>
                        </div>`;
                    }).join('');
                };


                // ==========================================
                // RESUMEN GENERAL
                // ==========================================

                // Mantener el desglose real; el sobrante total se compone de
                // desperdicio irrecuperable y retales recuperables.
                const aprovechamiento = Number(estadisticas.porcentaje_aprovechamiento || 0);
                const desperdicioIrrecuperable = Number(estadisticas.porcentaje_desperdicio || 0);
                const retalesRecuperables = Number(estadisticas.porcentaje_retales_recuperables || 0);
                const sobranteTotal = desperdicioIrrecuperable + retalesRecuperables;

                let html = `
                  <div class="resultado-resumen cutlist-simple-summary">
                    <div class="resultado-indicador">
                      <div class="resultado-valor">${estadisticas.hojas_utilizadas}</div>
                      <div class="resultado-label">Hojas utilizadas</div>
                    </div>
                    <div class="resultado-indicador">
                      <div class="resultado-valor">${aprovechamiento.toFixed(2)}%</div>
                      <div class="resultado-label">Área en piezas</div>
                    </div>
                    <div class="resultado-indicador">
                      <div class="resultado-valor">${sobranteTotal.toFixed(2)}%</div>
                      <div class="resultado-label">Sobrante total</div>
                    </div>
                  </div>
                  <details class="cutlist-overall-breakdown">
                    <summary>Desglose de desperdicio y retales</summary>
                    <div class="cutlist-overall-breakdown-grid">
                      <div><strong>${desperdicioIrrecuperable.toFixed(2)}%</strong><span>Desperdicio irrecuperable</span></div>
                      <div><strong>${retalesRecuperables.toFixed(2)}%</strong><span>Retales recuperables</span></div>
                    </div>
                  </details>
                `;


                // ==========================================
                // HOJAS INDIVIDUALES
                // ==========================================

                detalleHojas.forEach(
                    (hoja, indice) => {
                        const listaCortes = listasCortes.find(lista =>
                            String(lista.hoja_id) === String(hoja.hoja_id)
                            && String(lista.hoja_numero) === String(hoja.hoja_numero));
                        const cortesVerificados = listaCortes?.lista_completa === true;

                        html += `

                    <div class="resultado-hoja" data-cut-sheet-key="${Number(hoja.hoja_id)}:${Number(hoja.hoja_numero)}">

                    <div class="resultado-hoja-header">

                        <div>

                            <div class="resultado-hoja-titulo">

                                Hoja ${indice + 1}

                                ${
                                    hoja.etiqueta
                                        ? `— ${hoja.etiqueta}`
                                        : ''
                                }

                            </div>

                            <div class="resultado-hoja-subtitulo">

                                ${hoja.material || ''}

                                ·

                                ${hoja.largo} ×
                                ${Number(hoja.ancho).toFixed(2)} cm

                            </div>

                        </div>


                        <div class="resultado-hoja-aprovechamiento">

                            ${Number(
                                hoja.porcentaje_aprovechamiento
                            ).toFixed(2)}%

                        </div>

                    </div>


                    <details class="cutlist-sheet-technical">
                      <summary>Detalles de esta hoja <span aria-hidden="true">⌄</span></summary>
                      <div class="resultado-hoja-datos">

                        <div>

                            <strong>
                                ${hoja.cantidad_piezas}
                            </strong>

                            piezas

                        </div>


                        <div>

                            <strong>
                                ${Number(
                                    hoja.area_piezas
                                ).toLocaleString()}
                            </strong>

                            cm² utilizados

                        </div>


                        <div>

                            <strong>
                                ${Number(
                                    hoja.area_desperdicio
                                ).toLocaleString()}
                            </strong>

                            cm² de desperdicio irrecuperable

                        </div>

                        <div>
                            <strong>${hoja.cantidad_retales_recuperables || 0}</strong>
                            retales recuperables
                        </div>

                        <div>
                            <strong>${Number(hoja.area_retales_recuperables || 0).toLocaleString('es-MX', { maximumFractionDigits: 2 })}</strong>
                            cm² en retales recuperables
                        </div>

                      </div>
                      ${renderizarSecuenciaCortes(listaCortes)}
                    </details>

                    ${!cortesVerificados ? `
                    <div class="cutlist-cut-warning" role="alert" style="margin:12px 18px;padding:12px;border:1px solid #f59e0b;border-radius:8px;background:#fffbeb;color:#92400e">
                        <strong>Secuencia de corte pendiente de revisión.</strong>
                        El plano muestra el acomodo, pero no hay una secuencia completa verificada para separar todas las piezas. Revisa el procedimiento antes de cortar.
                    </div>` : ''}

                    <!-- La tarjeta de hoja continúa incluyendo plano y lista. -->
                    <!-- ==========================================
                         PLANO DE CORTE
                         ========================================== -->

                    <div class="plano-hoja">

                        <div class="plano-hoja-titulo">
                            Plano de corte
                        </div>

                        <div class="plano-contenedor">

                            <div class="plano-acotado">
                            <div
                                class="plano"
                                data-sheet-length="${Number(hoja.largo)}"
                                data-sheet-width="${Number(hoja.ancho)}"
                                style="
                                    aspect-ratio: ${hoja.largo} / ${hoja.ancho};
                                "
                            >

                                ${(hoja.retales || []).map((retal, indiceRetal) => {
                                    const left = (Number(retal.x) / Number(hoja.largo)) * 100;
                                    const top = (Number(retal.y) / Number(hoja.ancho)) * 100;
                                    const width = (Number(retal.largo) / Number(hoja.largo)) * 100;
                                    const height = (Number(retal.ancho) / Number(hoja.ancho)) * 100;

                                    return `
                                        <div
                                            class="plano-retal ${retal.recuperable ? '' : 'plano-retal-no-recuperable'}"
                                            data-piece-length="${Number(retal.largo)}"
                                            data-piece-width="${Number(retal.ancho)}"
                                            data-piece-x="${Number(retal.x)}"
                                            data-piece-y="${Number(retal.y)}"
                                            style="
                                                left: ${left}%;
                                                top: ${top}%;
                                                width: ${width}%;
                                                height: ${height}%;
                                            "
                                        >
                                            <div class="plano-retal-nombre">${retal.recuperable ? 'Retal' : 'No recuperable'} ${indiceRetal + 1}</div>
                                            <div class="plano-retal-medida">
                                                ${Number(retal.largo).toFixed(2)} × ${Number(retal.ancho).toFixed(2)} cm
                                            </div>
                                        </div>
                                    `;
                                }).join('')}

                                ${(hoja.piezas || []).map(pieza => {

                                    const left =
                                        (
                                            Number(pieza.x) /
                                            Number(hoja.largo)
                                        ) * 100;

                                    const top =
                                        (
                                            Number(pieza.y) /
                                            Number(hoja.ancho)
                                        ) * 100;

                                    const width =
                                        (
                                            Number(pieza.largo) /
                                            Number(hoja.largo)
                                        ) * 100;

                                    const height =
                                        (
                                            Number(pieza.ancho) /
                                            Number(hoja.ancho)
                                        ) * 100;


                                    return `

                                        <div
                                            class="plano-pieza"
                                            data-piece-key="${hoja.hoja_id}:${hoja.hoja_numero}:${pieza.pieza_id}:${pieza.numero}"
                                            data-piece-id="${pieza.pieza_id}"
                                            data-piece-number="${pieza.numero}"
                                            data-piece-length="${Number(pieza.largo)}"
                                            data-piece-width="${Number(pieza.ancho)}"
                                            data-piece-x="${Number(pieza.x)}"
                                            data-piece-y="${Number(pieza.y)}"
                                            data-piece-rotated="${pieza.rotada ? 'Sí' : 'No'}"
                                            style="
                                                left: ${left}%;
                                                top: ${top}%;
                                                width: ${width}%;
                                                height: ${height}%;
                                            "
                                        >

                                            <div class="plano-pieza-nombre">
                                                ${
                                                    pieza.etiqueta ||
                                                    'Sin etiqueta'
                                                }
                                            </div>

                                            <div class="plano-pieza-medida">
                                                ${pieza.largo} ×
                                                ${Number(pieza.ancho).toFixed(2)} cm
                                            </div>

                                            ${
                                                pieza.rotada
                                                    ? `
                                                        <div class="plano-pieza-rotada">
                                                            ↻
                                                        </div>
                                                    `
                                                    : ''
                                            }

                                        </div>

                                    `;

                                }).join('')}

                                ${renderizarLineasCorte(listaCortes, hoja)}
                            </div>

                            <div class="plano-cota-tablero plano-cota-tablero-horizontal">
                                <span>${Number(hoja.largo).toFixed(2)} cm</span>
                            </div>
                            <div class="plano-cota-tablero plano-cota-tablero-vertical">
                                <span>${Number(hoja.ancho).toFixed(2)} cm</span>
                            </div>
                            </div>

                        </div>

                        <div class="plano-medidas">

                            ${hoja.largo} ×
                            ${Number(hoja.ancho).toFixed(2)} cm

                        </div>
                        <p class="cutlist-cut-selection-message" role="status" aria-live="polite">Selecciona un corte en Detalles para mostrarlo en el plano.</p>

                        <div
                            class="plano-seleccion-detalle vacio"
                            data-sheet-key="${hoja.hoja_id}:${hoja.hoja_numero}"
                        >
                            Haz clic en una pieza del plano o de la lista para consultar sus medidas.
                        </div>

                    </div>


                    <!-- ==========================================
                         PIEZAS COLOCADAS
                         ========================================== -->

                    <details class="resultado-piezas cutlist-sheet-pieces">
                        <summary class="resultado-piezas-titulo">Piezas colocadas (${hoja.cantidad_piezas})</summary>
                        <div class="resultado-piezas-lista">

                `;


                        // ======================================
                        // PIEZAS DE LA HOJA
                        // ======================================

                        (hoja.piezas || []).forEach(
                            pieza => {

                                html += `

                        <div
                            class="resultado-pieza"
                            data-piece-key="${hoja.hoja_id}:${hoja.hoja_numero}:${pieza.pieza_id}:${pieza.numero}"
                        >

                            <span>
                                ${
                                    pieza.etiqueta ||
                                    'Sin etiqueta'
                                }
                            </span>

                            <span>
                                ${pieza.largo} ×
                                ${Number(pieza.ancho).toFixed(2)} cm
                            </span>

                            <span>
                                X: ${pieza.x}
                                ·
                                Y: ${pieza.y}
                            </span>

                            <span>
                                ${
                                    pieza.rotada
                                        ? '↻'
                                        : ''
                                }
                            </span>

                        </div>

                    `;
                            }
                        );


                        html += `

                        </div>

                    </details>

                </div>

            `;
                    }
                );


                // ==========================================
                // MOSTRAR RESULTADO
                // ==========================================

                contenedor.innerHTML =
                    html;
                window.mostrarResumenMaterialesCutList?.(
                    resultado.resultado.resumen_materiales, contenedor
                );
                window.inicializarCarruselCutList?.(contenedor);

                // Selección sincronizada entre el plano y la lista.
                // No requiere una consulta adicional al servidor.

                // Acotaciones rojas temporales: aparecen al pasar el mouse por una pieza.
                const NS_SVG = 'http://www.w3.org/2000/svg';

                function quitarCotasHover() {
                    contenedor.querySelectorAll('.plano-cotas-hover').forEach(
                        overlay => overlay.remove()
                    );
                }

                function agregarLineaCota(svg, x1, y1, x2, y2) {
                    const linea = document.createElementNS(NS_SVG, 'line');
                    linea.setAttribute('x1', x1);
                    linea.setAttribute('y1', y1);
                    linea.setAttribute('x2', x2);
                    linea.setAttribute('y2', y2);
                    linea.setAttribute('class', 'plano-cotas-hover-linea');
                    svg.appendChild(linea);
                }

                function agregarTextoCota(svg, x, y, texto, rotacion = 0) {
                    const etiqueta = document.createElementNS(NS_SVG, 'text');
                    etiqueta.setAttribute('x', x);
                    etiqueta.setAttribute('y', y);
                    etiqueta.setAttribute('class', 'plano-cotas-hover-texto');
                    if (rotacion) {
                        etiqueta.setAttribute(
                            'transform',
                            `rotate(${rotacion} ${x} ${y})`
                        );
                    }
                    etiqueta.textContent = texto;
                    svg.appendChild(etiqueta);
                }

                function mostrarCotasPieza(pieza) {
                    quitarCotasHover();

                    const plano = pieza.closest('.plano');
                    if (!plano) return;

                    const largoHoja = Number(plano.dataset.sheetLength);
                    const anchoHoja = Number(plano.dataset.sheetWidth);
                    const largoPieza = Number(pieza.dataset.pieceLength);
                    const anchoPieza = Number(pieza.dataset.pieceWidth);
                    const xPieza = Number(pieza.dataset.pieceX);
                    const yPieza = Number(pieza.dataset.pieceY);

                    if (
                        !largoHoja || !anchoHoja ||
                        !largoPieza || !anchoPieza ||
                        !Number.isFinite(xPieza) || !Number.isFinite(yPieza)
                    ) return;

                    const svg = document.createElementNS(NS_SVG, 'svg');
                    svg.setAttribute('viewBox', `0 0 ${largoHoja} ${anchoHoja}`);
                    svg.setAttribute('preserveAspectRatio', 'none');
                    svg.setAttribute('class', 'plano-cotas-hover');
                    svg.setAttribute('aria-hidden', 'true');

                    // Cota horizontal debajo de la pieza, con extensiones en ambos extremos.
                    const yCota = yPieza + anchoPieza + 1.5;
                    const extension = 1.5;
                    agregarLineaCota(
                        svg, xPieza, yPieza + anchoPieza,
                        xPieza, yCota + extension
                    );
                    agregarLineaCota(
                        svg, xPieza + largoPieza, yPieza + anchoPieza,
                        xPieza + largoPieza, yCota + extension
                    );
                    agregarLineaCota(
                        svg, xPieza, yCota,
                        xPieza + largoPieza, yCota
                    );
                    agregarLineaCota(svg, xPieza, yCota - 1.2, xPieza, yCota + 1.2);
                    agregarLineaCota(
                        svg,
                        xPieza + largoPieza, yCota - 1.2,
                        xPieza + largoPieza, yCota + 1.2
                    );

                    // Cota vertical a la derecha de la pieza.
                    const xCota = xPieza + largoPieza + 1.5;
                    agregarLineaCota(
                        svg, xPieza + largoPieza, yPieza,
                        xCota + extension, yPieza
                    );
                    agregarLineaCota(
                        svg, xPieza + largoPieza, yPieza + anchoPieza,
                        xCota + extension, yPieza + anchoPieza
                    );
                    agregarLineaCota(
                        svg, xCota, yPieza,
                        xCota, yPieza + anchoPieza
                    );
                    agregarLineaCota(svg, xCota - 1.2, yPieza, xCota + 1.2, yPieza);
                    agregarLineaCota(
                        svg,
                        xCota - 1.2, yPieza + anchoPieza,
                        xCota + 1.2, yPieza + anchoPieza
                    );

                    agregarTextoCota(
                        svg,
                        xPieza + largoPieza / 2,
                        yCota + 1.8,
                        `${largoPieza.toFixed(2)} cm`
                    );
                    agregarTextoCota(
                        svg,
                        xCota + 1.8,
                        yPieza + anchoPieza / 2,
                        `${anchoPieza.toFixed(2)} cm`,
                        -90
                    );

                    plano.appendChild(svg);
                }

                contenedor.onpointerover = function(event) {
                    const elemento = event.target.closest('.plano-pieza, .plano-retal');
                    if (!elemento || !contenedor.contains(elemento)) return;
                    if (event.relatedTarget && elemento.contains(event.relatedTarget)) return;

                    const acotado = elemento.closest('.plano-acotado');
                    if (acotado) acotado.classList.add('cotas-elemento-activo');

                    mostrarCotasPieza(elemento);
                };

                contenedor.onpointerout = function(event) {
                    const elemento = event.target.closest('.plano-pieza, .plano-retal');
                    if (!elemento || !contenedor.contains(elemento)) return;
                    if (event.relatedTarget && elemento.contains(event.relatedTarget)) return;

                    const acotado = elemento.closest('.plano-acotado');
                    if (acotado) acotado.classList.remove('cotas-elemento-activo');

                    quitarCotasHover();
                };

                contenedor.onclick = function(event) {
                    const elemento = event.target.closest(
                        '.plano-pieza, .resultado-pieza'
                    );

                    if (!elemento || !contenedor.contains(elemento)) {
                        return;
                    }

                    const clave = elemento.dataset.pieceKey;
                    const tarjetaResultado = elemento.closest('.resultado-hoja');
                    const detalle = tarjetaResultado?.querySelector(
                        '.plano-seleccion-detalle'
                    );

                    if (!clave || !detalle) {
                        return;
                    }

                    // Una sola selección activa: elegir una pieza desactiva el corte.
                    if (tarjetaResultado.dataset.selectedCutKey) {
                        delete tarjetaResultado.dataset.selectedCutKey;
                        window.cutlistCutSelection?.synchronize?.();
                        document.getElementById('resultado-optimizacion')?.dispatchEvent(
                            new CustomEvent('cutlist:cut-selected', { detail: { key: null } })
                        );
                    }

                    const yaSeleccionada = elemento.classList.contains('seleccionada');

                    // Eliminar cotas anteriores para que solo se mida una pieza a la vez.
                    contenedor.querySelectorAll('.plano-cotas, .plano-cotas-overlay').forEach(
                        overlay => overlay.remove()
                    );

                    contenedor.querySelectorAll(
                        '.plano-pieza.seleccionada, .resultado-pieza.seleccionada'
                    ).forEach(item => item.classList.remove('seleccionada'));

                    if (yaSeleccionada) {
                        detalle.classList.add('vacio');
                        detalle.textContent =
                            'Haz clic en una pieza del plano o de la lista para consultar sus medidas.';
                        return;
                    }

                    const piezasRelacionadas = tarjetaResultado.querySelectorAll(
                        `[data-piece-key="${clave}"]`
                    );

                    piezasRelacionadas.forEach(item => {
                        item.classList.add('seleccionada');
                    });

                    const piezaPlano = tarjetaResultado.querySelector(
                        `.plano-pieza[data-piece-key="${clave}"]`
                    );

                    const piezaLista = tarjetaResultado.querySelector(
                        `.resultado-pieza[data-piece-key="${clave}"]`
                    );

                    const origen = piezaPlano || piezaLista;
                    const nombre = origen?.querySelector(
                        '.plano-pieza-nombre'
                    )?.textContent.trim()
                        || piezaLista?.querySelector('span')?.textContent.trim()
                        || 'Sin etiqueta';

                    const datos = {
                        id: origen?.dataset.pieceId || '',
                        numero: origen?.dataset.pieceNumber || '',
                        largo: Number(origen?.dataset.pieceLength || 0),
                        ancho: Number(origen?.dataset.pieceWidth || 0),
                        x: Number(origen?.dataset.pieceX || 0),
                        y: Number(origen?.dataset.pieceY || 0),
                        rotada: origen?.dataset.pieceRotated || 'No'
                    };

                    detalle.classList.remove('vacio');
                    detalle.textContent = '';

                    const titulo = document.createElement('div');
                    const tituloStrong = document.createElement('strong');
                    tituloStrong.textContent = `Pieza ${datos.numero} · ${nombre}`;
                    titulo.appendChild(tituloStrong);

                    const medidas = document.createElement('div');
                    medidas.textContent =
                        `Medidas: ${datos.largo.toFixed(2)} × ${datos.ancho.toFixed(2)} cm`;

                    const posicion = document.createElement('div');
                    posicion.textContent =
                        `Posición: X ${datos.x.toFixed(2)} cm · Y ${datos.y.toFixed(2)} cm`;

                    const orientacion = document.createElement('div');
                    orientacion.textContent =
                        `ID de pieza: ${datos.id} · Rotada: ${datos.rotada}`;

                    detalle.append(titulo, medidas, posicion, orientacion);


                };
            }
        });
    </script>

    <script>
        // CL-S3: medidas calculadas y peso opcional, guardado solo en este navegador.
        (() => {
            const storageKey = 'cutlist_pesos_hojas_v1';
            const units = ['kg_hoja', 'kg_m2'];
            const areaM2 = (length, width) => Number(length) * Number(width) / 10000;
            const validWeight = value => value && units.includes(value.unidad)
                && Number.isFinite(Number(value.valor)) && Number(value.valor) > 0;
            const weightDensity = (weight, area) => validWeight(weight) && area > 0
                ? Number(weight.valor) / (weight.unidad === 'kg_hoja' ? area : 1) : null;
            const format = (number, unit) => number === null || !Number.isFinite(number)
                ? '—' : `${number.toLocaleString('es-MX', { maximumFractionDigits: 5 })} ${unit}`;
            let weights = {};
            // Pesos del borrador actual; se guardan exclusivamente con el proyecto.
            window.setCutlistProjectWeights = value => {
                weights = {};
                Object.entries(value || {}).forEach(([id, weight]) => {
                    if (/^[1-9]\d*$/.test(id) && validWeight(weight)) weights[id] = { unidad: weight.unidad, valor: Number(weight.valor) };
                });
            };

            function materialDensity(sheets, materialId) {
                const references = sheets.filter(sheet => String(sheet.material_id) === String(materialId));
                if (!references.length) return null;
                const densities = references.map(sheet => weightDensity(weights[sheet.id], areaM2(sheet.largo, sheet.ancho)));
                if (densities.some(value => value === null)) return null;
                const density = densities[0];
                return densities.every(value => Math.abs(value - density) <= Math.max(1e-6, Math.abs(density) * 1e-6))
                    ? density : null;
            }

            window.cutlistMeasurements = { areaM2, validWeight, weightDensity, materialDensity };
            window.obtenerPesosHojasCutList = () => {
                const current = {};
                document.querySelectorAll('[data-cutlist-hoja]').forEach(row => {
                    const sheet = JSON.parse(row.dataset.cutlistHoja);
                    if (validWeight(weights[sheet.id])) current[sheet.id] = weights[sheet.id];
                });
                return current;
            };

            document.addEventListener('DOMContentLoaded', () => {
                const cards = [document.getElementById('cutlist-pieces'), document.getElementById('cutlist-sheets')];
                const pieceTable = cards[0]?.querySelector('table');
                const sheetTable = cards[1]?.querySelector('table');
                if (!pieceTable || !sheetTable) return;
                const subtitle = cards[1].querySelector('.card-subtitle');
                subtitle.textContent = 'Peso opcional: kg por hoja o kg/m². Se incluye al guardar este proyecto; los cambios del borrador aún no guardados no se conservan al cerrar.';
                [pieceTable, sheetTable].forEach(table => {
                    const header = table.querySelector('thead tr');
                    for (const title of ['Área', 'Peso (opcional)']) {
                        const th = document.createElement('th');
                        th.textContent = title;
                        header.insertBefore(th, header.lastElementChild);
                    }
                });

                const measureCell = (row, className) => {
                    let cell = row.querySelector(`.${className}`);
                    if (!cell) {
                        cell = document.createElement('td');
                        cell.className = `cutlist-measure-cell ${className}`;
                        row.insertBefore(cell, row.lastElementChild);
                    }
                    return cell;
                };
                const showMeasure = (cell, unitValue, total, unit) => {
                    cell.replaceChildren();
                    cell.append(document.createTextNode(`${format(unitValue, unit)} / unidad`));
                    const totalLabel = document.createElement('small');
                    totalLabel.textContent = `${format(total, unit)} total`;
                    cell.append(totalLabel);
                };
                function refresh() {
                    const sheets = [...sheetTable.querySelectorAll('[data-cutlist-hoja]')]
                        .map(row => JSON.parse(row.dataset.cutlistHoja));
                    sheetTable.querySelectorAll('[data-cutlist-hoja]').forEach(row => {
                        const sheet = JSON.parse(row.dataset.cutlistHoja);
                        const area = areaM2(sheet.largo, sheet.ancho);
                        showMeasure(measureCell(row, 'cutlist-area'), area, area * Number(sheet.cantidad), 'm²');
                        const cell = measureCell(row, 'cutlist-weight');
                        if (cell.querySelector('input')) return;
                        const fields = document.createElement('div');
                        fields.className = 'cutlist-weight-fields';
                        const input = document.createElement('input');
                        input.type = 'number'; input.min = '0.000001'; input.step = 'any'; input.placeholder = 'Sin dato';
                        input.setAttribute('aria-label', `Peso opcional de hoja ${sheet.id}`);
                        const select = document.createElement('select');
                        select.setAttribute('aria-label', `Unidad de peso de hoja ${sheet.id}`);
                        for (const [value, label] of [['kg_hoja', 'kg por hoja'], ['kg_m2', 'kg por m²']]) {
                            const option = document.createElement('option'); option.value = value; option.textContent = label; select.append(option);
                        }
                        input.value = weights[sheet.id]?.valor ?? '';
                        select.value = weights[sheet.id]?.unidad ?? 'kg_hoja';
                        const help = document.createElement('small');
                        const changeWeight = () => {
                            if (input.value !== '' && (!Number.isFinite(input.valueAsNumber) || input.valueAsNumber <= 0)) {
                                input.setCustomValidity('Introduce un peso mayor a cero o deja el campo vacío.');
                                input.setAttribute('aria-invalid', 'true');
                                delete weights[sheet.id];
                            } else {
                                input.setCustomValidity(''); input.removeAttribute('aria-invalid');
                                if (input.value === '') delete weights[sheet.id];
                                else weights[sheet.id] = { unidad: select.value, valor: input.valueAsNumber };
                            }
                            const density = weightDensity(weights[sheet.id], area);
                            help.textContent = density === null ? 'Sin peso informado' : `${format(density * area, 'kg')} / hoja · ${format(density * area * Number(sheet.cantidad), 'kg')} total`;
                            window.cutlistProjects?.changed();
                            refreshPieces([...sheetTable.querySelectorAll('[data-cutlist-hoja]')]
                                .map(currentRow => JSON.parse(currentRow.dataset.cutlistHoja)));
                        };
                        input.addEventListener('input', changeWeight);
                        select.addEventListener('change', changeWeight);
                        fields.append(input, select); cell.append(fields, help);
                        const density = weightDensity(weights[sheet.id], area);
                        help.textContent = density === null ? 'Sin peso informado' : `${format(density * area, 'kg')} / hoja · ${format(density * area * Number(sheet.cantidad), 'kg')} total`;
                    });
                    refreshPieces(sheets);
                }
                function refreshPieces(sheets) {
                    pieceTable.querySelectorAll('[data-cutlist-pieza]').forEach(row => {
                        const piece = JSON.parse(row.dataset.cutlistPieza);
                        const area = areaM2(piece.largo, piece.ancho);
                        showMeasure(measureCell(row, 'cutlist-area'), area, area * Number(piece.cantidad), 'm²');
                        const density = materialDensity(sheets, piece.material_id);
                        const unitWeight = density === null ? null : density * area;
                        const cell = measureCell(row, 'cutlist-weight');
                        showMeasure(cell, unitWeight, unitWeight === null ? null : unitWeight * Number(piece.cantidad), 'kg');
                        cell.title = density === null ? 'Informa pesos compatibles en todas las hojas de este material para calcular una estimación.' : 'Peso estimado según área y referencia del material; no incluye desperdicio.';
                    });
                }
                new MutationObserver(refresh).observe(pieceTable.querySelector('tbody'), { childList: true });
                new MutationObserver(refresh).observe(sheetTable.querySelector('tbody'), { childList: true });
                refresh();
            });

            window.mostrarResumenMaterialesCutList = (summary, container) => {
                if (!summary || !Array.isArray(summary.materiales)) return;
                const panel = document.createElement('section');
                panel.className = 'cutlist-material-notice';
                panel.setAttribute('aria-label', 'Consumo y faltantes de material');
                const heading = document.createElement('h3'); heading.textContent = 'Consumo y faltantes de material'; panel.append(heading);
                const totals = document.createElement('p');
                totals.textContent = `Área de piezas: ${format(summary.area_total_m2, 'm²')} · Peso estimado de piezas: ${format(summary.peso_total_kg, 'kg')}`;
                panel.append(totals);
                const addLine = (parent, text) => { const line = document.createElement('p'); line.textContent = text; parent.append(line); };
                summary.materiales.forEach(material => {
                    const block = document.createElement('div');
                    block.className = 'cutlist-material-notice' + (Number(material.piezas_pendientes) > 0 ? ' cutlist-material-warning' : '');
                    const title = document.createElement('strong'); title.textContent = material.material || `Material ${material.material_id}`; block.append(title);
                    if (Number(material.piezas_pendientes) === 0) {
                        addLine(block, 'Material suficiente: todas las piezas quedaron colocadas.');
                    } else {
                        addLine(block, `${material.piezas_pendientes} piezas pendientes · ${format(material.area_pendiente_m2, 'm²')} de piezas sin colocar.`);
                        if (['estimado', 'estimado_parcial'].includes(material.estado_estimacion)
                            && Number.isInteger(material.hojas_adicionales_estimadas)) {
                            addLine(block, `Hojas adicionales estimadas para piezas compatibles: ${material.hojas_adicionales_estimadas}.`);
                        } else {
                            addLine(block, 'Hojas adicionales: no se pudo determinar una estimación con los formatos y límites disponibles.');
                        }
                        (material.tipos_hoja_estimados || []).forEach(sheet => addLine(block, `${sheet.hojas_adicionales} hojas de ${sheet.largo} × ${sheet.ancho} cm (formato de hoja ${sheet.hoja_id}).`));
                        if (material.incompatibles_grano) addLine(block, `${material.incompatibles_grano} piezas incompatibles con grano/rotación: comprar más hojas no resuelve esta restricción.`);
                        if (material.incompatibles_dimension) addLine(block, `${material.incompatibles_dimension} piezas no caben en los formatos disponibles.`);
                        if (material.sin_formato_disponible) addLine(block, `${material.sin_formato_disponible} piezas sin un formato de hoja del material disponible.`);
                    }
                    (material.avisos || []).forEach(message => addLine(block, String(message)));
                    panel.append(block);
                });
                (summary.avisos || []).forEach(message => addLine(panel,
                    typeof message === 'object' && message !== null ? String(message.mensaje || '') : String(message)));
                addLine(panel, 'Estimación geométrica: respeta dimensiones, grano, giro y kerf. El peso es opcional y no modifica el acomodo.');
                const details = document.createElement('details');
                details.className = 'cutlist-material-details';
                // Mostrar advertencias relevantes automáticamente; los demás detalles se consultan a demanda.
                details.open = summary.materiales.some(material => Number(material.piezas_pendientes) > 0)
                    || (summary.avisos || []).length > 0;
                const title = document.createElement('summary');
                title.textContent = details.open ? 'Materiales · Revisar avisos' : 'Materiales · Ver detalle';
                details.addEventListener('toggle', () => {
                    title.textContent = details.open ? 'Materiales · Ocultar detalle' : 'Materiales · Ver detalle';
                });
                details.append(title, panel);
                if (details.open) details.classList.add('cutlist-show-warning');
                const indicators = container.querySelector('.resultado-resumen');
                if (indicators) indicators.after(details);
                else container.prepend(details);
            };
        })();
    </script>


    <script>
        // CL-S5: paneles reutilizan formularios y resultados existentes.
        document.addEventListener('DOMContentLoaded', () => {
            const workspace = document.getElementById('cutlist-workspace');
            const tabs = [...document.querySelectorAll('.cutlist-mobile-tabs [role="tab"]')];
            const names = ['configuration', 'results'];
            const show = (name, focus = false) => {
                if (!names.includes(name)) return;
                const previousPanel = document.getElementById(name === 'results' ? 'cutlist-config-panel' : 'cutlist-results-panel');
                const moveFocus = focus || (window.matchMedia('(max-width: 900px)').matches
                    && previousPanel.contains(document.activeElement));
                workspace.dataset.activePanel = name;
                tabs.forEach((tab, index) => {
                    const selected = names[index] === name;
                    tab.setAttribute('aria-selected', String(selected));
                    tab.tabIndex = selected ? 0 : -1;
                    if (selected && moveFocus) tab.focus();
                });
            };
            window.cutlistWorkspace = { show };
            tabs.forEach((tab, index) => {
                tab.addEventListener('click', () => show(names[index]));
                tab.addEventListener('keydown', event => {
                    let target;
                    if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') target = 1 - index;
                    else if (event.key === 'Home') target = 0;
                    else if (event.key === 'End') target = 1;
                    if (target !== undefined) { event.preventDefault(); show(names[target], true); }
                });
            });
            ['cutlist-pieces', 'cutlist-sheets', 'cutlist-options'].forEach(id => {
                const card = document.getElementById(id);
                const header = card.querySelector('.card-header');
                const content = document.createElement('div');
                content.className = 'cutlist-section-content'; content.id = `${id}-content`;
                [...card.children].filter(child => child !== header).forEach(child => content.append(child));
                card.append(content);
                const toggle = document.createElement('button');
                toggle.type = 'button'; toggle.className = 'cutlist-section-toggle'; toggle.textContent = '−';
                toggle.setAttribute('aria-expanded', 'true'); toggle.setAttribute('aria-controls', content.id);
                toggle.setAttribute('aria-label', `Plegar o desplegar ${card.querySelector('.card-title').textContent.trim()}`);
                toggle.addEventListener('click', () => {
                    content.hidden = !content.hidden;
                    toggle.setAttribute('aria-expanded', String(!content.hidden));
                    toggle.textContent = content.hidden ? '+' : '−';
                });
                header.append(toggle);
                const tbody = card.querySelector('tbody');
                if (tbody) {
                    const labelCells = () => {
                        const labels = [...card.querySelectorAll('thead th')].map(th => th.textContent.trim());
                        tbody.querySelectorAll('tr').forEach(row => [...row.children].forEach((cell, index) => {
                            cell.dataset.label = labels[index] || 'Acciones';
                        }));
                    };
                    new MutationObserver(labelCells).observe(tbody, { childList: true, subtree: true });
                    labelCells();
                }
            });
        });
    </script>


<script>
// CL-PRINT-01: impresión/PDF mediante el navegador; no cambia los resultados del motor.
(() => {
  document.addEventListener('DOMContentLoaded', () => {
    const button = document.getElementById('cutlist-print-project');
    const results = document.getElementById('resultado-optimizacion');
    if (!button || !results) return;
    button.addEventListener('click', () => {
      const sheets = results.querySelectorAll('.resultado-hoja');
      if (!sheets.length) {
        const message = document.getElementById('cutlist-project-message');
        if (message) message.textContent = 'Optimiza el proyecto antes de imprimir o guardarlo como PDF.';
        return;
      }
      const project = document.getElementById('cutlist-project-active');
      const description = document.getElementById('cutlist-project-description-display');
      const title = document.getElementById('cutlist-print-project-title');
      const subtitle = document.getElementById('cutlist-print-project-description');
      if (title) title.textContent = project?.textContent?.trim() || 'Proyecto CutList';
      if (subtitle) subtitle.textContent = description?.textContent?.trim() === 'Sin descripción' ? '' : (description?.textContent?.trim() || '');
      const pending = [...results.querySelectorAll('.cutlist-cut-warning')].length;
      if (pending) {
        const message = document.getElementById('cutlist-project-message');
        if (message) message.textContent = 'Aviso: existen hojas con una secuencia pendiente de revisión. Se incluirá la advertencia en la impresión.';
      }
      window.print(); // Elegir impresora o «Guardar como PDF» en el diálogo del navegador.
    });
  });
})();
</script>

<script>
// CL-PRINT-02: imprimir una sola vez patrones geométricos y secuencias idénticos.
// Solo se agregan clases/etiquetas temporales durante beforeprint; NO se eliminan hojas.
(() => {
  const results = () => document.getElementById('resultado-optimizacion');
  const normalized = value => String(value ?? '').trim().replace(/\s+/g, ' ');
  const number = value => {
    const n = Number(value);
    return Number.isFinite(n) ? n.toFixed(5) : String(value ?? '');
  };
  const geometry = node => ['x', 'y', 'length', 'width'].map(key => number(node.dataset['piece' + key.charAt(0).toUpperCase() + key.slice(1)]));
  const fingerprint = sheet => {
    // Si la secuencia no fue verificada, imprimir la hoja sin agrupar: requiere atención individual.
    if (sheet.querySelector('.cutlist-sequence-state.is-incomplete')) return null;
    const plan = sheet.querySelector('.plano');
    if (!plan) return null;
    const pieces = [...sheet.querySelectorAll('.plano-pieza')].map(piece => [
      ...geometry(piece), normalized(piece.querySelector('.plano-pieza-nombre')?.textContent),
      piece.dataset.pieceRotated || 'No'
    ]).sort((a,b) => JSON.stringify(a).localeCompare(JSON.stringify(b)));
    const offcuts = [...sheet.querySelectorAll('.plano-retal')].map(retal => [
      ...geometry(retal), !retal.classList.contains('plano-retal-no-recuperable')
    ]).sort((a,b) => JSON.stringify(a).localeCompare(JSON.stringify(b)));
    const lines = [...sheet.querySelectorAll('.cutlist-cut-overlay')].map(line => [
      line.classList.contains('is-vertical') ? 'V' : 'H',
      ...['left', 'top', 'width', 'height'].map(key => number(parseFloat(line.style[key]))),
      normalized(line.querySelector('.cutlist-cut-number')?.textContent)
    ]);
    // Incluye referencia de bloque, longitud y kerf: misma apariencia no basta.
    const steps = [...sheet.querySelectorAll('.cutlist-sequence-table tbody tr')].map(row => normalized(row.textContent));
    return JSON.stringify({
      material: normalized(sheet.querySelector('.resultado-hoja-subtitulo')?.textContent),
      sheet: [number(plan.dataset.sheetLength), number(plan.dataset.sheetWidth)],
      utilization: normalized(sheet.querySelector('.resultado-hoja-aprovechamiento')?.textContent),
      pieces, offcuts, lines, steps,
      cutState: normalized(sheet.querySelector('.cutlist-sequence-state')?.textContent)
    });
  };
  function clear() {
    const root = results();
    if (!root) return;
    root.querySelectorAll('.resultado-hoja.cutlist-print-duplicate').forEach(sheet => sheet.classList.remove('cutlist-print-duplicate'));
    root.querySelectorAll('.cutlist-print-repeat-note').forEach(note => note.remove());
  }
  function prepare() {
    clear();
    const root = results();
    if (!root) return;
    const sheets = [...root.querySelectorAll('.cutlist-carousel-slides > .resultado-hoja')];
    const groups = new Map();
    sheets.forEach((sheet, index) => {
      const key = fingerprint(sheet);
      const group = key === null ? null : groups.get(key);
      if (group) {
        group.indices.push(index + 1);
        sheet.classList.add('cutlist-print-duplicate');
      } else if (key !== null) {
        groups.set(key, {sheet, indices:[index + 1]});
      }
    });
    groups.forEach(group => {
      if (group.indices.length < 2) return;
      const note = document.createElement('div');
      note.className = 'cutlist-print-repeat-note';
      note.textContent = `Fabricar ${group.indices.length} hojas con este mismo plano · Hojas ${group.indices.join(', ')}`;
      group.sheet.querySelector('.resultado-hoja-header')?.insertAdjacentElement('afterend', note);
    });
  }
  window.addEventListener('beforeprint', prepare);
  window.addEventListener('afterprint', clear);
})();
</script>

    <script>
      // Los detalles técnicos se despliegan para imprimir y regresan a su estado.
      (() => {
        let previouslyClosed = [];
        window.addEventListener('beforeprint', () => {
          previouslyClosed = [...document.querySelectorAll('#resultado-optimizacion details:not([open])')];
          previouslyClosed.forEach(detail => detail.open = true);
        });
        window.addEventListener('afterprint', () => {
          previouslyClosed.forEach(detail => { if (detail.isConnected) detail.open = false; });
          previouslyClosed = [];
        });
      })();
    </script>
    <script>
        // CL-S4: navegación sin clonar planos ni modificar el resultado del motor.
        (() => {
            let sequence = 0;
            window.inicializarCarruselCutList = container => {
                if (!container) return null;
                const previous = container._cutlistCarousel;
                if (previous && container.contains(previous.region)) return previous;
                const sheets = [...container.querySelectorAll('.resultado-hoja')];
                if (!sheets.length) {
                    delete container._cutlistCarousel;
                    return null;
                }
                const region = document.createElement('section');
                region.className = 'cutlist-carousel';
                region.setAttribute('role', 'region');
                region.setAttribute('aria-roledescription', 'carrusel');
                region.setAttribute('aria-label', 'Planos de corte por hoja');
                region.tabIndex = 0;
                const controls = document.createElement('div');
                controls.className = 'cutlist-carousel-controls cutlist-navigation-v2';
                const navHeading = document.createElement('span');
                navHeading.className = 'cutlist-navigation-title';
                navHeading.textContent = 'Planos de corte';
                controls.append(navHeading);
                const mainNavigation = document.createElement('div');
                mainNavigation.className = 'cutlist-navigation-main';
                controls.append(mainNavigation);
                const rightNavigation = document.createElement('div');
                rightNavigation.className = 'cutlist-navigation-tools';
                controls.append(rightNavigation);
                const makeButton = (label, className, parent) => {
                    const button = document.createElement('button');
                    button.type = 'button'; button.textContent = label; button.className = className;
                    parent.append(button); return button;
                };
                const back = makeButton('‹', 'cutlist-carousel-prev', mainNavigation);
                back.setAttribute('aria-label', 'Hoja anterior');
                back.title = 'Hoja anterior';
                const status = document.createElement('span');
                status.className = 'cutlist-carousel-status';
                status.setAttribute('aria-live', 'polite'); status.setAttribute('aria-atomic', 'true');
                mainNavigation.append(status);
                const next = makeButton('›', 'cutlist-carousel-next', mainNavigation);
                next.setAttribute('aria-label', 'Hoja siguiente');
                next.title = 'Hoja siguiente';
                const picker = document.createElement('label');
                picker.className = 'cutlist-carousel-picker'; picker.append(document.createTextNode('Hoja:'));
                const select = document.createElement('select');
                select.setAttribute('aria-label', 'Seleccionar hoja de corte');
                picker.append(select); rightNavigation.append(picker);
                const toggle = makeButton('Ver todas', 'cutlist-carousel-toggle', rightNavigation);
                toggle.setAttribute('aria-pressed', 'false');
                const hint = document.createElement('p');
                hint.className = 'cutlist-carousel-hint';
                hint.textContent = 'Navega entre hojas con las flechas o el selector. También puedes usar ← y → al enfocar los planos. En móvil, desliza el encabezado de la hoja. La impresión incluye todas.';
                const slides = document.createElement('div');
                slides.className = 'cutlist-carousel-slides';
                slides.id = `cutlist-carousel-slides-${++sequence}`;
                back.setAttribute('aria-controls', slides.id); next.setAttribute('aria-controls', slides.id);
                select.setAttribute('aria-controls', slides.id); toggle.setAttribute('aria-controls', slides.id);
                sheets[0].before(region);
                region.append(controls, hint, slides);
                sheets.forEach((sheet, index) => {
                    sheet.setAttribute('role', 'group');
                    sheet.setAttribute('aria-roledescription', 'diapositiva');
                    sheet.setAttribute('aria-label', `Hoja ${index + 1} de ${sheets.length}`);
                    const option = document.createElement('option');
                    option.value = String(index); option.textContent = `Hoja ${index + 1}`;
                    select.append(option); slides.append(sheet);
                });
                let current = 0;
                let showAll = false;
                const render = () => {
                    // Los overlays de hover no deben quedar pegados al ocultar una hoja.
                    region.querySelectorAll('.plano-cotas-hover').forEach(node => node.remove());
                    region.querySelectorAll('.cotas-elemento-activo').forEach(node => node.classList.remove('cotas-elemento-activo'));
                    sheets.forEach((sheet, index) => { sheet.hidden = !showAll && index !== current; });
                    status.textContent = showAll ? `${sheets.length} hojas visibles` : `Hoja ${current + 1} de ${sheets.length}`;
                    back.disabled = showAll || current === 0;
                    next.disabled = showAll || current === sheets.length - 1;
                    select.value = String(current); select.disabled = showAll || sheets.length === 1;
                    toggle.textContent = showAll ? 'Volver al carrusel' : 'Ver todas';
                    toggle.setAttribute('aria-pressed', String(showAll));
                    toggle.disabled = sheets.length === 1;
                };
                const goTo = index => {
                    if (!Number.isInteger(index)) return;
                    current = Math.max(0, Math.min(sheets.length - 1, index));
                    render();
                };
                back.addEventListener('click', () => goTo(current - 1));
                next.addEventListener('click', () => goTo(current + 1));
                select.addEventListener('change', () => goTo(Number(select.value)));
                toggle.addEventListener('click', () => { showAll = !showAll; render(); });
                region.addEventListener('keydown', event => {
                    if (showAll || event.altKey || event.ctrlKey || event.metaKey || event.shiftKey
                        || event.target.closest('input, select, textarea, button, [contenteditable]:not([contenteditable="false"])')) return;
                    if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
                        event.preventDefault(); goTo(current + (event.key === 'ArrowRight' ? 1 : -1));
                    }
                });
                let touch = null;
                const blockedGesture = target => target.closest('input, select, textarea, button, a, svg, .plano-acotado, .plano-pieza, .resultado-pieza, [contenteditable]:not([contenteditable="false"])');
                region.addEventListener('touchstart', event => {
                    touch = null;
                    if (showAll || event.touches.length !== 1 || blockedGesture(event.target)
                        || window.getSelection()?.isCollapsed === false) return;
                    const point = event.touches[0];
                    touch = { x: point.clientX, y: point.clientY };
                }, { passive: true });
                region.addEventListener('touchmove', event => {
                    if (event.touches.length !== 1) touch = null;
                }, { passive: true });
                region.addEventListener('touchcancel', () => { touch = null; }, { passive: true });
                region.addEventListener('touchend', event => {
                    const start = touch; touch = null;
                    if (!start || showAll || event.changedTouches.length !== 1
                        || window.getSelection()?.isCollapsed === false) return;
                    const point = event.changedTouches[0];
                    const dx = point.clientX - start.x; const dy = point.clientY - start.y;
                    if (Math.abs(dx) >= 60 && Math.abs(dy) <= 35 && Math.abs(dx) > Math.abs(dy) * 1.5) {
                        goTo(current + (dx < 0 ? 1 : -1));
                    }
                }, { passive: true });
                const controller = { region, goTo, get index() { return current; }, get showingAll() { return showAll; } };
                container._cutlistCarousel = controller;
                render();
                return controller;
            };
        })();
    </script>

<script>
// Administración de materiales sin alterar el flujo existente de agregar hojas/piezas.
document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('hojaMaterial');
    const editor = document.getElementById('editorMaterialHoja');
    const input = document.getElementById('nombreMaterialHoja');
    const titulo = document.getElementById('tituloEditorMaterialHoja');
    const mensaje = document.getElementById('mensajeEditorMaterialHoja');
    const guardar = document.getElementById('btnGuardarMaterialHoja');
    const grupoEspesor = document.getElementById('grupoEspesorMaterialHoja');
    const inputEspesor = document.getElementById('espesorMaterialHoja');
    let modo = null;
    let idEditado = null;

    const ocultar = () => {
        editor.hidden = true;
        modo = null;
        idEditado = null;
        input.value = '';
        inputEspesor.value = '';
        grupoEspesor.hidden = true;
        mensaje.textContent = '';
    };
    document.getElementById('btnNuevoMaterialHoja').addEventListener('click', () => {
        modo = 'crear'; idEditado = null;
        grupoEspesor.hidden = false; inputEspesor.value = '';
        titulo.textContent = 'Nombre del nuevo material';
        input.value = ''; mensaje.textContent = '';
        editor.hidden = false; input.focus();
    });
    document.getElementById('btnEditarMaterialHoja').addEventListener('click', () => {
        if (!select.value) {
            alert('Selecciona primero el material que deseas editar.');
            return;
        }
        modo = 'editar'; idEditado = select.value;
        grupoEspesor.hidden = true;
        titulo.textContent = 'Editar nombre del material (cambia en todas las piezas y hojas que lo usan)';
        input.value = select.selectedOptions[0]?.textContent?.trim() || '';
        mensaje.textContent = '';
        editor.hidden = false; input.focus(); input.select();
    });
    document.getElementById('btnCancelarMaterialHoja').addEventListener('click', ocultar);
    document.getElementById('cerrarModalHoja').addEventListener('click', ocultar);
    document.getElementById('cancelarHoja').addEventListener('click', ocultar);
    document.getElementById('btnAgregarHoja').addEventListener('click', ocultar);

    async function refrescarSelect(url, id) {
        const respuesta = await fetch(url, { headers: { 'Accept': 'application/json' } });
        const resultado = await respuesta.json();
        if (!respuesta.ok || !resultado.success || !Array.isArray(resultado.data)) {
            throw new Error('No se pudo actualizar la lista de materiales.');
        }
        select.replaceChildren(new Option('Selecciona un material', ''));
        for (const material of resultado.data) {
            select.add(new Option(material.nombre, String(material.id)));
        }
        select.value = String(id);
        // Actualizar los nombres mostrados en la tabla de hojas/piezas sin tocar sus relaciones.
        if (typeof window.cargarHojas === 'function') await window.cargarHojas();
        if (typeof window.cargarPiezas === 'function') await window.cargarPiezas();
        // Los otros selectores toman este catálogo al abrir sus modales.
    }

    guardar.addEventListener('click', async () => {
        const nombre = input.value.trim().replace(/\s+/g, ' ');
        if (!nombre || nombre.length > 100) {
            mensaje.textContent = 'Escribe un nombre de 1 a 100 caracteres.';
            return;
        }
        if (modo !== 'crear' && modo !== 'editar') return;
        const enEdicion = modo === 'editar';
        const espesor = Number(inputEspesor.value);
        if (!enEdicion && (!inputEspesor.value || !Number.isFinite(espesor) || espesor <= 0)) {
            mensaje.textContent = 'Indica un espesor válido mayor que cero.';
            return;
        }
        const endpoint = enEdicion ? `/api/materiales/${encodeURIComponent(idEditado)}` : '/api/materiales';
        guardar.disabled = true;
        mensaje.textContent = 'Guardando...';
        try {
            const respuesta = await fetch(endpoint, {
                method: enEdicion ? 'PUT' : 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(enEdicion ? { nombre } : { nombre, espesor })
            });
            const resultado = await respuesta.json();
            if (!respuesta.ok || !resultado.success) {
                const errores = resultado.errors ? Object.values(resultado.errors).flat().join(' ') : '';
                throw new Error(errores || resultado.message || 'No se pudo guardar el material.');
            }
            const id = resultado.data?.id ?? idEditado;
            await refrescarSelect('/api/materiales', id);
            ocultar();
        } catch (error) {
            mensaje.textContent = error.message;
        } finally {
            guardar.disabled = false;
        }
    });
});
</script>

    <script>
    // CL-S6: escala solo la representación; no altera dimensiones ni coordenadas de corte.
    (() => {
        const state = new WeakMap();
        let expanded = null;
        function setup(section) {
            if (state.has(section)) return;
            const viewport = section.querySelector('.plano-contenedor');
            const wrapper = section.querySelector('.plano-acotado');
            const plan = section.querySelector('.plano');
            const heading = section.querySelector('.plano-hoja-titulo');
            if (!viewport || !wrapper || !plan || !heading) return;
            const ratio = Number(plan.dataset.sheetLength) / Number(plan.dataset.sheetWidth);
            if (!(ratio > 0) || !Number.isFinite(ratio)) return;
            const toolbar = document.createElement('div');
            toolbar.className = 'plano-hoja-toolbar';
            heading.before(toolbar); toolbar.append(heading);
            const actions = document.createElement('div');
            actions.className = 'cutlist-plan-actions'; toolbar.append(actions);
            const button = (label, title, callback) => {
                const item = document.createElement('button');
                item.type = 'button'; item.textContent = label; item.title = title;
                item.addEventListener('click', callback); actions.append(item); return item;
            };
            const item = { section, viewport, wrapper, ratio, zoom: 1, manual: false };
            state.set(section, item);
            const zoomOut = button('−', 'Alejar plano', () => setZoom(item, item.zoom / 1.2));
            zoomOut.setAttribute('aria-label', 'Alejar plano');
            const indicator = document.createElement('span');
            indicator.className = 'cutlist-zoom-label'; indicator.setAttribute('aria-live', 'polite');
            actions.append(indicator); item.indicator = indicator;
            const zoomIn = button('+', 'Acercar plano', () => setZoom(item, item.zoom * 1.2));
            zoomIn.setAttribute('aria-label', 'Acercar plano');
            button('Ajustar', 'Ajustar plano al panel', () => { item.zoom = 1; item.manual = false; size(item); });
            const fullscreen = button('Ampliar', 'Ampliar el plano de corte', () => toggleExpanded(item));
            fullscreen.setAttribute('aria-pressed', 'false'); item.fullscreen = fullscreen;
            size(item);
        }
        function budget(item) {
            if (item.section.classList.contains('cutlist-plan-expanded')) return Math.max(180, window.innerHeight - 190);
            const panel = document.getElementById('cutlist-results-panel');
            const height = panel?.clientHeight || window.innerHeight;
            // Mantener el plano visible sin depender solamente del ancho de la pantalla.
            return Math.max(170, Math.round(height * 0.48));
        }
        function size(item) {
            if (!item.section.isConnected || item.section.hidden || item.section.closest('[hidden]')) return;
            const available = Math.max(100, item.viewport.clientWidth - 4);
            // El contenedor reserva 40 px a la derecha y 34 px debajo para cotas generales.
            const fitting = Math.min(available, Math.max(100, Math.max(100, budget(item) - 34) * item.ratio + 40));
            const scaled = fitting * item.zoom;
            item.wrapper.style.setProperty('--cutlist-plan-width', `${scaled.toFixed(2)}px`);
            item.indicator.textContent = item.manual ? `${Math.round(item.zoom * 100)}%` : 'Auto';
        }
        function setZoom(item, factor) {
            item.zoom = Math.max(0.5, Math.min(3, factor));
            item.manual = true; size(item);
        }
        function toggleExpanded(item) {
            if (expanded && expanded !== item) toggleExpanded(expanded);
            const opening = !item.section.classList.contains('cutlist-plan-expanded');
            item.section.classList.toggle('cutlist-plan-expanded', opening);
            document.body.classList.toggle('cutlist-plan-open', opening);
            item.fullscreen.textContent = opening ? 'Cerrar ampliación' : 'Ampliar';
            item.fullscreen.setAttribute('aria-pressed', String(opening));
            expanded = opening ? item : null;
            requestAnimationFrame(() => size(item));
        }
        function sync() {
            document.querySelectorAll('#resultado-optimizacion .plano-hoja').forEach(setup);
            document.querySelectorAll('#resultado-optimizacion .plano-hoja:not([hidden])').forEach(section => {
                const item = state.get(section);
                if (item) size(item);
            });
        }
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && expanded) toggleExpanded(expanded);
        });
        document.addEventListener('DOMContentLoaded', () => {
            const results = document.getElementById('resultado-optimizacion');
            if (!results) return;
            new MutationObserver(() => {
                if (expanded && !expanded.section.isConnected) {
                    document.body.classList.remove('cutlist-plan-open'); expanded = null;
                }
                requestAnimationFrame(sync);
            }).observe(results, { childList: true, subtree: true, attributes: true, attributeFilter: ['hidden'] });
            const panel = document.getElementById('cutlist-results-panel');
            if (typeof ResizeObserver !== 'undefined' && panel) new ResizeObserver(() => requestAnimationFrame(sync)).observe(panel);
            window.addEventListener('resize', () => requestAnimationFrame(sync));
            sync();
        });
    })();
    </script>


    <script>
        // CL-S7: contraer datos secundarios sin perder edición, peso o eliminación.
        document.addEventListener('DOMContentLoaded', () => {
            for (const sectionId of ['cutlist-pieces', 'cutlist-sheets']) {
                const section = document.getElementById(sectionId);
                const table = section?.querySelector('table');
                const tbody = table?.querySelector('tbody');
                if (!table || !tbody) continue;
                table.classList.add('cutlist-compact-enabled');
                const decorate = () => {
                    for (const row of tbody.querySelectorAll('tr')) {
                        const cells = [...row.children].filter(node => node.tagName === 'TD');
                        // No mostrar controles en mensajes de carga o error con colspan.
                        if (cells.length < 5 || cells.some(cell => cell.hasAttribute('colspan'))) continue;
                        const actions = cells[cells.length - 1];
                        if (actions.querySelector('.cutlist-row-detail-toggle')) continue;
                        const toggle = document.createElement('button');
                        toggle.type = 'button';
                        toggle.className = 'cutlist-row-detail-toggle';
                        toggle.textContent = 'Detalles';
                        toggle.setAttribute('aria-expanded', 'false');
                        toggle.setAttribute('aria-label', `Mostrar detalles de ${sectionId === 'cutlist-pieces' ? 'la pieza' : 'la hoja'}`);
                        actions.insertBefore(toggle, actions.firstChild);
                    }
                };
                tbody.addEventListener('click', event => {
                    const toggle = event.target.closest('.cutlist-row-detail-toggle');
                    if (!toggle || !tbody.contains(toggle)) return;
                    const row = toggle.closest('tr');
                    const expanded = row.classList.toggle('cutlist-row-expanded');
                    toggle.textContent = expanded ? 'Ocultar detalles' : 'Detalles';
                    toggle.setAttribute('aria-expanded', String(expanded));
                });
                new MutationObserver(decorate).observe(tbody, { childList: true, subtree: true });
                decorate();
            }
        });
    </script>

    <script>
    // CL-S4: columnas configurables por tabla, sólo visibles en este navegador.
    // Las columnas nuevas (Área/Peso) se detectan también al regenerar las filas.
    (() => {
        const fixed = new Set(['largo', 'ancho', 'cantidad', 'material']);
        const names = { largo: 'Largo', ancho: 'Ancho', cantidad: 'Cantidad', material: 'Material',
            etiqueta: 'Etiqueta', grano: 'Grano', rotacion: 'Rotación', area: 'Área', peso: 'Peso (opcional)' };
        const normalize = label => {
            const value = String(label || '').normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
            if (value.startsWith('area')) return 'area';
            if (value.startsWith('peso')) return 'peso';
            if (value.startsWith('rotacion')) return 'rotacion';
            if (value.startsWith('grano')) return 'grano';
            if (value.startsWith('etiqueta')) return 'etiqueta';
            if (value.startsWith('material')) return 'material';
            if (value.startsWith('cantidad')) return 'cantidad';
            if (value.startsWith('ancho')) return 'ancho';
            if (value.startsWith('largo')) return 'largo';
            return value || 'acciones';
        };
        document.addEventListener('DOMContentLoaded', () => {
            ['cutlist-pieces', 'cutlist-sheets'].forEach(sectionId => {
                const section = document.getElementById(sectionId);
                const table = section?.querySelector('table');
                const headRow = table?.querySelector('thead tr');
                const tbody = table?.querySelector('tbody');
                const cardHeader = section?.querySelector('.card-header');
                if (!headRow || !tbody || !cardHeader) return;
                const storageKey = `rijaya_cutlist_columnas_v1_${sectionId}`;
                let saved = {};
                try {
                    const stored = JSON.parse(localStorage.getItem(storageKey) || '{}');
                    if (stored && typeof stored === 'object' && !Array.isArray(stored)) saved = stored;
                } catch (_) { /* Preferencias optativas; no bloquear CutList. */ }
                const defaultVisible = key => fixed.has(key) || key === 'acciones';
                const isVisible = key => fixed.has(key) || key === 'acciones' ||
                    (Object.hasOwn(saved, key) ? saved[key] === true : defaultVisible(key));

                const host = document.createElement('div');
                host.className = 'cutlist-columns-control';
                const trigger = document.createElement('button');
                trigger.type = 'button'; trigger.className = 'cutlist-columns-button';
                trigger.textContent = 'Columnas ▾'; trigger.setAttribute('aria-expanded', 'false');
                trigger.setAttribute('aria-label', 'Elegir columnas visibles');
                const menu = document.createElement('div');
                menu.className = 'cutlist-columns-menu'; menu.hidden = true;
                menu.setAttribute('role', 'group'); menu.setAttribute('aria-label', 'Columnas visibles');
                const heading = document.createElement('p');
                heading.className = 'cutlist-columns-menu-title'; heading.textContent = 'Mostrar columnas';
                const fields = document.createElement('div');
                const actions = document.createElement('div'); actions.className = 'cutlist-columns-actions';
                const reset = document.createElement('button');
                reset.type = 'button'; reset.className = 'cutlist-columns-reset'; reset.textContent = 'Restablecer vista';
                actions.append(reset); menu.append(heading, fields, actions); host.append(trigger, menu);
                const addButton = cardHeader.querySelector('.btn-add');
                if (addButton) addButton.insertAdjacentElement('afterend', host);
                else cardHeader.append(host);

                const columns = () => [...headRow.querySelectorAll('th')].map((th, index, all) => ({
                    th, index, key: index === all.length - 1 ? 'acciones' : normalize(th.textContent)
                }));
                const persist = () => { try { localStorage.setItem(storageKey, JSON.stringify(saved)); } catch (_) {} };
                function sync() {
                    const cols = columns();
                    for (const col of cols) {
                        col.th.classList.toggle('cutlist-column-hidden', !isVisible(col.key));
                    }
                    for (const row of tbody.querySelectorAll('tr')) {
                        const cells = [...row.children].filter(cell => cell.tagName === 'TD');
                        if (cells.some(cell => cell.hasAttribute('colspan'))) continue;
                        cells.forEach((cell, i) => {
                            // Última columna de acciones permanece visible incluso con columnas dinámicas.
                            const key = i === cells.length - 1 ? 'acciones' : cols[i]?.key;
                            cell.classList.toggle('cutlist-column-hidden', key ? !isVisible(key) : false);
                        });
                    }
                }
                function renderChoices() {
                    const keys = [...new Set(columns().map(c => c.key))].filter(key => key !== 'acciones');
                    const currentKeys = [...fields.querySelectorAll('input')].map(input => input.value);
                    if (JSON.stringify(keys) !== JSON.stringify(currentKeys)) {
                        fields.replaceChildren();
                        keys.forEach(key => {
                            const label = document.createElement('label');
                            const checkbox = document.createElement('input');
                            checkbox.type = 'checkbox'; checkbox.value = key;
                            checkbox.checked = isVisible(key);
                            if (fixed.has(key)) {
                                checkbox.disabled = true;
                                checkbox.title = 'Columna esencial';
                            }
                            const span = document.createElement('span');
                            span.textContent = (names[key] || key) + (fixed.has(key) ? ' (fija)' : '');
                            label.append(checkbox, span); fields.append(label);
                        });
                    }
                    fields.querySelectorAll('input').forEach(input => { input.checked = isVisible(input.value); });
                }
                const refresh = () => { renderChoices(); sync(); };
                trigger.addEventListener('click', () => {
                    menu.hidden = !menu.hidden;
                    trigger.setAttribute('aria-expanded', String(!menu.hidden));
                    if (!menu.hidden) renderChoices();
                });
                fields.addEventListener('change', event => {
                    const input = event.target.closest('input[type="checkbox"]');
                    if (!input || fixed.has(input.value)) return;
                    saved[input.value] = input.checked;
                    persist(); sync();
                    const wrapper = section.querySelector('.table-wrapper');
                    if (wrapper) wrapper.scrollLeft = 0;
                });
                reset.addEventListener('click', () => { saved = {}; persist(); refresh(); const wrapper = section.querySelector('.table-wrapper'); if (wrapper) wrapper.scrollLeft = 0; });
                document.addEventListener('pointerdown', event => {
                    if (!menu.hidden && !host.contains(event.target)) {
                        menu.hidden = true; trigger.setAttribute('aria-expanded', 'false');
                    }
                });
                document.addEventListener('keydown', event => {
                    if (event.key === 'Escape' && !menu.hidden) {
                        menu.hidden = true; trigger.setAttribute('aria-expanded', 'false'); trigger.focus();
                    }
                });
                // Sólo observar inserción/eliminación de celdas/filas, no atributos de clase.
                new MutationObserver(refresh).observe(headRow, { childList: true });
                new MutationObserver(refresh).observe(tbody, { childList: true, subtree: true });
                refresh();
            });
        });
    })();
    </script>

    </div>
<script>
// CL-S4: panel derecho de consulta. Se copia SOLO la presentación; los eventos
// y los datos editables permanecen en sus elementos originales de Resultados.
(() => {
  document.addEventListener('DOMContentLoaded', () => {
    const workspace = document.getElementById('cutlist-workspace');
    const results = document.getElementById('resultado-optimizacion');
    const sidebar = document.getElementById('cutlist-details-panel');
    const content = document.getElementById('cutlist-details-content');
    const toggle = document.getElementById('cutlist-details-toggle');
    const close = document.getElementById('cutlist-details-close');
    if (!workspace || !results || !sidebar || !content || !toggle || !close) return;
    const isDesktop = () => window.matchMedia('(min-width: 901px)').matches;
    const setOpen = value => {
      const open = Boolean(value) && isDesktop();
      workspace.classList.toggle('cutlist-details-open', open);
      toggle.setAttribute('aria-expanded', String(open));
      sidebar.setAttribute('aria-hidden', String(!open));
      sidebar.inert = !open;
      toggle.lastElementChild.textContent = open ? '◂' : '▸';
      if (open) refresh(true);
      // El plano debe calcular su tamaño después de cambiar el ancho central.
      window.dispatchEvent(new Event('resize'));
    };
    toggle.addEventListener('click', () => setOpen(!workspace.classList.contains('cutlist-details-open')));
    close.addEventListener('click', () => { setOpen(false); toggle.focus(); });
    const section = (label, node, className = '') => {
      if (!node) return;
      const wrapper = document.createElement('section');
      wrapper.className = 'cutlist-detail-section ' + className;
      const title = document.createElement('h3'); title.textContent = label;
      wrapper.append(title, node.cloneNode(true));
      content.append(wrapper);
    };
    const activeSheet = () => {
      const slides = [...results.querySelectorAll('.cutlist-carousel-slides > .resultado-hoja')];
      return slides.find(sheet => !sheet.hidden) || slides[0] || results.querySelector('.resultado-hoja');
    };
    let signature = '';
    // Advertencia corta en Resultados si el panel Detalles está abierto.
    // Nunca ocultar problemas de material sin dejar una señal visible.
    const warning = document.createElement('div');
    warning.id = 'cutlist-material-alert';
    warning.setAttribute('role','alert');
    warning.hidden = true;
    results.prepend(warning);
    function syncWarning() {
      const open = workspace.classList.contains('cutlist-details-open');
      const material = results.querySelector('.cutlist-material-details');
      const hasNotice = Boolean(material?.classList.contains('cutlist-show-warning'));
      const shouldShow = open && hasNotice;
      if (warning.hidden !== !shouldShow) warning.hidden = !shouldShow;
      const label = 'Hay avisos sobre materiales o piezas pendientes. Consulta Materiales en el panel Detalles.';
      if (shouldShow && warning.textContent !== label) warning.textContent = label;
    }
    function refresh(force = false) {
      syncWarning();
      const sheet = activeSheet();
      const selected = sheet?.querySelector('.plano-pieza.seleccionada, .resultado-pieza.seleccionada');
      const selection = selected?.dataset.pieceKey || '';
      const id = sheet?.getAttribute('aria-label') || '';
      const materialNode = results.querySelector('.cutlist-material-details');
      const technicalNode = sheet?.querySelector('.cutlist-sheet-technical');
      const piecesNode = sheet?.querySelector('.cutlist-sheet-pieces');
      const sequenceNode = sheet?.querySelector('.cutlist-cut-sequence');
      const cutSelection = sheet?.dataset.selectedCutKey || '';
      const key = [results.querySelectorAll('.resultado-hoja').length,id,selection,cutSelection,
        materialNode?.textContent?.length || 0,technicalNode?.textContent?.length || 0,
        piecesNode?.textContent?.length || 0, sequenceNode?.textContent?.length || 0,
        results._cutlistCarousel?.index ?? '', results._cutlistCarousel?.showingAll ?? '',
        results.querySelector('.resultado-resumen.cutlist-simple-summary')?.textContent || ''].join('|');
      if (!force && signature === key) return;
      signature = key;
      content.replaceChildren();
      if (!sheet) {
        const empty=document.createElement('p'); empty.className='cutlist-details-empty';
        empty.textContent='Optimiza el proyecto para consultar sus detalles.';
        content.append(empty); return;
      }
      // Los datos originales permanecen en Resultados. Estas vistas no tienen
      // cálculos ni estado propio: reflejan siempre los valores del optimizador.
      const overall = results.querySelector('.resultado-resumen.cutlist-simple-summary');
      if (overall) {
        const overview = overall.cloneNode(true);
        overview.className = 'cutlist-detail-overview';
        section('Resumen general', overview);
      }
      // Un único estado de navegación: el controlador del carrusel original.
      // No clonar controles: al clonar <select> no se copian con fiabilidad
      // sus propiedades de selección y los botones quedan desacoplados.
      const controller = results._cutlistCarousel;
      if (controller && controller.region?.isConnected) {
        const navigation = document.createElement('div');
        navigation.className = 'cutlist-detail-navigation';
        const main = document.createElement('div');
        main.className = 'cutlist-navigation-main';
        const previous = document.createElement('button');
        previous.type = 'button'; previous.className = 'cutlist-carousel-prev';
        previous.textContent = '‹'; previous.setAttribute('aria-label','Hoja anterior');
        const status = document.createElement('span');
        status.className = 'cutlist-carousel-status';
        status.setAttribute('aria-live', 'polite');
        const next = document.createElement('button');
        next.type = 'button'; next.className = 'cutlist-carousel-next';
        next.textContent = '›'; next.setAttribute('aria-label','Hoja siguiente');
        main.append(previous,status,next);
        const tools = document.createElement('div');
        tools.className = 'cutlist-navigation-tools';
        const label = document.createElement('label');
        label.className = 'cutlist-carousel-picker';
        label.append(document.createTextNode('Hoja:'));
        const select = document.createElement('select');
        select.setAttribute('aria-label','Seleccionar hoja de corte');
        const count = controller.region.querySelectorAll('.cutlist-carousel-slides > .resultado-hoja').length;
        for (let i=0;i<count;i++) {
          const option = document.createElement('option');
          option.value=String(i); option.textContent=`Hoja ${i+1}`;
          select.append(option);
        }
        select.value=String(controller.index);
        label.append(select);
        const all = document.createElement('button');
        all.type = 'button'; all.className = 'cutlist-carousel-toggle';
        all.textContent=controller.showingAll?'Volver al carrusel':'Ver todas';
        all.setAttribute('aria-pressed',String(controller.showingAll));
        const atFirst=controller.index===0, atLast=controller.index===count-1;
        previous.disabled=controller.showingAll||atFirst;
        next.disabled=controller.showingAll||atLast;
        select.disabled=controller.showingAll||count<=1;
        all.disabled=count<=1;
        status.textContent=controller.showingAll?`${count} hojas visibles`:`Hoja ${controller.index+1} de ${count}`;
        tools.append(label,all);
        navigation.append(main,tools);
        section('Hojas',navigation);
      }
      const subtitle=document.createElement('div'); subtitle.className='cutlist-detail-section';
      const name=document.createElement('h3'); name.textContent=id || 'Hoja seleccionada';
      const material=document.createElement('div'); material.textContent=sheet.querySelector('.resultado-hoja-subtitulo')?.textContent.trim() || '';
      material.style.cssText='font-size:11px;color:#64748b;overflow-wrap:anywhere';
      subtitle.append(name, material); content.append(subtitle);
      const selectionDetail=sheet.querySelector('.plano-seleccion-detalle:not(.vacio)');
      if (selectionDetail) {
        const selectedBlock=selectionDetail.cloneNode(true);
        selectedBlock.className='cutlist-selection-card';
        section('Pieza seleccionada',selectedBlock);
      }
      const materialInfo=materialNode?.querySelector('.cutlist-material-notice');
      section('Materiales',materialInfo);
      const breakdown=results.querySelector('.cutlist-overall-breakdown-grid');
      section('Desperdicio y retales',breakdown);
      section('Estadísticas de la hoja',technicalNode?.querySelector('.resultado-hoja-datos'));
      section('Secuencia de cortes',sequenceNode?.querySelector('.cutlist-cut-sequence-body'));
      section('Piezas colocadas',piecesNode?.querySelector('.resultado-piezas-lista'));
      // Alertas de faltantes siempre se conservan visibles en Resultados.
    }
    // La lista del lateral es una vista; delegar clic al elemento real para
    // conservar exactamente la selección/cotas del optimizador existente.
    content.addEventListener('click', event => {
      const proxy = event.target.closest('.cutlist-detail-navigation button');
      if (proxy) {
        const controller=results._cutlistCarousel;
        if (!controller || proxy.disabled) return;
        if (proxy.classList.contains('cutlist-carousel-prev')) controller.goTo(controller.index-1);
        else if (proxy.classList.contains('cutlist-carousel-next')) controller.goTo(controller.index+1);
        else if (proxy.classList.contains('cutlist-carousel-toggle')) {
          controller.region.querySelector('.cutlist-carousel-toggle')?.click();
        }
        refresh(true);
        return;
      }
      const item=event.target.closest('.resultado-pieza[data-piece-key]');
      if (!item) return;
      const sheet=activeSheet();
      const original=[...(sheet?.querySelectorAll('.resultado-pieza[data-piece-key]') || [])]
        .find(node => node.dataset.pieceKey === item.dataset.pieceKey);
      if (!original) return;
      original.click();
      requestAnimationFrame(() => refresh(true));
    });
    content.addEventListener('change', event => {
      const picker = event.target.closest('.cutlist-detail-navigation .cutlist-carousel-picker select');
      if (!picker) return;
      const controller=results._cutlistCarousel;
      if (!controller || controller.showingAll) return;
      controller.goTo(Number(picker.value));
      refresh(true);
    });
    let queued=false;
    const schedule=()=>{ if(queued)return; queued=true; requestAnimationFrame(()=>{queued=false; refresh();}); };
    new MutationObserver(schedule).observe(results, {subtree:true, childList:true, attributes:true, attributeFilter:['hidden','class']});
    window.addEventListener('resize',schedule);
    // Cuando el usuario cambie de hoja, actualizar incluso si no hay selección.
    results.addEventListener('change',schedule);
    results.addEventListener('cutlist:cut-selected',()=>refresh(true));
    sidebar.inert=true;
    schedule();
  });
})();
</script>
<script>
// CL-CUT-SELECT: una selección por hoja; sin estado fuera de los resultados actuales.
(() => {
  document.addEventListener('DOMContentLoaded', () => {
    const results = document.getElementById('resultado-optimizacion');
    if (!results) return;
    const sheets = () => [...results.querySelectorAll('.resultado-hoja[data-cut-sheet-key]')];
    const sheetFor = key => sheets().find(sheet => key.startsWith(sheet.dataset.cutSheetKey + ':'));
    const synchronize = () => {
      document.querySelectorAll('[data-cut-key]').forEach(node => {
        const sheet = sheetFor(node.dataset.cutKey || '');
        const selected = Boolean(sheet && sheet.dataset.selectedCutKey === node.dataset.cutKey);
        node.classList.toggle('is-cut-selected', selected);
        if (node.matches('.cutlist-cut-overlay') && node.hidden === selected) node.hidden = !selected;
        if (node.matches('button')) node.setAttribute('aria-pressed', String(selected));
      });
      sheets().forEach(sheet => {
        const selected = [...sheet.querySelectorAll('.cutlist-cut-line')]
          .find(line => line.dataset.cutKey === sheet.dataset.selectedCutKey);
        const message = sheet.querySelector('.cutlist-cut-selection-message');
        const text = selected ? selected.dataset.cutDescription + '. Seleccionado en el plano y la secuencia.'
          : 'Selecciona un corte en Detalles para mostrarlo en el plano.';
        if (message && message.textContent !== text) message.textContent = text;
      });
    };
    const select = (key, focusStep = false) => {
      const sheet = sheetFor(String(key));
      const line = sheet && [...sheet.querySelectorAll('.cutlist-cut-line')]
        .find(node => node.dataset.cutKey === key);
      if (!sheet || sheet.hidden || !line || line.disabled) return false;
      sheet.dataset.selectedCutKey = key;
      // La selección de una pieza anterior no debe competir con el corte activo.
      results.querySelectorAll('.plano-pieza.seleccionada, .resultado-pieza.seleccionada')
        .forEach(piece => piece.classList.remove('seleccionada'));
      sheet.querySelectorAll('.plano-cotas, .plano-cotas-overlay').forEach(overlay => overlay.remove());
      const pieceDetail = sheet.querySelector('.plano-seleccion-detalle');
      if (pieceDetail) {
        pieceDetail.classList.add('vacio');
        pieceDetail.textContent = 'Selecciona una pieza para consultar sus medidas.';
      }
      synchronize();
      const desktop = window.matchMedia('(min-width: 901px)').matches;
      if (desktop) {
        const toggle = document.getElementById('cutlist-details-toggle');
        if (toggle && toggle.getAttribute('aria-expanded') !== 'true') toggle.click();
      } else {
        const details = sheet.querySelector('.cutlist-sheet-technical');
        const sequence = sheet.querySelector('.cutlist-cut-sequence');
        if (details) details.open = true;
        if (sequence) sequence.open = true;
      }
      results.dispatchEvent(new CustomEvent('cutlist:cut-selected', { detail: { key } }));
      requestAnimationFrame(() => {
        synchronize();
        const scope = desktop ? document.getElementById('cutlist-details-content') : sheet;
        const row = [...(scope?.querySelectorAll('.cutlist-sequence-table tr[data-cut-key]') || [])]
          .find(node => node.dataset.cutKey === key);
        row?.scrollIntoView({ block: 'nearest', inline: 'nearest' });
        if (focusStep) row?.querySelector('.cutlist-cut-step')?.focus({ preventScroll: true });
      });
      return true;
    };
    document.addEventListener('click', event => {
      const control = event.target.closest('.cutlist-cut-line, .cutlist-cut-step, .cutlist-sequence-table tr[data-cut-key]');
      if (!control || control.disabled || !control.dataset.cutKey || event.target.closest('.cutlist-sequence-reference')) return;
      const restoreFocus = control.matches('button.cutlist-cut-step') && document.activeElement === control;
      if (select(control.dataset.cutKey, restoreFocus)) event.preventDefault();
    });
    // Actualiza las copias del panel y nunca retiene referencias a hojas reemplazadas.
    let queued = false;
    new MutationObserver(() => {
      if (queued) return;
      queued = true;
      requestAnimationFrame(() => { queued = false; synchronize(); });
    }).observe(results, { childList: true, subtree: true });
    window.cutlistCutSelection = { select, synchronize };
  });
})();
</script>

<script>
// CL-PRINT-03: aislar la vista de RIJAYA sin tocar el menú ni el layout.
// El nodo se mueve temporalmente, conservando sus eventos y estado en pantalla.
(() => {
  let originalParent = null;
  let originalNextSibling = null;
  let root = null;
  function isolate() {
    if (originalParent) return; // beforeprint puede dispararse más de una vez.
    const candidate = document.querySelector('.cutlist-root');
    if (!candidate || !candidate.parentNode) return;
    root = candidate;
    originalParent = root.parentNode;
    originalNextSibling = root.nextSibling;
    document.body.appendChild(root);
    document.body.classList.add('cutlist-print-isolated');
  }
  function restore() {
    if (!originalParent || !root) return;
    if (originalNextSibling && originalNextSibling.parentNode === originalParent) {
      originalParent.insertBefore(root, originalNextSibling);
    } else {
      originalParent.appendChild(root);
    }
    document.body.classList.remove('cutlist-print-isolated');
    originalParent = null;
    originalNextSibling = null;
    root = null;
  }
  window.addEventListener('beforeprint', isolate);
  window.addEventListener('afterprint', restore);
})();
</script>

<script>
// CL-PRINT-06: construir hojas de impresión independientes, sin alterar el DOM
// de trabajo. Cada patrón ocupa primero una página con plano íntegro y luego
// otra página para su secuencia de cortes.
(() => {
  const doc = () => document.getElementById('cutlist-print-document');
  const results = () => document.getElementById('resultado-optimizacion');
  const text = node => (node?.textContent || '').trim();
  function element(tag, className, value) {
    const node = document.createElement(tag);
    if (className) node.className = className;
    if (value !== undefined) node.textContent = value;
    return node;
  }
  function header(projectName, description, title) {
    const node = element('header', 'cutlist-print-header');
    node.append(element('h1', '', projectName));
    if (description) node.append(element('p', '', description));
    node.append(element('p', '', title));
    return node;
  }
  function build() {
    const out = doc(), root = results();
    if (!out || !root) return;
    out.replaceChildren();
    const projectName = text(document.getElementById('cutlist-project-active')) || 'Proyecto CutList';
    const descRaw = text(document.getElementById('cutlist-project-description-display'));
    const description = descRaw === 'Sin descripción' ? '' : descRaw;
    const sheets = [...root.querySelectorAll('.cutlist-carousel-slides > .resultado-hoja')]
      .filter(sheet => !sheet.classList.contains('cutlist-print-duplicate'));
    for (const [index,sheet] of sheets.entries()) {
      const sourcePlan = sheet.querySelector('.plano-acotado');
      if (!sourcePlan) continue;
      const sheetName = text(sheet.querySelector('.resultado-hoja-titulo')) || `Patrón ${index+1}`;
      const subtitle = text(sheet.querySelector('.resultado-hoja-subtitulo'));
      const efficiency = text(sheet.querySelector('.resultado-hoja-aprovechamiento'));
      const repeat = text(sheet.querySelector('.cutlist-print-repeat-note'));
      const rows = sheet.querySelector('.cutlist-sequence-table');
      const status = sheet.querySelector('.cutlist-sequence-state');
      // Página del plano, sin tablas ni elementos interactivos del sistema.
      const planPage = element('section','cutlist-print-page cutlist-print-plan-page');
      planPage.append(header(projectName,description, `${sheetName} · ${subtitle}`));
      if (repeat) planPage.append(element('div','cutlist-print-repeat',repeat));
      const summary = element('div','cutlist-print-summary');
      summary.append(element('strong','',`Aprovechamiento: ${efficiency}`));
      summary.append(element('span','',`Secuencia: ${rows?.querySelectorAll('tbody tr').length || 0} cortes`));
      if (status?.classList.contains('is-incomplete')) summary.append(element('strong','','ATENCIÓN: secuencia pendiente de revisión'));
      planPage.append(summary);
      const plan = element('div','cutlist-print-plan-one');
      const copy = sourcePlan.cloneNode(true);
      copy.querySelectorAll('.plano-pieza.seleccionada, .cutlist-cut-overlay.is-cut-selected, .cutlist-cut-line.is-cut-selected')
        .forEach(node => node.classList.remove('seleccionada','is-cut-selected'));
      copy.querySelectorAll('.cutlist-cut-overlay').forEach(node => node.hidden = false);
      copy.querySelectorAll('[aria-pressed="true"]').forEach(node => node.setAttribute('aria-pressed','false'));
      const original = sourcePlan.querySelector('.plano');
      const length = Number(original?.dataset.sheetLength), width = Number(original?.dataset.sheetWidth);
      if (length > 0 && width > 0) copy.style.setProperty('--print-ratio', String(length / width));
      copy.style.removeProperty('width');
      copy.style.removeProperty('--cutlist-plan-width');
      plan.append(copy); planPage.append(plan);
      planPage.append(element('p','cutlist-print-page-caption','Plano completo · Piezas, cortes numerados y retales. Medidas en centímetros.'));
      out.append(planPage);
      // Página siguiente: solo secuencia técnica, sin plano fragmentado.
      const sequencePage = element('section','cutlist-print-page cutlist-print-sequence-page');
      sequencePage.append(header(projectName,description,`${sheetName} · Secuencia de fabricación`));
      sequencePage.append(element('h2','cutlist-print-table-title',`Secuencia de cortes (${rows?.querySelectorAll('tbody tr').length || 0})`));
      sequencePage.append(element('p','cutlist-print-table-note','Cada distancia se mide desde el borde del BLOQUE ACTUAL, no desde la lámina completa. El kerf ya está incluido: no sumarlo.'));
      if (rows) {
        // Crear una tabla solo para impresión. No copiar detalles desplegables
        // (ni sus márgenes, botones o estilos de la interfaz interactiva).
        const table = element('table', 'cutlist-print-operations');
        const thead = element('thead');
        const hrow = element('tr');
        ['Paso', 'Orientación', 'Medida', 'Referencia del bloque / operación'].forEach(label => {
          const th = element('th', '', label); th.scope = 'col'; hrow.append(th);
        });
        thead.append(hrow); table.append(thead);
        const tbody = element('tbody');
        for (const [i, originalRow] of [...rows.querySelectorAll('tbody tr')].entries()) {
          const cells = originalRow.querySelectorAll('td');
          if (cells.length < 3) continue;
          const row = element('tr');
          row.append(element('td', '', text(cells[0].querySelector('button')) || String(i + 1)));
          row.append(element('td', '', text(cells[1].querySelector('strong'))));
          const measure = element('td');
          measure.append(element('strong','',text(cells[2].querySelector('strong'))));
          const direction = cells[2].querySelector('small');
          if (direction) measure.append(element('small','',text(direction)));
          row.append(measure);
          const ref = element('td','cutlist-print-ref');
          const refSource = cells[1].querySelector('.cutlist-sequence-reference small');
          if (refSource) {
            // Mantener la ruta completa y los valores de bloque, origen, longitud y kerf.
            const clone = refSource.cloneNode(true);
            clone.querySelectorAll('br').forEach(br => br.replaceWith(document.createTextNode('\n')));
            const parts = clone.textContent.split('\n').map(part => part.trim()).filter(Boolean);
            ref.textContent = parts.length ? `${parts[0]}\n${parts.slice(1).join('  |  ')}` : 'Referencia técnica no disponible';
          } else {
            ref.textContent = 'Referencia técnica no disponible: requiere revisión';
          }
          row.append(ref);
          tbody.append(row);
        }
        table.append(tbody);
        sequencePage.append(table);
      } else {
        sequencePage.append(element('p','','No hay una secuencia completa de cortes disponible. Revisión requerida.'));
      }
      out.append(sequencePage);
    }
  }
  window.addEventListener('beforeprint', build);
  window.addEventListener('afterprint', () => doc()?.replaceChildren());
})();
</script>

</x-app-layout>
