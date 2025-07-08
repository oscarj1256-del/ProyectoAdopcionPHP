<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EmpleadoModel;
use App\Models\UsuarioModel;
use CodeIgniter\View\ViewDecoratorInterface;
use Config\Cache;
use DateTime;
use PhpOffice\PhpSpreadsheet\Spreadsheet; // composer require phpoffice/spreadSheet
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Usuario extends BaseController
{

    public function index()
    {
        if (!session()->has('usuario')) {
            return redirect()->to('/login');
        }
        if (session('perfil') != 1) // validar si el perfil tiene el id=1 (admin)
        {
            return redirect()->to('/login');
        }
        //para crear un objeto de model para hacer las consultas
        $model = new UsuarioModel();
        $data['usuarios'] = $model->findAll();
        return view('Usuario/index', $data);
    }

    public function crear()
    {
        return view('Usuario/crear');
    }

    public function editar($id)
    {
        $model = new UsuarioModel();
        $data = $model->find($id);
        return view('Usuario/editar', ['usuarios' => $data]);
    }


    public function guardar()
    {
        $model = new UsuarioModel();
        $model->insert($this->request->getPost());
        return redirect()->to('/usuarios');
    }

    public function actualizar($id)
    {
        $model = new UsuarioModel();
        $data = $this->request->getPost();
        unset($data['_method']); 
        $model->update($id, $data);
        return redirect()->to('/usuarios')->with('success', 'Usuario actualizado correctamente');
    }



    public function eliminar($id)
    {
        $model = new UsuarioModel();
        $model->delete($id);
        return redirect()->to('/usuarios');
    }
    // public function AdministradorRefugio()
    // {
    //     if (!session()->has('usuario') || session('perfil') != 2) {
    //         return redirect()->to('/login');
    //     }
    //     return View('paginas/secretaria');
    // }

    // public function Veterinario()
    // {
    //     if (!session()->has('usuario') || session('perfil') != 3) {
    //         return redirect()->to('/login');
    //     }
    //     return View('paginas/veterinario');
    // }

    public function exportarExcel()
    {
        $model = new UsuarioModel();
        $usuarios = $model->findAll();
        $spreadheet = new Spreadsheet();
        $sheet = $spreadheet->getActiveSheet();

        //encabezados
        $sheet->setCellValue('A1', 'CEDULA');
        $sheet->setCellValue('B1', 'Nombres');
        $sheet->setCellValue('C1', 'Apellidos');
        $sheet->setCellValue('D1', 'Correo - E');
        $sheet->setCellValue('E1', 'Dierección');
        $sheet->setCellValue('F1', 'Teléfono');

        //Cuerpo
        $fila = 2; // Control del ciclo
        foreach ($usuarios as $emp) {
            $sheet->setCellValue('A' . $fila, $emp['DOCUMENTO_USUARIO']);
            $sheet->setCellValue('B' . $fila, $emp['NOMBRE_USUARIO']);
            $sheet->setCellValue('C' . $fila, $emp['APELLIDO_USUARIO']);
            $sheet->setCellValue('D' . $fila, $emp['EMAIL_USUARIO']);
            $sheet->setCellValue('E' . $fila, $emp['DIRECCION_USUARIO']);
            $sheet->setCellValue('F' . $fila, $emp['TELEFONO_USUARIO']);
            $fila++;
        }

        //creacion y descarga del archivo excel
        $writer = new Xlsx($spreadheet);
        $filename = 'usuarios' . date('Ymd_His') . '.Xls';

        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"$filename\"");
        header('Cache-Control: max-age =0'); // limpia el cache
        $writer->save('php://output');
        exit;
    }
}
