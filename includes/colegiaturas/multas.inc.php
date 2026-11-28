<?php
require_once '../includes/dbh.php';
require '../includes/deudas/deudas.inc.model.php';

$id_area = $_GET['area'] ?? null;
$month_debt = $_GET['mes'] ?? date("n");
$today = date("d");

if ($id_area) {
    $monthly_debts = get_deuda_mensual($pdo, $id_area, $month_debt);

    foreach ($monthly_debts as $debt) {
        if($debt['pagado'] === 0){
            $id_debt = $debt['id_deuda'];
            $og_amount = $debt['monto'];
            $day_debt = $debt['due_day'];
            $dias_multados = $debt['dias_atraso'];
            
            $day_diff = $today - $day_debt;

            if ($day_diff > $dias_multados) {
                $dias_nuevos = $day_diff - $dias_multados;
                $multa = 8 * $dias_nuevos;

                if ($dias_multados == 0) {
                    $multa += 40;
                }

                $new_amount = $amount + $multa;

                update_debt($pdo, $id_debt, $new_amount, $dias_atraso_real);
            }
        }
    }

    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => "Área no definida"]);
}