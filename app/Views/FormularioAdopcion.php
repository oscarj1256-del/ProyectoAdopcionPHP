<?= $this->extend('Template/layout'); ?>
<?= $this->section('contenido'); ?>

<link rel="stylesheet" href="<?= base_url('estilos/formularioAdopcion.css') ?>">

<div class="container mt-4">
    <h2 class="mb-4">Formulario de Adopción</h2>

    <form method="post" action="<?= base_url('/formulario-adopcion/guardar') ?>" id="form-adopcion" novalidate>

        <div class="form-group">
            <label for="ciudad">Ciudad</label>
            <input type="text" name="CIUDAD" id="ciudad" class="form-control" required maxlength="45">
            <span class="text-danger" id="error-ciudad"></span>
        </div>

        <div class="form-group">
            <label for="localidad">Localidad</label>
            <input type="text" name="LOCALIDAD" id="localidad" class="form-control" required maxlength="45">
            <span class="text-danger" id="error-localidad"></span>
        </div>

        <div class="form-group">
            <label for="barrio">Barrio</label>
            <input type="text" name="BARRIO" id="barrio" class="form-control" required maxlength="45">
            <span class="text-danger" id="error-barrio"></span>
        </div>

        <div class="form-group">
            <label for="ocupacion">Ocupación</label>
            <input type="text" name="OCUPACION" id="ocupacion" class="form-control" required maxlength="45">
            <span class="text-danger" id="error-ocupacion"></span>
        </div>

        <div class="form-group">
            <label for="personas">Número de personas con las que convive</label>
            <input type="number" name="NUM_DE_PERSONAS_CONVIVE" id="personas" class="form-control" required min="1">
            <span class="text-danger" id="error-personas"></span>
        </div>

        <div class="form-group">
            <label for="observaciones">Observaciones (opcional)</label>
            <textarea name="OBSERVACIONES" id="observaciones" class="form-control" maxlength="200"></textarea>
        </div>

        <div class="form-group">
            <label for="vivienda">Tipo de Vivienda</label>
            <select name="Tipo_Vivienda_idTipo_Vivienda" id="vivienda" class="form-control" required>
                <option value="">Seleccione...</option>
                <option value="1">Casa</option>
                <option value="2">Apartamento</option>
                <option value="3">Finca</option>
            </select>
            <span class="text-danger" id="error-vivienda"></span>
        </div>

        <input type="hidden" name="Usuario_ID_USUARIO_ADOPTANTE" value="<?= session('id_usuario') ?>">

        <div class="form-group mt-3">
            <button type="submit" class="btn btn-primary">Enviar solicitud</button>
        </div>

    </form>
</div>

<?php if (!empty($exito)): ?>
<div class="modal fade" id="modalExito" tabindex="-1" role="dialog" aria-labelledby="modalExitoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-success">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title" id="modalExitoLabel">¡Solicitud enviada!</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                Tu solicitud de adopción está en proceso de validación. Te contactaremos pronto.
            </div>
            <div class="modal-footer">
                <a href="<?= base_url('/adopcion') ?>" class="btn btn-success">Volver a adopciones</a>
            </div>
        </div>
    </div>
</div>
<script>
    window.addEventListener('DOMContentLoaded', function() {
        const modal = new bootstrap.Modal(document.getElementById('modalExito'));
        modal.show();
    });
</script>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('form-adopcion');

    const ciudad = document.getElementById('ciudad');
    const localidad = document.getElementById('localidad');
    const barrio = document.getElementById('barrio');
    const ocupacion = document.getElementById('ocupacion');
    const personas = document.getElementById('personas');
    const vivienda = document.getElementById('vivienda');

    const errorCiudad = document.getElementById('error-ciudad');
    const errorLocalidad = document.getElementById('error-localidad');
    const errorBarrio = document.getElementById('error-barrio');
    const errorOcupacion = document.getElementById('error-ocupacion');
    const errorPersonas = document.getElementById('error-personas');
    const errorVivienda = document.getElementById('error-vivienda');

    function validarTexto(input, errorSpan, nombreCampo) {
        const valor = input.value.trim();
        if (valor === '' || valor.length > 45) {
            errorSpan.textContent = nombreCampo + " es obligatorio y debe tener máximo 45 caracteres.";
            return false;
        }
        errorSpan.textContent = '';
        return true;
    }

    function validarNumero(input, errorSpan) {
        const valor = parseInt(input.value.trim());
        if (isNaN(valor) || valor < 1) {
            errorSpan.textContent = "Debe ingresar un número válido mayor o igual a 1.";
            return false;
        }
        errorSpan.textContent = '';
        return true;
    }

    function validarSelect(input, errorSpan) {
        if (input.value === '') {
            errorSpan.textContent = "Debe seleccionar una opción.";
            return false;
        }
        errorSpan.textContent = '';
        return true;
    }

    ciudad.addEventListener('input', () => validarTexto(ciudad, errorCiudad, 'Ciudad'));
    localidad.addEventListener('input', () => validarTexto(localidad, errorLocalidad, 'Localidad'));
    barrio.addEventListener('input', () => validarTexto(barrio, errorBarrio, 'Barrio'));
    ocupacion.addEventListener('input', () => validarTexto(ocupacion, errorOcupacion, 'Ocupación'));
    personas.addEventListener('input', () => validarNumero(personas, errorPersonas));
    vivienda.addEventListener('change', () => validarSelect(vivienda, errorVivienda));

    form.addEventListener('submit', function(e) {
        const valido =
            validarTexto(ciudad, errorCiudad, 'Ciudad') &&
            validarTexto(localidad, errorLocalidad, 'Localidad') &&
            validarTexto(barrio, errorBarrio, 'Barrio') &&
            validarTexto(ocupacion, errorOcupacion, 'Ocupación') &&
            validarNumero(personas, errorPersonas) &&
            validarSelect(vivienda, errorVivienda);

        if (!valido) {
            e.preventDefault();
        }
    });
});
</script>

<?= $this->endSection(); ?>
