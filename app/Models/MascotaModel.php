<?php

namespace App\Models;

use CodeIgniter\Model;

class MascotaModel extends Model
{
    protected $table            = 'mascota';
    protected $primaryKey       = 'ID_MASCOTA';
    protected $allowedFields    = [
        'NOMBRE_MASCOTA',
        'RAZA_MASCOTA',
        'EDAD_MASCOTA',
        'DESCRIPCION',
        'Usuario_ID_USUARIO_ADMIN_REFUGIO',
        'Evaluacion_medica_ID_EVALUACION',
        'Solicitud_Adopcion_ID_SOLICITUD_ADOPCION',
        'Especie_Mascota_ID_Especie_Mascota',
        'Tamaño_Mascota_ID_Tamaño_Mascota',
        'Estado_Mascota_ID_Estado_Mascota',
        'URL_IMAGEN_MASCOTA' // Asegúrate de que esta columna exista en tu tabla
    ];

    public function obtenerMascotas($filtros = [])
    {
        $builder = $this->db->table('mascota m')
            ->select('
            m.ID_MASCOTA,
            m.NOMBRE_MASCOTA,
            m.EDAD_MASCOTA,
            m.RAZA_MASCOTA,
            m.DESCRIPCION,
            m.URL_IMAGEN_MASCOTA,
            e.Especie
        ')
            ->join('especie_mascota e', 'e.ID_Especie_Mascota = m.Especie_Mascota_ID_Especie_Mascota');

        if (!empty($filtros['tipo'])) {
            $builder->where('e.Especie', $filtros['tipo']);
        }

        if (!empty($filtros['raza'])) {
            $builder->where('m.RAZA_MASCOTA', $filtros['raza']);
        }

        if (!empty($filtros['search'])) {
            $builder->groupStart()
                ->like('m.NOMBRE_MASCOTA', $filtros['search'])
                ->orLike('m.EDAD_MASCOTA', $filtros['search'])
                ->groupEnd();
        }

        if (!empty($filtros['orden'])) {
            if ($filtros['orden'] === 'az') {
                $builder->orderBy('m.NOMBRE_MASCOTA', 'ASC');
            } elseif ($filtros['orden'] === 'za') {
                $builder->orderBy('m.NOMBRE_MASCOTA', 'DESC');
            }
        }

        return $builder->get()->getResultArray();
    }

    public function obtenerMascotaDetalle($id)
{
    return $this->db->table('mascota m')
        ->select('
            m.ID_MASCOTA,
            m.NOMBRE_MASCOTA,
            m.EDAD_MASCOTA,
            m.RAZA_MASCOTA,
            m.DESCRIPCION as descripcion_mascota,
            m.URL_IMAGEN_MASCOTA,
            e.Especie,
            h.DESCRIPCION as historia_medica,
            h.RECOMENDACIONES
        ')
        ->join('especie_mascota e', 'e.ID_Especie_Mascota = m.Especie_Mascota_ID_Especie_Mascota')
        ->join('evaluacion_medica ev', 'ev.ID_EVALUACION = m.Evaluacion_medica_ID_EVALUACION')
        ->join('historia_medica h', 'h.ID_HISTORIA_MEDICA = ev.Historia_Medica_ID_HISTORIA_MEDICA')
        ->where('m.ID_MASCOTA', $id)
        ->get()
        ->getRowArray();
}

}
