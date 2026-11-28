<?php

function new_row_deudas_mensuales(array $deudas_mensuales, $pdo) {
    foreach ($deudas_mensuales as $deuda): ?>
        <tr class="text-align-center">
            <td><?= htmlspecialchars($deuda['nombre']) ?></td>
            <td>
                <?php if($deuda['pagado'] === 1): ?>
                    <del>$<?= number_format($deuda['monto'], 2, ".", ",") ?></del>
                <?php else: ?>
                    $<?= number_format($deuda['monto'], 2, ".", ",") ?>
                <?php endif; ?> 
            </td>
            <td><?= htmlspecialchars($deuda['dias_atraso']) ?></td>
            <?php if($deuda['multa'] < 0): ?>
                <td>$<?= number_format(0, 2, ".", ",") ?></td>
            <?php else: ?>
                <td>$<?= number_format($deuda['multa'], 2, ".", ",") ?></td>
            <?php endif; ?>
            <td><?= htmlspecialchars($deuda['fecha_vencimiento']) ?></td>
            <td><?= $deuda['pagado'] === 1 ? 'Sí' : 'No' ?></td>
            <td>$<?= number_format(get_deuda_total($pdo, $deuda['id_usuario']), 2) ?></td>
            <td>
                <form method="POST" action="../includes/colegiaturas/colegiaturas.inc.php">
                    <input type="hidden" name="area" value="<?= htmlspecialchars($deuda['id_area']) ?>">
                    <input type="hidden" name="id_deuda" value="<?= htmlspecialchars($deuda['id_deuda']) ?>">
                    <button type="submit" class="btn btn-success" name="pagado">
                        ✅
                    </button>
                    <button type="submit" class="btn btn-danger" name="no_pagado">
                        ❌
                    </button>
                </form>
            </td>
        </tr>
    <?php endforeach;
}

function colg_actual(){
    
}