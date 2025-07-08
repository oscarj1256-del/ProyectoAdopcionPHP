<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Login extends BaseController
{
    public function index()
    {
        return view('login');
    }

    public function acceder()
    {
        $usuario = $this->request->getPost('usuario');
        $password = $this->request->getPost('password');

        $model = new UsuarioModel();
        $datosUsuario = $model->verificarUsuario($usuario); // ya no se pasa password

        // Verificamos que exista y la contraseña sea válida
        if ($datosUsuario && password_verify($password, $datosUsuario['PASSWORD_USUARIO'])) {
            // GUARDAR DATOS DE SESIÓN
            session()->set('usuario', $datosUsuario['EMAIL_USUARIO']);
            session()->set('perfil', $datosUsuario['Rol_ID_ROL']);

            // REDIRECCIÓN SEGÚN PERFIL
            switch ($datosUsuario['Rol_ID_ROL']) {
                case 1:
                    return redirect()->to('/usuarios');
                case 2:
                case 3:
                    return redirect()->to('/pagina-construccion');
                case 4:
                    return redirect()->to('/adopcion');
                case 5:
                    return redirect()->to('/afiliados');
                default:
                    return redirect()->to('login');
            }
        } else {
            return redirect()->back()->with('mensaje', 'Usuario o Contraseña incorrecta');
        }
    }

    public function salir()
    {
        session()->destroy();
        return redirect()->to('login');
    }
}
