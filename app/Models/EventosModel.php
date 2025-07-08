<?php 
namespace App\Models;

use CodeIgniter\Model;

class EventosModel extends Model
{
    protected $table = 'evento';
    protected $primaryKey = 'ID_EVENTO';
    protected $allowedFields = ['ID_EVENTO','NOMBRE_EVENTO','FECHA_EVENTO','DIRECCION_EVENTO','DESCRIPCION_EVENTO','IMAGEN','Usuario_ID_USUARIO_ADMIN_REFUGIO'];
    public $timestamps = false;

    public function mostrarEvento(){
    return $this->findAll();
}
}
?>