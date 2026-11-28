<?php

declare(strict_types=1);

$id_area = isset($_POST['area']) ? intval($_POST['area']) : (isset($_GET['area']) ? intval($_GET['area']) : null);
$deudas = [];

require '../dbh.php';
require 'colegiaturas.inc.model.php';
require 'colegiatura.inc.view.php';
require 'colegiaturas.inc.contr.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    try {
        if(isset($_POST['agregar_colegiatura'])){
            $amount = floatval($_POST['monto']);
            $due_date = intval($_POST['dia_vencimiento']);

            $current_year = date('Y');
            $current_month = date('m');

            $starting_date = date("Y-m-d", strtotime("$current_year-$current_month-$due_date"));

            for($i = 0; $i < 12; $i ++){
                $due_date = date("Y-m-d", strtotime("+$i month", strtotime($starting_date)));
                $students = get_alumnos_by_area($pdo, $id_area);
                foreach($students as $student):
                    add_deudas($pdo, $student['id_usuario'], $amount, $due_date, $id_area);
                endforeach;
            }

            $pdo = null;
            $stmt = null;
            header("Location: ../../interfaces/colegiaturas.php?area=$id_area");
            die();
        }

        if(isset($_POST['recargar_alumnos'])){
            $alumnos = get_alumnos_by_area($pdo, $id_area);
            foreach($alumnos as $alumno):
                recargar_deudas($pdo, $id_area, $alumno['id_usuario']);
            endforeach;

            $pdo = null;
            $stmt = null;
            header("Location: ../../interfaces/colegiaturas.php?area=$id_area");
            die();
        }

        if (isset($_POST['editar_colegiatura'])) {
            $mes = isset($_POST['mes']) ? intval($_POST['mes']) : null;
            $nuevo_monto = floatval($_POST['monto']);
            $id_area = $_POST['area'];
            $dia_vencimiento = $_POST['dia_vencimiento'];

            actualizar_colegiatura($pdo, $nuevo_monto, $dia_vencimiento, $id_area);

            header("Location: ../../interfaces/colegiaturas.php?area=$id_area&edit=success");
            die();
            
        }

        if(isset($_POST['pagado'])){
            $id_deuda = (int)$_POST['id_deuda'];
            $id_area = $_POST['area'];
            saldar_deuda($pdo, $id_deuda);
            header("Location: ../../interfaces/colegiaturas.php?area=$id_area&edit=success");
            die();
        } elseif (isset($_POST['no_pagado'])) {
            $id_deuda = (int)$_POST['id_deuda'];
            $id_area = $_POST['area'];
            des_saldar_deuda($pdo, $id_deuda);
            header("Location: ../../interfaces/colegiaturas.php?area=$id_area&edit=success");
            die();
        }
    } catch (JsonDBException $e) {
        header("Location: ../../interfaces/colegiaturas.php?area=$id_area");
        die();    
    }
}