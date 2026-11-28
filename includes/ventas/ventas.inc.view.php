<?php

function new_row_conceptos(array $conceptos){
    foreach ($conceptos as $concepto): ?>
        <tr class="text-center">
            <td><?= htmlspecialchars($concepto['nombre']) ?></td>
            <td style="vertical-align: middle;">
                $<?= number_format(htmlspecialchars($concepto['precio'])
                , 2, ".", "," ) ?>
            </td>
            <td style="vertical-align: middle;">
                <button 
                    class="btn btn-sm btn-primary"
                    type="button"
                    data-bs-toggle="modal"
                    data-bs-target="#modal_concepto"
                    onclick="editar_concepto(
                                '<?= strval(htmlspecialchars($concepto['id_concepto'])) ?>',
                                '<?= htmlspecialchars($concepto['nombre']) ?>',
                                '<?= htmlspecialchars($concepto['descripcion']) ?>',
                                '<?= htmlspecialchars($concepto['precio']) ?>'
                            )">
                <i class="bi bi-pencil-fill"></i>
                </button>
            </td>
        </tr>
    <?php endforeach;
}

function new_row_ventas(array $ventas){
    foreach ($ventas as $venta): ?>
        <tr class="text-center">
            <td><?= htmlspecialchars($venta['nombre']) ?></td>
            <td><?= htmlspecialchars($venta['area']) ?></td>
            <td><?= htmlspecialchars($venta['concepto']) ?></td>
            <td><?= htmlspecialchars($venta['cantidad']) ?></td>
            <td><?= htmlspecialchars($venta['descuento']) ?> %</td>
            <td><?= htmlspecialchars($venta['metodo_pago']) ?></td>
            <td
                class="<?= $venta['pagado'] ? 'table-success' : 'table-danger' ?>"
                >$<?= htmlspecialchars(
                number_format($venta['total'],2, ".", ",")) ?>
            </td>
            <td><?= htmlspecialchars($venta['fecha']) ?></td>
            <td>
                <button 
                    <?= ($venta['id_concepto'] === 3 || $venta['id_concepto'] === 5) ? 'disabled' : '' ?>
                    class="btn btn-primary btn-sm edit_venta"
                    data-bs-toggle="modal" 
                    data-bs-target="#modal_venta"
                    onclick="editar_venta(
                                '<?= strval(htmlspecialchars($venta['id_venta'])) ?>',
                                '<?= strval(htmlspecialchars($venta['id_detalle'])) ?>',
                                '<?= strval(htmlspecialchars($venta['id_area'])) ?>',
                                '<?= strval(htmlspecialchars($venta['id_usuario'])) ?>',
                                '<?= strval(htmlspecialchars($venta['id_concepto'])) ?>',
                                '<?= strval(htmlspecialchars($venta['cantidad'])) ?>',
                                '<?= strval(htmlspecialchars($venta['descuento'])) ?>',
                                '<?= htmlspecialchars($venta['nombre']) ?>',
                                '<?= htmlspecialchars($venta['id_metodo']) ?>',
                                '<?= floatval(htmlspecialchars($venta['abono'])) ?>'
                            ); update_subtotal();">
                    <i class="bi bi-pen"></i>
                </button>
            </td>
        </tr>
    <?php endforeach;
}   

//---------------------------------------------CHECADOR DE ERRORES----------------------------------------------------------------------

function check_items_errors(){
    if(isset($_SESSION['errors_items'])){
        $errors = $_SESSION['errors_items'];
        foreach ($errors as $error): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <?= $error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endforeach;
        unset($_SESSION["errors_items"]);
    }
}

function check_sales_errors(){
    if(isset($_SESSION['errors_sales'])){
        $errors = $_SESSION['errors_sales'];
        foreach ($errors as $error): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <?= $error ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endforeach;
        unset($_SESSION["errors_sales"]);
    }
}

function new_row_uniformes(array $uniformes){
    foreach($uniformes as $uniforme): ?>
        <tr class="text-center">
            <td><?= htmlspecialchars($uniforme['nombre']) ?></td>
            <td><?= htmlspecialchars($uniforme['cantidad_short_falda']) ?></td>
            <td><?= htmlspecialchars($uniforme['cantidad_playera']) ?></td>
            <td><?= htmlspecialchars($uniforme['cantidad_gala']) ?></td>
            <td><?= htmlspecialchars($uniforme['cantidad_short']) ?></td>
            <td><?= htmlspecialchars($uniforme['talla_short_falda']) ?></td>
            <td><?= htmlspecialchars($uniforme['talla_playera']) ?></td>
            <td><?= htmlspecialchars($uniforme['talla_gala']) ?></td>
            <td><?= htmlspecialchars($uniforme['talla_short']) ?></td>
            <td><?= htmlspecialchars($uniforme['fecha']) ?></td>
            <td>
                <button 
                    class="btn btn-sm btn-info"
                    data-bs-toggle="modal" 
                    data-bs-target="#modal_venta"
                    onclick="editar_uniforme(
                                '<?= htmlspecialchars($uniforme['nombre']) ?>',
                                '<?= intval($uniforme['id_usuario']) ?>',
                                '<?= intval($uniforme['id_venta']) ?>',
                                '<?= intval($uniforme['detalle_venta']) ?>',
                                '<?= intval($uniforme['id_detalle']) ?>',
                                '<?= intval($uniforme['metodo']) ?>',
                                '<?= intval($uniforme['descuento']) ?>',
                                '<?= intval($uniforme['abono']) ?>',
                                '<?= intval($uniforme['cantidad_short_falda']) ?>',
                                '<?= intval($uniforme['cantidad_playera']) ?>',
                                '<?= intval($uniforme['cantidad_gala']) ?>',
                                '<?= intval($uniforme['cantidad_short']) ?>',
                                '<?= htmlspecialchars($uniforme['talla_short_falda']) ?>',
                                '<?= htmlspecialchars($uniforme['talla_playera']) ?>',
                                '<?= htmlspecialchars($uniforme['talla_gala']) ?>',
                                '<?= htmlspecialchars($uniforme['talla_short']) ?>'
                    )">
                    Editar
                </button>
            </td>
        </tr>
    <?php endforeach;
}

function new_row_lunches(array $lonches) {
    foreach($lonches as $lunch): ?>
        <tr class="text-center">
            <td><?= htmlspecialchars($lunch['nombre']) ?></td>
            <td><?= htmlspecialchars($lunch['area']) ?></td>
            <td><?= $lunch['lunes'] ? '✓' : '' ?></td>
            <td><?= $lunch['martes'] ? '✓' : '' ?></td>
            <td><?= $lunch['miercoles'] ? '✓' : '' ?></td>
            <td><?= $lunch['jueves'] ? '✓' : '' ?></td>
            <td><?= $lunch['viernes'] ? '✓' : '' ?></td>
            <td><?= htmlspecialchars($lunch['fecha']) ?></td>
            <td>
                <button 
                    class="btn btn-sm btn-info"
                    data-bs-toggle="modal" 
                    data-bs-target="#modal_venta"
                    onclick="editar_lunch(
                                '<?= $lunch['lunes'] ?>',
                                '<?= $lunch['martes'] ?>',
                                '<?= $lunch['miercoles'] ?>',
                                '<?= $lunch['jueves'] ?>',
                                '<?= $lunch['viernes'] ?>',
                                '<?= htmlspecialchars($lunch['nombre']) ?>',
                                '<?= intval(htmlspecialchars($lunch['id_usuario'])) ?>',
                                '<?= htmlspecialchars($lunch['metodo']) ?>',
                                '<?= htmlspecialchars($lunch['descuento']) ?>',
                                '<?= htmlspecialchars($lunch['abono']) ?>',
                                '<?= intval(htmlspecialchars($lunch['id_venta'])) ?>',
                                '<?= intval(htmlspecialchars($lunch['detalle_venta'])) ?>',
                                '<?= intval(htmlspecialchars($lunch['id_detalle'])) ?>'
                    )">
                    Editar
                </button>
            </td>
        </tr>
    <?php endforeach;
}