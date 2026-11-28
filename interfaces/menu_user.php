<?php
require_once '../includes/config.php';
require_login();

?>

<!DOCTYPE html>
<html lang="es">
<head>
   <meta charset="UTF-8">
    <title>Menú principal</title>
    <!--BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!--ESTILOS PROPIOS -->
    <link href="../css/sidebar.css" rel="stylesheet">
    <link href="../css/mn_admin.css" rel="stylesheet">
    <link href="../css/menu_user.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-none d-md-block bg-dark sidebar min-vh-100 position-fixed">
                <?php include 'sidebar_user.php'; ?>
            </nav>
        </div>
        <div class="col-md-10 ps-3">
            <div class="container-fluid main-content-bg">
                
            </div>
        </div>
    </div>
</body>
</html>