<?php
require_once '../includes/config.php';

require_once '../includes/dbh.php';
require '../includes/login/login.inc.model.php';
require '../includes/login/login.inc.view.php';
?>

<html>
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Iniciar sesión</title>

  <!--ESTILOS PROPIOS -->
  <link href="../css/login.css" rel="stylesheet">
  
  <!--FRAMEWORKS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
  <!--FORMULARIO TARJETA-->
  <div class="container min-vh-100 min-vw-100 d-flex justify-content-center align-items-center">
    <!--INICIA TARJETA-->
    <div class="card text-bg-danger border-dark" style="width: 575px; height: 300px;">
      <div class="card-header mt-1 text-center border-dark"> 
        <h1 class="h4 mb-0">Inicio de Sesión</h1> 
      </div>
      <div class="card-body bg-white">
        <?php check_login_errors(); ?>
      <form action="../includes/login/login.inc.php" method="POST">
          <!--INPUT EMAIL-->
          <div class="form-group mt-3">
            <label>E-mail</label>
            <input type="email" id="email" placeholder="Ingrese su correo electrónico" class="form-control" name="email">
          </div>
            <!--INPUT PASSWORD-->
          <div class="form-group">
            <label>Contraseña</label>
            <input type="password" id="psswd" placeholder="Ingrese su contraseña" class="form-control" name="psswd">
          </div>
        </div>
      <div class="card-footer text-end border-dark"> 
        <!--BOTÓN SUBMIT -->
          <button type="submit" class="btn btn-success" name="send_login">Enviar</button>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>