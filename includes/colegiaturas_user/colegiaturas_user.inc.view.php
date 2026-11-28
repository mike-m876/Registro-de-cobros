<?php

function new_row_colegiaturas($colegiaturas){
    foreach($colegiaturas as $colegiatura): ?>
        <tr class="text-center">
            <td>$<?= htmlspecialchars(
                number_format($colegiatura['monto'], 2, '.', ',')) 
            ?></td>
            <td><?= htmlspecialchars($colegiatura['fecha']) ?></td>
            <td><?= $colegiatura['pagado'] == 1 ? htmlspecialchars('Sí') : htmlspecialchars('No') ?></td>
        </tr>
    <?php endforeach;
}

function deuda_total($total) { ?>
    <tr class="text-center">
        <td>$<?= htmlspecialchars(number_format($total, 2, '.', ',')) ?></td>
    </tr>
<?php }