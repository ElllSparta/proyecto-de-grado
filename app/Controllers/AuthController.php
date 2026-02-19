<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\UsuariosModel;

class AuthController extends Controller
{
    public function registro()
    {
        return view('registro');
    }

    public function loginForm()
    {
        // Mostrar el formulario de inicio de sesión (evitar redirección que causa bucle)
        return view('inicioseccion');
    }

    public function registrar()
    {
        $usuarios = new UsuariosModel();

        // Use the field names actually used in the DB and forms
        $nombrecapitan = $this->request->getPost('nombrecapitan');
        $contrasena = $this->request->getPost('contrasena');
        $rol = $this->request->getPost('rol');
        $curso = $this->request->getPost('curso');

        // Verificar si ya existe el usuario (por nombre de capitán)
        $existe = $usuarios->where('nombrecapitan', $nombrecapitan)->first();

        if ($existe) {
            return redirect()->to('/inicioseccion')->with('error', '❌ Usuario ya registrado');
        }

        // Guardar sin encriptar la contraseña (texto plano)
        $usuarios->insert([
            'nombrecapitan' => $nombrecapitan,
            'contrasena' => $contrasena,
            'rol' => $rol,
            'curso' => $curso
        ]);

        return redirect()->to('/inicioseccion')->with('success', 'Registro exitoso');
    }

    public function login()
    {
        $usuarios = new UsuariosModel();

        $nombrecapitan = $this->request->getPost('nombrecapitan');
        $contrasena = $this->request->getPost('contrasena');

        $usuario = $usuarios->where('nombrecapitan', $nombrecapitan)->first();

        // Comprobación directa (sin password_hash)
        if (!$usuario || $contrasena !== ($usuario['contrasena'] ?? $usuario['contraseña'] ?? null)) {
            return redirect()->back()->with('error', 'Usuario o contraseña incorrectos');
        }

        // Guardar sesión (use el nombre del capitán en la sesión)
        session()->set([
            'usuario_id' => $usuario[$usuarios->primaryKey] ?? $usuario['id'] ?? null,
            'nombre' => $usuario['nombrecapitan'],
            'rol' => $usuario['rol'] ?? 'estudiante',
            'nombrecapitan' => $usuario['nombrecapitan'],
            'logueado' => true
        ]);

        // Redirigir a la vista principal (planillas)
        return redirect()->to('/planillas');
    }

    // Login usado por AJAX desde la vista `interfaz` - devuelve JSON
    public function loginAjax()
    {
        $usuarios = new UsuariosModel();
        $nombrecapitan = $this->request->getPost('nombrecapitan');
        $contrasena = $this->request->getPost('contrasena');
        $usuario = $usuarios->where('nombrecapitan', $nombrecapitan)->first();
        if (!$usuario || $contrasena !== ($usuario['contrasena'] ?? $usuario['contraseña'] ?? null)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Usuario o contraseña incorrectos']);
        }

        // set session
        session()->set([
            'usuario_id' => $usuario[$usuarios->primaryKey] ?? $usuario['id'] ?? null,
            'nombre' => $usuario['nombrecapitan'],
            'rol' => $usuario['rol'] ?? 'estudiante',
            'nombrecapitan' => $usuario['nombrecapitan'],
            'logueado' => true
        ]);

        return $this->response->setJSON(['success' => true, 'username' => $usuario['nombrecapitan'], 'role' => $usuario['rol'] ?? 'estudiante']);
    }

    // Devuelve el usuario actual en sesión (JSON) para la vista
    public function whoami()
    {
        if (!session()->get('logueado')) {
            return $this->response->setJSON(['logged' => false]);
        }
        return $this->response->setJSON(['logged' => true, 'username' => session()->get('nombre') ?? session()->get('nombrecapitan'), 'role' => session()->get('rol')]);
    }

    // Logout via AJAX
    public function logoutAjax()
    {
        session()->destroy();
        return $this->response->setJSON(['success' => true]);
    }

    // Simple health check for AJAX connectivity
    public function ping()
    {
        return $this->response->setJSON(['ok' => true, 'time' => date('c')]);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/inicioseccion');
    }
}
