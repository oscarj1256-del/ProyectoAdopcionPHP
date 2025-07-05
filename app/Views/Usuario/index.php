<?php

use App\Controllers\Empleados;

echo  $this->extend('Template/layout'); ?>
<?php echo $this->section('contenido'); ?>
<br>
<h2>Gestión de usuarios</h2>
<br>
<a href="<?php echo base_url('Usuario/crear') ?>" class="btn btn-success"> Agregar </a><br><br>

<table class="table table-striped table-bordered">
    <thead>
        <tr class="table-primary">
            <th scope="col">Cédula</th>
            <th scope="col">Nombre</th>
            <th scope="col">Apellido</th>
            <th scope="col">E-mail</th>
            <th scope="col">dirección</th>
            <th scope="col">Telefono</th>
            <th scope="col">Acciones</th>
        </tr>
    </thead>
    <tbody>

        <?php foreach ($usuarios as $emp): ?> <!--apuntador recorre internamente cada posicion -->
            <tr>
                <th scope="row"> <?php echo $emp['DOCUMENTO_USUARIO']; ?></th>
                <td> <?php echo $emp['NOMBRE_USUARIO']; ?></td>
                <td> <?php echo $emp['APELLIDO_USUARIO']; ?></td>
                <td><?php echo $emp['EMAIL_USUARIO']; ?></td>
                <td><?php echo $emp['DIRECCION_USUARIO']; ?></td>
                <td><?php echo $emp['TELEFONO_USUARIO']; ?></td>
                <td>
                    <a href="<?php echo base_url('/Usuario/editar/'.$emp['ID_USUARIO']) ?>" 
                    class="btn btn-warning"> Editar</a>
                    <a href="<?php echo base_url('/usuarios/eliminar/'.$emp['ID_USUARIO']) ?>" 
                    class="btn btn-danger"> Eliminar</a>
                </td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>
<a href="<?= base_url('/usuarios/exportarExcel'); ?>" class="btn btn-primary">Exportar Excel</a>
<a href="<?= base_url('/logout');?>" class= "btn btn-danger float-end">cerrar sesion</a>




<?php echo $this->endSection(); ?>