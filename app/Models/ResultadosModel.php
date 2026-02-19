<?php

namespace App\Models;

use CodeIgniter\Model;

class ResultadosModel extends Model
{
    protected $table = 'Resultados';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    // Cambia según tus columnas (por ejemplo: id_equipo si hay relación)
    protected $allowedFields = ['idresultado', 'idequipo', 'idpartido', 'puntos'];

    protected $useTimestamps = false;
}