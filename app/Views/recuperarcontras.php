<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Olvidé mi contraseña - AdoptARTE</title>

  <!-- Estilos personalizados -->
  <link rel="stylesheet" href="estilos/Registrar.css">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
  <!-- ENCABEZADO -->
  <header class="encabezado">
    <img src="Imagenes/Logo.png" alt="AdoptARTE logo" class="logo">
  </header>

  <!-- CONTENEDOR PRINCIPAL -->
  <div class="registro-container d-flex flex-column flex-md-row align-items-center justify-content-center p-4">
    
    <!-- IMAGEN LATERAL -->
    <div class="registro-imagen imagen-lateral mb-4 mb-md-0 me-md-4">
      <img src="Imagenes/login.png" alt="Imagen de mascota" class="img-fluid rounded">
    </div>

    <!-- FORMULARIO DE RECUPERACIÓN -->
    <div class="card p-4 shadow" style="max-width: 400px; width: 100%;">
      <h2 class="text-center mb-3">¿Olvidaste tu contraseña?</h2>
      <p class="text-center text-muted mb-4">Ingresa tu correo electrónico y te enviaremos instrucciones para restablecerla.</p>

      <form id="resetForm" novalidate>
        <div class="mb-3">
          <label for="correo" class="form-label">Correo electrónico</label>
          <input type="email" class="form-control" id="correo" placeholder="ejemplo@correo.com" required>
          <div class="invalid-feedback">
            Por favor, introduce un correo electrónico válido.
          </div>
        </div>

        <div class="d-grid">
          <button type="submit" class="btn btn-primary">Enviar instrucciones</button>
        </div>
      </form>
    </div>
  </div>

  <!-- FOOTER -->
  <footer class="footer mt-5">
    <p>AdoptARTE 2025 © Todos los derechos reservados</p>
    <div class="social-icons">
      <a href="#"><i class="fab fa-x-twitter"></i></a>
      <a href="#"><i class="fab fa-instagram"></i></a>
      <a href="#"><i class="fab fa-youtube"></i></a>
      <a href="#"><i class="fab fa-linkedin"></i></a>
    </div>
  </footer>

  <!-- Bootstrap JS y validación -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Validación de formulario
    document.getElementById('resetForm').addEventListener('submit', function (event) {
      const form = this;
      if (!form.checkValidity()) {
        event.preventDefault();
        event.stopPropagation();
      }
      form.classList.add('was-validated');
    });
  </script>
</body>
</html>
