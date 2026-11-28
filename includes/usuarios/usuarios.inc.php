<?php 

declare(strict_types=1);

session_start();

//TODO SETUP DEL EMAIL
require_once __DIR__ . '/../env_loader.php';
require '../mail_config.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

if (!isset($_ENV['MAIL_USERNAME']) || !isset($_ENV['MAIL_PASSWORD'])) {
    error_log('Error: Las variables de correo no están configuradas en .env');
    die('Error de configuración del servidor de correo');
}

//TODO CONTROLADOR PRINCIPAL
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    try {
        require_once '../dbh.php';
        require 'usuarios.inc.model.php';
        require 'usuarios.inc.view.php';
        require 'usuarios.inc.contr.php';

        $errors = [];

        //TODO NUEVO USUARIO POR EXCEL
        if(isset($_POST['upload'])){
            if(!isset($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
                $errors['empty_file_input'] = 'No se ha subido ningún archivo';
            }

            $file_temp_path = $_FILES['archivo']['tmp_name'];
            $file_name = $_FILES['archivo']['name'];
            $file_extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

            if(!in_array($file_extension, ['xls', 'xlsx'])){
                $errors['wrong_extension'] = 'Archivo con extensión incorrecta';
            }

            try {
                $spreadsheet = IOFactory::load($file_temp_path);
                $worksheet = $spreadsheet->getActiveSheet();
                $filas = $worksheet -> toArray();

                $pdo->beginTransaction();

                $usuarios_creados = [];

                foreach($filas as $index => $fila){
                    if($index === 0) continue;

                    $first_name = mb_strtoupper(trim((string) $fila[0]), 'UTF-8');
                    $middle_name = mb_strtoupper(trim((string) $fila[1]), 'UTF-8');
                    $last_name = mb_strtoupper(trim((string) $fila[2]), 'UTF-8');
                    $email = strtolower(trim((string) $fila[3]));
                    $phone_number = trim((string) $fila[4]);
                    $area = (int) $fila[5];

                    $area_find = get_area_by_id($pdo, $area);
                    
                    if(is_user_input_empty($first_name, $middle_name, $last_name, $email, $phone_number, $area)){
                        $errors['input_empty'] = 'Debe llenar todos los campos';
                    }

                    if(is_area_invalid($area_find)){
                        $errors['no_area_found'] = 'Valor de área inválido';
                    }

                    if($errors){
                        $_SESSION['errors'] = $errors;
                        file_put_contents('errors.log', print_r($errors_new_user, true));
                        header('Location:../../interfaces/usuarios.php');
                        die();
                    }

                    $token = crear_usuario($pdo, $first_name, $middle_name, $last_name, $email, $phone_number, $area);
                    $created_users[] = [
                        'email' => $email,
                        'name' => "$first_name $middle_name $last_name",
                        'token' => $token
                    ];
                }

                $pdo->commit();

                foreach($created_users as $user){
                    $email = $user['email'];
                    $name = $user['name'];
                    $token = $user['token'];
                    $link = "https://localhost/SRC/psswd_gen.php?token=$token";
                    $message = "Bienvenido $name, como último paso en su registro debe establecer una contraseña haciendo clic aquí: 
                    <a href='$link'>$link</a>";

                    send_email($email, $name, 'Activar cuenta', $message);
                }   

                $pdo = null;
                $stmt= null;
                header("Location: ../../interfaces/usuarios.php");
                die();
            } catch (Exception $e){
                $pdo->rollBack();
                if($errors){
                    $_SESSION['errors'] = $errors;
                    file_put_contents('sale_errors.log', print_r($errors_new_user, true));
                    header('Location:../../interfaces/usuarios.php');
                    die();
                }
            }
        }

        //TODO NUEVO USUARIO MANUAL
        if(isset($_POST['add_usuario'])){
            //* - Variables iniciales
            $first_name = mb_strtoupper($_POST['nombre'], 'UTF-8');
            $middle_name = mb_strtoupper($_POST["apellido_pat"], 'UTF-8');
            $last_name = mb_strtoupper($_POST["apellido_mat"], 'UTF-8');
            $email = $_POST['email'];
            $phone_number = $_POST['telefono'];
            $area = (int) $_POST['area'];

            $area_find = get_area_by_id($pdo, $area);
            
            if(is_user_input_empty($first_name, $middle_name, $last_name, $email, $phone_number, $area)){
                $errors['input_empty'] = 'Debe llenar todos los campos';
            }

            if(is_area_invalid($area_find)){
                $errors['no_area_found'] = 'Valor de área inválido';
            }

            if($errors){
                $_SESSION['errors'] = $errors;
                file_put_contents('sale_errors.log', print_r($errors_new_user, true));
                header('Location:../../interfaces/usuarios.php');
                die();
            }
            
            //? - Envío de email/notificación
            $token = crear_usuario($pdo, $first_name, $middle_name, $last_name, $email, $phone_number, $area);

            $created_user = [
                'email' => $email,
                'name' => "$first_name $middle_name $last_name",
                'token' => $token
            ];

            $email = $created_user['email'];
            $name = $created_user['name'];
            $token = $created_user['token'];
            $link = "http://localhost/SRC/interfaces/psswd_gen.php?token=$token";
            $message = "Bienvenido $name, como último paso en su registro debe establecer una contraseña haciendo clic aquí: 
                    <a href='$link'>$link</a>";

            send_email($email, $name, 'Activar cuenta', $message);

            //! - Finalización de script
            $pdo = null;
            $stmt= null;
            header("Location: ../../interfaces/usuarios.php");
            die();
        }
        //TODO REGENERAR FECHA TOKEN Y REENVÍAR EMAIL
        if(isset($_POST['email_send'])){
            $id_usuario = (int)$_POST['re_id'];

            $user_info = update_token($pdo, $id_usuario);
            $email = $user_info['email'];
            $name = $user_info['fullname'];
            $token = $user_info['token_activation'];
            $link = "http://localhost/SRC/interfaces/psswd_gen.php?token=$token";
            $message = "Bienvenido $name, como último paso en su registro debe establecer una contraseña haciendo clic aquí: 
                    <a href='$link'>$link</a>";

            send_email($email, $name, 'Activar cuenta', $message);
            //! - Finalización de script
            $pdo = null;
            $stmt= null;
            header("Location: ../../interfaces/usuarios.php");
            die();   
        }

        //TODO EDITAR USUARIOS
        if(isset($_POST['edit_usuario'])){
            $id_usuario = (int)$_POST['id_usuario'];
            $nombre = mb_strtoupper($_POST['nombre'], 'UTF-8');
            $apellido_pat = mb_strtoupper($_POST["apellido_pat"], 'UTF-8');
            $apellido_mat = mb_strtoupper($_POST["apellido_mat"], 'UTF-8');
            $email = $_POST['email'];
            $telefono = $_POST['telefono'];
            $id_area = (int) $_POST['area'];

            edit_usuario($pdo, $id_usuario, $nombre, $apellido_pat, $apellido_mat, $email, $telefono, $id_area);
            //! - Finalización de script
            $pdo = null;
            $stmt= null;
            header("Location: ../../interfaces/usuarios.php");
            die();   
        }

        //TODO DESACTIVAR USUARIOS
        if(isset($_POST['del_user']) || isset($_POST['del_usuario'])){
            $id_usuario = (int)$_POST['re_id'];

            delete_user($pdo, $id_usuario);
            
            //! - Finalización de script
            $pdo = null;
            $stmt= null;
            header("Location: ../../interfaces/usuarios.php");
            die();   
        }

    } catch (JsonDBException $e) {
        if($errors){
            $_SESSION['errors'] = $errors;
            file_put_contents('user_errors.log', print_r($errors_new_user, true));
            header('Location:../../interfaces/usuarios.php');
            die();
        } 
    }
}  
