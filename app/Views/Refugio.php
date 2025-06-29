<?= $this->extend('Templates/layout') ?>
<?= $this->section('contenido') ?>

<link rel="stylesheet" href="<?= base_url('estilos/Refugio.css') ?>">

    <div>
        <h2 class="text-center fw-bold">Refugios</h2>
        <h5 class="text-uppercase fw-semibold">Fundaciones para adopción de perros y gatos</h5>
        <p>Aquí puedes encontrar fundaciones para adopción de perros y gatos que se ubiquen cerca a tu hogar.</p>

        <!-- Fundación Huellitas Felices -->
        <div class="card mb-2 refugio-card">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="Imagenes/fundacion 1.png" class="img-fluid rounded-start h-100 object-fit-cover" alt="Huellitas Felices">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title">🐾 Fundación Huellitas Felices</h5>
                        <p><i class="fas fa-map-marker-alt text-danger"></i> Ubicación: Chía</p>
                        <p><i class="fas fa-user text-secondary"></i> Responsable: María Gómez</p>
                        <p><i class="fas fa-phone text-success"></i> Teléfono: 3201234567</p>
                        <p><i class="fas fa-phone text-success"></i> Teléfono: 3102654321</p>
                        <p>Desde 2010, trabajamos para rescatar, rehabilitar y encontrar hogares amorosos para perros y gatos en situación de calle. Creemos que cada animal merece una segunda oportunidad.</p>
                        <a href="#" class="btn btn-outline-dark">Conocer más</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Refugio Patitas de Amor -->
        <div class="card mb-2 refugio-card">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="Imagenes/fundacion 2.webp" class="img-fluid rounded-start h-100 object-fit-cover" alt="Patitas de Amor">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title">🐾 Refugio Patitas de Amor</h5>
                        <p><i class="fas fa-map-marker-alt text-danger"></i> Ubicación: Zipaquirá</p>
                        <p><i class="fas fa-user text-secondary"></i> Responsable: Juan Rodríguez</p>
                        <p><i class="fas fa-phone text-success"></i> Teléfono: 3119876543</p>
                        <p><i class="fas fa-phone text-success"></i> Teléfono: 3184567890</p>
                        <p class="card-text">Dedicados al rescate de animales abandonados, ofrecemos atención veterinaria, esterilización y procesos de adopción responsable. ¡Únete a nuestra causa y cambia una vida!</p>
                        <a href="#" class="btn btn-outline-dark">Conocer más</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Hogar Animal Vida Nueva -->
        <div class="card mb-2 refugio-card">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="Imagenes/fundacion3.webp" class="img-fluid rounded-start h-100 object-fit-cover" alt="Vida Nueva">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title">🐾 Hogar Animal Vida Nueva</h5>
                        <p><i class="fas fa-map-marker-alt text-danger"></i> Ubicación: Cajicá</p>
                        <p><i class="fas fa-user text-secondary"></i> Responsable: Carolina Sánchez</p>
                        <p><i class="fas fa-phone text-success"></i> Teléfono: 3126549873</p>
                        <p><i class="fas fa-phone text-success"></i> Teléfono: 3218594721</p>
                        <p class="card-text">Desde 2015, acogemos a perros y gatos en condiciones vulnerables, brindándoles amor, cuidado y la posibilidad de encontrar una familia. ¡Adopta, no compres!</p>
                        <a href="#" class="btn btn-outline-dark">Conocer más</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?= $this->endSection() ?>