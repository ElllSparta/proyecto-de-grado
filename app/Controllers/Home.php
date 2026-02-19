<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function creacion(): string
    {
        return view('creacion');
    }

    public function inicio(): string
    {
      return view('inicio');
    }

    public function planillas(): string
    {
      return view('interfaz');
    }

    public function inicioseccion(): string
    {
      return view('inicioseccion');
    }

    public function registro(): string
    {
      return view('registro');
    }

    /**
     * Muestra la interfaz principal (panel)
     */
    public function interfaz(): string
    {
      return view('interfaz');
    }

}

