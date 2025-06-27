<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Donaciones</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
         <!-- Font Awesome para íconos -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"></head>
        <!-- Fuente Roboto desde Google Fonts (limpia, moderna y legible) -->
    

        <link rel="stylesheet" href="estilos/donaciones.css">
    </head>
    <body>
        <nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container">
                <a class="navbar-brand" href="#">
                    <img src="/Imagenes/Logo.png" alt="AdoptARTE Logo"
                        height="50">
                </a>
                <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#navbarNav">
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
                        <li class="nav-item"><a href="/inicio.html"><button
                                    class="btn btn-light mx-2">Iniciar Sesión</button></a></li>
                        <li class="nav-item"><button
                                class="btn btn-secondary btn-dark">Registrarse</button></li>
                    </ul>
                </div>
            </div>
        </nav>
        <section class="inspiracion-section py-5">
  <div class="container">
    <div class="row align-items-center">
      <!-- Imagen de gatos -->
      <div class="col-md-6 mb-4 mb-md-0">
        <img src="/Imagenes/Gtico Blanco.jpg" class="img-fluid rounded shadow" alt="Gatos esperando un hogar">
      </div>

      <!-- Mensajes inspiradores -->
      <div class="col-md-6">
        <h1>¡Tu ayuda hace la diferencia!</h1>
        <p class="fs-5">Cada donación alimenta a un animal, proporciona cuidados médicos y abre la puerta hacia un nuevo hogar.</p>
        <p class="fs-5">Gracias a ti, miles de historias tienen un final feliz.</p>
        <p class="fs-5 text-muted fst-italic">"El amor no se compra, se adopta."</p>
      </div>
    </div>
  </div>
</section>


        <section class="container my-5" id="donaciones">
            <div class="row">
                <!-- Información y motivación -->
                <div class="col-md-6 mb-4">
                    <h1>¡Ayúdanos a Cambiar Vidas!</h1>
                    <p class="fs-5"> Con tu ayuda podemos alimentar, cuidar y encontrar un
                        hogar para cientos de animales abandonados. Puedes donar
                        dinero o alimentos. </p>
                    <img src="/Imagenes/Perro3.jpg" class="img-fluid rounded"
                        alt="Donación de alimentos a mascotas">
                </div>

                <!-- Formulario -->
                <div class="col-md-6">
                    <div class="card shadow p-4">
                        <h4 class="text-center mb-3">Donar</h4>

                        <!-- Tipo de donación -->
                        <div class="mb-3">
                            <div class="btn-group w-100" role="group">
                                <button type="button"
                                    class="btn btn-outline-primary active"
                                    id="btnDinero">Dinero</button>
                                <button type="button"
                                    class="btn btn-outline-primary"
                                    id="btnAlimentos">Alimentos</button>
                            </div>
                        </div>

                        <!-- Donación Dinero -->
                        <div id="formDinero">
                            <div class="mb-3">
                                <label for="monto" class="form-label">Selecciona
                                    un monto</label>
                                <div class="d-flex flex-wrap gap-2">
                                    <button
                                        class="btn btn-outline-secondary">$10.000</button>
                                    <button
                                        class="btn btn-outline-secondary">$20.000</button>
                                    <button
                                        class="btn btn-outline-secondary">$50.000</button>
                                    <button
                                        class="btn btn-outline-secondary">$100.000</button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="otroMonto" class="form-label">Otro
                                    monto</label>
                                <input type="number" class="form-control"
                                    id="otroMonto" placeholder="$">
                            </div>
                        </div>

                        <!-- Donación Alimentos -->
                        <div id="formAlimentos" style="display: none;">
                            <div class="mb-3">
                                <label for="peso" class="form-label">Cantidad en
                                    kilos (Kg)</label>
                                <input type="number" class="form-control"
                                    id="peso" placeholder="Ej: 5">
                            </div>
                        </div>

                        <div class="text-center mt-4">
                            <button class="btn btn-success w-100">Donar
                                Ahora</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>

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


        <script>
  const btnDinero = document.getElementById('btnDinero');
  const btnAlimentos = document.getElementById('btnAlimentos');
  const formDinero = document.getElementById('formDinero');
  const formAlimentos = document.getElementById('formAlimentos');

  btnDinero.addEventListener('click', () => {
    btnDinero.classList.add('active');
    btnAlimentos.classList.remove('active');
    formDinero.style.display = 'block';
    formAlimentos.style.display = 'none';
  });

  btnAlimentos.addEventListener('click', () => {
    btnAlimentos.classList.add('active');
    btnDinero.classList.remove('active');
    formDinero.style.display = 'none';
    formAlimentos.style.display = 'block';
  });
</script>

    </body>
</html>