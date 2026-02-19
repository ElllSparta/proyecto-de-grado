<?php

namespace App\Controllers;

use App\Models\UsuariosModel;
use CodeIgniter\Controller;

class Registro extends Controller
{
    public function index()
    {
        return view('registro');
    }

    public function guardar()
    {
        $usuarios = new UsuariosModel();

        $data = [
            'idcapitan' => null, // Auto increment
            'nombrecapitan' => $this->request->getPost('nombrecapitan'),
            'contrasena' => password_hash($this->request->getPost('contrasena'), PASSWORD_DEFAULT),
            'curso' => $this->request->getPost('curso'),
            'rol' => $this->request->getPost('rol'),
        ];

        $usuarios->insert($data);

        return redirect()->to('/inicioseccion')->with('mensaje', 'Registro exitoso');
    }
}
