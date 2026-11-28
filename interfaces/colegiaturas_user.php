<?php
require_once '../includes/config.php';
require_login();

require_once '../includes/dbh.php';
include '../includes/colegiaturas_user/colegiaturas_user.inc.model.php';
include '../includes/colegiaturas_user/colegiaturas_user.inc.view.php';

$id_usuario = (int) ($_SESSION['user_id'] ?? 0);

$colegiaturas = get_deudas_user($pdo, $id_usuario);
$total = get_deuda_total($pdo, $id_usuario);


?>

<!DOCTYPE html>
<html lang="es">
<head>
   <meta charset="UTF-8">
    <title>Menú principal</title>
    <link href="../css/mn_admin.css" rel="stylesheet">
    <!--BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!--ESTILOS PROPIOS -->
    <link href="../css/sidebar.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-none d-md-block bg-dark sidebar min-vh-100 position-fixed">
                <?php include 'sidebar_user.php'; ?>
            </nav>
        </div>
        <div class="col-md-10 ms-auto ps-3">
            <div class="container-fluid" style="min-height: 100vh;">
                <div class="row mt-3">
                    <div class="col-12 text-center">
                        <h1>Colegiaturas</h1>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-10">
                        <table class="table table-striped table-bordered">
                            <thead class="table-dark">
                                <tr class="text-center">
                                    <th>Monto</th>
                                    <th>Fecha de vencimiento</th>
                                    <th>¿Pagado?</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php new_row_colegiaturas($colegiaturas);?>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-2">
                        <table class="table table-bordered">
                            <thead class="table-dark">
                                <tr class="text-center">
                                    <th>Deuda Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php deuda_total($total); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>