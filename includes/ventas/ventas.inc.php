<?php

declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    try {
        require_once __DIR__ . '/../../vendor/autoload.php';
        require_once '../dbh.php';
        require 'ventas.inc.model.php';
        require 'ventas.inc.view.php';
        require 'ventas.inc.contr.php';

        $pdf = new \TCPDF();

        $errors = [];
        $errors_items = [];
        $errors_sales = [];


        
        //TODO AGREGAR CONCEPTO
        if(isset($_POST['new_item'])){
            $item = $_POST['nombre_concepto'];
            $price = floatval($_POST['precio_concepto']);
            $description = $_POST['descripcion'];

            if(is_item_input_empty($item, $price)){
                $errors_items['input_empty'] = 'Debe rellenar los campos indicados';
            }

            if($errors){
                $_SESSION['errors_items'] = $errors_items;
                file_put_contents('item_errors.log', print_r($errors_items, true));
                header('Location:../../interfaces/ventas.php');
                die();
            }

            new_item($pdo, $item, $price, $description);
            $pdo = null;
            $stmt= null;
            header("Location: ../../interfaces/ventas.php?concepto=0");
            die();
        }
        //TODO EDITAR CONCEPTO
        if(isset($_POST['edit_item'])){
            $id_item = (int)$_POST['id_concepto'];
            $item = $_POST['nombre_concepto'];
            $price = floatval($_POST['precio_concepto']);
            $description = $_POST['descripcion'];

            if(is_item_input_empty($item, $price)){
                $errors_items['input_empty'] = 'Debe llenar los campos indicados';
            }

            if($errors){
                $_SESSION['errors_items'] = $errors_items;
                file_put_contents('item_errors.log', print_r($errors_items, true));
                header('Location:../../interfaces/ventas.php');
                die();
            }

            edit_concepto($pdo, $id_item, $item, $price, $description);
            $pdo = null;
            $stmt= null;
            header("Location: ../../interfaces/ventas.php?concepto=0");
            die();
        }

        //?--------------------------------------------------------------FUNCIONES VENTAS GENERALES----------------------------------------------------------------------------
        //TODO AGREGAR VENTA
        if(isset($_POST['new_sale'])){
            $usuario = intval($_POST['alumno']);
            $metodo = intval($_POST['metodo']) ;
            $concepto = intval($_POST['concepto']); 
            $precio = floatval($_POST['precio']); 
            $cantidad = intval($_POST['cantidad']); 
            $subtotal = floatval($_POST['subtotal_num']); 
            $descuento = floatval($_POST['descuento']); 
            $total = floatval($_POST['total_num']);
            $tipo_pago = intval($_POST['tipo_pago']);
            $abono = floatval($_POST['abono']);
            $deuda = floatval($_POST['deuda_num'] ?? 0);

            if(is_sale_input_empty($usuario, $concepto, $precio, $cantidad, $descuento)){
                $errors_sales['input_empty'] = 'Debe llenar todos los campos';
            }

            if(is_sale_input_negative($precio, $cantidad, $descuento, $subtotal, $total)){
                $errors_sales['input_negative'] = 'Valores inválidos ingresados';
            } elseif (is_sale_input_invalid($usuario, $precio, $cantidad, $descuento, $subtotal, $total)) {
                $errors_sales['input_negative'] = 'Valores inválidos ingresados';
            }

            if($errors){
                $_SESSION['errors_sales'] = $errors_sales;
                file_put_contents('sale_errors.log', print_r($errors_sales, true));
                header('Location:../../interfaces/ventas.php');
                die();
            }

            nueva_venta($pdo, $concepto, $usuario, $metodo, $cantidad, $subtotal, 
            $descuento, $total, $tipo_pago, $abono, $deuda);
            $pdo = null;
            $stmt= null;
            header("Location: ../../interfaces/ventas.php?concepto=0");
            die();
        }
        
        //TODO EDITAR VENTA
        if(isset($_POST['edit_sale'])){
            $id_venta = (int)$_POST['id_venta'];
            $id_detalle = (int)$_POST['id_detalle'];
            $usuario = intval($_POST['alumno']); 
            $concepto = intval($_POST['concepto']); 
            $precio = floatval($_POST['precio']); 
            $cantidad = intval($_POST['cantidad']); 
            $subtotal = floatval($_POST['subtotal_num']); 
            $descuento = floatval($_POST['descuento']); 
            $abono = floatval($_POST['abono']); 
            $total = floatval($_POST['total_num']);

            
            if(is_sale_input_empty($usuario, $item, $price, $cantidad, $descuento)){
                $errors_sales['input_empty'] = 'Debe llebar todos loscampos';
            }

            if(is_sale_input_negative($price, $cantidad, $descuento, $subtotal, $total)){
                $errors_sales['input_negative'] = 'Valores inválidos ingresados';
            } elseif (is_sale_input_invalid($usuario, $price, $cantidad, $descuento, $subtotal, $total)) {
                $errors_sales['input_negative'] = 'Valores inválidos ingresados';
            }

            if($errors){
                $_SESSION['errors_sales'] = $errors_sales;
                file_put_contents('sale_errors.log', print_r($errors_sales, true));
                header('Location:../../interfaces/ventas.php');
                die();
            }

            edit_venta($pdo, $id_venta, $id_detalle, $concepto, 
                    $usuario, $cantidad, $subtotal, $descuento, 
                    $abono,  $total);

            $pdo = null;
            $stmt= null;
            header("Location: ../../interfaces/ventas.php?concepto=0");
            die();
        }
        //?--------------------------------------------------------------FUNCIONES VENTAS UNIFORMES----------------------------------------------------------------------------

        if(isset($_POST['nuevo_uniforme'])){
            $usuario = intval($_POST['alumno']);
            $metodo = intval($_POST['metodo']) ;

            $cantidad_short_falda = isset($_POST['cantidad_short_falda']) ? intval($_POST['cantidad_short_falda']) : 0;
            $cantidad_short = isset($_POST['cantidad_short']) ? intval($_POST['cantidad_short']) : 0;
            $cantidad_playera = isset($_POST['cantidad_playera']) ? intval($_POST['cantidad_playera']) : 0;
            $cantidad_gala = isset($_POST['cantidad_gala']) ? intval($_POST['cantidad_gala']) : 0;

            $talla_short_falda = isset($_POST['talla_short_falda']) ? intval($_POST['talla_short_falda']) : 0;
            $talla_short = isset($_POST['talla_short']) ? intval($_POST['talla_short']) : 0;
            $talla_playera = isset($_POST['talla_playera']) ? intval($_POST['talla_playera']) : 0;
            $talla_gala = isset($_POST['talla_gala']) ? intval($_POST['talla_gala']) : 0;

            $precio_short_falda = isset($_POST['precio_short_falda']) ? floatval($_POST['precio_short_falda']) : 0;
            $precio_short = isset($_POST['precio_short']) ? floatval($_POST['precio_short']) : 0;
            $precio_playera = isset($_POST['precio_playera']) ? floatval($_POST['precio_playera']) : 0;
            $precio_gala = isset($_POST['precio_gala']) ? floatval($_POST['precio_gala']) : 0;

            $abono = isset($_POST['abono_uniforme']) ? floatval($_POST['abono_uniforme']) : 0;
            $deuda = isset($_POST['deuda_num']) ? floatval($_POST['deuda_num']) : 0;
            $subtotal = isset($_POST['subtotal_num']) ? floatval($_POST['subtotal_num']) : 0;
            $descuento = isset($_POST['descuento_uniforme']) ? floatval($_POST['descuento_uniforme']) : 0;
            $total = isset($_POST['total_num']) ? floatval($_POST['total_num']) : 0;


            nuevo_uniforme(
                            $pdo, $usuario, $metodo, 
                
        $cantidad_short_falda, $talla_short_falda, $precio_short_falda,
                $cantidad_short, $talla_short, $precio_short,
            $cantidad_playera, $talla_playera, $precio_playera,
                $cantidad_gala, $talla_gala, $precio_gala,
                    
                    $subtotal, $descuento, $total,
                    $abono, $deuda);
            
            $pdo = null;
            $stmt= null;
            header("Location: ../../interfaces/ventas.php?concepto=3"); 
            die();
        }

        if (isset($_POST['editar_uniforme'])) {
            $id_venta = (int)$_POST['id_venta'];
            $usuario  = (int)$_POST['alumno'];
            $metodo   = (int)$_POST['metodo'];

            $cantidad_short_falda = (int)$_POST['cantidad_short_falda'];
            $talla_short_falda    = (int)$_POST['talla_short_falda'];
            $precio_short_falda   = (float)$_POST['precio_short_falda'];

            $cantidad_short = (int)$_POST['cantidad_short'];
            $talla_short    = (int)$_POST['talla_short'];
            $precio_short   = (float)$_POST['precio_short'];

            $cantidad_playera = (int)$_POST['cantidad_playera'];
            $talla_playera    = (int)$_POST['talla_playera'];
            $precio_playera   = (float)$_POST['precio_playera'];

            $cantidad_gala = (int)$_POST['cantidad_gala'];
            $talla_gala    = (int)$_POST['talla_gala'];
            $precio_gala   = (float)$_POST['precio_gala'];

            $subtotal  = (float)$_POST['subtotal_num'];
            $descuento = (float)$_POST['descuento_uniforme'];
            $total     = (float)$_POST['total_num'];
            $abono     = (float)($_POST['abono_uniforme'] ?? 0);
            $deuda     = (float)($_POST['deuda_num'] ?? 0);

            // --- Validaciones ---
            /*
            $errors_uniform = [];

            if ($usuario <= 0 || $subtotal < 0 || $total < 0) {
                $errors_uniform['input_invalid'] = 'Datos inválidos o incompletos.';
            }

            if (!empty($errors_uniform)) {
                $_SESSION['errors_uniform'] = $errors_uniform;
                file_put_contents('uniform_edit_errors.log', print_r($errors_uniform, true));
                header('Location: ../../interfaces/uniformes.php');
                die();
            }
            */

            try {
                editar_uniforme(
                    $pdo,
                    $id_venta,
                    $usuario,
                    $metodo,

                    $cantidad_short_falda, $talla_short_falda, $precio_short_falda,
                    $cantidad_short, $talla_short, $precio_short,
                    $cantidad_playera, $talla_playera, $precio_playera,
                    $cantidad_gala, $talla_gala, $precio_gala,

                    $descuento, $abono, $deuda
                );

                $pdo = null;
                header("Location: ../../interfaces/ventas.php?concepto=3");
                die();
            } catch (Exception $e) {
                file_put_contents('uniform_edit_errors.log', $e->getMessage());
                header("Location: ../../interfaces/uniformes.php?edit=error");
                die();
            }
        }

        //?--------------------------------------------------------------FUNCIONES VENTAS LUNCH----------------------------------------------------------------------------

        if(isset($_POST['nuevo_lunch'])){
            $usuario        = intval($_POST['alumno']); 
            $metodo = intval($_POST['metodo']) ;
            $dias_semana    = isset($_POST['dias']) ? $_POST['dias'] : []; 
            $precio_unitario = floatval($_POST['precio_lunch']);
            $descuento      = floatval($_POST['descuento_lunch']); 
            $tipo_pago      = $_POST['tipo_pago']; 
            $abono          = isset($_POST['abono_lunch']) ? floatval($_POST['abono_lunch']) : 0;
            $deuda          = isset($_POST['deuda_num']) ? floatval($_POST['deuda_num']) : 0;
            
            nuevo_lunch($pdo, 
                $usuario, 
                $metodo, 
                $dias_semana, 
                $precio_unitario,
                $descuento, 
                $abono, 
                $deuda);

            $pdo = null;
            $stmt= null;
            header("Location: ../../interfaces/ventas.php?concepto=5");
            die();
        }

        if (isset($_POST['editar_lunch'])) {
            $id_venta = (int)$_POST['id_venta'];
            $usuario  = (int)$_POST['alumno'];
            $metodo   = (int)$_POST['metodo'];
            $precio_unitario = (float)$_POST['precio_lunch'];
            $descuento = (float)$_POST['descuento_lunch'];
            $abono     = (float)($_POST['abono_lunch'] ?? 0);
            $deuda     = (float)($_POST['deuda_num'] ?? 0);

            // Los días seleccionados del formulario (checkboxes name="dias[]")
            $dias_semana = isset($_POST['dias']) ? $_POST['dias'] : [];

            // --- Validaciones básicas ---
            $errors_lunch = [];

            if ($usuario <= 0) {
                $errors_lunch['usuario'] = 'Debe seleccionar un alumno válido.';
            }

            if (empty($dias_semana)) {
                $errors_lunch['dias'] = 'Debe seleccionar al menos un día de la semana.';
            }

            if ($precio_unitario <= 0) {
                $errors_lunch['precio'] = 'El precio unitario no puede ser menor o igual a 0.';
            }

            if (!empty($errors_lunch)) {
                $_SESSION['errors_lunch'] = $errors_lunch;
                file_put_contents('lunch_edit_errors.log', print_r($errors_lunch, true));
                header("Location: ../../interfaces/ventas.php?concepto=5");
                die();
            }

            // --- Llamada a la función principal ---
            try {
                editar_lunch(
                    $pdo,
                    $id_venta,
                    $usuario,
                    $metodo,
                    $dias_semana,
                    $precio_unitario,
                    $descuento,
                    $abono,
                    $deuda
                );

                $pdo = null;
                header("Location: ../../interfaces/ventas.php?concepto=5");
                die();
            } catch (Exception $e) {
                file_put_contents('lunch_edit_errors.log', $e->getMessage());
                header("Location: ../../interfaces/ventas.php?concepto=5");
                die();
            }
        }


    } catch (JsonDBException $e) {
        header("Location: ../../interfaces/login.php");
        die();
    }

}