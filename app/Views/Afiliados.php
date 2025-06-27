<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Afiliados</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet"
            href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"> </head>
    <link rel="stylesheet" href="estilos/Afiliados.css" />
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="#">
            <img src="/Imagenes/Logo.png" alt="AdoptARTE Logo" height="50" />
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="Adopcion.html">Adopción</a></li>
                <li class="nav-item"><a class="nav-link" href="Eventos.html">Eventos</a></li>
                <li class="nav-item"><a class="nav-link" href="Refugio.html">Refugios</a></li>
                <li class="nav-item"><a class="nav-link active" href="Afiliados.html">Afiliados</a></li>
                <li class="nav-item"><a class="nav-link" href="/Donaciones.html">Donaciones</a></li>
                <li class="nav-item"><a class="nav-link" href="/contactanos.html">Contacto</a></li>
                <li class="nav-item"><a href="/inicio.html"><button class="btn btn-light mx-2">Iniciar Sesión</button></a></li>
                <li class="nav-item"><button class="btn btn-secondary btn-dark">Registrarse</button></li>
            </ul>
        </div>
    </div>
</nav>

<section class="blanco py-5">
    <div class="container">

        <!-- Introducción -->
        <div class="mb-5 text-center">
            <h2 class="fw-bold">Nuestros Afiliados</h2>
            <p class="lead text-secondary">
                Gracias a nuestros aliados, podemos continuar rescatando y cuidando a cientos de mascotas. ¡Conócelos y únete a nuestra causa!
            </p>
        </div>

        <!-- Lista de afiliados -->
        <div class="row g-4 mb-5">
            <!-- Tarjeta afiliado 1 -->
            <div class="col-md-4">
                <div class="card afiliado-card h-100 shadow-sm">
                    <img src="/Imagenes/veterinaria.png" class="card-img-top" alt="Veterinaria Salud Animal" />
                    <div class="card-body">
                        <h5 class="card-title">Veterinaria Salud Animal</h5>
                        <p class="card-text">
                            Proveedor oficial de atención médica veterinaria para nuestras mascotas rescatadas.
                        </p>
                        <a href="https://veterinariasaludanimal.com" target="_blank" class="btn btn-primary btn-sm">Visitar web</a>
                    </div>
                </div>
            </div>

            <!-- Tarjeta afiliado 2 -->
            <div class="col-md-4">
                <div class="card afiliado-card h-100 shadow-sm">
                    <img src="/Imagenes/sale-comida.jpg" class="card-img-top" alt="Tienda Amigos Peludos" />
                    <div class="card-body">
                        <h5 class="card-title">Tienda Amigos Peludos</h5>
                        <p class="card-text">
                            Donante de alimentos y accesorios para el bienestar de los animales.
                        </p>
                        <a href="https://amigospeludos.com" target="_blank" class="btn btn-primary btn-sm">Visitar web</a>
                    </div>
                </div>
            </div>

            <!-- Tarjeta afiliado 3 -->
            <div class="col-md-4">
                <div class="card afiliado-card h-100 shadow-sm">
                    <img src="/Imagenes/refugio.png" class="card-img-top" alt="Refugio Patitas Felices" />
                    <div class="card-body">
                        <h5 class="card-title">Refugio Patitas Felices</h5>
                        <p class="card-text">
                            Refugio colaborador con espacio para animales en proceso de adopción.
                        </p>
                        <a href="https://patitasfelices.org" target="_blank" class="btn btn-primary btn-sm">Visitar web</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Beneficios -->
        <div class="mb-5">
            <h3 class="fw-semibold mb-3">¿Por qué afiliarse?</h3>
            <ul class="list-group list-group-flush border rounded">
                <li class="list-group-item">Promoción y visibilidad en nuestra plataforma.</li>
                <li class="list-group-item">Participación en eventos y campañas de adopción.</li>
                <li class="list-group-item">Contribuir directamente al bienestar animal.</li>
                <li class="list-group-item">Acceso a red de apoyo y recursos.</li>
            </ul>
        </div>

        <!-- Cómo afiliarse -->
        <div class="mb-5">
            <h3 class="fw-semibold mb-3">¿Quieres afiliarte? Contáctanos</h3>
            <form id="afiliacionForm" novalidate>
                <div class="row g-3">
                    <div class="col-md-6">
                        <input type="text" class="form-control" placeholder="Nombre de la organización" required />
                    </div>
                    <div class="col-md-6">
                        <input type="email" class="form-control" placeholder="Correo electrónico" required />
                    </div>
                    <div class="col-12">
                        <textarea class="form-control" rows="3" placeholder="Mensaje o información adicional" maxlength="300"></textarea>
                    </div>
                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">Enviar solicitud</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Testimonios -->
        <div class="mb-5">
            <h3 class="fw-semibold mb-4 text-center">Lo que dicen nuestros afiliados</h3>
            <div class="row g-4">
                <div class="col-md-6">
                    <blockquote class="blockquote p-4 bg-light rounded shadow-sm">
                        <p>
                            “Ser afiliado a AdoptARTE ha permitido que nuestro refugio reciba más apoyo y recursos para cuidar a más animales.”
                        </p>
                        <footer class="blockquote-footer">Refugio Patitas Felices</footer>
                    </blockquote>
                </div>
                <div class="col-md-6">
                    <blockquote class="blockquote p-4 bg-light rounded shadow-sm">
                        <p>
                            “La colaboración con AdoptARTE ha sido una experiencia increíble y enriquecedora.”
                        </p>
                        <footer class="blockquote-footer">Veterinaria Salud Animal</footer>
                    </blockquote>
                </div>
            </div>
        </div>

    </div>
</section>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Aquí podrías añadir validación o funcionalidad para el formulario de afiliación si quieres.
    const form = document.getElementById('afiliacionForm');
    form?.addEventListener('submit', (e) => {
        e.preventDefault();
        alert('¡Gracias por tu solicitud de afiliación! Nos pondremos en contacto pronto.');
        form.reset();
    });
</script>

</body>
<!-- FOOTER -->
        <footer class="footer">
            <p>AdoptARTE 2025 © Todos los derechos reservados</p>

            <div class="social-icons">
                <a href="#"><i class="fab fa-x-twitter"></i></a>
                <a href="#"><i class="fab fa-instagram"></i></a>
                <a href="#"><i class="fab fa-youtube"></i></a>
                <a href="#"><i class="fab fa-linkedin"></i></a>
            </div>
        </footer>
</html>
