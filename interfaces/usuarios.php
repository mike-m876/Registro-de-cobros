<?php
require_once '../includes/config.php';
require_login();

include '../includes/usuarios/usuarios.inc.view.php';
include '../includes/usuarios/usuarios.inc.model.php';
include '../includes/dbh.php';

$usuarios = get_usuarios($pdo);
$areas = get_areas($pdo);
$roles = get_roles($pdo);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Usuarios</title>
    <!--BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="../js/jquery-3.7.1.min.js"></script>
    <!--ESTILOS PROPIOS -->
    <link href="../css/sidebar.css" rel="stylesheet">
</head>
<body>
    <!--CONTENEDO PÁGINA COMPLETA -->
    <div class="container-fluid">
        <div class="row">
            <!--SIDEBAR -->
            <nav class="col-md-2 d-none d-md-block bg-dark sidebar min-vh-100 position-fixed">
                <?php include 'sidebar.php'; ?>
            </nav>
            <!--CONTENIDO PRINCIPAL -->
            <div class="col-md-10 ms-auto ps-3 mt-3">
                <div class="container-fluid" style="min-height: 100vh">
                    <!--ENCABEZADO -->
                    <div class="row">
                        <div class="d-inline">
                            <h1 class="text-center mb-4">Usuarios</h1>
                        </div>
                    </div>

                    <?php check_user_errors(); ?>

                    <!--SUBIR ARCHIVO EXCEL -->
                    <form action="../includes/usuarios/usuarios.inc.php" method="POST" enctype="multipart/form-data">
                        <div class="row align-items-end mb-2">
                            <!--SUBMIT ARCHIVO -->
                            <label for="archivo" class="form-label">Subir archivo .xls, .xlsx. Debe incluir fila de encabezado</label>
                            <div class="col-md-4 d-inline">
                                <input class="form-control" type="file" id="archivo" name="archivo">
                            </div>
                             <!--BOTONES SUBIR -->
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-secondary" name="upload">Subir archivo</button>
                            </div>
                        </div>
                    </form>

                    <!--BOTONES MODAL -->
                    <div class="row mb-2">
                        <div class="col-4">
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modal_user" onclick="agregar_usuario()">
                                Añadir usuarios manualmente
                            </button>
                        </div>
                        <div class="col-4">
                            <a href="../support/plantilla.xlsx" download="plantilla_subida">
                                <button class="btn btn-warning">Plantilla de carga</button>
                            </a>
                        </div>
                    </div>

                    <!--AQUÍ INICIA LA TABLA -->
                    <table class="table table-bordered table-striped" style="width: 100%;">
                        <!--ENCABEZADOS DE LA TABLA -->
                        <thead class="table-dark">
                            <tr class="text-center">
                                <th><a href="usuarios.php?orden=nombre">Nombre Completo</a></th>
                                <th><a href="usuarios.php?orden=email">E-mail</a></th>
                                <th><a href="usuarios.php?orden=telefono">Teléfono</a></th>
                                <th><a href="usuarios.php?orden=area">Área Escolar</a></th>
                                <th><a href="usuarios.php?">Acción</a></th>
                            </tr>
                        </thead>
                        <!--FILAS DE LA TABLA -->
                        <tbody>
                            <?php new_row($usuarios) ?>
                        </tbody>
                    </table>

                    <!--MODAL PARA USUARIO NUEVO -------------------------------------------------->
                    <div class="modal fade" id="modal_user" tabindex="-1">
                        <div class="modal-dialog">
                            <!--INICIA EL FORMULARIO AQUÍ-->
                            <form method="POST" action="../includes/usuarios/usuarios.inc.php" class="modal-content">
                                <!--HIDDEN INPUT -->
                                <div class="div" id="hidden_input">
                                </div>
                                <!--HEADER DEL MODAL -->
                                <div class="modal-header bg-success text-white" id="modal-header">
                                    <h5 class="modal-title">Registrar usuario nuevo</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <!--BODY DEL MODAL -->
                                <div class="modal-body">
                                    <!--INPUT NOMBRE -->
                                    <div class="form-group mt-2">
                                        <label for="nombre">Ingresar nombre(s) del usuario</label>
                                        <input type="text" class="form-control" placeholder="Nombre(s)" name="nombre" id="nombre" required>
                                    </div>
                                    <!--INPUT APELLIDO PATERNO -->
                                    <div class="form-group mt-2">
                                        <label for="apellido_pat">Ingresar apellido paterno del usuario</label>
                                        <input type="text" class="form-control" placeholder="Apellido paterno" name="apellido_pat" id="apellido_pat" required>
                                    </div>
                                    <!--INPUT APELLIDO MATERNO -->
                                    <div class="form-group mt-2">
                                        <label for="apellido_mat">Ingresar apellido materno del usuario</label>
                                        <input type="text" class="form-control" placeholder="Apellido materno" name="apellido_mat" id="apellido_mat" required>
                                    </div>
                                    <!-- TERCERA FILA -->
                                    <div class="row">
                                        <div class="col-6">
                                            <!--INPUT CORREO -->
                                            <div class="form-group mt-2">
                                                <label for="nombre">Ingresar correo electrónico</label>
                                                <input type="email" class="form-control" placeholder="e-mail" name="email" id="email" required>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <!--INPUT TELÉFONO -->
                                            <div class="form-group mt-2">
                                                <label for="nombre">Ingresar número telefónico</label>
                                                <input type="number" class="form-control" placeholder="Teléfono" name="telefono" id="telefono" required>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <!--SELECT AREA -->
                                        <div class="col-12">
                                            <div class="form-group mt-2">
                                                <label for="area">Seleccione un área para el usuario</label>
                                                <select class="form-control" name="area" id="area" required>
                                                    <option value="" disabled selected>-- Área --</option>
                                                    <?php foreach($areas as $area): ?>
                                                        <option value="<?= htmlspecialchars($area['id_area'] ?? '') ?>">
                                                            <?= htmlspecialchars($area['nombre'] ?? '') ?>
                                                        </option>
                                                    <?php endforeach ?>    
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!--FOOTER/BOTONES DEL MODAL -->
                                <div class="modal-footer">
                                    <button type="submit" id="send" name="add_usuario" class="btn btn-success">Asignar</button>
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                </div>
                            </form>
                            <!--ACABA EL FORMULARIO AQUÍ -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function agregar_usuario(){
            $("#nombre").val('');
            $("#apellido_pat").val('');
            $("#apellido_mat").val('');
            $("#email").val('');
            $("#telefono").val('');
            $("#area").val('');
            
            let hidden_div = $("#hidden_input");
            hidden_div.empty();  
            
            $("#modal-header").removeClass('bg-warning').addClass('bg-success');

            $('#send').attr('name', 'add_usuario').text('Agregar');
            $('.modal-title').text('Agregar usuario');
        }

        function editar_usuario(id_usuario, nombre, apellido_pat, apellido_mat, email, telefono, area) {
            $("#nombre").val(nombre);
            $("#apellido_pat").val(apellido_pat);
            $("#apellido_mat").val(apellido_mat);
            $("#email").val(email);
            $("#telefono").val(telefono);
            $("#area").val(area);
            
            let hidden_div = $("#hidden_input");
            hidden_div.empty();
            hidden_div.append( /* html */
                `<input type='hidden' name='id_usuario' id='id_usuario' value= '${id_usuario}'>`
            )

            $("#modal-header").removeClass('bg-success').addClass('bg-warning');

            $('#send').attr('name', 'edit_usuario').text('Guardar cambios');
            $('.modal-title').text('Editar usuario');

        }
    </script>

    <!--SE INCLUYE SCRIPT DE BOOTSTRAP -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>