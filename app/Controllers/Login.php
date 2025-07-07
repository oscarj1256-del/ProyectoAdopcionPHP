<?php

namespace App\Controllers;

use App\Models\UsuarioModel;

class Login  extends BaseController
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
        $datosUsuario = $model->verificarUsuario($usuario, $password);
        if ($datosUsuario) {
            //GUADAR DATOS DE SESIÓN
            session()->set('usuario', $datosUsuario['EMAIL_USUARIO']);
            session()->set('perfil', $datosUsuario['Rol_ID_ROL']);

            //REDIRECCION A LAS PAGINAS POR FERPIL
            switch($datosUsuario['Rol_ID_ROL'])
            {
                case 1: 
                    return redirect()->to('/usuarios');// se redirecciona a la ruta: /empleados
                case 2: 
                    return redirect()->to('/pagina-construccion');
                case 3: 
                    return redirect()->to('/pagina-construccion');
                case 4: 
                    return redirect()->to('/adopcion');
                case 5: 
                    return redirect()->to('/afiliados');
                
                default:
                    return redirect()->to('login');
            }
        }else
        {
            return redirect()->back()->with('mensaje', 'Usuario o Contraseña incorrecta');
        }
    }

    public function salir() 
    {
        session()-> destroy(); 
        return redirect()->to('login');  
    }
}

