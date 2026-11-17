<?php
use yii\helpers\Html;

/** @var app\models\Proveedor[] $proveedores */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Catálogo de Proveedores Aprobados - SGI-ITM-AD-FO-04</title>
    <style>
        @page {
            size: letter landscape; /* Hoja horizontal como el formato oficial */
            margin: 1cm;
        }
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11px;
            color: #000;
            margin: 0;
            padding: 15px;
        }
        /* Tabla Encabezado Normativo */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .header-table td {
            border: 1px solid #000;
            padding: 5px 8px;
            vertical-align: middle;
        }
        .logo-box {
            width: 18%;
            text-align: center;
            font-weight: bold;
            font-size: 10px;
        }
        .title-box {
            width: 57%;
            font-size: 11px;
            line-height: 1.4;
        }
        .code-box {
            width: 25%;
            padding: 0 !important;
        }
        .code-table {
            width: 100%;
            border-collapse: collapse;
        }
        .code-table td {
            border: none;
            border-bottom: 1px solid #000;
            padding: 4px 6px;
            font-weight: bold;
            font-size: 10px;
        }
        .code-table tr:last-child td {
            border-bottom: none;
        }

        /* Títulos Centrales */
        .instituto-title {
            text-align: center;
            font-weight: bold;
            font-size: 12px;
            margin: 8px 0;
            line-height: 1.4;
        }
        .fecha-row {
            text-align: right;
            font-weight: bold;
            margin-bottom: 8px;
            font-size: 11px;
        }

        /* Tabla Principal de Proveedores */
        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 35px;
        }
        .data-table th, .data-table td {
            border: 1px solid #000;
            padding: 4px 6px;
            text-align: left;
            font-size: 10px;
            height: 18px;
        }
        .data-table th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }
        .text-center { text-align: center !important; }

        /* Sección de Firmas en Blanco */
        .signatures-table {
            width: 85%;
            margin: 30px auto 15px auto;
            border-collapse: collapse;
        }
        .signatures-table td {
            width: 45%;
            text-align: center;
            vertical-align: bottom;
            padding: 0 20px;
        }
        .signature-line {
            border-top: 1px solid #000;
            margin-top: 40px;
            padding-top: 5px;
            font-weight: bold;
            font-size: 10px;
        }

        /* Pie de página del formato */
        .footer-format {
            width: 100%;
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 10px;
            margin-top: 15px;
        }

        /* Botón flotante para imprimir/descargar que se oculta en el PDF */
        @media print {
            .no-print { display: none !important; }
        }
        .print-bar {
            background: #7A1C31;
            color: white;
            padding: 10px 20px;
            margin-bottom: 15px;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn-print {
            background: #fff;
            color: #7A1C31;
            border: none;
            padding: 8px 15px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
        }
    </style>
</head>
<body onload="window.print()">

    <!-- Barra de ayuda visual en pantalla (no sale en el PDF) -->
    <div class="print-bar no-print">
        <span><strong>Vista Previa Oficial (FO-04):</strong> Selecciona <em>"Guardar como PDF"</em> en el destino de impresión.</span>
        <button class="btn-print" onclick="window.print()">🖨️ Descargar / Imprimir PDF</button>
    </div>

    <!-- ENCABEZADO OFICIAL -->
    <table class="header-table">
        <tr>
            <td class="logo-box">
                TECNM<br>
                Instituto Tecnológico<br>
                De Matamoros
            </td>
            <td class="title-box">
                <strong>Formato para Catálogo Proveedores Aprobados.</strong><br><br>
                <strong>Referencia a la norma ISO 9001:2015 6.1, 7.1.1, 7.1.5.2, 8.2</strong><br>
                <strong>Referencia a la norma ISO 14001:2015 4.2, 6.1, 7.1, 7.3, 8.1</strong>
            </td>
            <td class="code-box">
                <table class="code-table">
                    <tr><td>Código: SGI-ITM-AD-FO-04</td></tr>
                    <tr><td>Revisión 1</td></tr>
                    <tr><td>Hoja: 1 de 1</td></tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="instituto-title">
        INSTITUTO TECNOLÓGICO DE <u>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;MATAMOROS&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</u><br>
        DEPARTAMENTO DE RECURSOS MATERIALES Y SERVICIOS<br>
        CATÁLOGO DE PROVEEDORES APROBADOS
    </div>

    <div class="fecha-row">
        FECHA: <u>&nbsp;&nbsp;<?= date('d / m / Y') ?>&nbsp;&nbsp;</u>
    </div>

    <!-- TABLA DE PROVEEDORES APROBADOS (19 filas estándar como el formato) -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 4%;">No.</th>
                <th style="width: 22%;">Nombre del proveedor</th>
                <th style="width: 12%;">R.F.C.</th>
                <th style="width: 24%;">Domicilio</th>
                <th style="width: 10%;">No. telefónico</th>
                <th style="width: 14%;">Correo electrónico</th>
                <th style="width: 14%;">Actividades comerciales</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $totalFilas = max(19, count($proveedores)); // Mantiene al menos las 19 filas del formato físico
            for ($i = 0; $i < $totalFilas; $i++): 
                $prov = isset($proveedores[$i]) ? $proveedores[$i] : null;
            ?>
                <tr>
                    <td class="text-center"><?= $i + 1 ?></td>
                    <td><?= $prov ? Html::encode($prov->nombre_empresa) : '' ?></td>
                    <td class="text-center"><?= $prov ? Html::encode($prov->rfc) : '' ?></td>
                    <td><?= $prov ? Html::encode($prov->domicilio) : '' ?></td>
                    <td class="text-center"><?= $prov ? Html::encode($prov->telefono) : '' ?></td>
                    <td><?= $prov ? Html::encode($prov->correo_electronico) : '' ?></td>
                    <td><?= $prov ? Html::encode($prov->actividad_comercial) : '' ?></td>
                </tr>
            <?php endfor; ?>
        </tbody>
    </table>

    <!-- FIRMAS EN BLANCO PARA LLENADO ESCRITO -->
    <table class="signatures-table">
        <tr>
            <td>
                <div style="font-weight: bold; margin-bottom: 5px;">ELABORA</div>
                <div class="signature-line">NOMBRE Y FIRMA</div>
            </td>
            <td style="width: 10%;"></td>
            <td>
                <div style="font-weight: bold; margin-bottom: 5px;">AUTORIZA</div>
                <div class="signature-line">NOMBRE Y FIRMA</div>
            </td>
        </tr>
    </table>

    <div class="footer-format">
        <span>SGI-ITM-AD-FO-04</span>
        <span>Rev. 1</span>
    </div>

</body>
</html>
