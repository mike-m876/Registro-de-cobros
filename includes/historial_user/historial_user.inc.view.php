<?php

function new_row_purchases(array $compras){
    foreach($compras as $compra): ?>
        <tr class="text-center">
            <td><?= htmlspecialchars($compra['concepto'])?></td>
            <td><?= htmlspecialchars($compra['cantidad'])?></td>
            <td><?= htmlspecialchars($compra['descuento'])?></td>
            <td>$<?= htmlspecialchars(
                number_format($compra['monto'], 2, '.', ','))
            ?></td>
            <td><?= htmlspecialchars($compra['fecha'])?></td>
        </tr>
    <?php endforeach; 
}