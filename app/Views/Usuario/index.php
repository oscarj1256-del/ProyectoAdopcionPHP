<?php

use App\Controllers\Empleados;

echo $this->extend('Template/layout'); ?>
<?php echo $this->section('contenido'); ?>


<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2><i class="fas fa-users-cog"></i> Gestión de usuarios</h2>
        <a href="<?= base_url('/logout'); ?>" class="btn btn-outline-danger">
            <i class="fas fa-sign-out-alt"></i> Cerrar sesión
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <span><i class="fas fa-user-plus"></i> Lista de Usuarios</span>
            <a href="<?= base_url('Usuario/crear') ?>" class="btn btn-light btn-sm">
                <i class="fas fa-user-plus"></i> Agregar
            </a>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped table-bordered m-0">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Cédula</th>
                            <th>Nombre</th>
                            <th>Apellido</th>
                            <th>E-mail</th>
                            <th>Dirección</th>
                            <th>Teléfono</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $emp): ?>
                            <tr>
                                <td><?= esc($emp['DOCUMENTO_USUARIO']) ?></td>
                                <td><?= esc($emp['NOMBRE_USUARIO']) ?></td>
                                <td><?= esc($emp['APELLIDO_USUARIO']) ?></td>
                                <td><?= esc($emp['EMAIL_USUARIO']) ?></td>
                                <td><?= esc($emp['DIRECCION_USUARIO']) ?></td>
                                <td><?= esc($emp['TELEFONO_USUARIO']) ?></td>
                                <td class="text-center">
                                    <a href="<?= base_url('/Usuario/editar/' . $emp['ID_USUARIO']) ?>" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i> Editar
                                    </a>
                                    <a href="<?= base_url('/usuarios/eliminar/' . $emp['ID_USUARIO']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro de eliminar este usuario?');">
                                        <i class="fas fa-trash-alt"></i> Eliminar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach ?>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer text-end">
            <a href="<?= base_url('/usuarios/exportarExcel'); ?>" class="btn btn-outline-primary">
                <i class="fas fa-file-excel"></i> Exportar Excel
            </a>
        </div>
    </div>
</div>

<?php echo $this->endSection(); ?>
