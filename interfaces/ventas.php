<?php
require_once '../includes/config.php';
require_login();

include '../includes/dbh.php';
include '../includes/ventas/ventas.inc.model.php';
include '../includes/ventas/ventas.inc.view.php';

$concepto_venta = (int)$_GET['concepto'] ?? 0;

$lonche_datos = get_lunch_datos($pdo);
$uniformes_datos = get_uniformes_datos($pdo);

$uniformes = select_uniformes($pdo);
$lonches = select_lonches($pdo);

$metodos = get_metodos($pdo);
$conceptos = get_conceptos($pdo);
$conceptos_no_uniforme = get_conceptos_no_uniforme($pdo);
$usuarios = get_usuarios($pdo);
$ventas = get_ventas($pdo);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Ventas</title>
    
    <!--BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Select2 css -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!--ESTILOS PROPIOS -->
    <link href="../css/sidebar.css" rel="stylesheet">
    <link href="../css/ventas.css" rel="stylesheet">
</head>
<body>
    <!--CONTENEDO PÁGINA COMPLETA -->
    <div class="container-fluid">
        <div class="row">
            <!--SIDEBAR -->
            <nav class="col-md-2 d-none d-md-block bg-dark sidebar min-vh-100 position-fixed">
                <?php include 'sidebar.php'; ?>
            </nav>
            <!--CONTENIDO PRINCIPAL -->
            <div class="col-md-10 ms-auto ps-3">
                <div class="container-fluid">                    
                    <!--ENCABEZADO PÁGINA -->
                    <h1 class="text-center mt-3 mb-4">
                        <?php
                        switch ($concepto_venta) {
                            case 3: echo "Venta de uniformes"; break;
                            case 5: echo "Venta de lunch"; break;
                            default: echo "Ventas"; break;
                        }
                        ?>
                    </h1>                    
                    <!--BOTONES --------------------------------------------------->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                            <!--NUEVA VENTA-------------------- -->
                            <div class="col-4 text-center">
                                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modal_venta" 
                                    onclick="
                                        switch (<?= $concepto_venta ?>) {
                                            case 3: nuevo_uniforme(); break;
                                            case 5: nuevo_lunch(); break;
                                            default: nueva_venta(); break;
                                        }
                                    ">
                                    Registrar Nueva Venta
                                </button>
                            </div>
                            
                            <!--
                            <a href="../includes/ventas/reportes.php" target="_blank" class="btn btn-danger">
                                Generar PDF
                            </a>
                            -->

                            <!--CONCEPTOS-------------------- -->
                            <div class="col-4 text-center">
                                <button class="btn btn-warning" data-bs-toggle="offcanvas" data-bs-target="#offcanvas_conceptos">Conceptos de Venta</button>
                            </div>
                            <!--REPORTES-------------------- -->
                            <div class="col-4 text-center">
                                <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modal_reportes">Impresión de Reporte</button>
                            </div>
                        </div>
                    </div>
                    <!--AQUÍ INICIA LA TABLA -->
                    <table class="table table-bordered table-striped">
                        <!--ENCABEZADOS DE LA TABLA -->
                        <thead class="table-dark">
                            <?php if($concepto_venta === 0): ?>    
                                <tr class="text-center">
                                    <th style="font-size: smaller;">Nombre Completo</th>
                                    <th>Área</th>
                                    <th>Concepto</th>
                                    <th>Cantidad</th>
                                    <th>Descuento</th>
                                    <th>Metodo de Pago</th>
                                    <th>Monto Total</th>
                                    <th>Fecha</th>
                                    <th>Acción</th>
                                </tr>
                            <?php endif; ?>
                            <?php if($concepto_venta === 3): ?>    
                                <tr class="text-center">
                                    <th class="align-content-center" rowspan="2">Nombre Completo</th>
                                    <th colspan="4">Cantidad</th>
                                    <th colspan="4">Talla</th>
                                    <th class="align-content-center" rowspan="2">Fecha</th>
                                    <th class="align-content-center" rowspan="2">Acción</th>
                                </tr>
                                <tr class="text-center">
                                    <th>Short-Falda</th>
                                    <th>Playera</th>
                                    <th>Gala</th>
                                    <th>Short</th>
                                    <th>Short-Falda</th>
                                    <th>Playera</th>
                                    <th>Gala</th>
                                    <th>Short</th>
                                </tr>
                            <?php endif; ?>
                            <?php if($concepto_venta === 5): ?>    
                                <tr class="text-center">
                                    <th style="font-size: smaller;">Nombre Completo</th>
                                    <th>Área</th>
                                    <th>Lunes</th>
                                    <th>Martes</th>
                                    <th>Miércoles</th>
                                    <th>Jueves</th>
                                    <th>Viernes</th>
                                    <th>Fecha</th>
                                    <th>Acción</th>
                                </tr>
                            <?php endif; ?>
                        </thead>
                            <?php
                                switch($concepto_venta) {
                                    case 3:
                                        new_row_uniformes($uniformes);
                                        break;
                                    case 5:
                                        new_row_lunches($lonches);
                                        break;
                                    default:
                                        new_row_ventas($ventas);
                                        break;
                                }
                            ?>
                        <tbody>
                        </tbody>
                    </table>

                    <!-- OFFCANVAS BOOTSTRAP---------------------------->
                    <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvas_conceptos" aria-labelledby="offcanvas_conceptosLabel">
                        <div class="offcanvas-header">
                            <h3 class="offcanvas-title" id="offcanvas_conceptosLabel">Tabla de conceptos</h3>
                            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                        </div>
                        <div class="offcanvas-body text-center">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr class="text-center">
                                        <th>Nombre</th>
                                        <th>Precio</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php new_row_conceptos($conceptos_no_uniforme) ?>
                                </tbody>
                                <tr></tr>
                            </table>
                            <button class="btn btn-warning" data-bs-toggle="modal" 
                                    data-bs-target="#modal_concepto" onclick="add_concepto()">
                                Agregar concepto
                            </button>
                        </div>
                    </div>

                    <!--MODAL PARA CONCEPTOS -------------------------------------------------------->
                    <div class="modal fade" id="modal_concepto" tabindex="-1">
                        <div class="modal-dialog">
                            <!--INICIA EL FORMULARIO AQUÍ-->
                            <form method="POST" action="../includes/ventas/ventas.inc.php" class="modal-content">
                                <!--HIDDEN INPUT-->
                                <div class="div" id="hidden_input_concepto">
                                </div>
                                <!--HEADER DEL MODAL -->
                                <div class="modal-header bg-warning text-white" id="modal-header-concepto">
                                    <h5 class="modal-title" id="modal-title-concepto">Registrar concepto de venta</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <!--BODY DEL MODAL -->
                                <div class="modal-body">
                                    <!--INPUT NOMBRE -->
                                    <div class="form-group mt-2">
                                        <label for="nombre">Ingresar nombre del concepto - <b>Campo Obligatorio</b></label>
                                        <input type="text" class="form-control" placeholder="Nombre del concepto" name="nombre_concepto" id="nombre_concepto" required>
                                    </div>
                                    <!--INPUT PRECIO-->
                                    <div class="form-group mt-2">
                                        <label for="nombre">Ingresar precio del concepto - <b>Campo Obligatorio</b></label>
                                        <input type="number" class="form-control" placeholder="Precio del concepto" name="precio_concepto" id="precio_concepto" required>
                                    </div>
                                    <div class="form-group mt-2">
                                        <label for="descripcion">Ingresar descripción</label>
                                        <textarea name="descripcion" placeholder="Descripción del concepto" 
                                                    id="descripcion" class="form-control" aria-label="With textarea"></textarea>
                                    </div>
                                </div>
                                <!--FOOTER/BOTONES DEL MODAL -->
                                <div class="modal-footer">
                                    <button type="submit" id="submit_concepto" name="submit_concepto" class="btn btn-success">Agregar</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                </div>
                            </form>
                            <!--ACABA EL FORMULARIO AQUÍ -->
                        </div>
                    </div>

                    <!--MODAL PARA VENTAS -------------------------------------------------------------------->
                    <?php
                        switch ($concepto_venta) {
                            case 3:
                                include 'modals_ventas/modal_uniformes.php';
                                break;
                            case 5:
                                include 'modals_ventas/modal_lunch.php';
                                break;
                            default:
                                include 'modals_ventas/modal_general.php';
                                break;
                        }
                    ?>
                    
                    
                </div>
            </div>
        </div>
    </div>
    
    <script src="../js/ventas.js"></script>

    <!--SE INCLUYE SCRIPT DE BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>