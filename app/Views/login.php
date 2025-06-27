<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar Sesión</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css"
        rel="stylesheet">
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
        rel="stylesheet">
    <link rel="stylesheet" href="estilos/inicio.css">
</head>

<body>
    <div
        class="container login-f h-screen items-center flex justify-center">
        <div class="row login-container shadow">
            <div class="col-md-6 login-form">
                <img src="/Imagenes/Logo.png" alt="Adoptarte Logo"
                    class="logo" href="/homepage.html">
                <h4>Accede a tu cuenta</h4>
                <form>
                    <div class="mb-3">
                        <label for="email" class="form-label">Dirección
                            Email</label>
                        <div class="input-group">
                            <input
                                type="email"
                                class="form-control"
                                id="email"
                                placeholder="ejemplo@email.com"
                                required
                                oninvalid="this.setCustomValidity('Por favor, introduce tu correo electrónico')"
                                oninput="this.setCustomValidity('')">
                            <span class="input-group-text"><i
                                    class="bi bi-envelope-fill"></i></span>
                        </div>
                    </div>
                    <!--contraseña-->
                    <div class="mb-3">
                        <label for="password"
                            class="form-label">Contraseña</label>
                        <div class="input-group">
                            <input
                                type="password"
                                class="form-control"
                                id="password"
                                placeholder="Ingresa la contraseña"
                                required
                                oninvalid="this.setCustomValidity('Por favor, introduce tu contraseña')"
                                oninput="this.setCustomValidity('')">
                            <span class="input-group-text"><i
                                    class="bi bi-lock-fill"></i></span>
                        </div>
                    </div>

                    <div class="mb-3 text-end">
                        <a href="#" class="text-primary">¿Olvidaste tu
                            contraseña?</a>
                    </div>

                    <div>
                        <a href="homepage.html" type="submit"
                            class="btn btn-primary w-100 login-btn">Inicia
                            sesión</a>
                    </div>

                    <div class="text-center mt-3">
                        <a href="Registrar.html"
                            class="btn btn-outline-warning w-100 text-orange">Regístrate</a>
                    </div>
                </form>

            </div>
            <div class="col-md-6 d-none d-md-block login-image"></div>
        </div>
    </div>
    <footer class="text-center mb-0 text-white">
        <p>AdoptARTE 2025 © Todos los derechos reservados</p>
        <div class="social-icons">
            <a href="#"><i class="bi bi-twitter"></i></a>
            <a href="#"><i class="bi bi-instagram"></i></a>
            <a href="#"><i class="bi bi-youtube"></i></a>
            <a href="#"><i class="bi bi-linkedin"></i></a>
        </div>
    </footer>
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>