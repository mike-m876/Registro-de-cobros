<?php
require_once '../includes/config.php';
require_login();

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Menú principal</title>
    <link href="../css/menu_main.css" rel="stylesheet">
    <!--BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <!--ESTILOS PROPIOS -->
    <link href="../css/sidebar.css" rel="stylesheet">
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!--SIDEBAR -->
            <nav class="col-md-2 d-none d-md-block bg-dark sidebar min-vh-100 position-fixed">
                <?php include 'sidebar.php'; ?>
            </nav>
            <!-- CONTENIDO PRINCIPAL -->
            <div class="col-md-10 ms-auto ps-3">
                <div class="container-fluid" style="min-height: 100vh;">
                    <div class="row justify-content-center align-items-center" style="min-height: 100vh;">
                        <!--TARJETA MATERNAL-->
                        <div class="col-sm-4 mb-3 mb-sm-0">
                            <div class="card" style="width: 90%;">
                                <img src="../imgs/maternal.jpg" class="card-img-top" alt="Maternal">
                                <div class="card-body">
                                    <h5 class="card-title">Maternal</h5>
                                    <p class="card-text">
                                        <strong>Edades:</strong> 1 a 3 años<br>
                                        <strong>Horario:</strong> 8:00 a 13:00 hrs<br>
                                        <strong>Actividades:</strong> Estimulación temprana, juegos sensoriales, psicomotricidad, música y arte.<br>
                                        <strong>Objetivo:</strong> Favorecer el desarrollo integral y la adaptación al entorno escolar.
                                    </p>
                                </div>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">Atención personalizada</li>
                                    <li class="list-group-item">Ambiente seguro y cálido</li>
                                    <li class="list-group-item">Desarrollo emocional y social</li>
                                </ul>
                            </div>
                        </div>
                        <!--TARJETA KINDER -->
                        <div class="col-sm-4 align-items-center">
                            <div class="card" style="width: 90%;">
                                <img src="../imgs/kinder.jpg" class="card-img-top" alt="Kinder">
                                <div class="card-body">
                                    <h5 class="card-title">Kinder</h5>
                                    <p class="card-text">
                                        <strong>Edades:</strong> 3 a 6 años<br>
                                        <strong>Horario:</strong> 8:00 a 14:00 hrs<br>
                                        <strong>Actividades:</strong> Lectoescritura, matemáticas básicas, inglés, deportes, arte y valores.<br>
                                        <strong>Objetivo:</strong> Preparar a los niños para la primaria, desarrollando habilidades cognitivas y sociales.
                                    </p>
                                </div>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">Aprendizaje lúdico</li>
                                    <li class="list-group-item">Desarrollo de habilidades sociales</li>
                                    <li class="list-group-item">Introducción al inglés</li>
                                </ul>
                            </div>
                        </div>
                        <!--TARJETA PRIMARIA-->
                        <div class="col-sm-4">
                            <div class="card" style="width: 90%;">
                                <img src="../imgs/primaria.jpg" class="card-img-top" alt="Primaria">
                                <div class="card-body">
                                    <h5 class="card-title">Primaria</h5>
                                    <p class="card-text">
                                        <strong>Grados:</strong> 1° a 6°<br>
                                        <strong>Horario:</strong> 8:00 a 15:00 hrs<br>
                                        <strong>Actividades:</strong> Español, matemáticas, ciencias, inglés, computación y arte.<br>
                                        <strong>Objetivo:</strong> Brindar una educación integral que fomente el pensamiento crítico y los valores.
                                    </p>
                                </div>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">Educación bilingüe</li>
                                    <li class="list-group-item">Talleres extracurriculares</li>
                                    <li class="list-group-item">Formación en valores</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>