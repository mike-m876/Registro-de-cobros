<?php

declare(strict_types=1);


require_once '../dbh.php';
require 'colegiaturas.inc.model.php';

$usuarios = get_alumnos($pdo);

//TODO SETUP DEL EMAIL
require_once __DIR__ . '/../env_loader.php';
require '../mail_config.php';

function email_notificacion(PDO $pdo, array $usuarios){
    setlocale(LC_TIME, 'es_ES.UTF-8', 'es_MX.UTF-8', 'Spanish_Mexico');
    foreach ($usuarios as $usuario) {
        $lista_meses = [];
        $deudas = get_deudas_por_mes($pdo, $usuario['id_usuario']);
        
        if($deudas){
            foreach ($deudas as $deuda){
                $mes = $deuda['mes'];
                $nombre_mes = strftime('%B', mktime(0, 0, 0, $mes, 1));
                $lista_meses[] = $nombre_mes;
            }
        }
        
        $email = $usuario['email'];
        $nombre = $usuario['nombre_completo'];
        $mensaje = "Hola $nombre, se notifica que tiene adeudos en la colegiatura de los siguientes meses: " . 
                    implode(', ', $lista_meses);

        send_email($email, $nombre, 'Adeudo actual', $mensaje);
    }
}

email_notificacion($pdo, $usuarios);