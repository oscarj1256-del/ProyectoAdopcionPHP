<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table = 'usuario';
    protected $primaryKey = 'ID_USUARIO';
    protected $allowedFields = [
        'ID_USUARIO',
        'NOMBRE_USUARIO',
        'APELLIDO_USUARIO',
        'DOCUMENTO_USUARIO',
        'EMAIL_USUARIO',
        'PASSWORD_USUARIO',
        'DIRECCION_USUARIO',
        'TELEFONO_USUARIO',
        'Rol_ID_ROL'
    ];
    public $timestamps = false;

    public function verificarUsuario($usuario)
    {
        return $this
            ->where('EMAIL_USUARIO', trim($usuario))
            ->first();
    }
}
