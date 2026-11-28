<div class="modal fade" id="modal_venta" tabindex="-1">
    <div class="modal-dialog modal-dialog-scrollable">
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
                        <select class="form-control select-usuarios" name="alumno" id="alumno" required></select>
                    </div>
                </div>
                <!--INPUT CONCEPTO -->
                <div class="row">
                    <div class="col-6">
                        <label for="metodo">Seleccionar método de pago</label>
                        <select class="form-control" name="metodo" id="metodo">
                            <option value="" selected>--Elegir método de pago--</option>
                            <?php foreach ($metodos as $metodo): ?>
                            <option value="<?= htmlspecialchars($metodo['id_metodo'] ?? '') ?>">
                                <?php echo htmlspecialchars($metodo['nombre'] ?? '') ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label for="concepto">Seleccionar concepto</label>
                        <select class="form-control" name="concepto" id="concepto" required>
                            <option value="" selected>--Elegir concepto--</option>
                            <?php foreach($conceptos as $concepto): ?>
                            <option value="<?= htmlspecialchars($concepto['id_concepto'] ?? '') ?>" 
                                    data-precio="<?= htmlspecialchars($concepto['precio']) ?>" >
                                    <?php echo htmlspecialchars($concepto['nombre'] ?? '') ?>
                            </option>
                            <?php endforeach ?>
                        </select>
                    </div>
                </div>
                <!--HIDDEN INPUT  -->
                <input type="hidden" name="precio" id="precio" required>
                <!--TERCERA FILA -->
                <div class="row">
                    <!--INPUT CANTIDAD -->
                    <div class="col-6">
                        <label for="cantidad">Cantidad del concepto vendido</label>
                        <input class="form-control" min="0" name="cantidad" id="cantidad" placeholder="Indique cantidad" type="number" required>
                    </div>
                    <!--INPUT CANTIDAD -->
                    <div class="col-6">
                        <label for="subtotal">Subtotal de venta</label>
                        <input class="form-control" name="subtotal" id="subtotal" placeholder="$00.00" readonly>
                        <input type="hidden" name="subtotal_num" id="subtotal_num">
                    </div>
                </div>
                <!--CUARTA FILA -->
                <div class="row">
                    <!--INPUT DESCUENTO-->
                    <div class="col-6">
                        <label for="descuento">Porcentaje descontado</label>
                        <input class="form-control" min="0" name="descuento" id="descuento" placeholder="Indique % de descuento" type="number" required>
                    </div>
                    <!--INPUT MONTO FINAL -->
                    <div class="col-6">
                        <label for="total">Monto final de venta</label>
                        <input class="form-control" name="total" id="total" placeholder="$00.00" readonly>
                        <input type="hidden" name="total_num" id="total_num">
                    </div>
                </div>

                <!-- QUINTA FILA -->
                <div class="row">
                    <div class="col-6" id="div_abono">
                        <label for="abono">Monto abonado</label>
                        <input class="form-control" type="number" min="0" name="abono" id="abono" placeholder="$0.00">
                    </div>
                    <div class="col-6" id="div_abono">
                        <label for="deuda">Monto pendiente</label>
                        <input class="form-control" name="deuda" id="deuda" placeholder="$00.00" readonly>
                        <input type="hidden" name="deuda_num" id="deuda_num">
                    </div>
                </div>
            </div>
            <!--FOOTER/BOTONES DEL MODAL -->
            <div class="modal-footer">
                <button type="submit" name="new_sale" id="new_sale" class="btn btn-success">Agregar</button>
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
                    <div class="row">
                        <div class="col-6">
                            <label>Fecha de Inicio</label>
                            <input class="form-control" name="fecha_inicio" type="date">
                        </div>
                        <div class="col-6">
                            <label>Fecha Final</label>
                            <input class="form-control" name="fecha_final" type="date">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-6">
                            <label>Concepto de compra</label>
                            <select class="form-control" name="concepto">
                                <option value="" selected>-- Elegir concepto --</option>
                                    <?php foreach($conceptos as $concepto): ?>
                                    <option value="<?= htmlspecialchars($concepto['id_concepto'] ?? '') ?>" 
                                            data-precio="<?= htmlspecialchars($concepto['precio']) ?>" >
                                            <?php echo htmlspecialchars($concepto['nombre'] ?? '') ?>
                                    </option>
                                    <?php endforeach ?>
                            </select>
                        </div>
                        <div class="col-6">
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
                    <div class="row">
                        <div class="col-6">
                            <label for="pagado">Estado de pago:</label>
                            <select name="pagado" id="pagado" class="form-control">
                                <option value="">-- Todos --</option>
                                <option value="1">Pagado</option>
                                <option value="0">No pagado</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label for="area">Area de venta</label>
                            <select class="form-control" name="area_reporte" id="area_reporte">
                                <option value="" selected>-- Área --</option>
                                <option value="1">Lactante</option>
                                <option value="2">Preescolar</option>
                                <option value="3">Kinder</option>
                            </select>
                        </div>
                    </div>
                
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                <button type="submit" name="reporte_general" class="btn btn-danger">Generar reporte</button>
            </div>
                </form>
        </div>
    </div>
</div>