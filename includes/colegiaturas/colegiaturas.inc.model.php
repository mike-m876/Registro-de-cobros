<?php

//TODO SELECTS PARA TABLAS-------------------------------------------------------------------------------------------------------------------

function get_alumnos(JsonDB $pdo){
    $result = [];
    foreach ($pdo->where('usuarios', fn(array $u): bool => $u['id_rol'] === 1) as $u) {
        $u['nombre_completo'] = jdb_nombre_completo($u);
        $result[] = $u;
    }
    return $result;
}

function get_alumnos_by_area($pdo, $id_area){
    $id_area = (int) $id_area;
    $result = [];
    foreach ($pdo->where('usuarios', fn(array $u): bool => $u['id_area'] === $id_area) as $u) {
        $result[] = ['id_usuario' => $u['id_usuario']];
    }
    return $result;
}

function colegiatura_actual(JsonDB $pdo, int $id_area){
    // Función sin terminar en la versión original (nunca ejecutaba la consulta).
}

function get_deudas_por_mes(JsonDB $pdo, int $id_usuario){
    $result = [];
    $deudas = $pdo->where('deudas', fn(array $d): bool =>
        $d['id_usuario'] === $id_usuario
        && (int) $d['pagado'] === 0
        && (int) $d['id_concepto'] === 2
        && !empty($d['fecha_vencimiento'])
    );
    foreach ($deudas as $d) {
        $result[] = ['mes' => (int) date('n', strtotime($d['fecha_vencimiento']))];
    }
    return $result;
}

function get_deudas_by_area(JsonDB $pdo, $id_area){
    $id_area = (int) $id_area;
    $usuarios = jdb_index($pdo->all('usuarios'), 'id_usuario');

    // Primera colegiatura de un alumno del área (se usa para mostrar monto y día de corte)
    foreach ($pdo->all('deudas') as $d) {
        if ((int) $d['id_concepto'] !== 2 || empty($d['fecha_vencimiento']) || !isset($usuarios[$d['id_usuario']])) {
            continue;
        }
        $u = $usuarios[$d['id_usuario']];
        if ($u['id_area'] !== $id_area) {
            continue;
        }
        return [
            'id_deuda'          => $d['id_deuda'],
            'id_usuario'        => $d['id_usuario'],
            'nombre'            => jdb_nombre_completo($u),
            'dia_deuda'         => (int) date('j', strtotime($d['fecha_vencimiento'])),
            'id_area'           => $u['id_area'],
            'monto'             => dec($d['monto']),
            'monto_original'    => dec($d['monto_original'] ?? 0),
            'pagado'            => $d['pagado'],
            'fecha_vencimiento' => $d['fecha_vencimiento'],
        ];
    }
    return false;
}

function get_fecha_registro(JsonDB $pdo, int $id_usuario){
    $u = $pdo->first('usuarios', fn(array $u): bool => $u['id_usuario'] === $id_usuario);
    return $u ? $u['fecha'] : null;
}

function get_deuda_total(JsonDB $pdo, int $id_usuario){
    $total = 0.0;
    $deudas = $pdo->where('deudas', fn(array $d): bool =>
        $d['id_usuario'] === $id_usuario
        && (int) $d['pagado'] === 0
        && (int) $d['id_concepto'] === 2
    );
    foreach ($deudas as $d) {
        $total += (float) $d['monto'] - (float) ($d['monto_original'] ?? 0);
    }
    return round($total, 2);
}

function get_deuda_mensual(JsonDB $pdo, $id_area, $mes_vencimiento){
    $id_area = (int) $id_area;
    $mes = (int) $mes_vencimiento;
    $usuarios = jdb_index($pdo->all('usuarios'), 'id_usuario');
    $result = [];

    foreach ($pdo->all('deudas') as $d) {
        if (empty($d['fecha_vencimiento']) || !isset($usuarios[$d['id_usuario']])) {
            continue;
        }
        $u = $usuarios[$d['id_usuario']];
        $ts = strtotime($d['fecha_vencimiento']);
        if ($u['id_area'] !== $id_area || (int) date('n', $ts) !== $mes) {
            continue;
        }
        $monto_original = (float) ($d['monto_original'] ?? 0);
        $result[] = [
            'id_deuda'          => $d['id_deuda'],
            'nombre'            => jdb_nombre_completo($u),
            'id_usuario'        => $d['id_usuario'],
            'id_area'           => $u['id_area'],
            'monto'             => dec($d['monto']),
            'fecha_vencimiento' => $d['fecha_vencimiento'],
            'monto_original'    => dec($monto_original),
            'multa'             => dec((float) $d['monto'] - $monto_original),
            'dias_atraso'       => $d['dias_atraso'] ?? 0,
            'dia_deuda'         => (int) date('j', $ts),
            'mes_deuda'         => (int) date('n', $ts),
            'año_deuda'         => (int) date('Y', $ts),
            'pagado'            => $d['pagado'],
        ];
    }
    return $result;
}

//TODO AÑADIR FILAS A TABLAS-------------------------------------------------------------------------------------------------------------------

function add_deudas(JsonDB $pdo, $id_usuario, $monto, $fecha_vencimiento, $id_area){
    $id_usuario = (int) $id_usuario;

    // Equivale al INSERT IGNORE: un alumno no puede tener dos colegiaturas con el mismo vencimiento
    $existe = $pdo->first('deudas', fn(array $d): bool =>
        $d['id_usuario'] === $id_usuario && ($d['fecha_vencimiento'] ?? null) === $fecha_vencimiento
    );
    if ($existe !== null) {
        return;
    }

    $pdo->insert('deudas', [
        'id_usuario'        => $id_usuario,
        'id_concepto'       => 2,
        'id_area'           => (int) $id_area,
        'id_venta'          => null,
        'monto_original'    => round((float) $monto, 2),
        'monto'             => round((float) $monto, 2),
        'dias_atraso'       => 0,
        'fecha_generacion'  => date('Y-m-d'),
        'fecha_vencimiento' => $fecha_vencimiento,
        'pagado'            => 0,
    ]);
}

function recargar_deudas(JsonDB $pdo, int $id_area, int $id_usuario){
    $referencia = $pdo->first('deudas', fn(array $d): bool =>
        ($d['id_area'] ?? null) === $id_area && (int) $d['id_concepto'] === 2
    );
    if ($referencia === null) {
        return;
    }

    $monto = $referencia['monto'];
    $fecha_vencimiento_inicial = $referencia['fecha_vencimiento'];

    $fecha_registro = get_fecha_registro($pdo, $id_usuario);

    for($i = 0; $i < 12; $i++) {
        $fecha_vencimiento = date("Y-m-d", strtotime("+$i month", strtotime($fecha_vencimiento_inicial)));
        if ($fecha_vencimiento >= $fecha_registro) {
            add_deudas($pdo, id_usuario: $id_usuario, monto: $monto, fecha_vencimiento: $fecha_vencimiento, id_area: $id_area);
        }
    }
}

//TODO ACTUALIZAR REGISTROS DE TABLAS-------------------------------------------------------------------------------------------------------------------

function actualizar_colegiatura(JsonDB $pdo, $nuevo_monto, $dia_vencimiento, $id_area){
    $id_area = (int) $id_area;
    $nuevo_monto = round((float) $nuevo_monto, 2);
    $dia_vencimiento = (int) $dia_vencimiento;
    $hoy = date('Y-m-d');

    $pdo->update('deudas',
        fn(array $d): bool => ($d['id_area'] ?? null) === $id_area,
        function (array $d) use ($nuevo_monto, $dia_vencimiento, $hoy): array {
            $cambios = ['monto_original' => $nuevo_monto];

            if (!empty($d['fecha_vencimiento'])) {
                $ts = strtotime($d['fecha_vencimiento']);
                // Mismo año y mes, pero con el nuevo día de corte (sin pasarse del fin de mes)
                $dia = max(1, min($dia_vencimiento, (int) date('t', $ts)));
                $cambios['fecha_vencimiento'] = date('Y-m-', $ts) . str_pad((string) $dia, 2, '0', STR_PAD_LEFT);
            }

            // Solo se actualiza el monto de las deudas que aún no vencen
            if (($cambios['fecha_vencimiento'] ?? $d['fecha_vencimiento'] ?? '') > $hoy) {
                $cambios['monto'] = $nuevo_monto;
            }
            return $cambios;
        }
    );
}

function actualizar_deuda(JsonDB $pdo, int $id_debt, float $new_amount, int $dias_atraso) {
    $pdo->update('deudas',
        fn(array $d): bool => $d['id_deuda'] === $id_debt && (int) $d['pagado'] === 0,
        ['monto' => round($new_amount, 2), 'dias_atraso' => $dias_atraso]
    );
}

function saldar_deuda(JsonDB $pdo, int $id_deuda){
    $pdo->update('deudas', fn(array $d): bool => $d['id_deuda'] === $id_deuda, ['pagado' => 1]);
}

function des_saldar_deuda(JsonDB $pdo, int $id_deuda){
    $pdo->update('deudas', fn(array $d): bool => $d['id_deuda'] === $id_deuda, ['pagado' => 0]);
}
