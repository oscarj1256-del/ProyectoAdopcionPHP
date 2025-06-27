<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="UTF-8">
  <title>Registro - AdoptARTE</title>

  <!-- Fuente y estilos -->
  <link rel="stylesheet" href="estilos/Registrar.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

  <style>
    .error {
      color: red;
      font-size: 0.8rem;
      margin: 4px 0 8px 0;
      display: block;
    }

    .campo {
      margin-bottom: 16px;
    }

    /* Quitamos borde rojo por defecto */
    input {
      border: 1px solid #ccc;
      padding: 8px;
      border-radius: 4px;
      width: 100%;
      box-sizing: border-box;
    }

    .toggle-password {
      position: absolute;
      right: 10px;
      top: 12px;
      cursor: pointer;
    }
  </style>

</head>

<body>
  <!-- ENCABEZADO con logo -->
  <header class="encabezado">
<a href="<?= base_url('/') ?>">
                <img src="Imagenes/Logo.png" alt="Adoptarte Logo" class="logo">
            </a>  </header>

  <!-- CONTENEDOR PRINCIPAL (imagen + formulario) -->
  <div class="registro-container">

    <!-- IMAGEN lateral izquierda -->
    <div class="registro-imagen imagen-lateral">
      <img src="Imagenes/login.png" alt="Imagen de mascota">
    </div>

    <!-- FORMULARIO -->
    <div class="registro-formulario">
      <h2>Regístrate</h2>
      <form id="formularioRegistro" onsubmit="return validarFormulario()">
        <!-- Nombres -->
        <div class="campo">
          <input type="text" id="nombres" name="nombres" placeholder="Ingrese sus nombres" maxlength="25"
            pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ\s]+" title="Solo letras" required />
          <span class="error" id="error-nombres"></span>
        </div>

        <!-- Apellidos -->
        <div class="campo">
          <input type="text" id="apellidos" name="apellidos" placeholder="Ingrese sus apellidos" maxlength="25"
            pattern="[A-Za-zÁÉÍÓÚáéíóúñÑ\s]+" title="Solo letras" required />
          <span class="error" id="error-apellidos"></span>
        </div>

        <!-- Email -->
        <div class="campo">
          <input type="email" id="email" name="email" placeholder="Dirección Email" required />
          <span class="error" id="error-email"></span>
        </div>

        <!-- Confirmar Email -->
        <div class="campo">
          <input type="email" id="confirmEmail" name="confirmEmail" placeholder="Confirmación Email" required />
          <span class="error" id="error-confirm-email"></span>
        </div>

        <!-- Celular -->
        <div class="campo">
          <input type="text" id="celular" name="celular" placeholder="Ingrese su número celular" maxlength="10"
            pattern="[3][0-9]{9}" title="Debe empezar por 3 y tener 10 dígitos" required />
          <span class="error" id="error-celular"></span>
        </div>

        <!-- Contraseña -->
        <div class="campo" style="position: relative;">
          <input type="password" id="password" name="password" placeholder="Contraseña " maxlength="15
            pattern="(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*.,?]).{8,10}"
            title="Debe tener entre 8 y 10 caracteres, incluir una mayúscula, un número y un símbolo" required />
          <i class="fa fa-eye toggle-password" onclick="mostrarContrasena('password', this)"></i>
          <span class="error" id="error-password"></span>
        </div>

        <!-- Confirmar Contraseña -->
        <div class="campo" style="position: relative;">
          <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirmación Contraseña"
            pattern="(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*.,?]).{8,10}"
            title="Debe coincidir con la contraseña anterior" required />
          <i class="fa fa-eye toggle-password" onclick="mostrarContrasena('confirmPassword', this)"></i>
          <span class="error" id="error-confirm-password"></span>
        </div>

        <button type="submit" class="btn-registrar">Registrar</button>
        <a href="inicio.html" class="btn-iniciar">Iniciar sesión</a>
      </form>
    </div>
  </div>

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

  <!-- VALIDACIONES EN VIVO -->
  <script>
    function mostrarContrasena(id, icon) {
      const campo = document.getElementById(id);
      if (campo.type === "password") {
        campo.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
      } else {
        campo.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
      }
    }

    function validarFormulario() {
      const email = document.getElementById("email").value;
      const confirmEmail = document.getElementById("confirmEmail").value;
      const password = document.getElementById("password").value;
      const confirmPassword = document.getElementById("confirmPassword").value;

      if (email !== confirmEmail) {
        document.getElementById("error-confirm-email").textContent = "Los correos no coinciden.";
        return false;
      }

      if (password !== confirmPassword) {
        document.getElementById("error-confirm-password").textContent = "Las contraseñas no coinciden.";
        return false;
      }

      return true;
    }

    // Validaciones en vivo
    document.getElementById("nombres").addEventListener("input", function() {
      const valor = this.value;
      const error = document.getElementById("error-nombres");
      const regex = /^[A-Za-zÁÉÍÓÚáéíóúñÑ\s]*$/;
      error.textContent = regex.test(valor) ? "" : "Solo se permiten letras y espacios.";
    });

    document.getElementById("apellidos").addEventListener("input", function() {
      const valor = this.value;
      const error = document.getElementById("error-apellidos");
      const regex = /^[A-Za-zÁÉÍÓÚáéíóúñÑ\s]*$/;
      error.textContent = regex.test(valor) ? "" : "Solo se permiten letras y espacios.";
    });

    document.getElementById("email").addEventListener("blur", function () {
  const valor = this.value.trim();
  const error = document.getElementById("error-email");

  // Lista de dominios válidos
  //const dominiosPermitidos = ["gmail.com", "hotmail.com", "outlook.com", "yahoo.com", "adoptarte.org","sena.edu.co"];

  // Extraer dominio del email
  const partes = valor.split("@");

  if (partes.length === 2 && dominiosPermitidos.includes(partes[1].toLowerCase())) {
    error.textContent = "";
  } else {
    error.textContent = "Correo inválido. Debe usar @";
  }
});


    document.getElementById("password").addEventListener("input", function() {
      const valor = this.value;
      const error = document.getElementById("error-password");
      const regex = /^(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*.,?]).{8,15}$/;

      if (valor === "") {
        error.textContent = "";
      } else if (!regex.test(valor)) {
        error.textContent = "Debe tener 8-15 caracteres, 1 mayúscula, 1 número y 1 símbolo.";
      } else {
        error.textContent = "";
      }
    });


    document.getElementById("celular").addEventListener("input", function() {
      const valor = this.value;
      const error = document.getElementById("error-celular");
      const regex = /^3\d{9}$/;
      error.textContent = regex.test(valor) ?
        "" :
        "Número inválido. Debe iniciar con 3 y tener 10 dígitos.";
    });
  </script>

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

</body>

</html>