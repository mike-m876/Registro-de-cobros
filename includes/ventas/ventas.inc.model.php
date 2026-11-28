<?php

//?--------------------------------------------------------------AYUDAS INTERNAS (JOINS EN PHP)----------------------------------------------------------------------------

/** Carga las tablas que se cruzan en casi todos los reportes. */
function _vm_contexto(JsonDB $pdo): array {
    return [
        'ventas'    => jdb_index($pdo->all('ventas'), 'id_venta'),
        'usuarios'  => jdb_index($pdo->all('usuarios'), 'id_usuario'),
        'areas'     => jdb_index($pdo->all('area'), 'id_area'),
        'conceptos' => jdb_index($pdo->all('concepto'), 'id_concepto'),
        'metodos'   => jdb_index($pdo->all('metodo_pago'), 'id_metodo'),
        'detalles'  => jdb_index($pdo->all('detalle_ventas'), 'id_detalle'),
    ];
}

/**
 * Une un detalle de venta con su venta, alumno y área (y opcionalmente concepto y método de pago).
 * Devuelve null si falta alguna fila relacionada (igual que un INNER JOIN).
 */
function _vm_unir(array $d, array $ctx, bool $con_concepto = false, bool $con_metodo = false): ?array {
    $v = $ctx['ventas'][$d['id_venta']] ?? null;
    $u = $v ? ($ctx['usuarios'][$v['id_usuario']] ?? null) : null;
    $a = $u ? ($ctx['areas'][$u['id_area']] ?? null) : null;
    $c = $v ? ($ctx['conceptos'][$v['id_concepto']] ?? null) : null;
    $m = $ctx['metodos'][$d['metodo_pago']] ?? null;

    if (!$v || !$u || !$a || ($con_concepto && !$c) || ($con_metodo && !$m)) {
        return null;
    }
    return ['d' => $d, 'v' => $v, 'u' => $u, 'a' => $a, 'c' => $c, 'm' => $m];
}

/** Equivale a: fecha >= inicio AND fecha <= final (comparación de texto, igual que MySQL con fechas). */
function _vm_en_rango(string $fecha, ?string $fecha_inicio, ?string $fecha_final): bool {
    if ($fecha_inicio !== null && strcmp($fecha, $fecha_inicio) < 0) {
        return false;
    }
    if ($fecha_final !== null && strcmp($fecha, $fecha_final) > 0) {
        return false;
    }
    return true;
}

/** Registra la deuda de una venta (o la marca como pagada si ya no se debe nada). */
function _vm_cerrar_cobro(JsonDB $pdo, int $id_venta, int $id_detalle, int $usuario, int $concepto, float $deuda): void {
    if ($deuda > 0) {
        $pdo->insert('deudas', [
            'id_usuario'        => $usuario,
            'id_concepto'       => $concepto,
            'id_area'           => null,
            'id_venta'          => $id_venta,
            'monto_original'    => round($deuda, 2),
            'monto'             => round($deuda, 2),
            'dias_atraso'       => 0,
            'fecha_generacion'  => date('Y-m-d'),
            'fecha_vencimiento' => null,
            'pagado'            => 0,
        ]);
    } else {
        $pdo->update('detalle_ventas',
            fn(array $d): bool => $d['id_detalle'] === $id_detalle,
            ['pagado' => 1]
        );
    }
}

/** Actualiza (o crea) la deuda ligada a una venta que se está editando. */
function _vm_actualizar_deuda_venta(JsonDB $pdo, int $id_venta, int $usuario, int $concepto, float $deuda): void {
    $existente = $pdo->first('deudas', fn(array $d): bool => ($d['id_venta'] ?? null) === $id_venta);

    if ($deuda > 0) {
        if ($existente) {
            $pdo->update('deudas',
                fn(array $d): bool => $d['id_deuda'] === $existente['id_deuda'],
                ['monto' => round($deuda, 2), 'pagado' => 0]
            );
        } else {
            $pdo->insert('deudas', [
                'id_usuario'        => $usuario,
                'id_concepto'       => $concepto,
                'id_area'           => null,
                'id_venta'          => $id_venta,
                'monto_original'    => round($deuda, 2),
                'monto'             => round($deuda, 2),
                'dias_atraso'       => 0,
                'fecha_generacion'  => date('Y-m-d'),
                'fecha_vencimiento' => null,
                'pagado'            => 0,
            ]);
        }
    } elseif ($existente) {
        $pdo->update('deudas',
            fn(array $d): bool => $d['id_deuda'] === $existente['id_deuda'],
            ['pagado' => 1, 'monto' => 0.0]
        );
    }
}

/** Convierte un concepto a como lo devolvía MySQL (precio con 2 decimales). */
function _vm_concepto_salida(array $c): array {
    $c['precio'] = dec($c['precio']);
    return $c;
}

//?--------------------------------------------------------------GENERAR REPORTE DINÁMICO----------------------------------------------------------------------------
//* ------------------------------------------------------------------------REPORTES DE VENTAS GENERALES
function reporte_ventas_generales(
    JsonDB $pdo,
    ?string $fecha_inicio,
    ?string $fecha_final,
    ?int $concepto,
    ?int $metodo,
    ?int $pagado,
    ?int $area
){
    $ctx = _vm_contexto($pdo);
    $result = [];

    foreach ($ctx['detalles'] as $d) {
        $j = _vm_unir($d, $ctx, true, true);
        if ($j === null) {
            continue;
        }
        ['d' => $d, 'v' => $v, 'u' => $u, 'a' => $a, 'c' => $c, 'm' => $m] = $j;

        if (!_vm_en_rango($v['fecha'], $fecha_inicio, $fecha_final)) continue;
        if ($concepto !== null && $c['id_concepto'] !== $concepto) continue;
        if ($metodo !== null && $m['id_metodo'] !== $metodo) continue;
        if ($pagado !== null && (int) $d['pagado'] !== $pagado) continue;
        if ($area !== null && $a['id_area'] !== $area) continue;

        $result[] = [
            'id_venta'    => $v['id_venta'],
            'id_detalle'  => $d['id_detalle'],
            'nombre'      => jdb_nombre_completo($u),
            'id_usuario'  => $v['id_usuario'],
            'area'        => $a['nombre'],
            'id_area'     => $a['id_area'],
            'concepto'    => $c['nombre'],
            'id_concepto' => $c['id_concepto'],
            'cantidad'    => $d['cantidad'],
            'subtotal'    => dec($d['subtotal']),
            'descuento'   => dec($d['descuento']),
            'abono'       => dec($d['abono'] ?? 0),
            'deuda'       => dec((float) $d['total'] - (float) ($d['abono'] ?? 0)),
            'id_metodo'   => $m['id_metodo'],
            'metodo_pago' => $m['nombre'],
            'total'       => dec($d['total']),
            'fecha'       => $v['fecha'],
        ];
    }
    return $result;
}

//* ------------------------------------------------------------------------REPORTES DE UNIFORMES

function reporte_uniforme(
    JsonDB $pdo,
    ?string $fecha_inicio,
    ?string $fecha_final,
    ?int $pagado,
    ?int $area,
) {
    $ctx = _vm_contexto($pdo);
    $result = [];

    foreach ($pdo->all('detalle_uniformes') as $uni) {
        $d = $ctx['detalles'][$uni['id_detalle']] ?? null;
        $j = $d ? _vm_unir($d, $ctx) : null;
        if ($j === null) {
            continue;
        }
        ['d' => $d, 'v' => $v, 'u' => $u, 'a' => $a] = $j;

        if (!_vm_en_rango($v['fecha'], $fecha_inicio, $fecha_final)) continue;
        if ($pagado !== null && (int) $d['pagado'] !== $pagado) continue;
        if ($area !== null && $u['id_area'] !== $area) continue;

        $result[] = array_merge($uni, [
            'id_venta'      => $v['id_venta'],
            'detalle_venta' => $d['id_detalle'],
            'metodo'        => $d['metodo_pago'],
            'descuento'     => dec($d['descuento']),
            'abono'         => dec($d['abono'] ?? 0),
            'id_usuario'    => $v['id_usuario'],
            'pagado'        => $d['pagado'],
            'nombre'        => jdb_nombre_completo($u),
            'area'          => $a['nombre'],
            'id_area'       => $u['id_area'],
            'fecha'         => $v['fecha'],
        ]);
    }
    return $result;
}

//* ------------------------------------------------------------------------ REPORTES DE LUNCH
function reporte_lunch(JsonDB $pdo,
                       ?string $fecha_inicio, ?string $fecha_final,
                       ?int $pagado, ?int $area, ?int $metodo){
    $ctx = _vm_contexto($pdo);
    $result = [];

    foreach ($pdo->all('detalle_lunch') as $lunch) {
        $d = $ctx['detalles'][$lunch['id_detalle']] ?? null;
        $j = $d ? _vm_unir($d, $ctx, false, true) : null;
        if ($j === null) {
            continue;
        }
        ['d' => $d, 'v' => $v, 'u' => $u, 'a' => $a] = $j;

        if (!_vm_en_rango($v['fecha'], $fecha_inicio, $fecha_final)) continue;
        if ($pagado !== null && (int) $d['pagado'] !== $pagado) continue;
        if ($area !== null && $u['id_area'] !== $area) continue;
        if ($metodo !== null && $d['metodo_pago'] !== $metodo) continue;

        $result[] = array_merge($lunch, [
            'metodo'  => $d['metodo_pago'],
            'pagado'  => $d['pagado'],
            'nombre'  => jdb_nombre_completo($u),
            'area'    => $a['nombre'],
            'id_area' => $u['id_area'],
            'fecha'   => $v['fecha'],
        ]);
    }
    return $result;
}

//?--------------------------------------------------------------SELECTS BÁSICOS----------------------------------------------------------------------------
//* ------------------------------------------------------------------------ SELECT CONCEPTOS
function get_conceptos(JsonDB $pdo){
    // Los ids 7 a 10 son los precios de las prendas de uniforme y no se muestran como concepto de venta
    $conceptos = $pdo->where('concepto', fn(array $c): bool =>
        $c['id_concepto'] <= 6 || $c['id_concepto'] > 10
    );
    return array_map('_vm_concepto_salida', $conceptos);
}

function get_conceptos_no_uniforme(JsonDB $pdo){
    $conceptos = $pdo->where('concepto', fn(array $c): bool => $c['id_concepto'] !== 3);
    return array_map('_vm_concepto_salida', $conceptos);
}

//* ------------------------------------------------------------------------ SELECT MÉTODOS DE PAGO
function get_metodos(JsonDB $pdo){
    return $pdo->all('metodo_pago');
}

//* ------------------------------------------------------------------------OBTENER LISTA COMPLETA DE ALUMNOS
function get_usuarios(JsonDB $pdo){
    $result = [];
    foreach ($pdo->all('usuarios') as $u) {
        $result[] = [
            'id_usuario' => $u['id_usuario'],
            'nombre'     => jdb_nombre_completo($u),
        ];
    }
    return $result;
}

//* ------------------------------------------------------------------------OBTENER LISTA COMPLETA DE VENTAS
function get_ventas(JsonDB $pdo){
    $ctx = _vm_contexto($pdo);
    $result = [];

    foreach ($ctx['detalles'] as $d) {
        $j = _vm_unir($d, $ctx, true, true);
        if ($j === null) {
            continue;
        }
        ['d' => $d, 'v' => $v, 'u' => $u, 'a' => $a, 'c' => $c, 'm' => $m] = $j;

        $result[] = [
            'id_venta'    => $v['id_venta'],
            'id_detalle'  => $d['id_detalle'],
            'nombre'      => jdb_nombre_completo($u),
            'id_usuario'  => $v['id_usuario'],
            'area'        => $a['nombre'],
            'id_area'     => $a['id_area'],
            'concepto'    => $c['nombre'],
            'id_concepto' => $c['id_concepto'],
            'cantidad'    => $d['cantidad'],
            'subtotal'    => dec($d['subtotal']),
            'descuento'   => dec($d['descuento']),
            'abono'       => dec($d['abono'] ?? 0),
            'pagado'      => $d['pagado'],
            'id_metodo'   => $m['id_metodo'],
            'metodo_pago' => $m['nombre'],
            'total'       => dec($d['total']),
            'fecha'       => $v['fecha'],
        ];
    }
    return $result;
}

//* ------------------------------------------------------------------------DATOS UNIFORME
function get_uniformes_datos(JsonDB $pdo){
    $conceptos = $pdo->where('concepto', fn(array $c): bool =>
        $c['id_concepto'] >= 7 && $c['id_concepto'] <= 10
    );
    return array_map('_vm_concepto_salida', $conceptos);
}

//* ------------------------------------------------------------------------OBTENER LISTA COMPLETA DE UNIFORMES
function select_uniformes(JsonDB $pdo){
    $ctx = _vm_contexto($pdo);
    $result = [];

    foreach ($pdo->all('detalle_uniformes') as $uni) {
        $d = $ctx['detalles'][$uni['id_detalle']] ?? null;
        $j = $d ? _vm_unir($d, $ctx) : null;
        if ($j === null) {
            continue;
        }
        ['d' => $d, 'v' => $v, 'u' => $u, 'a' => $a] = $j;

        $result[] = array_merge($uni, [
            'id_venta'      => $v['id_venta'],
            'detalle_venta' => $d['id_detalle'],
            'metodo'        => $d['metodo_pago'],
            'descuento'     => dec($d['descuento']),
            'abono'         => dec($d['abono'] ?? 0),
            'id_usuario'    => $v['id_usuario'],
            'nombre'        => jdb_nombre_completo($u),
            'area'          => $a['nombre'],
            'fecha'         => $v['fecha'],
        ]);
    }
    return $result;
}

//* ------------------------------------------------------------------------OBTENER DATOS DE LUNCH
function get_lunch_datos(JsonDB $pdo){
    $c = $pdo->first('concepto', fn(array $c): bool => $c['id_concepto'] === 5);
    return $c === null ? false : _vm_concepto_salida($c);
}

//* ------------------------------------------------------------------------OBTENER LISTA COMPLETA DE LUNCHES
function select_lonches(JsonDB $pdo){
    $ctx = _vm_contexto($pdo);
    $result = [];

    foreach ($pdo->all('detalle_lunch') as $lunch) {
        $d = $ctx['detalles'][$lunch['id_detalle']] ?? null;
        $j = $d ? _vm_unir($d, $ctx) : null;
        if ($j === null) {
            continue;
        }
        ['d' => $d, 'v' => $v, 'u' => $u, 'a' => $a] = $j;

        $result[] = array_merge($lunch, [
            'id_venta'      => $d['id_venta'],
            'detalle_venta' => $d['id_detalle'],
            'descuento'     => dec($d['descuento']),
            'metodo'        => $d['metodo_pago'],
            'abono'         => dec($d['abono'] ?? 0),
            'id_usuario'    => $v['id_usuario'],
            'nombre'        => jdb_nombre_completo($u),
            'area'          => $a['nombre'],
            'fecha'         => $v['fecha'],
        ]);
    }
    return $result;
}

//?--------------------------------------------------------------INSERTS----------------------------------------------------------------------------

//* ------------------------------------------------------------------------CONCEPTO NUEVO
function new_item(JsonDB $pdo, string $concepto, float $precio, $descripcion){
    if ($descripcion === null || trim($descripcion) === '') {
        $descripcion = null;
    }

    $pdo->insert('concepto', [
        'nombre'      => $concepto,
        'descripcion' => $descripcion,
        'precio'      => round($precio, 2),
    ]);
}

//* ------------------------------------------------------------------------GENERAR UNA VENTA NUEVA
function nueva_venta(JsonDB $pdo, int $concepto, int $usuario, int $metodo, int $cantidad, 
                    float $subtotal, float $descuento, float $total, int $tipo_pago, 
                    float $abono, float $deuda){
    try {
        $pdo->beginTransaction();

        $id_venta = $pdo->insert('ventas', [
            'id_concepto' => $concepto,
            'id_usuario'  => $usuario,
            'fecha'       => date('Y-m-d H:i:s'),
        ]);

        $id_detalle = $pdo->insert('detalle_ventas', [
            'id_venta'    => $id_venta,
            'cantidad'    => $cantidad,
            'subtotal'    => round($subtotal, 2),
            'descuento'   => round($descuento, 2),
            'total'       => round($total, 2),
            'metodo_pago' => $metodo,
            'abono'       => round($abono, 2),
            'pagado'      => 0,
        ]);

        _vm_cerrar_cobro($pdo, $id_venta, $id_detalle, $usuario, $concepto, $deuda);

        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

//* ------------------------------------------------------------------------GENERAR NUEVA ENTRADA DE UNIFORME
function nuevo_uniforme(
    JsonDB $pdo, 
    int $usuario, 
    int $metodo,
    
    int $cantidad_short_falda, int $talla_short_falda, float $precio_short_falda, 
    int $cantidad_short, int $talla_short, float $precio_short,
    int $cantidad_playera, int $talla_playera, float $precio_playera, 
    int $cantidad_gala, int $talla_gala, float $precio_gala,

    float $subtotal, float $descuento, float $total, 
    float $abono, float $deuda
){
    try {
        $pdo->beginTransaction();

        $concepto = 3; 

        $id_venta = $pdo->insert('ventas', [
            'id_concepto' => $concepto,
            'id_usuario'  => $usuario,
            'fecha'       => date('Y-m-d H:i:s'),
        ]);

        $cantidad_total = $cantidad_playera + $cantidad_short + $cantidad_short_falda + $cantidad_gala;

        $id_detalle = $pdo->insert('detalle_ventas', [
            'id_venta'    => $id_venta,
            'cantidad'    => $cantidad_total,
            'subtotal'    => round($subtotal, 2),
            'descuento'   => round($descuento, 2),
            'total'       => round($total, 2),
            'metodo_pago' => $metodo,
            'abono'       => round($abono, 2),
            'pagado'      => 0,
        ]);

        $pdo->insert('detalle_uniformes', [
            'id_detalle'           => $id_detalle,
            'cantidad_short_falda' => $cantidad_short_falda,
            'cantidad_short'       => $cantidad_short,
            'cantidad_playera'     => $cantidad_playera,
            'cantidad_gala'        => $cantidad_gala,
            'talla_short_falda'    => ($cantidad_short_falda > 0) ? $talla_short_falda : 0,
            'talla_short'          => ($cantidad_short > 0) ? $talla_short : 0,
            'talla_playera'        => ($cantidad_playera > 0) ? $talla_playera : 0,
            'talla_gala'           => ($cantidad_gala > 0) ? $talla_gala : 0,
        ]);

        _vm_cerrar_cobro($pdo, $id_venta, $id_detalle, $usuario, $concepto, $deuda);

        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        exit("Excepción atrapada: " . $e->getMessage());
    }
}

//* ------------------------------------------------------------------------GENERAR NUEVA ENTRADA DE LUNCH
function nuevo_lunch( 
    JsonDB $pdo, 
    int $usuario, 
    int $metodo, 
    array $dias_semana, 
    float $precio_unitario, 
    float $descuento, 
    float $abono, 
    float $deuda 
) {
    try {
        $pdo->beginTransaction();
        $concepto = 5;

        $id_venta = $pdo->insert('ventas', [
            'id_concepto' => $concepto,
            'id_usuario'  => $usuario,
            'fecha'       => date('Y-m-d H:i:s'),
        ]);

        $cantidad = count($dias_semana);
        $subtotal = $precio_unitario * $cantidad;
        $total = $subtotal - ($subtotal * ($descuento / 100));

        $id_detalle = $pdo->insert('detalle_ventas', [
            'id_venta'    => $id_venta,
            'cantidad'    => $cantidad,
            'subtotal'    => round($subtotal, 2),
            'descuento'   => round($descuento, 2),
            'total'       => round($total, 2),
            'metodo_pago' => $metodo,
            'abono'       => round($abono, 2),
            'pagado'      => 0,
        ]);

        $pdo->insert('detalle_lunch', [
            'id_detalle' => $id_detalle,
            'id_usuario' => $usuario,
            'lunes'      => in_array('lunes', $dias_semana) ? 1 : 0,
            'martes'     => in_array('martes', $dias_semana) ? 1 : 0,
            'miercoles'  => in_array('miercoles', $dias_semana) ? 1 : 0,
            'jueves'     => in_array('jueves', $dias_semana) ? 1 : 0,
            'viernes'    => in_array('viernes', $dias_semana) ? 1 : 0,
            'fecha'      => date('Y-m-d'),
        ]);

        _vm_cerrar_cobro($pdo, $id_venta, $id_detalle, $usuario, $concepto, $deuda);

        $pdo->commit();
        return true;
        
    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Error en nuevo_lunch: " . $e->getMessage());
        throw new Exception("No se pudo procesar la venta de lunch: " . $e->getMessage());
    }
}

//?--------------------------------------------------------------UPDATES----------------------------------------------------------------------------
//* ------------------------------------------------------------------------EDITAR VENTA GENERAL
function edit_venta(JsonDB $pdo, int $id_venta, int $id_detalle, 
                    int $concepto, int $usuario, int $cantidad, 
                    float $subtotal, float $descuento, float $abono, float $total){
    try {
        $pdo->update('ventas',
            fn(array $v): bool => $v['id_venta'] === $id_venta,
            ['id_concepto' => $concepto, 'id_usuario' => $usuario]
        );

        $pdo->update('detalle_ventas',
            fn(array $d): bool => $d['id_detalle'] === $id_detalle && $d['id_venta'] === $id_venta,
            [
                'cantidad'  => $cantidad,
                'subtotal'  => round($subtotal, 2),
                'descuento' => round($descuento, 2),
                'abono'     => round($abono, 2),
                'total'     => round($total, 2),
            ]
        );
    } catch (JsonDBException $e) {
        $pdo->rollBack();
        throw $e;
    }
}

//* ------------------------------------------------------------------------EDITAR ENTRADA DE UNIFORME
function editar_uniforme(
    JsonDB $pdo,
    int $id_venta,
    int $usuario,
    int $metodo,
    int $cantidad_short_falda, int $talla_short_falda, float $precio_short_falda, 
    int $cantidad_short, int $talla_short, float $precio_short,
    int $cantidad_playera, int $talla_playera, float $precio_playera, 
    int $cantidad_gala, int $talla_gala, float $precio_gala,
    float $descuento, float $abono, float $deuda
) {
    try {
        $pdo->beginTransaction();

        // --- 1. Actualizar usuario en la venta ---
        $pdo->update('ventas',
            fn(array $v): bool => $v['id_venta'] === $id_venta,
            ['id_usuario' => $usuario]
        );

        // --- 2. Eliminar registros previos ---
        $ids_previos = array_column(
            $pdo->where('detalle_ventas', fn(array $d): bool => $d['id_venta'] === $id_venta),
            'id_detalle'
        );
        $pdo->delete('detalle_uniformes', fn(array $u): bool => in_array($u['id_detalle'], $ids_previos, true));
        $pdo->delete('detalle_ventas', fn(array $d): bool => $d['id_venta'] === $id_venta);

        // --- 3. Calcular subtotal y total ---
        $subtotal_total = 
            $cantidad_short_falda * $precio_short_falda +
            $cantidad_short * $precio_short +
            $cantidad_playera * $precio_playera +
            $cantidad_gala * $precio_gala;

        $total_final = $subtotal_total - ($subtotal_total * ($descuento / 100));

        // --- 4. Insertar detalle_ventas ---
        $id_detalle = $pdo->insert('detalle_ventas', [
            'id_venta'    => $id_venta,
            'cantidad'    => $cantidad_short_falda + $cantidad_short + $cantidad_playera + $cantidad_gala,
            'subtotal'    => round($subtotal_total, 2),
            'descuento'   => round($descuento, 2),
            'total'       => round($total_final, 2),
            'metodo_pago' => $metodo,
            'abono'       => round($abono, 2),
            'pagado'      => $deuda > 0 ? 0 : 1,
        ]);

        // --- 5. Insertar detalle_uniformes ---
        $pdo->insert('detalle_uniformes', [
            'id_detalle'           => $id_detalle,
            'cantidad_short_falda' => $cantidad_short_falda,
            'cantidad_short'       => $cantidad_short,
            'cantidad_playera'     => $cantidad_playera,
            'cantidad_gala'        => $cantidad_gala,
            'talla_short_falda'    => $talla_short_falda,
            'talla_short'          => $talla_short,
            'talla_playera'        => $talla_playera,
            'talla_gala'           => $talla_gala,
        ]);

        // --- 6. Manejo de deuda ---
        _vm_actualizar_deuda_venta($pdo, $id_venta, $usuario, 3, $deuda);

        $pdo->commit();
        return true;

    } catch (Exception $e) {
        $pdo->rollBack();
        error_log("Error en editar_uniforme(): " . $e->getMessage());
        return false;
    }
}


//* ------------------------------------------------------------------------EDITAR ENTRADA DE LUNCH
function editar_lunch(
    JsonDB $pdo,
    int $id_venta,
    int $usuario,
    int $metodo,
    array $dias_semana,
    float $precio_unitario,
    float $descuento,
    float $abono,
    float $deuda
){
    try {
        $pdo->beginTransaction();

        $pdo->update('ventas',
            fn(array $v): bool => $v['id_venta'] === $id_venta,
            ['id_usuario' => $usuario]
        );

        // Se reemplaza el detalle anterior por uno nuevo (misma estructura que nuevo_lunch)
        $ids_previos = array_column(
            $pdo->where('detalle_ventas', fn(array $d): bool => $d['id_venta'] === $id_venta),
            'id_detalle'
        );
        $pdo->delete('detalle_lunch', fn(array $l): bool => in_array($l['id_detalle'], $ids_previos, true));
        $pdo->delete('detalle_ventas', fn(array $d): bool => $d['id_venta'] === $id_venta);

        $cantidad = count($dias_semana);
        $subtotal = $precio_unitario * $cantidad;
        $total = $subtotal - ($subtotal * ($descuento / 100));

        $id_detalle = $pdo->insert('detalle_ventas', [
            'id_venta'    => $id_venta,
            'cantidad'    => $cantidad,
            'subtotal'    => round($subtotal, 2),
            'descuento'   => round($descuento, 2),
            'total'       => round($total, 2),
            'metodo_pago' => $metodo,
            'abono'       => round($abono, 2),
            'pagado'      => $deuda > 0 ? 0 : 1,
        ]);

        $pdo->insert('detalle_lunch', [
            'id_detalle' => $id_detalle,
            'id_usuario' => $usuario,
            'lunes'      => in_array('lunes', $dias_semana) ? 1 : 0,
            'martes'     => in_array('martes', $dias_semana) ? 1 : 0,
            'miercoles'  => in_array('miercoles', $dias_semana) ? 1 : 0,
            'jueves'     => in_array('jueves', $dias_semana) ? 1 : 0,
            'viernes'    => in_array('viernes', $dias_semana) ? 1 : 0,
            'fecha'      => date('Y-m-d'),
        ]);

        _vm_actualizar_deuda_venta($pdo, $id_venta, $usuario, 5, $deuda);

        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

//* ------------------------------------------------------------------------EDITAR ENTRADA DE CONCEPTO
function edit_concepto(JsonDB $pdo, int $id_concepto, string $concepto, float $precio, $descripcion) {
    if ($descripcion === null || trim($descripcion) === '') {
        $descripcion = null;
    }

    $pdo->update('concepto',
        fn(array $c): bool => $c['id_concepto'] === $id_concepto,
        ['nombre' => $concepto, 'descripcion' => $descripcion, 'precio' => round($precio, 2)]
    );
}
