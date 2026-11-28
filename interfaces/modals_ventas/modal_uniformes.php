<div class="modal fade" id="modal_venta" tabindex="-1">
    <div class="modal-dialog">
        <!--INICIA EL FORMULARIO AQUÍ-->
        <form method="POST" action="../includes/ventas/ventas.inc.php" class="modal-content">
            <!--HIDDEN INPUT-->
            <div class="div" id="hidden_input_venta">
            </div>
            <!--HEADER DEL MODAL -->
            <div class="modal-header bg-success text-white" id="modal-header-venta">
                <h5 class="modal-title" id="modal-title-venta">Registrar venta</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <!--BODY DEL MODAL -->
            <div class="modal-body">
                <!--INPUT NOMBRE -->
                <div class="row">
                    <div class="mb-3">
                        <label for="alumno" class="form-label">Seleccionar alumno</label>
                        <select class="form-control select-usuarios" name="alumno" id="alumno" required></select required>
                    </div>
                </div>
                <!--INPUT SHORT-FALDA -->
                <div class="row">
                    <div class="col-6">
                        <label for="cantidad_short_falda">Cantidad short-falda</label>
                        <input class="form-control" type="number" name="cantidad_short_falda" id="cantidad_short_falda" placeholder="0" required>
                    </div>
                    <div class="col-6">
                        <label for="talla_short_falda">Talla short-falda</label>
                        <input class="form-control" type="text" name="talla_short_falda" id="talla_short_falda" placeholder="0" required>
                    </div>
                </div>

                <!--INPUT SHORT -->
                <div class="row">
                    <div class="col-6">
                        <label for="cantidad_short">Cantidad short</label>
                        <input class="form-control" type="number" name="cantidad_short" id="cantidad_short" placeholder="0" required>
                    </div>
                    <div class="col-6">
                        <label for="talla_short">Talla short</label>
                        <input class="form-control" type="text" name="talla_short" id="talla_short" placeholder="0" required>
                    </div>
                </div>

                <!--INPUT PLAYERA -->
                <div class="row">
                    <div class="col-6">
                        <label for="cantidad_playera">Cantidad playera</label>
                        <input class="form-control" type="number" name="cantidad_playera" id="cantidad_playera" placeholder="0" required>
                    </div>
                    <div class="col-6">
                        <label for="talla_playera">Talla playera</label>
                        <input class="form-control" type="text" name="talla_playera" id="talla_playera" placeholder="0" required>
                    </div>
                </div>

                <!--INPUT GALA -->
                <div class="row">
                    <div class="col-6">
                        <label for="cantidad_gala">Cantidad gala</label>
                        <input class="form-control" type="number" name="cantidad_gala" id="cantidad_gala" placeholder="0" required>
                    </div>
                    <div class="col-6">
                        <label for="talla_gala">Talla gala</label>
                        <input class="form-control" type="text" name="talla_gala" id="talla_gala" placeholder="0" required>
                    </div>
                </div>
                <!--INPUT MÉTODO DE PAGO -->
                <div class="row mb-1">
                    <div class="col-12">
                        <label for="metodo">Seleccionar método de pago</label>
                        <select class="form-control" name="metodo" id="metodo" required>
                            <option value="" selected>--Elegir método de pago--</option>
                            <?php foreach ($metodos as $metodo): ?>
                            <option value="<?= htmlspecialchars($metodo['id_metodo'] ?? '') ?>">
                                <?php echo htmlspecialchars($metodo['nombre'] ?? '') ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <!--TERCERA FILA -->
                <div class="row">
                    <!--INPUT SUBTOTAL -->
                    <div class="col-6">
                        <label for="subtotal">Subtotal de venta</label>
                        <input class="form-control" name="subtotal" id="subtotal" placeholder="$00.00" readonly>
                        <input type="hidden" name="subtotal_num" id="subtotal_num">
                    </div>
                    <!--INPUT DESCUENTO-->
                    <div class="col-6">
                        <label for="descuento_uniforme">Porcentaje descontado</label>
                        <input class="form-control" min="0" name="descuento_uniforme" id="descuento_uniforme" placeholder="Indique % de descuento" type="number" required>
                    </div>
                </div>
                <!--CUARTA FILA -->
                <div class="row">
                    <!--INPUT MONTO FINAL -->
                    <div class="col-6">
                        <label for="total">Monto final de venta</label>
                        <input class="form-control" name="total" id="total" placeholder="$00.00" readonly>
                        <input type="hidden" name="total_num" id="total_num">
                    </div>
                    <!--INPUT MONTO ABONADO -->
                    <div class="col-6">
                        <label for="abono_uniforme">Monto abonado</label>
                        <input class="form-control" min="0" type="number"  name="abono_uniforme" id="abono_uniforme" placeholder="$0.00"
                        required>
                    </div>
                </div>
                <!-- SEXTA FILA -->
                <div class="row mt-2" id="div_deuda">
                    <div class="col-12">
                        <label for="deuda">Monto pendiente</label>
                        <input class="form-control" name="deuda" id="deuda" placeholder="$00.00" readonly>
                        <input type="hidden" name="deuda_num" id="deuda_num">
                    </div>
                </div>
                <!--HIDDEN INPUTS -->
                <?php foreach($uniformes_datos as $uniforme): ?>
                    <input
                        required 
                        type="hidden"
                        name="precio_<?= htmlspecialchars(strtolower($uniforme['nombre'])) ?>"
                        id="precio_<?= htmlspecialchars(strtolower($uniforme['nombre'])) ?>"
                        value="<?= htmlspecialchars($uniforme['precio']) ?>">
                <?php endforeach;?>
            </div>
            <!--FOOTER/BOTONES DEL MODAL -->
            <div class="modal-footer">
                <button type="submit" name="nuevo_uniforme" id="nuevo_uniforme" class="btn btn-success">Agregar</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
            </div>
        </form>
        <!--ACABA EL FORMULARIO AQUÍ -->
    </div>
</div>

<!-- Modal básico Bootstrap 5.3 -->
<div class="modal fade" id="modal_reportes" tabindex="-1" aria-labelledby="basicModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="basicModalLabel">Generar Reporte</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <form action="../includes/ventas/reportes.php" method="POST">
                    <div class="row mb-2">
                        <div class="col-6">
                            <label for="fecha_inicio">Fecha de Inicio</label>
                            <input id="fecha_inicio" name="fecha_inicio" class="form-control" type="date">
                        </div>
                        <div class="col-6">
                            <label for="fecha_final">Fecha Final</label>
                            <input id="fecha_final" name="fecha_final" class="form-control" type="date">
                        </div>
                    </div>

                    <div class="row mb-2">
                        <div class="col-6">
                            <label for="pagado">Estado de pago:</label>
                        <select name="pagado" id="pagado" class="form-control">
                            <option value="">-- Todos --</option>
                            <option value="1">Pagado</option>
                            <option value="0">No pagado</option>
                        </select>
                        </div>
                        <div class="col-6">
                            <label for="area">Seleccione área</label>
                            <select class="form-control" name="area_reporte" id="area_reporte">
                                <option value="" disabled selected>-- Área --</option>
                                <option value="1">Lactante</option>
                                <option value="2">Preescolar</option>
                                <option value="3">Kinder</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <label for="metodo">Método de pago</label>
                            <select class="form-control" name="metodo_reporte" id="metodo_reporte">
                                <option value="" selected>-- Elegir método de pago --</option>
                                <?php foreach ($metodos as $metodo): ?>
                                <option value="<?= htmlspecialchars($metodo['id_metodo'] ?? '') ?>">
                                    <?php echo htmlspecialchars($metodo['nombre'] ?? '') ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="submit" name="reporte_uniforme" class="btn btn-danger">Generar reportes</button>
            </div>
            </form>
        </div>
    </div>
</div>