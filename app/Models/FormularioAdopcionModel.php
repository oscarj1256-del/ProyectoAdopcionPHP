<?php

namespace App\Models;

use CodeIgniter\Model;

class FormularioAdopcionModel extends Model
{
    protected $table = 'formulario_adopcion';
    protected $primaryKey = 'ID_FORMULARIO';
    protected $allowedFields = [
        'CIUDAD',
        'LOCALIDAD',
        'BARRIO',
        'OCUPACION',
        'NUM_DE_PERSONAS_CONVIVE',
        'OBSERVACIONES',
        'Usuario_ID_USUARIO_ADOPTANTE',
        'Tipo_Vivienda_idTipo_Vivienda'
    ];
    public $timestamps = false;
}
