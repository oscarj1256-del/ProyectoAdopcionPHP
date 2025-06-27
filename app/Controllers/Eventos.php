<?php

namespace App\Controllers;

class Eventos extends BaseController
{
    public function index(): string
    {
        return view('eventos');
    }
}