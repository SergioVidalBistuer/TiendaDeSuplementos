<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>KARMA FIT</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/styles.css">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-karma">
    <div class="container-fluid px-4"> <!-- container-fluid = más ancho -->

        <!-- LOGO -->
        <a class="navbar-brand d-flex align-items-center" href="<?= BASE_URL ?>">
            <img src="<?= BASE_URL ?>assets/img/logoSinFondo.png"
                 alt="Karma Fit"
                 class="logo-navbar me-3">

            <span class="brand-text">KARMA FIT</span>
        </a>


        <!-- BOTÓN RESPONSIVE -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- MENÚ -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-lg-center">

                <li class="nav-item me-3">
                    <form class="d-flex align-items-center search-form"
                          method="GET"
                          action="<?= BASE_URL ?>index.php">

                        <input type="hidden" name="controller" value="producto">
                        <input type="hidden" name="action" value="buscar">

                        <input class="form-control form-control-sm me-2"
                               type="search"
                               name="q"
                               placeholder="Buscar productos..."
                               style="width:200px">


                        <button class="btn btn-outline-light btn-sm">
                            Buscar
                        </button>
                    </form>
                </li>


                <li class="nav-item">
                    <a class="nav-link" href="<?= BASE_URL ?>">Inicio</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="<?= BASE_URL ?>index.php?controller=categoria&action=index">
                        Categorías
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link"
                       href="<?= BASE_URL ?>index.php?controller=carrito&action=index">
                        Carrito
                    </a>
                </li>

                <?php if (isset($_SESSION['usuario'])): ?>

                    <!-- DROPDOWN PERFIL -->
                    <li class="nav-item dropdown ms-lg-3">
                        <a class="nav-link dropdown-toggle text-light"
                           href="#"
                           id="perfilDropdown"
                           role="button"
                           data-bs-toggle="dropdown"
                           aria-expanded="false">
                            <?= htmlspecialchars($_SESSION['usuario']['nombre']) ?>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end">

                            <!-- USUARIO -->
                            <li>
                                <a class="dropdown-item"
                                   href="<?= BASE_URL ?>index.php?controller=usuario&action=perfil&tab=cuenta">
                                    Mi cuenta
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item"
                                   href="<?= BASE_URL ?>index.php?controller=usuario&action=perfil&tab=pedidos">
                                    Mis pedidos
                                </a>
                            </li>

                            <!-- SOLO ADMIN -->
                            <?php if ($_SESSION['usuario']['rol'] === 'admin'): ?>
                                <li><hr class="dropdown-divider"></li>

                                <li>
                                    <a class="dropdown-item fw-semibold"
                                       href="<?= BASE_URL ?>index.php?controller=adminCategoria&action=index">
                                        Categorías (Admin)
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item fw-semibold"
                                       href="<?= BASE_URL ?>index.php?controller=adminPedido&action=index">
                                        Pedidos (Admin)
                                    </a>
                                </li>

                                <li>
                                    <a class="dropdown-item fw-semibold"
                                       href="<?= BASE_URL ?>index.php?controller=adminUsuario&action=index">
                                        Usuarios (Admin)
                                    </a>
                                </li>

                            <?php endif; ?>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item text-danger"
                                   href="<?= BASE_URL ?>index.php?controller=usuario&action=logout">
                                    Cerrar sesión
                                </a>
                            </li>

                        </ul>
                    </li>

                <?php else: ?>

                    <!-- LOGIN -->
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-light btn-sm me-2"
                           href="<?= BASE_URL ?>index.php?controller=usuario&action=login">
                            Login
                        </a>
                    </li>

                    <!-- REGISTRO -->
                    <li class="nav-item">
                        <a class="btn btn-warning btn-sm"
                           href="<?= BASE_URL ?>index.php?controller=usuario&action=register">
                            Registrarse
                        </a>
                    </li>

                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>
