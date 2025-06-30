<?= $this->extend('templates/layout') ?>

<?= $this->section('contenido') ?>
<link rel="stylesheet" href="<?= base_url('estilos/Adopcion.css') ?>">

<div class="container my-5">
  <div class="row">

    <!-- Columna izquierda: Filtros -->
    <div class="col-md-3 filtros-box">
      <div id="badges-container" class="mb-3 d-none">
        <p><strong>Filtros Aplicados</strong></p>
        <div id="selected-badges"></div>
      </div>

      <p class="mt-3"><strong>Tipo</strong></p>
      <div><input type="checkbox" class="filtro" data-label="Perros"> Perros</div>
      <div><input type="checkbox" class="filtro" data-label="Gatos"> Gatos</div>

      <p class="mt-3"><strong>Raza</strong></p>
      <div><input type="checkbox" class="filtro" data-label="Criollo"> Criollo</div>
      <div><input type="checkbox" class="filtro" data-label="Salchicha"> Salchicha</div>
      <div><input type="checkbox" class="filtro" data-label="Angora"> Angora</div>

      <p class="mt-3"><strong>Tamaño</strong></p>
      <div><input type="checkbox" class="filtro" data-label="Pequeños"> Pequeños</div>
      <div><input type="checkbox" class="filtro" data-label="Medianos"> Medianos</div>
      <div><input type="checkbox" class="filtro" data-label="Grandes"> Grandes</div>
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
          <div class="col-md-4 mb-4">
            <div class="tinder-card">
              <img src="<?= base_url('Imagenes/' . $m['img']) ?>" alt="<?= $m['nombre'] ?>">
              <div class="tinder-info">
                <h5><?= $m['nombre'] ?>, <small><?= $m['edad'] ?></small></h5>
                <p><?= $m['tipo'] ?> • <?= $m['raza'] ?> • <?= $m['sexo'] ?></p>
              </div>
              <div class="tinder-actions">
                <button class="btn-info" title="Más información"><i class="fas fa-info-circle"></i></button>
                <button class="btn-like" title="Adoptar"><i class="fas fa-heart"></i></button>
              </div>
            </div>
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
<script>
document.addEventListener('DOMContentLoaded', function () {
  const checkboxes = document.querySelectorAll('.filtro');
  const badgesContainer = document.getElementById('badges-container');
  const selectedBadges = document.getElementById('selected-badges');

  const categorias = [
    'Perros', 'Gatos',
    'Criollo', 'Salchicha', 'Angora',
    'Pequeños', 'Medianos', 'Grandes'
  ];

  function actualizarBadges() {
    const seleccionados = Array.from(checkboxes)
      .filter(ch => ch.checked)
      .map(ch => ch.dataset.label);

    selectedBadges.innerHTML = '';

    const ordenados = categorias.filter(cat => seleccionados.includes(cat));

    if (ordenados.length > 0) {
      badgesContainer.classList.remove('d-none');
      ordenados.forEach(label => {
        const badge = document.createElement('span');
        badge.className = 'badge bg-primary me-1 mt-1';
        badge.innerText = label;
        selectedBadges.appendChild(badge);
      });
    } else {
      badgesContainer.classList.add('d-none');
    }
  }

  checkboxes.forEach(ch => ch.addEventListener('change', actualizarBadges));
  actualizarBadges(); // inicializa badges con checkboxes ya seleccionados
});
</script>

<?= $this->endSection() ?>


