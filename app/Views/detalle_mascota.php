<?= $this->extend('Template/layout') ?>
<?= $this->section('contenido') ?>

<link rel="stylesheet" href="<?= base_url('estilos/Adopcion.css') ?>">

<div class="container my-5">
    <div class="card shadow p-4">
        <div class="row">
            <!-- Imagen -->
            <div class="col-md-4">
                <img src="<?= esc($mascota['URL_IMAGEN_MASCOTA']) ?>" alt="<?= esc($mascota['NOMBRE_MASCOTA']) ?>" class="img-fluid rounded" style="object-fit: cover; height: 100%;">
            </div>

            <!-- Información dividida en dos columnas -->
            <div class="col-md-8">
                <h2 class="fw-bold"><?= esc($mascota['NOMBRE_MASCOTA']) ?></h2>
                <div class="row mt-3">
                    <!-- Columna izquierda: datos generales -->
                    <div class="col-md-6">
                        <p><strong>Edad:</strong> <?= esc($mascota['EDAD_MASCOTA']) ?></p>
                        <p><strong>Especie:</strong> <?= esc($mascota['Especie']) ?></p>
                        <p><strong>Raza:</strong> <?= esc($mascota['RAZA_MASCOTA']) ?></p>
                        <p><strong>Sexo:</strong><br><?= esc($mascota['descripcion_mascota']) ?></p>
                    </div>

                    <!-- Columna derecha: datos médicos -->
                    <div class="col-md-6">
                        <h5 class="fw-bold">Historia Médica</h5>
                        <p><strong>Descripción:</strong><br><?= esc($mascota['historia_medica']) ?></p>
                        <p><strong>Recomendaciones:</strong><br><?= esc($mascota['RECOMENDACIONES']) ?></p>
                    </div>
                </div>

                <div class="mt-4 d-flex justify-content-between">
                    <a href="<?= base_url('/adopcion') ?>" class="btn btn-secondary">← Volver al listado</a>
                    <a href="<?= base_url('formulario-adopcion/' . $mascota['ID_MASCOTA']) ?>" class="btn btn-primary">
                        Adoptar
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>