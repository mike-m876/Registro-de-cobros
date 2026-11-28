<?php
//* INCLUDES
include_once '../includes/dbh.php';
include '../includes/psswd/psswd.inc.model.php';
include '../includes/psswd/psswd.inc.view.php';

//* VARIABLES INICIALES
$token = $_GET['token'] ?? null;
$success = true;
$sent = $_GET['sent'] ?? null;
if ($sent) {
    $success = false;
    // No validar el token ni sobrescribir $success
} else {
    if (!$token) {
        $failure = true;
    } else {
        $user = get_user($pdo, $token);
        if (!$user) {
            $failure = true;
        } else {
            try {
                $fecha_actual = new DateTime(); 
                $fecha_expiracion = new DateTime($user['dia_expiracion']); 
                if ($fecha_actual > $fecha_expiracion) {
                    $failure = true;
                } else {
                    $id_usuario = $user['id_usuario'];
                    $success = true;
                }
            } catch (Exception $e) {
                $failure = true;
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contraseña nueva</title>
    <!-- FRAMEWORKS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-dark d-flex justify-content-center align-items-center min-vh-100">

    <!-- Pantalla inicial -->
    <?php if ($success && !$failure): ?>
        <div class="card text-bg-danger shadow-lg" style="width: 1200px">
            <div class="card-header text-center">
                <h3>Contraseña nueva</h3>
            </div>
            <div class="card-body bg-white">
                <form action="../includes/psswd/psswd.inc.php" method="POST">
                    <input type="hidden" name="id_usuario" value="<?= htmlspecialchars($id_usuario) ?>">
                    <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

                    <div class="mb-3">
                        <label for="psswd" class="form-label text-dark">Ingresar contraseña nueva</label>                                    
                        <input type="password" name="psswd" class="form-control" placeholder="Contraseña deseada" required>
                    </div>

                    <div class="card-footer border-0 bg-white text-center">
                        <button class="btn btn-success w-100" type="submit" name="send_psswd">Enviar</button>
                    </div>
                </form>
            </div>
        </div>
    <?php endif; ?>

    <!-- Pantalla éxito -->
    <?php if (isset($sent) && !$failure): ?>
        <div class="text-center text-white">
            <h2>¡Contraseña generada exitosamente!<br>Ya puede cerrar esta pestaña</h2>
        </div>
    <?php endif; ?>

    <!-- Pantalla fracaso -->
    <?php if ($failure && !$success): ?>
        <div class="text-center text-white">
            <h2>Token de validación expirado,<br>favor de contactar con el administrador</h2>
        </div>
    <?php endif; ?>

</body>
</html>
