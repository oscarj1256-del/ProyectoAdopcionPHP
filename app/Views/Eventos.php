<?= $this->extend('templates/layout') ?>

<?= $this->section('contenido') ?>
<link rel="stylesheet" href="<?= base_url('estilos/Adopcion.css') ?>">


<div class="container my-5">
        <h1 class="text-center fw-bold mb-4">Eventos</h1>
        <div class="row g-4 justify-content-center">
            <!-- Tarjeta 1 -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rounded-4">
                    <img src="Imagenes/vacunacion.jpeg" class="card-img-top rounded-top-4" alt="Vacunación al Parque">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Vacunación al Parque</h5>
                        <p class="card-text"><i class="fas fa-calendar-alt"></i> Fecha: [Indicar fecha]</p>
                        <p class="card-text"><i class="fas fa-map-marker-alt"></i> Lugar: Parque el Virrey</p>
                        <p class="card-text"><i class="fas fa-info-circle"></i> Detalles: Jornada gratuita de vacunación para perros y gatos con aplicación de vacunas esenciales.</p>
                    </div>
                    <div class="card-footer text-muted text-end small">Last updated 3 mins ago</div>
                </div>
            </div>

            <!-- Tarjeta 2 -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rounded-4">
                    <img src="Imagenes/desparacitacion.webp" class="card-img-top rounded-top-4" alt="Jornada de Desparasitación">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Jornada de Desparasitación</h5>
                        <p class="card-text"><i class="fas fa-calendar-alt"></i> Fecha: [Indicar fecha]</p>
                        <p class="card-text"><i class="fas fa-map-marker-alt"></i> Lugar: [Indicar ubicación]</p>
                        <p class="card-text"><i class="fas fa-info-circle"></i> Detalles: Aplicación gratuita de antiparasitarios para prevenir enfermedades en perros y gatos.</p>
                    </div>
                    <div class="card-footer text-muted text-end small">Last updated 3 mins ago</div>
                </div>
            </div>

            <!-- Tarjeta 3 -->
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rounded-4">
                    <img src="Imagenes/adopcion.jpeg" class="card-img-top rounded-top-4" alt="Adopta un Amigo">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">Adopta un Amigo</h5>
                        <p class="card-text"><i class="fas fa-calendar-alt"></i> Fecha: [Indicar fecha]</p>
                        <p class="card-text"><i class="fas fa-map-marker-alt"></i> Lugar: [Indicar ubicación]</p>
                        <p class="card-text"><i class="fas fa-info-circle"></i> Detalles: Encuentro de adopción con refugios locales para darle un hogar a perritos y gatitos sin familia.</p>
                    </div>
                    <div class="card-footer text-muted text-end small">Last updated 3 mins ago</div>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>