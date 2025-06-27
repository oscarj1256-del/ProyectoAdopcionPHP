<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>homepage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


    <link rel="stylesheet" href="estilos/homepage.css">
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="Imagenes/Logo.png" alt="AdoptARTE Logo" height="50">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="Adopcion.html">Adopción</a></li>
                    <li class="nav-item"><a class="nav-link" href="Eventos.html">Eventos</a></li>
                    <li class="nav-item"><a class="nav-link" href="Refugio.html">Refugios</a></li>
                    <li class="nav-item"><a class="nav-link" href="Afiliados.html">Afiliados</a></li>
                    <li class="nav-item"><a class="nav-link" href="/Donaciones.html">Donaciones</a></li>
                    <li class="nav-item"><a class="nav-link" href="/contactanos.html">Contacto</a></li>
                    <li class="nav-item"><a href="<?php echo base_url('login') ?>"><button class="btn btn-light mx-2">Iniciar Sesión</button></a></li>
                    <li class="nav-item"><a href="<?php echo base_url('registrar') ?>"  class="btn btn-secondary btn-dark">Registrarse</a>
                    </li>

                </ul>
            </div>
        </div>
    </nav>
    <!-- INICIO DEL HEADER CON CARRUSEL DE IMÁGENES REDUCIDO -->
    <header class="container my-4">
        <div class="row">
            <!-- INICIO DEL HEADER CON CARRUSEL DE IMÁGENES REDUCIDO -->
            <header class="container my-4">
                <div class="row">
                    <!-- Columna del carrusel (izquierda) -->
                    <div class="col-md-6 mb-4">
                        <div class="carousel-container mx-auto">
                            <div id="carouselMascotas" class="carousel slide" data-bs-ride="carousel"
                                data-bs-interval="3000">
                                <div class="carousel-inner rounded shadow">
                                    <div class="carousel-item active">
                                        <img src="Imagenes/no-compres-adopta.webp" class="d-block w-100"
                                            alt="Perrito 1">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="Imagenes/Perro2.jpg" class="d-block w-100" alt="Perrito 2">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="Imagenes/Perro3.jpg" class="d-block w-100" alt="Perrito 3">
                                    </div>
                                    <div class="carousel-item">
                                        <img src="Imagenes/negrito.jpeg" class="d-block w-100" alt="Perrito 4">
                                    </div>
                                </div>
                                <button class="carousel-control-prev" type="button" data-bs-target="#carouselMascotas"
                                    data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Anterior</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#carouselMascotas"
                                    data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Siguiente</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Columna de comentarios (derecha) con scroll vertical -->
                    <div class="col-md-6">

                        <div style="max-width: 1000px; max-height: 400px; overflow-y: auto;">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="card h-100 shadow-sm">
                                        <div class="card-body">
                                            <h5 class="card-title">Interfaz amigable y fácil de navegar</h5>
                                            <p class="card-text">"La página tiene un diseño muy limpio y sencillo..."
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="card h-100 shadow-sm">
                                        <div class="card-body">
                                            <h5 class="card-title">Amplia variedad de animales</h5>
                                            <p class="card-text">"Me gusta que la página tenga una amplia selección..."
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="card h-100 shadow-sm">
                                        <div class="card-body">
                                            <h5 class="card-title">Proceso claro y transparente</h5>
                                            <p class="card-text">"Aprecio que el proceso de adopción esté claramente
                                                explicado..."</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="card h-100 shadow-sm">
                                        <div class="card-body">
                                            <h5 class="card-title">Falta de información sobre los antecedentes</h5>
                                            <p class="card-text">"Me gustaría que la página proporcionara más
                                                información..."</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="card h-100 shadow-sm">
                                        <div class="card-body">
                                            <h5 class="card-title">Respuestas rápidas y apoyo</h5>
                                            <p class="card-text">"He recibido respuestas rápidas por parte del equipo de
                                                adopción..."</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="card h-100 shadow-sm">
                                        <div class="card-body">
                                            <h5 class="card-title">No hay suficientes fotos o videos</h5>
                                            <p class="card-text">"Sería genial si añadieran más fotos o incluso
                                                videos..."</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <!-- FIN DEL HEADER CON CARRUSEL -->





            <!-- INICIO DE LA SECCIÓN DEL MAPA -->

            <section class="container my-5">
                <h2 class="text-center mb-4">Ubicación</h2>
                <div class="map-fixed-size mx-auto">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3976.675635702073!2d-74.07749672421968!3d4.619942343843917!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x8e3f9b804a9222a5%3A0x37035180c0f83c83!2sFundación%20corazón%20peludito%2C%20Cl.%2063c%20%2317-29%20Casa%2C%20Bogotá%2C%20Cundinamarca!5e0!3m2!1ses-419!2sco!4v1719340500000!5m2!1ses-419!2sco"
                        width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </section>

            <!-- FIN DE LA SECCIÓN DEL MAPA -->

            <footer class="footer">
                <p>AdoptARTE 2025 © Todos los derechos reservados</p>
                <p>Developed by
                    Linda Ortiz
                    Oscar Vaneagas
                <div class="social-icons">
                    <a href="#"><i class="fab fa-x-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </footer>
</body>

</html>