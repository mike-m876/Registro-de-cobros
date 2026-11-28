<!--INICIA SIDEBAR -->
<div class="container-fluid">
        <div class="row flex-nowrap align-items-center">
            <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 bg-dark">
                <div class="d-flex flex-column align-items-center align-items-sm-start text-white min-vh-100">
                    <!--TÍTULO PRINCIPAL -->
                    <a href="/" class="d-flex align-items-center pb-3 mt-3 text-white text-decoration-none">
                        <span class="fs-5 d-none d-sm-inline">Menu</span>
                    </a>
                    <!--LISTA LINKS -->
                    <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start" id="menu">
                        <!--LINK PÁGINA PRINCIPAL -->
                        <li class="nav-item">
                            <a href="menu_admin.php" class="nav-link align-middle px-0">
                                <i class="fs-4 bi-house"></i> <span class="d-none d-sm-inline">Menú Principal</span>
                            </a>
                        </li>
                        <!--LINKS COLEGIATURAS ÁREAS -->
                        <li>
                            <a href="#submenu1" data-bs-toggle="collapse" class="nav-link px-0 align-middle">
                                <i class="fs-4 bi-mortarboard"></i> <span class="ms-1 d-none d-sm-inline">Colegiaturas <span class="arrow">&#x25BC;</span></span>
                            </a>
                            <ul class="collapse nav flex-column ms-1" id="submenu1" data-bs-parent="#menu" style="transition: none;">
                                <!--COLEGIATURAS MATERNAL-->
                                <li class="w-100">
                                    <a href="colegiaturas.php?area=1" class="nav-link px-0">
                                    <i class="bi bi-balloon"></i>
                                    <span class="d-none d-sm-inline">Maternal</span>
                                    </a>
                                </li>
                                <!--COLEGIATURAS KINDER-->
                                <li class="w-100">
                                    <a href="colegiaturas.php?area=2" class="nav-link px-0">
                                        <i class="bi bi-pencil"></i>
                                        <span class="d-none d-sm-inline">Kinder</span>
                                    </a>
                                </li>
                                <!--COLEGIATURAS PRIMARIA-->
                                <li class="w-100">
                                    <a href="colegiaturas.php?area=3" class="nav-link px-0">
                                        <i class="bi bi-book"></i>
                                        <span class="d-none d-sm-inline">Primaria</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <!--LINK VENTAS -->
                        <li>
                            <a href="#submenu2" data-bs-toggle="collapse" class="nav-link px-0 align-middle">
                                <i class="fs-4 bi-receipt"></i> <span class="d-none d-sm-inline"> <span class="ms-1 d-none d-sm-inline">Registro de ventas <span class="arrow">&#x25BC;</span></span>
                            </a>
                            <ul class="collapse nav flex-column ms-1" id="submenu2" data-bs-parent="#menu" style="transition: none;">
                                <!--COLEGIATURAS MATERNAL-->
                                <li class="w-100">
                                    <a href="ventas.php?concepto=0" class="nav-link px-0">
                                    <i class="bi bi-bag-check"></i>
                                    <span class="d-none d-sm-inline">Ventas generales</span>
                                    </a>
                                </li>
                                <!--COLEGIATURAS KINDER-->
                                <li class="w-100">
                                    <a href="ventas.php?concepto=3" class="nav-link px-0">
                                        <i class="bi bi-person-bounding-box"></i>
                                        <span class="d-none d-sm-inline">Uniformes</span>
                                    </a>
                                </li>
                                <!--COLEGIATURAS PRIMARIA-->
                                <li class="w-100">
                                    <a href="ventas.php?concepto=5" class="nav-link px-0">
                                        <i class="bi bi-cup-straw"></i>
                                        <span class="d-none d-sm-inline">Lunch</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <!--LINK ALUMNOS-->
                        <li>
                            <a href="usuarios.php" class="nav-link px-0 align-middle">
                                <i class="fs-4 bi-people"></i> <span class="d-none d-sm-inline">Lista de Alumnos</span> </a>
                        </li>
                    </ul>
                    <hr>
                    <div class="dropdown pb-4">
                        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" id="dropdownUser1" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="https://github.com/mdo.png" alt="hugenerd" width="30" height="30" class="rounded-circle">
                            <span class="d-none d-sm-inline mx-1">Admin</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark text-small shadow">
                            <li><a class="dropdown-item" href="#">Configuración</a></li>
                            <li>
                                <hr class="dropdown-divider">
                            </li>
                            <li><a class="dropdown-item" href="#">Cerrar Sesión</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>