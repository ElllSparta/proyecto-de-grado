<?php

namespace App\Controllers;

use App\Models\UsuariosModel;
use CodeIgniter\Controller;

class Planillas extends Controller
{
    public function index()
    {
        if (!session()->get('logueado')) {
            return view('inicioseccion'); // muestra formulario de login
        }

    return view('interfaz'); // muestra panel principal (archivo renombrado a interfaz.php)
    }

    public function verificar()
    {
        $usuarioModel = new UsuariosModel();

        $nombre = $this->request->getPost('nombrecapitan');
        $contrasena = $this->request->getPost('contrasena');

        // Buscar el usuario
        $usuario = $usuarioModel->where('nombrecapitan', $nombre)->first();

    // Si existe y la contraseña es igual (no encriptada, como pediste)
    // Use the ASCII field name `contrasena` (fallback to `contraseña` if DB still has it)
    $stored = $usuario['contrasena'] ?? $usuario['contraseña'] ?? null;
    if ($usuario && $stored === $contrasena) {
            session()->set([
                'idcapitan' => $usuario['idcapitan'],
                'nombrecapitan' => $usuario['nombrecapitan'],
                'rol' => $usuario['rol'],
                'logueado' => true
            ]);

            return redirect()->to('/planillas');
        } else {
            return redirect()->back()->with('error', 'Usuario o contraseña incorrectos');
        }
    }

    public function salir()
    {
        session()->destroy();
        return redirect()->to('/planillas');
    }
}

