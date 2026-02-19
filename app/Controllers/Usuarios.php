<?php

namespace App\Controllers;

use App\Models\UsuariosModel;
use CodeIgniter\Controller;

class Usuarios extends Controller
{
    public function guardar()
    {
        $usuarioModel = new UsuariosModel();

        // Recibe los datos del formulario
        $data = [
            'idcapitan' => $this->request->getPost('idcapitan'),
            'nombrecapitan' => $this->request->getPost('nombrecapitan'),
            'rol' => $this->request->getPost('rol'),
            'contrasena' => $this->request->getPost('contrasena'),
            'curso' => $this->request->getPost('curso')
        ];

        // Inserta en la base de datos
        $usuarioModel->insert($data);

        // Redirige al login (inicioseccion)
        return redirect()->to('/inicioseccion');
    }
}
