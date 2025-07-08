<?php

namespace App\Controllers;
use App\Models\UsuarioModel;

class Registrar extends BaseController
{
    public function index(): string
    {
        return view('Registrar');
    }
    public function guardar()
{
    $model = new UsuarioModel();

    $email = $this->request->getPost('email');
    $documento = $this->request->getPost('documento');

    // Verificar si el correo ya está registrado
    if ($model->where('EMAIL_USUARIO', $email)->first()) {
        return redirect()->back()->withInput()->with('mensaje', 'El correo ya está registrado. Intenta con otro.');
    }

    // Verificar si el número de documento ya está registrado
    if ($model->where('DOCUMENTO_USUARIO', $documento)->first()) {
        return redirect()->back()->withInput()->with('mensaje', 'El número de documento ya está registrado.');
    }

    // Si no existen duplicados, guardar el usuario
    $data = [
        'NOMBRE_USUARIO'      => $this->request->getPost('nombres'),
        'APELLIDO_USUARIO'    => $this->request->getPost('apellidos'),
        'DOCUMENTO_USUARIO'   => $documento,
        'EMAIL_USUARIO'       => $email,
        'PASSWORD_USUARIO' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        'DIRECCION_USUARIO'   => $this->request->getPost('direccion'),
        'TELEFONO_USUARIO'    => $this->request->getPost('celular'),
        'Rol_ID_ROL'          => 4, // Rol adoptante por defecto
        'Tipo_Documento_idTipo_Documento' => $this->request->getPost('tipo_documento')
    ];

    $model->insert($data);

    return redirect()->to('/login')->with('success', 'Registro exitoso. Inicia sesión.');
}

}
