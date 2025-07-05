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
    </style>
</head>

<body>
    <!-- ENCABEZADO con logo -->
    <header class="encabezado">
        <a href="<?= base_url('/') ?>">
            <img src="Imagenes/Logo.png" alt="Adoptarte Logo" class="logo">
        </a>
    </header>

    <!-- CONTENEDOR PRINCIPAL (imagen + formulario) -->
    <div class="registro-container">

        <!-- IMAGEN lateral izquierda -->
        <div class="registro-imagen imagen-lateral">
            <img src="Imagenes/login.png" alt="Imagen de mascota">
        </div>

        <!-- FORMULARIO -->
        <div class="registro-formulario">
            <h2>Regístrate</h2>
            <form id="formularioRegistro" action="<?= base_url('registrar/guardar') ?>" method="post" onsubmit="return validarFormulario()">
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

                <!-- Documento -->
                <div class="campo">
                    <input type="text" id="documento" name="documento" placeholder="Número de documento" maxlength="12" required />
                    <span class="error" id="error-documento"></span>
                </div>

                <!-- Tipo de documento -->
                <div class="campo">
                    <select id="tipo_documento" name="tipo_documento" required
                        style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 5px; font-family: 'Poppins', sans-serif; font-size: 14px;">
                        <option value="" disabled selected>Seleccione tipo de documento</option>
                        <option value="1">Cédula de ciudadanía</option>
                        <option value="2">Tarjeta de identidad</option>
                        <option value="3">Pasaporte</option>
                    </select>
                    <span class="error" id="error-tipo-doc"></span>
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

                <!-- Dirección -->
                <div class="campo">
                    <input type="text" id="direccion" name="direccion" placeholder="Dirección" maxlength="45" />
                    <span class="error" id="error-direccion"></span>
                </div>

                <!-- Contraseña -->
                <div class="campo password-wrapper">
                    <div>


                    </div>
                    <input type="password" id="password" name="password" placeholder="Contraseña " maxlength=15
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
                <a href="<?php echo base_url('login'); ?>" class="btn-iniciar">Iniciar sesión</a>
            </form>
        </div>
    </div>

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

        document.getElementById("documento").addEventListener("input", function() {
            const valor = this.value;
            const error = document.getElementById("error-documento");
            const regex = /^\d+$/;
            error.textContent = regex.test(valor) ? "" : "Solo se permiten números.";
        });

        document.getElementById("email").addEventListener("blur", function() {
            const valor = this.value.trim();
            const error = document.getElementById("error-email");

            const dominiosPermitidos = ["gmail.com", "hotmail.com", "outlook.com", "yahoo.com", "sena.edu.co"];
            const partes = valor.split("@");

            if (partes.length === 2 && dominiosPermitidos.includes(partes[1].toLowerCase())) {
                error.textContent = "";
            } else {
                error.textContent = "Correo inválido. Debe usar @ y dominio permitido (gmail.com, hotmail.com, outlook.com, yahoo.com, sena.edu.co).";
            }
        });

        document.getElementById("confirmEmail").addEventListener("input", function() {
            const email = document.getElementById("email").value.trim();
            const confirmEmail = this.value.trim();
            const error = document.getElementById("error-confirm-email");

            if (confirmEmail === "") {
                error.textContent = "";
            } else if (confirmEmail !== email) {
                error.textContent = "Los correos no coinciden.";
            } else {
                error.textContent = "";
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

        document.getElementById("confirmPassword").addEventListener("input", function() {
            const password = document.getElementById("password").value;
            const confirmPassword = this.value;
            const error = document.getElementById("error-confirm-password");

            if (confirmPassword === "") {
                error.textContent = "";
            } else if (confirmPassword !== password) {
                error.textContent = "Las contraseñas no coinciden.";
            } else {
                error.textContent = "";
            }
        });

        document.getElementById("celular").addEventListener("input", function() {
            const valor = this.value;
            const error = document.getElementById("error-celular");
            const regex = /^3\d{9}$/;
            error.textContent = regex.test(valor) ? "" : "Número inválido. Debe iniciar con 3 y tener 10 dígitos.";
        });
    </script>
</body>