<?php

namespace App\Controllers;

use App\Models\FormularioAdopcionModel;
use CodeIgniter\Controller;

class FormularioAdopcion extends Controller
{
    public function index()
    {
        // Validar si el usuario está logueado y es adoptante
        if (!session()->has('usuario') || !in_array(session('perfil'), [4])) {
            return redirect()->to('/login');
        }

        return view('FormularioAdopcion');
    }

    public function guardar()
    {
        // En esta etapa, no guardamos nada en la BD
        // Simplemente mostramos el modal de éxito
        return view('formularioAdopcion', ['exito' => true]);
    }
}
