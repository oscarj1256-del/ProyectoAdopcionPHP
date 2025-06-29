<?= $this->extend('Templates/layout') ?>
<?= $this->section('contenido') ?>

    <!-- Contenido principal -->
    <main class="flex-grow-1 d-flex align-items-center py-5">
        
            <div class="card shadow-lg rounded-4 p-4 bg-white">
                <div class="row g-4 justify-content-center align-items-center">
                    <!-- Imagen -->
                    <div class="col-md-5">
                        <img src="Imagenes/Contacto.jpg" alt="Contacto" class="img-fluid rounded-4 shadow-sm" />
                    </div>

                    <!-- Formulario -->
                    <div class="col-md-6">
                        <h2 class="text-center fw-bold mb-4 text-primary">Contáctanos</h2>
                        <form id="contactForm" novalidate>
                            <div class="mb-3">
                                <label for="nombre" class="form-label">Nombre completo</label>
                                <input
                                    type="text"
                                    class="form-control"
                                    id="nombre"
                                    placeholder="Ejemplo: Ana Pérez"
                                    required
                                />
                                <div class="invalid-feedback">Por favor, ingresa solo letras y espacios.</div>
                            </div>

                            <div class="mb-3">
                                <label for="correo" class="form-label">Correo Electrónico</label>
                                <input
                                    type="email"
                                    class="form-control"
                                    id="correo"
                                    placeholder="nombre@correo.com"
                                    required
                                />
                                <div class="invalid-feedback">Ingresa un correo válido.</div>
                            </div>

                            <div class="mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input
                                    type="tel"
                                    class="form-control" id="telefono" placeholder="Ejemplo: 3101234567" required maxlength="10">
                                <div class="invalid-feedback">Solo números permitidos.</div>
                            </div>

                            <div class="mb-3">
                                <label for="mensaje" class="form-label">Mensaje</label>
                                <textarea
                                    class="form-control"
                                    id="mensaje"
                                    rows="5"
                                    maxlength="400"
                                    placeholder="Escribe tu mensaje (máx. 400 caracteres)" required></textarea>
                                <small id="charCount" class="form-text text-muted text-end">400 caracteres restantes</small>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary me-md-2">Enviar</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        
    </main>

    <!-- Validación JS -->
    <script>
        const form = document.getElementById('contactForm');
        const nombreInput = document.getElementById('nombre');
        const correoInput = document.getElementById('correo');
        const telefonoInput = document.getElementById('telefono');
        const mensajeInput = document.getElementById('mensaje');
        const charCount = document.getElementById('charCount');

        // Validar nombre (solo letras y espacios)
        nombreInput.addEventListener('input', () => {
            const soloLetras = /^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]+$/;
            nombreInput.classList.toggle('is-invalid', !soloLetras.test(nombreInput.value.trim()));
            nombreInput.classList.toggle('is-valid', soloLetras.test(nombreInput.value.trim()));
        });

        // Validar correo (formato básico)
        correoInput.addEventListener('input', () => {
            const emailRegex = /^[^@\s]+@[^@\s]+\.[a-zA-Z]{2,}$/;
            correoInput.classList.toggle('is-invalid', !emailRegex.test(correoInput.value.trim()));
            correoInput.classList.toggle('is-valid', emailRegex.test(correoInput.value.trim()));
        });

        // Validar teléfono (solo números, mínimo 7 dígitos)
        telefonoInput.addEventListener('input', () => {
            const soloNumeros = /^[0-9]{7,}$/;
            telefonoInput.classList.toggle('is-invalid', !soloNumeros.test(telefonoInput.value.trim()));
            telefonoInput.classList.toggle('is-valid', soloNumeros.test(telefonoInput.value.trim()));
        });

        // Contador de caracteres en mensaje
        mensajeInput.addEventListener('input', () => {
            const restante = 400 - mensajeInput.value.length;
            charCount.textContent = `${restante} caracteres restantes`;
        });

        // Validación completa al enviar
        form.addEventListener('submit', (e) => {
            e.preventDefault();

            // Disparar eventos de input para validar
            nombreInput.dispatchEvent(new Event('input'));
            correoInput.dispatchEvent(new Event('input'));
            telefonoInput.dispatchEvent(new Event('input'));

            if (
                !nombreInput.classList.contains('is-invalid') &&
                !correoInput.classList.contains('is-invalid') &&
                !telefonoInput.classList.contains('is-invalid') &&
                mensajeInput.value.trim().length > 0 &&
                mensajeInput.value.length <= 400
            ) {
                alert('Formulario enviado correctamente 🎉');
                form.reset();
                charCount.textContent = '400 caracteres restantes';
                // Limpiar clases de validación
                [nombreInput, correoInput, telefonoInput, mensajeInput].forEach(input => {
                    input.classList.remove('is-valid');
                });
            } else {
                alert('Por favor, corrige los errores en el formulario.');
            }
        });
    </script>

<?= $this->endSection() ?>