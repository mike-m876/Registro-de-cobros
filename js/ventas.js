//SECCIÓN MODAL VENTAS GENERALES------------------------------------------------------------------------------------------------------------------------
//*Formato de moneda
formatterMXN = new Intl.NumberFormat('es-MX', {
    style: 'currency',
    currency: 'MXN'
});

//TODO Función visual para añadir ventas
function nueva_venta(){
    //? Reiniciar valores
    $('#concepto').val('');
    $('#cantidad').val('');
    $('#precio').val('');
    $('#subtotal').val('');
    $('#descuento').val('');
    $('#total').val('');

    let nombre_alumno = ' ';
    let generate_option = new Option(nombre_alumno, 0, true, true);
    $('#alumno').append(generate_option).trigger('change');
    $('#alumno').val(' ').trigger('change');

    //* Aspecto del modal
    $('#modal-header-venta').removeClass('bg-danger').addClass('bg-success');
    $('#modal-title-venta').text('Registrar venta');

    //! Atributos del submit
    $('#edit_venta').attr('name', 'new_sale').text('Agregar');
}

//TODO Función visual para editar ventas
function editar_venta(id_venta, id_detalle, area, id_usuario, id_concepto, cantidad, descuento, nombre, metodo, abono){
    //? Reiniciar valores

    $('#concepto').val(id_concepto);
    $('#cantidad').val(cantidad);
    $('#descuento').val(descuento);
    $('#metodo').val(metodo);
    $('#abono').val(abono);

    let nombre_alumno = nombre;
    let generate_option = new Option(nombre_alumno, id_usuario, true, true);
    $('#alumno').append(generate_option).trigger('change');
    $('#alumno').val(id_usuario).trigger('change');

    //! Hidden input 
    let hidden_div = $('#hidden_input_venta');
    hidden_div.empty();
    hidden_div.append(`
    <input type="hidden" name="id_venta" id="id_venta" value='${id_venta}'>
    <input type="hidden" name="id_detalle" id="id_detalle" value='${id_detalle}'>
    <input type="hidden" name="area" id="area" value='${area}'>
`);

    //* Aspecto del modal
    $('#modal-header-venta').removeClass('bg-success').addClass('bg-danger');
    $('#modal-title-venta').text('Editar venta');

    //! Atributos del submit
    $('#new_sale').attr('name', 'edit_sale').text('Enviar');

    update_subtotal();
}

//TODO Función live update 
function update_subtotal() {
    let cantidad = parseInt($("#cantidad").val());
    let precio = $('#concepto').children('option:selected').data('precio');
    let descuento = parseFloat($('#descuento').val());
    let abono = parseFloat($('#abono').val());

    if (isNaN(cantidad) || isNaN(precio)) {
        $('#subtotal').val('');
        $('#total').val('');
        $('#deuda').val('');
        return;
    }

    // Subtotal
    let subtotal = cantidad * precio;
    $('#subtotal').val(formatterMXN.format(subtotal));
    $('#subtotal_num').val(subtotal);

    // Total con descuento
    if (isNaN(descuento)) descuento = 0;
    let total = subtotal - (subtotal * (descuento / 100));
    $('#total').val(formatterMXN.format(total));
    $('#total_num').val(total);

    // Abono y Deuda
    if (isNaN(abono)) abono = 0;
    let deuda = total - abono;
    if (deuda < 0) deuda = 0; 

    $('#deuda').val(formatterMXN.format(deuda));
    $('#deuda_num').val(deuda);
}

//SECCIÓN MODAL CONCEPTOS----------------------------------------------------------------------------------------------------------------------------
//TODO Función visual para editar concepto
function editar_concepto(id_concepto, nombre, descripcion, precio){
    //? Asignar valores
    $('#nombre_concepto').val(nombre);
    $('#descripcion').val(descripcion);
    $('#precio_concepto').val(precio);
    
    //! Hidden input 
    let hidden_div = $('#hidden_input_concepto');
    hidden_div.empty();
    hidden_div.append( /* html */
        `<input type="hidden" name="id_concepto" id="id_concepto" value= '${id_concepto}'>`
    )

    //* Aspecto del modal
    $('.modal-header').removeClass('bg-warning').addClass('bg-info');
    $('.modal-title').text('Editar concepto');

    //! Atributos del submit
    $('#submit_concepto').attr('name', 'edit_item').text('Agregar');
};

//TODO Función visual para añadir concepto        
function add_concepto(){
    //? Reiniciar valores
    $('#nombre_concepto').val('');
    $('#precio_concepto').val('');
    $('#descripcion').val('');
    $('#hidden_input_concepto').empty();

    //* Aspecto del modal
    $('#modal-header-concepto').removeClass('bg-info').addClass('bg-warning');
    $('#modal-title-concepto').text('Registrar concepto');

    //! Atributos del submit
    $('#submit_concepto').attr('name', 'new_item').text('Agregar');
}

//SECCIÓN MODAL VENTAS UNIFORMES------------------------------------------------------------------------------------------------------------------------
//TODO FUNCIÓN VISUAL PARA EDITAR CONCEPTO
function  editar_uniforme(nombre, id_usuario, id_venta, id_detalle, detalle_uniforme, 
                          metodo, descuento, abono,
                          cantidad_short_falda, cantidad_playera, cantidad_gala, cantidad_short,
                          talla_short_falda, talla_playera, talla_gala, talla_short
){
    //*SHORT_FALDA
    $('#cantidad_short_falda').val(cantidad_short_falda);
    $('#talla_short_falda').val(talla_short_falda);
    //*SHORT
    $('#cantidad_short').val(cantidad_short);
    $('#talla_short').val(talla_short);
    //*PLAYERA
    $('#cantidad_playera').val(cantidad_playera);
    $('#talla_playera').val(talla_playera);
    //*GALA
    $('#cantidad_gala').val(cantidad_gala);
    $('#talla_gala').val(talla_gala);

    //*VALORES GENERALES
    $('#metodo').val(metodo);
    $('#descuento_uniforme').val(descuento);
    $('#abono_uniforme').val(abono);

    let nombre_alumno = nombre;
    let generate_option = new Option(nombre_alumno, id_usuario, true, true);
    $('#alumno').append(generate_option).trigger('change');
    $('#alumno').val(id_usuario).trigger('change');

    let hidden_div = $('#hidden_input_venta');
    hidden_div.empty();
    hidden_div.append(`
    <input type="hidden" name="id_venta" id="id_venta" value='${id_venta}'>
    <input type="hidden" name="id_detalle" id="id_detalle" value='${id_detalle}'>
    <input type="hidden" name="detalle_uniforme" id="detalle_uniforme" value='${detalle_uniforme}'>
    `);

    //* Aspecto del modal
    $('#modal-header-venta').removeClass('bg-success').addClass('bg-danger');
    $('#modal-title-venta').text('Editar venta');

    //! Atributos del submit
    $('#nuevo_uniforme').attr('name', 'editar_uniforme').text('Enviar');

    update_subtotal_uniformes();
}

function nuevo_uniforme(){
    //*SHORT_FALDA
    $('#cantidad_short_falda').val('');
    $('#talla_short_falda').val('');
    //*SHORT
    $('#cantidad_short').val('');
    $('#talla_short').val('');
    //*PLAYERA
    $('#cantidad_playera').val('');
    $('#talla_playera').val('');
    //*GALA
    $('#cantidad_gala').val('');
    $('#talla_gala').val('');

    //*VALORES GENERALES
    $('#metodo').val('');
    $('#descuento_uniforme').val('');
    $('#abono_uniforme').val('');
    $('#subtotal').val('');
    $('#total').val('');
    
    let nombre_alumno = ' ';
    let generate_option = new Option(nombre_alumno, 0, true, true);
    $('#alumno').append(generate_option).trigger('change');
    $('#alumno').val(' ').trigger('change');

    //* Aspecto del modal
    $('#modal-header-venta').removeClass('bg-danger').addClass('bg-success');
    $('#modal-title-venta').text('Registrar venta');

    //! Atributos del submit
    $('#editar_uniforme').attr('name', 'nuevo_uniforme').text('Agregar');

    update_subtotal_uniformes();
}

//TODO FUNCIÓN LIVE UPDATE UNIFORMES
function update_subtotal_uniformes() {

    let subtotal = 0;

    // Short/Falda
    let cantidad_short_falda = parseInt($('#cantidad_short_falda').val()) || 0;
    let precio_short_falda = parseFloat($('#precio_short_falda').val()) || 0;
    let subtotal_short_falda = cantidad_short_falda * precio_short_falda;

    // Short
    let cantidad_short = parseInt($('#cantidad_short').val()) || 0;
    let precio_short = parseFloat($('#precio_short').val()) || 0;
    let subtotal_short = cantidad_short * precio_short;

    // Playera
    let cantidad_playera = parseInt($('#cantidad_playera').val()) || 0;
    let precio_playera = parseFloat($('#precio_playera').val()) || 0;
    let subtotal_playera = cantidad_playera * precio_playera;

    // Gala
    let cantidad_gala = parseInt($('#cantidad_gala').val()) || 0;
    let precio_gala = parseFloat($('#precio_gala').val()) || 0;
    let subtotal_gala = cantidad_gala * precio_gala;

    // Subtotal completo
    subtotal += subtotal_short_falda + subtotal_short + subtotal_playera + subtotal_gala;
    if (subtotal < 0) subtotal = 0;
    $('#subtotal').val(formatterMXN.format(subtotal));
    $('#subtotal_num').val(subtotal);

    let descuento = parseFloat($('#descuento_uniforme').val()) || 0;
    let total = subtotal - (subtotal * (descuento / 100));
    if (total < 0) total = 0;
    $('#total').val(formatterMXN.format(total));
    $('#total_num').val(total);

    let abono = parseFloat($('#abono_uniforme').val()) || 0;
    let deuda = total - abono;
    if (deuda < 0) deuda = 0;
    $('#deuda').val(formatterMXN.format(deuda));
    $('#deuda_num').val(deuda);
}

//SECCIÓN MODAL VENTAS LONCHE------------------------------------------------------------------------------------------------------------------------
// TODO FUNCIÓN LIVE UPDATE LUNCH

function update_subtotal_lunch() {
    const lunchPrecio = parseFloat($('#precio_lunch').val());
    let subtotal = 0;

    $('input:checkbox:checked').each(function(){
        subtotal += lunchPrecio;
    })
    
    if (subtotal < 0) subtotal = 0;
    $('#subtotal').val(formatterMXN.format(subtotal));
    $('#subtotal_num').val(subtotal);

    let descuento = parseFloat($('#descuento_lunch').val()) || 0;
    let total = subtotal - (subtotal * (descuento / 100));
    if (total < 0) total = 0;
    $('#total').val(formatterMXN.format(total));
    $('#total_num').val(total);

    let abono = parseFloat($('#abono_lunch').val()) || 0;
    let deuda = total - abono;
    if (deuda < 0) deuda = 0;
    $('#deuda').val(formatterMXN.format(deuda));
    $('#deuda_num').val(deuda);
}

function nuevo_lunch(){
    $('#modal_venta input[name="dias[]"]').prop('checked', false);

    //*VALORES GENERALES
    $('#metodo').val('');
    $('#descuento_lunch').val('');
    $('#abono_lunch').val('');
    $('#subtotal').val('');
    $('#total').val('');
    $('#deuda').val('');

    $('#alumno').empty().trigger('change');

    $('#hidden_input_venta').empty();

    //* Aspecto del modal
    $('#modal-header-venta').removeClass('bg-danger').addClass('bg-success');
    $('#modal-title-venta').text('Registrar venta');

    //! Atributos del submit
    $('#nuevo_lunch').attr('name', 'nuevo_lunch').removeClass('btn-danger').addClass('btn-success').text('Agregar');

    update_subtotal_lunch();
}

function editar_lunch(lunes, martes, miercoles, jueves, viernes, nombre, id_usuario, metodo, descuento, abono, id_venta, id_detalle, detalle_lunch){
    
    //*CHECKBOXES EDITAR
    $('input[name="dias[]"]').prop('checked', false);

    const dias_info = {
        lunes: lunes,
        martes: martes, 
        miercoles: miercoles,
        jueves: jueves,
        viernes: viernes
    };

    const dias = ['lunes', 'martes', 'miercoles', 'jueves', 'viernes'];
    
    dias.forEach(dia => {
        if(dias_info[dia] == 1){ 
            $(`input[name="dias[]"][value="${dia}"]`).prop('checked', true);
        }
    });

    //*VALORES GENERALES
    $('#metodo').val(metodo);
    $('#descuento_lunch').val(descuento);
    $('#abono_lunch').val(abono);

    let nombre_alumno = nombre;
    let generate_option = new Option(nombre_alumno, id_usuario, true, true);
    $('#alumno').append(generate_option).trigger('change');
    $('#alumno').val(id_usuario).trigger('change');

    let hidden_div = $('#hidden_input_venta');
    hidden_div.empty();
    hidden_div.append(`
    <input type="hidden" name="id_venta" id="id_venta" value='${id_venta}'>
    <input type="hidden" name="id_detalle" id="id_detalle" value='${id_detalle}'>
    <input type="hidden" name="detalle_lunch" id="detalle_lunch" value='${detalle_lunch}'>
    `);
    
    //* Aspecto del modal
    $('#modal-header-venta').removeClass('bg-success').addClass('bg-danger');
    $('#modal-title-venta').text('Editar venta');

    //! Atributos del submit
    $('#nuevo_lunch').attr('name', 'editar_lunch').text('Enviar');

    update_subtotal_lunch();
}

//SELECT 2------------------------------------------------------------------------------------------------------------------------
//TODO AJAX Select2
$('#alumno').select2({
    ajax: {
        url: '../includes/ventas/buscar_usuarios.inc.php',
        type: 'POST',
        dataType: 'json',
        delay: 250,
        data: function (params) {
            return {
                search: params.term // search term
            };
        },
        processResults: function (data) {
            return {
                results: data.results
            };
        }
    },
    placeholder: "Escriba el nombre del alumno",
    minimumInputLength: 1,
    dropdownParent: $('#modal_venta')
});

//------------------- TRIGGERS MODAL GENERAL -------------------//
$(document).on('input', '#abono', update_subtotal);
$(document).on('input', '#cantidad', update_subtotal);
$(document).on('input', '#descuento', update_subtotal);
$(document).on('change', '#concepto', update_subtotal);

//------------------- TRIGGERS MODAL UNIFORMES -------------------//
$(document).on('input', '#abono_uniforme', update_subtotal_uniformes);
$(document).on('input', '#cantidad_short_falda', update_subtotal_uniformes);
$(document).on('input', '#cantidad_short', update_subtotal_uniformes);
$(document).on('input', '#cantidad_playera', update_subtotal_uniformes);
$(document).on('input', '#cantidad_gala', update_subtotal_uniformes);
$(document).on('input', '#descuento_uniforme', update_subtotal_uniformes);

//------------------- TRIGGERS MODAL LUNCH -------------------//
$(document).on('change', 'input[name="dias[]"]', update_subtotal_lunch);
$(document).on('input', '#descuento_lunch', update_subtotal_lunch);
$(document).on('input', '#abono_lunch', update_subtotal_lunch);

