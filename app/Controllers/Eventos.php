<?php

namespace App\Controllers;

use App\Models\EventosModel;

class Eventos extends BaseController
{

    protected $evento;

    public function __construct()
    {
        $this->evento = new EventosModel();
    }

    public function index(): string
    {
        $data['evento'] = $this->evento->mostrarEvento();
        return view('eventos', $data);
    }
}