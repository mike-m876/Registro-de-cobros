<?php

declare(strict_types=1);
include_once '../dbh.php';
require 'psswd.inc.model.php';
require 'psswd.inc.view.php';
require 'psswd.inc.contr.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){

    if(isset($_POST['send_psswd'])){
        $id_usuario = (int)$_POST['id_usuario'];
        $password = $_POST['psswd'];
        $token = trim($_POST['token']);
        $token = urlencode($token);

        new_psswd($pdo, $id_usuario, $password);
        $_SESSION['message'] = "¡Su contraseña ha sido generada con éxito!";
        $pdo = null;
        $stmt = null;
        header("Location: ../../interfaces/psswd_gen.php?token=$token&sent=1");
        die();
    }
}