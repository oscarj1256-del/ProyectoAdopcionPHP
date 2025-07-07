<?= $this->extend('template/layout') ?>

<?= $this->section('contenido') ?>
<link rel="stylesheet" href="<?= base_url('estilos/Adopcion.css') ?>">

<div class="container mt-3"> <!-- espacio más corto desde navbar -->
  <div class="row justify-content-center">
    <!-- Filtros y búsqueda -->
    <section class="mb-4 col-12">
      <div class="d-flex flex-wrap gap-3 justify-content-between align-items-center">

        <!-- Ordenamiento -->
        <div class="btn-group">
          <a href="?orden=az" class="btn btn-light btn-lg <?= ($_GET['orden'] ?? '') == 'az' ? 'active' : '' ?>">Nombre A-Z</a>
          <a href="?orden=za" class="btn btn-light btn-lg <?= ($_GET['orden'] ?? '') == 'za' ? 'active' : '' ?>">Nombre Z-A</a>
        </div>

        <!-- Filtro tipo -->
        <div class="btn-group">
          <a href="?tipo=Perro" class="btn btn-outline-secondary btn-lg <?= ($_GET['tipo'] ?? '') == 'Perro' ? 'active' : '' ?>">Perros</a>
          <a href="?tipo=Gato" class="btn btn-outline-secondary btn-lg <?= ($_GET['tipo'] ?? '') == 'Gato' ? 'active' : '' ?>">Gatos</a>
        </div>

        <!-- Buscador -->
        <form method="get" class="d-flex flex-grow-1 justify-content-end" style="max-width: 400px;">
          <input type="text" name="buscar" class="form-control form-control-lg" placeholder="Buscar nombre o edad"
                 value="<?= esc($_GET['buscar'] ?? '') ?>">
          <button type="submit" class="btn btn-primary btn-lg ms-2">Buscar</button>
        </form>
      </div>
    </section>

    <!-- Cards de mascotas -->
    <div class="col-12">
      <div class="row mx-auto" style="width: 90%;">
        <?php foreach ($mascotas as $m) : ?>
          <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
            <div class="tinder-card h-100">
              <img src="<?= esc($m['URL_IMAGEN_MASCOTA']) ?>" alt="<?= esc($m['NOMBRE_MASCOTA']) ?>" class="img-fluid">
              <div class="tinder-info">
                <h5><?= esc($m['NOMBRE_MASCOTA']) ?>, <small><?= esc($m['EDAD_MASCOTA']) ?></small></h5>
                <p><?= esc($m['Especie']) ?> • <?= esc($m['RAZA_MASCOTA']) ?></p>
              </div>
              <div class="tinder-actions">
                <a href="<?= base_url('mascota/' . $m['ID_MASCOTA']) ?>" class="btn-info" title="Más información">
                  <i class="fas fa-info-circle"></i>
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Paginación -->
      <nav aria-label="Paginación" class="mt-4">
        <ul class="pagination justify-content-center">
          <li class="page-item disabled"><a class="page-link" href="#">← Anterior</a></li>
          <li class="page-item active"><a class="page-link" href="#">1</a></li>
          <li class="page-item"><a class="page-link" href="#">2</a></li>
          <li class="page-item"><a class="page-link" href="#">3</a></li>
          <li class="page-item"><span class="page-link">…</span></li>
          <li class="page-item"><a class="page-link" href="#">20</a></li>
          <li class="page-item"><a class="page-link" href="#">Siguiente →</a></li>
        </ul>
      </nav>
    </div>
  </div>
</div>

<?= $this->endSection() ?>
