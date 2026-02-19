<?php

namespace App\Models;

use CodeIgniter\Model;

class EquiposModel extends Model
{
    protected $table = 'equipos';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    // Cambia los campos según tu tabla en phpMyAdmin
    protected $allowedFields = ['idEquipo', 'nombreEquipo', 'deporte'];

    protected $useTimestamps = false;
}
