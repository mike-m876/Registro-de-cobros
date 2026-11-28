<?php

declare(strict_types=1);

require_once __DIR__ . '/../../vendor/autoload.php'; 
require_once '../dbh.php'; 

require_once 'ventas.inc.model.php';

// Crear nuevo documento
$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

// Configuración inicial
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Tu Sistema');
$pdf->SetTitle('Reporte de Ventas');
$pdf->SetMargins(10, 10, 10);
$pdf->AddPage();

// Encabezado
$html = '<h2 style="text-align:center;">Reporte de Ventas</h2>';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    try {
        if(isset($_POST['reporte_general'])){

            $fecha_inicio = !empty($_POST['fecha_inicio']) ? $_POST['fecha_inicio'] : null;
            $fecha_final  = !empty($_POST['fecha_final'])  ? $_POST['fecha_final']  : null;

            $concepto = (int)$_POST['concepto'] ? (int)$_POST['concepto'] : null;
            $metodo   = (int)$_POST['metodo_reporte']   ? (int)$_POST['metodo_reporte']   : null;
            $pagado   = (int)$_POST['pagado']   ? (int)$_POST['pagado']   : null;
            $area     = (int)$_POST['area_reporte']     ? (int)$_POST['area_reporte']     : null;

            $html.= '
            <table border="1" cellspacing="0" cellpadding="5" style="font-size: 8pt;">
                <thead>
                    <tr style="background-color:#f2f2f2; font-weight:bold;">
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Nombre</th>
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Área</th>
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Concepto</th>
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Cantidad</th>
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Metodo Pago</th>
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Total</th>
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Deuda</th>
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Fecha</th>
                    </tr>
                </thead>
                <tbody>';

            $result = reporte_ventas_generales($pdo, $fecha_inicio, $fecha_final, $concepto, $metodo, $pagado, $area);

            foreach ($result as $row) {
                $html .= '<tr>
                    <td>'.$row["nombre"].'</td>
                    <td>'.$row["area"].'</td>
                    <td>'.$row["concepto"].'</td>
                    <td>'.$row["cantidad"].'</td>
                    <td>'.$row["metodo_pago"].'</td>
                    <td>$'.$row["total"].'</td>
                    <td>$'.$row["deuda"].'</td>
                    <td>'.$row["fecha"].'</td>
                </tr>';
            }

            $html .= '</tbody></table>';
            // Pasar HTML a TCPDF
            $pdf->writeHTML($html, true, false, true, false, '');
            // Mostrar PDF en navegador
            $pdf->Output('reporte.pdf', 'I'); // "I" lo muestra en navegador, "D" lo descarga
        }

        if(isset($_POST['reporte_uniforme'])){
            // Fechas
            $fecha_inicio = !empty($_POST['fecha_inicio']) ? $_POST['fecha_inicio'] : null;
            $fecha_final  = !empty($_POST['fecha_final']) ? $_POST['fecha_final'] : null;

            // Filtros generales
            $pagado = !empty($_POST['pagado']) ? (int)$_POST['pagado'] : null;
            $area = !empty($_POST['area_reporte']) ? (int)$_POST['area_reporte'] : null;
            $metodo = !empty($_POST['metodo_reporte']) ? (int)$_POST['metodo_reporte'] : null;
            

            /*
            // Cantidades
            $cantidad_gala        = (int)($_POST['cantidad_gala']) ? intval($_POST['cantidad_gala']) : 0;
            $talla_gala           = (int)($_POST['talla_gala']) ? intval($_POST['talla_gala']) : 0;
            $cantidad_short       = (int)($_POST['cantidad_short']) ? intval($_POST['cantidad_short']) : 0;
            $talla_short          = (int)($_POST['talla_short']) ? intval($_POST['talla_short']) : 0;

            $cantidad_short_falda = (int)($_POST['cantidad_short_falda']) ? intval($_POST['cantidad_short_falda']) : 0;
            $talla_short_falda    = (int)($_POST['talla_short_falda']) ? intval($_POST['talla_short_falda']) : 0;
            $cantidad_playera     = (int)($_POST['cantidad_playera']) ? intval($_POST['cantidad_playera']) : 0;
            $talla_playera        = (int)($_POST['talla_playera']) ? intval($_POST['talla_playera']) : 0;
            */

            $html .= '
            <table border="1" cellspacing="0" cellpadding="5" style="font-size: 8pt;">
                <thead>
                    <tr class="text-center" style="background-color:#f2f2f2; font-weight:bold;">
                        <th style="padding: 2px; text-align: center; vertical-align: middle;" rowspan="2">Nombre</th>
                        <th style="padding: 2px; text-align: center; vertical-align: middle;" rowspan="2">Área</th>
                        <th colspan="5" style="padding: 2px; text-align: center; vertical-align: middle;">Días</th>
                        <th style="padding: 2px; text-align: center; vertical-align: middle;" rowspan="2">Fecha</th>
                    </tr>
                    <tr class="text-center" style="background-color:#f2f2f2; font-weight:bold;">
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Lunes</th>
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Martes</th>
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Miércoles</th>
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Jueves</th>
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Viernes</th>
                    </tr>
                </thead>
                <tbody>';


            $result = reporte_uniforme($pdo, $fecha_inicio, $fecha_final, $pagado, $area);


            foreach ($result as $row) {
                $html .= 
                    '<tr>
                        <td>'.$row["nombre"].'</td>
                        <td>'.$row["cantidad_short_falda"].'</td>
                        <td>'.$row["cantidad_playera"].'</td>
                        <td>'.$row["cantidad_gala"].'</td>
                        <td>'.$row["cantidad_short"].'</td>
                        <td>'.$row["talla_short_falda"].'</td>
                        <td>'.$row["talla_playera"].'</td>
                        <td>'.$row["talla_gala"].'</td>
                        <td>'.$row["talla_short"].'</td>
                        <td>'.$row["fecha"].'</td>
                        <td>'.($row["pagado"] ? 'Sí' : 'No').'</td>
                    </tr>';
            }

            $html .= '</tbody></table>';
            // Pasar HTML a TCPDF
            $pdf->writeHTML($html, true, false, true, false, '');
            // Mostrar PDF en navegador
            $pdf->Output('reporte.pdf', 'I'); // "I" lo muestra en navegador, "D" lo descarga
        }

        if(isset($_POST['reporte_lunch'])){

             // Fechas
            $fecha_inicio = !empty($_POST['fecha_inicio']) ? $_POST['fecha_inicio'] : null;
            $fecha_final  = !empty($_POST['fecha_final']) ? $_POST['fecha_final'] : null;

            // Filtros generales
            $pagado = isset($_POST['pagado']) && $_POST['pagado'] !== "" ? (int)$_POST['pagado'] : null;
            $area = !empty($_POST['area_reporte']) ? (int)$_POST['area_reporte'] : null;
            $metodo = !empty($_POST['metodo_reporte']) ? (int)$_POST['metodo_reporte'] : null;


            $html .= '
                <table border="1" cellspacing="0" cellpadding="5" style="font-size: 8pt;">
                    <thead>
                        <tr class="text-center" style="background-color:#f2f2f2; font-weight:bold;">
                            <th style="padding: 2px; text-align: center; vertical-align: middle;" rowspan="2">Nombre</th>
                            <th style="padding: 2px; text-align: center; vertical-align: middle;" rowspan="2">Área</th>
                            <th colspan="5" style="padding: 2px; text-align: center; vertical-align: middle;">Días</th>
                            <th style="padding: 2px; text-align: center; vertical-align: middle;" rowspan="2">Fecha</th>
                        </tr>
                        <tr class="text-center" style="background-color:#f2f2f2; font-weight:bold;">
                            <th style="padding: 2px; text-align: center; vertical-align: middle;">Lunes</th>
                            <th style="padding: 2px; text-align: center; vertical-align: middle;">Martes</th>
                            <th style="padding: 2px; text-align: center; vertical-align: middle;">Miércoles</th>
                            <th style="padding: 2px; text-align: center; vertical-align: middle;">Jueves</th>
                            <th style="padding: 2px; text-align: center; vertical-align: middle;">Viernes</th>
                        </tr>
                    </thead>
                    <tbody>';

            $result = reporte_lunch($pdo, $fecha_inicio, $fecha_final, 
                                 $pagado, $area, $metodo);
            
            foreach ($result as $row) {
                $html .= '<tr class="text-center" style="vertical-align: middle;">
                                <td style="padding: 2px;">'.$row["nombre"].'</td>
                                <td style="padding: 2px;">'.$row["area"].'</td>
                                <td style="padding: 2px;">'.($row["lunes"] ? 'Sí' : '').'</td>
                                <td style="padding: 2px;">'.($row["martes"] ? 'Sí' : '').'</td>
                                <td style="padding: 2px;">'.($row["miercoles"] ? 'Sí' : '').'</td>
                                <td style="padding: 2px;">'.($row["jueves"] ? 'Sí' : '').'</td>
                                <td style="padding: 2px;">'.($row["viernes"] ? 'Sí' : '').'</td>
                                <td style="padding: 2px;">'.$row["fecha"].'</td>
                            </tr>';
            }

            $html .= '</tbody></table>';

            // Pasar HTML a TCPDF
            $pdf->writeHTML($html, true, false, true, false, '');

            // Mostrar PDF en navegador
            $pdf->Output('reporte.pdf', 'I'); // "I" lo muestra en navegador, "D" lo descarga
        }

    } catch (JsonDBException $e) {
        header("Location: ../../interfaces/ventas.php?concepto=0");
    }
}
/*
// Crear nuevo documento
$pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);

// Configuración inicial
$pdf->SetCreator(PDF_CREATOR);
$pdf->SetAuthor('Tu Sistema');
$pdf->SetTitle('Reporte de Ventas');
$pdf->SetMargins(10, 10, 10);
$pdf->AddPage();

// Encabezado
$html = '<h2 style="text-align:center;">Reporte de Ventas</h2>';

// Aquí generas la tabla
$html.= '
            <table border="1" cellspacing="0" cellpadding="5" style="font-size: 8pt;">
                <thead>
                    <tr style="background-color:#f2f2f2; font-weight:bold;">
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Nombre</th>
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Área</th>
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Concepto</th>
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Cantidad</th>
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Metodo Pago</th>
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Monto</th>
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Deuda</th>
                        <th style="padding: 2px; text-align: center; vertical-align: middle;">Fecha</th>
                    </tr>
                </thead>
                <tbody>';

// Query
$sql = "SELECT
            lunch.*,
            d.id_venta,
            d.id_detalle AS detalle_venta,
            d.descuento,
            d.metodo_pago AS metodo,
            d.abono,
            v.id_usuario,
            CONCAT(u.nombre, ' ', u.apellido_pat, ' ', u.apellido_mat) AS nombre,
            a.nombre AS area,
            v.fecha
        FROM detalle_lunch AS lunch
        JOIN detalle_ventas d ON lunch.id_detalle = d.id_detalle
        JOIN ventas v ON d.id_venta = v.id_venta
        JOIN usuarios u ON v.id_usuario = u.id_usuario
        JOIN area a ON u.id_area = a.id_area;";

$stmt = $pdo->prepare($sql);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Generar filas
foreach ($result as $row) {
    $html .= '<tr>
        <td>'.$row["nombre"].'</td>
        <td>'.$row["area"].'</td>
        <td>'.($row["lunes"] ? 'Sí' : '').'</td>
        <td>'.($row["martes"] ? 'Sí' : '').'</td>
        <td>'.($row["miercoles"] ? 'Sí' : '').'</td>
        <td>'.($row["jueves"] ? 'Sí' : '').'</td>
        <td>'.($row["viernes"] ? 'Sí' : '').'</td>
        <td>'.$row["fecha"].'</td>
    </tr>';
}

$html .= '</tbody></table>';

// Pasar HTML a TCPDF
$pdf->writeHTML($html, true, false, true, false, '');

// Mostrar PDF en navegador
$pdf->Output('reporte.pdf', 'I'); // "I" lo muestra en navegador, "D" lo descarga

*/