<?php

namespace App\Models;

use CodeIgniter\Model;

class JugadoresModel extends Model
{
    protected $table = 'jugadores';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    // Cambia según tus columnas (por ejemplo: id_equipo si hay relación)
    protected $allowedFields = ['nombre', 'apellido', 'edad', 'curso', 'id_equipo'];

    protected $useTimestamps = false;
}
