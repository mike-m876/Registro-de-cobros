<?php

function get_purchases(JsonDB $pdo, int $id_usuario){
    $conceptos = jdb_index($pdo->all('concepto'), 'id_concepto');
    $detalles  = [];
    foreach ($pdo->all('detalle_ventas') as $d) {
        $detalles[$d['id_venta']][] = $d;
    }

    $result = [];
    foreach ($pdo->all('ventas') as $v) {
        if ($v['id_usuario'] !== $id_usuario || !isset($conceptos[$v['id_concepto']])) {
            continue;
        }
        foreach ($detalles[$v['id_venta']] ?? [] as $d) {
            $result[] = [
                'concepto'  => $conceptos[$v['id_concepto']]['nombre'],
                'cantidad'  => $d['cantidad'],
                'descuento' => '% ' . dec($d['descuento']),
                'monto'     => dec($d['total']),
                'fecha'     => $v['fecha'],
            ];
        }
    }
    return $result;
}
