<?php

function get_deuda_total(JsonDB $pdo, int $id_usuario){
    $total = 0.0;
    foreach ($pdo->where('deudas', fn(array $d): bool => $d['id_usuario'] === $id_usuario) as $d) {
        $total += (float) $d['monto'];
    }
    return $total;
}

function get_deudas_user(JsonDB $pdo, $id_usuario){
    $id_usuario = (int) $id_usuario;
    $result = [];

    foreach ($pdo->where('deudas', fn(array $d): bool => $d['id_usuario'] === $id_usuario) as $d) {
        $result[] = [
            'id_deuda' => $d['id_deuda'],
            'monto'    => dec($d['monto']),
            'pagado'   => $d['pagado'],
            'fecha'    => $d['fecha_vencimiento'] ?? null,
        ];
    }
    return $result;
}
