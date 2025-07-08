<?= $this->extend('template/layout') ?>

<?= $this->section('contenido') ?>
<link rel="stylesheet" href="<?= base_url('estilos/Adopcion.css') ?>">


<div>
    <h1 class="text-center fw-bold">Eventos</h1>
    <div class="row g-4 justify-content-center">
        <?php foreach ($evento as $event): ?>
            <div class="col-md-4">
                <div class="card h-100 shadow-sm border-0 rounded-4">
                    <img src="data:image/jpeg;base64,<?= base64_encode($event['IMAGEN']); ?>" class="card-img-top rounded-top-4" alt="<?= esc($event['NOMBRE_EVENTO']); ?>">
                    <div class="card-body">
                        <h5 class="card-title fw-bold"><?= esc($event['NOMBRE_EVENTO']); ?></h5>
                        <p class="card-text"><i class="fas fa-calendar-alt"></i> <?= esc($event['FECHA_EVENTO']); ?></p>
                        <p class="card-text"><i class="fas fa-map-marker-alt"></i> <?= esc($event['DIRECCION_EVENTO']); ?></p>
                        <p class="card-text"><i class="fas fa-info-circle"></i> <?= esc($event['DESCRIPCION_EVENTO']); ?></p>
                    </div>
                    <div class="card-footer text-muted text-end small">Última actualización hace poco</div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>