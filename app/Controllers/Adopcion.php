<?php

namespace App\Controllers;


use App\Models\MascotaModel;

class Adopcion extends BaseController
{
    public function index(): string
{
    $mascotaModel = new \App\Models\MascotaModel();

    $filtros = [
        'tipo' => $this->request->getGet('tipo'),
        'raza' => $this->request->getGet('raza'),
        'orden' => $this->request->getGet('orden'),
        'search' => $this->request->getGet('buscar'),
    ];

    $data['mascotas'] = $mascotaModel->obtenerMascotas($filtros);
    return view('Adopcion', $data);
}

public function detalle($id)
{
    $mascotaModel = new \App\Models\MascotaModel();
    $mascota = $mascotaModel->obtenerMascotaDetalle($id);

    if (!$mascota) {
        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Mascota no encontrada.");
    }

    return view('detalle_mascota', ['mascota' => $mascota]);
}
public function procesarAdopcion($id)
{
    $rol = session()->get('perfil'); // 'perfil' es como lo guardas en sesión en Login.php

    if ($rol != 4) {
        return redirect()->to('/login'); // No logueado o no tiene permiso
    }

    // Más adelante aquí iría la lógica del formulario
    return redirect()->to('/pagina-construccion');
}

}
