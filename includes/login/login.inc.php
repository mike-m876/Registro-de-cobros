<?php

// Misma configuración de sesión/cookie que usan las demás páginas
require_once __DIR__ . '/../config.php';

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    //DECLARACIÓN DE VARIABLES
    $email = $_POST['email'];
    $psswd = $_POST['psswd'];
    
    try {
        require_once '../dbh.php';
        require 'login.inc.model.php';
        require 'login.inc.view.php';
        require 'login.inc.contr.php';

        $errors = [];

        $user = find_login($pdo, $email);

        if(isset($_POST['send_login'])){
            
            if(is_input_empty($email, $psswd)){
                $errors['input_empty'] = 'Todos los campos deben ser llenados';
            } elseif (!is_email_valid($email)){
                $errors['invalid_email'] = 'Credenciales inválidas';
            } else {
                if (!$user || !is_psswd_valid($psswd, $user['psswd'])) {
                    $errors['invalid_psswd'] = 'Credenciales inválidas';
                }
            }

            if($errors){
                $_SESSION['errors_login'] = $errors;
                file_put_contents('login_errors.log', print_r($errors, true));
                header('Location:../../interfaces/login.php');
                die();
            }

            require_once '../config.php';

            //SUPONIENDO NINGÚN ERROR
            // Nuevo id de sesión al iniciar sesión (antes se intentaba cambiar con la sesión ya activa y fallaba)
            session_regenerate_id(true);

            $_SESSION["nom_usuario"] = htmlspecialchars($user["nombre"]);
            $_SESSION["user_id"] = $user["id_usuario"];
            $_SESSION["rol"] = $user['rol'];
            $_SESSION["last_regeneration"] = time();

            //DIRECCIÓN A MENÚS
            switch ($user['rol']) {
                case 1:
                    header("Location: ../../interfaces/menu_admin.php");
                    break;
                case 2:
                    header("Location: ../../interfaces/menu_user.php");
                    break;
                default:
                    header("Location: ../../interfaces/login.php");
                    break;
            }

            $pdo = null;
            $stmt = null;
            die();
        }

    } catch (JsonDBException $e) {
        header("Location: ../../interfaces/login.php");
        die();
    }
}
