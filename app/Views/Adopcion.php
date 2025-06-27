<?= $this->extend('templates/layout') ?>

<?= $this->section('contenido') ?>
<link rel="stylesheet" href="<?= base_url('estilos/Adopcion.css') ?>">

<div class="container my-5">
  <div class="row">

    <!-- Columna izquierda: Filtros -->
    <div class="col-md-3 filtros-box">
      <p><strong>Palabras clave</strong></p>
      <span class="badge bg-secondary">Perros</span>
      <span class="badge bg-secondary">Gatos</span>
      <span class="badge bg-secondary">Pequeños</span>
      <span class="badge bg-secondary">Grandes</span>
      <span class="badge bg-secondary">Medianos</span>

      <p class="mt-3"><strong>Tipo</strong></p>
      <div><input type="checkbox" checked> Perros</div>
      <div><input type="checkbox"> Gatos</div>

      <p class="mt-3"><strong>Raza</strong></p>
      <div><input type="checkbox"> Criollo</div>
      <div><input type="checkbox"> Salchicha</div>
      <div><input type="checkbox"> Angora</div>

      <p class="mt-3"><strong>Tamaño</strong></p>
      <div><input type="checkbox" checked> Pequeños</div>
      <div><input type="checkbox"> Medianos</div>
      <div><input type="checkbox"> Grandes</div>
    </div>

    <!-- Columna derecha: Resultados -->
    <div class="col-md-9">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <input type="text" class="form-control w-50" placeholder="Buscar...">
        <div class="btn-group ms-2">
          <button class="btn btn-dark btn-sm">✓ Novedades</button>
          <button class="btn btn-light btn-sm">Nombre A-Z</button>
          <button class="btn btn-light btn-sm">Nombre Z-A</button>
        </div>
      </div>

      <div class="row">
        <?php
        $mascotas = [
          ['img' => 'perGrisPelu.jpeg', 'nombre' => 'Tomas', 'edad' => '2 años', 'tipo' => 'Perro', 'raza' => 'Mestizo', 'sexo' => 'Macho'],
          ['img' => 'lupe.avif', 'nombre' => 'Lupe', 'edad' => '1 año', 'tipo' => 'Gato', 'raza' => 'Criollo', 'sexo' => 'Hembra'],
          ['img' => 'yax.jpeg', 'nombre' => 'Yax', 'edad' => '2 años', 'tipo' => 'Gato', 'raza' => 'Criollo', 'sexo' => 'Macho'],
          ['img' => 'Jorge.jpeg', 'nombre' => 'Jorge', 'edad' => '2 años', 'tipo' => 'Perro', 'raza' => 'Pitbull', 'sexo' => 'Macho'],
          ['img' => 'Alexa.jpeg', 'nombre' => 'Alexa', 'edad' => '4 Meses', 'tipo' => 'Perro', 'raza' => 'Meztizo', 'sexo' => 'Hembra'],
          ['img' => 'Maxin.jpeg', 'nombre' => 'Maxin', 'edad' => '3 años', 'tipo' => 'Perro', 'raza' => 'Mestizo Labrador', 'sexo' => 'Macho'],
          ['img' => 'max.avif', 'nombre' => 'Max', 'edad' => '4 meses', 'tipo' => 'Gato', 'raza' => 'Meztizo', 'sexo' => 'Macho']
        ];

        foreach ($mascotas as $m) : ?>
          <div class="col-md-4 mb-4 text-center">
            <img src="<?= base_url('Imagenes/' . $m['img']) ?>" class="img-fluid" alt="<?= $m['nombre'] ?>">
            <p><strong>Nombre:</strong> <?= $m['nombre'] ?></p>
            <p><strong>Edad:</strong> <?= $m['edad'] ?></p>
            <p><strong>Tipo Mascota:</strong> <?= $m['tipo'] ?></p>
            <p><strong>Raza:</strong> <?= $m['raza'] ?></p>
            <p><strong>Sexo:</strong> <?= $m['sexo'] ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <nav aria-label="Paginación de mascotas" class="mt-4">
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
