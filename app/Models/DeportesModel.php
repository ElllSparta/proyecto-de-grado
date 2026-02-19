<?php

namespace App\Models;

use CodeIgniter\Model;

class DeportesModel extends Model
{
    protected $table = 'deportes';
    protected $primaryKey = 'id';

    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

   
    protected $allowedFields = ['iddeporte', 'nombredeporte'];

    protected $useTimestamps = false;
}
