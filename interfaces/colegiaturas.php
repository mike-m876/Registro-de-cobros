<?php
require_once '../includes/config.php';
require_login();

require_once '../includes/dbh.php';
include '../includes/colegiaturas/colegiaturas.inc.model.php';
include '../includes/colegiaturas/colegiatura.inc.view.php';

$id_area = isset($_POST['area']) ? intval($_POST['area']) : (isset($_GET['area']) ? intval($_GET['area']) : null);
$deudas_mensuales = [];

$deudas_area = get_deudas_by_area($pdo, $id_area);
$monto_original = $deudas_area['monto_original'];
$dia_corte = $deudas_area['dia_deuda']; 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ver_periodo'])) {
    $mes = $_POST['mes'];
    $id_area = $_POST['area'];
    $año_actual = date('Y');
    $deudas_mensuales = get_deuda_mensual($pdo, $id_area, $mes);

    foreach ($deudas_mensuales as $deuda) {
        if($deuda['pagado'] === 0){
            $id_deuda = $deuda['id_deuda'];
            $monto_original = $deuda['monto_original'];
            $dia_vencimiento = $deuda['dia_deuda'];
            $dias_multados = $deuda['dias_atraso'];
            $fecha_vencimiento = new DateTime($deuda['fecha_vencimiento']);
            $hoy = new DateTime();
            
            if($deuda['año_deuda'] <= $año_actual){
                $dif_dias = $fecha_vencimiento->diff($hoy)->days;

                if($hoy > $fecha_vencimiento){
                    $nuevo_monto = $monto_original + 40 + $dif_dias * 8;
                    actualizar_deuda($pdo, $id_deuda, $nuevo_monto, $dif_dias);
                }
            }
        }
    }
}
?>

<!--ESTRUCTURA BÁSICA -->
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Colegiaturas</title>
    <!--BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="../js/jquery-3.7.1.min.js"></script>
    <!--ESTILOS PROPIOS -->
    <link href="../css/sidebar.css" rel="stylesheet">
</head>
<body>
    <div class="container-flui">
        <div class="row">
            <!--SIDEBAR -->
            <nav class="col-md-2 d-none d-md-block bg-dark sidebar min-vh-100 position-fixed">
                <?php include 'sidebar.php'; ?>
            </nav>
            <!--CONTENIDO PRINCIPAL -->
            <div class="col-md-10 ms-auto ps-3 mt-3">
                <!--TÍTULO DE LA PÁGINA-->
                <h1 class="text-center">Reporte de Colegiaturas</h1>

                <!--BOTÓN ASIGNAR COLEGIATURAS -->
                <div class="row mt-3 mb-3">
                    <div class="col-md-3">
                        <button class="btn-primary btn" data-bs-toggle="modal" data-bs-target="#modal_colegiatura">
                            Asignación colegiaturas
                        </button>
                    </div>
                </div>
                
                <!--FORM ALUMNOS -->
                <form class="mt-3 mb-3" action="../includes/colegiaturas/colegiaturas.inc.php" method="POST">
                    <input type="hidden" name="area" value="<?= intval($id_area) ?>">
                    <!--BOTÓN PARA RECARGAR ALUMNOS -->
                    <div class="row">
                        <div class="col-md-5 mb-2">
                            <button type="submit" class="btn btn-warning" name="recargar_alumnos">
                                Recargar 
                            </button>
                        </div>
                    </div>
                </form>
                <!--FORM TABLA -->
                <form method="POST" action="colegiaturas.php?area=<?= $id_area ?>">
                <input type="hidden" name="area" value="<?= intval($id_area) ?>">                    
                <!--BOTONES PARA MOSTRAR TABLA -->
                    <div class="row align-items-end">
                        <div class="col-md-5 mb-2">
                            <label for="mes" class="form-label">Elegir un Periodo</label>
                            <select name="mes" id="mes" class="form-select">
                                <option value="">-- Elegir Periodo --</option>
                                <option value="8">Agosto</option>
                                <option value="9">Septiembre</option>
                                <option value="10">Octubre</option>
                                <option value="11">Noviembre</option>
                                <option value="12">Diciembre</option>
                                <option value="1">Enero</option>
                                <option value="2">Febrero</option>
                                <option value="3">Marzo</option>
                                <option value="4">Abril</option>
                                <option value="5">Mayo</option>
                                <option value="6">Junio</option>
                                <option value="7">Julio</option>
                            </select>
                        </div>
                        <div class="col-md-2 mb-2 d-grid">
                            <button type="submit" class="btn btn-primary" name="ver_periodo">Ver</button>
                        </div>
                    </div>
                </form>

                <!--TABLA -->
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <table class="table">
                            <thead class="table-dark text-center">
                                <tr>
                                    <th>Nombre</th>
                                    <th>Monto</th>
                                    <th>Días de atraso</th>
                                    <th>Multa</th>
                                    <th>Fecha de vencimiento</th>
                                    <th>Pagado</th>
                                    <th>Deuda total</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody class="text-center">
                                <?php new_row_deudas_mensuales($deudas_mensuales ?? [], $pdo); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <!--MODAL PARA ASIGNAR OLEGIATURAS----------------------------------------------------- -->
                <div class="modal fade" id="modal_colegiatura" tabindex="-1">
                    <div class="modal-dialog">
                        <!--INICIA EL FORMULARIO AQUÍ--------->
                        <form method="POST" action="../includes/colegiaturas/colegiaturas.inc.php" class="modal-content">
                            <!--HEADER DEL MODAL ------------------>
                            <div class="modal-header bg-warning text-white">
                                <h5 class="modal-title">Ingresar datos de cobro</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <!--BODY DEL MODAL ----------------->
                            <div class="modal-body">
                                <!--INPUT MONTO -->
                                <input type="hidden" name="area" value="<?= isset($_GET['area']) ? intval($_GET['area']) : '' ?>">
                                <div class="form-group mt-2">
                                    <label for="monto">Ingresar monto de la colegiatura</label>
                                    <input type="number" min="0" class="form-control" placeholder="Monto asignado" name="monto" id="monto" required
                                    <?php if(isset($monto_original) && isset($dia_corte)): ?>
                                        value="<?= $monto_original ?>">
                                    <?php endif; ?>
                                </div>
                                <!--INPUT DÍA DE CORTE -->
                                <div class="form-group mt-2">
                                    <label for="dia_vencimiento">Ingresar día de vencimiento mensual</label>
                                    <input type="number" min="0" class="form-control" placeholder="Día de corte asignado" name="dia_vencimiento" id="dia_vencimiento" required
                                    <?php if(isset($monto_original) && isset($dia_corte)): ?>
                                        value="<?= $dia_corte ?>">
                                    <?php endif; ?>
                                </div>
                            <!--FOOTER/BOTONES DEL MODAL -------------------->
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-success"
                                    <?php if (isset($monto_original) && isset($dia_corte)): ?>
                                        name="editar_colegiatura"
                                    <?php else: ?>
                                        name="nueva_colegiatura"
                                    <?php endif; ?>>
                                    Asignar
                                </button>
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            </div>
                        </form>
                        <!--ACABA EL FORMULARIO AQUÍ ------->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!--SE INCLUYE SCRIPT DE BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- JS VISUAL DE INTERFAZ -->    
    <scrip src="../js/colegiaturas.js"></scrip>

</body>
</html>