<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'AdoptARTE' ?></title>

    <!-- Bootstrap y librerías externas -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= base_url('estilos/homepage.css') ?>">
</head>

<body>
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container" style="max-height: 50px;">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav align-items-center gap-2">
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('/adopcion') ?>">Adopción</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('/eventos') ?>">Eventos</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('/refugio') ?>">Refugios</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('/afiliados') ?>">Afiliados</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('/donaciones') ?>">Donaciones</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?= base_url('/contacto') ?>">Contacto</a></li>
                        <?php if (session()->get('perfil') == 1): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="<?= base_url('/usuarios') ?>">Gestión Usuarios</a>
                            </li>
                        <?php endif; ?>

                        <?php if (session()->has('usuario')): ?>
                            <!-- Mostrar botón de cerrar sesión si hay un usuario logueado -->
                            <li class="nav-item">
                                <form action="<?= base_url('logout') ?>" method="get">
                                    <button class="btn btn-danger mx-2" type="submit">Cerrar Sesión</button>
                                </form>
                            </li>
                        <?php else: ?>
                            <!-- Mostrar login y registro si NO hay sesión activa -->
                            <li class="nav-item"><a href="<?= base_url('login') ?>"><button class="btn btn-light mx-2">Iniciar Sesión</button></a></li>
                            <li class="nav-item"><a href="<?= base_url('registrar') ?>" class="btn btn-secondary btn-dark">Registrarse</a></li>
                        <?php endif; ?>

                    </ul>
                </div>
                <a class="navbar-brand" href="<?= base_url('/') ?>">
                    <img src="<?= base_url('Imagenes/Logo.png') ?>" alt="AdoptARTE Logo" height="110">
                </a>
            </div>
        </nav>

        <!-- Contenido principal -->
        <main>
            <div class="container py-5">
                <?= $this->renderSection('contenido') ?>
            </div>
        </main>

        <!-- Footer -->
        <footer class="footer">
            <p>AdoptARTE 2025 a product Developed by Linda Ortiz/ Oscar Vaneagas © Todos los derechos reservados</p>
            <div class="social-icons">
                <a href="#"><i class="fab fa-x-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
                <a href="#"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </footer>
    </div>
</body>

</html>