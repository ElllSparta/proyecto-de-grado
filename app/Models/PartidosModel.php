<?php

namespace App\Models;

use CodeIgniter\Model;

class PartidosModel extends Model
{
    protected $table = 'Partidos';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    // Cambia según tus columnas (por ejemplo: id_equipo si hay relación)
    protected $allowedFields = ['idEquipo', 'nombreEquipo', 'deporte', 'idcapitan', 'curso'];

    protected $useTimestamps = false;
}