<?php

namespace App\Controllers;

class Donaciones extends BaseController
{
    public function index(): string
    {
        return view('Donaciones');
    }
}