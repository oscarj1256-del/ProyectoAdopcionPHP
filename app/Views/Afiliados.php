<head>
    <link rel="stylesheet" href="estilos/Afiliados.css" />
</head>

<?= $this->extend('Template/layout') ?>
<?php $noAutorizado = !in_array((int)session()->get('perfil'), [1, 5]); ?>

<?= $this->section('contenido') ?>
<section>
    <div class="container">

        <!-- Introducción -->
        <div class=" text-center">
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
                    <img src="<?= base_url('imagenes/veterinaria.png') ?>" class="card-img-top" alt="Veterinaria Salud Animal" />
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
                    <img src="<?= base_url('imagenes/sale-comida.jpg') ?>" class="card-img-top" alt="Tienda Amigos Peludos" />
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
                    <img src="<?= base_url('imagenes/refugio.png') ?>" class="card-img-top" alt="Refugio Patitas Felices" />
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

<!-- Modal de advertencia -->
<!-- Modal de advertencia -->
<div class="modal fade" id="accesoModal" tabindex="-1" aria-labelledby="accesoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content text-center">
            <div class="modal-header bg-warning text-dark justify-content-center">
                <h5 class="modal-title" id="accesoModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Acceso restringido
                </h5>
            </div>
            <div class="modal-body">
                <p class="mb-0">
                    Esta sección es exclusiva para usuarios afiliados. <br>
                    Serás redirigido a la página de <strong>Donaciones</strong>.
                </p>
            </div>
        </div>
    </div>
</div>


<?php if ($noAutorizado): ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const modal = new bootstrap.Modal(document.getElementById('accesoModal'));
        modal.show();

        // Redirige después de 3 segundos
        setTimeout(() => {
            window.location.href = "<?= base_url('donaciones') ?>";
        }, 3000);
    });
</script>
<?php endif; ?>


<?= $this->endSection() ?>