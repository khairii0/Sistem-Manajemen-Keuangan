<?php

namespace App\Models;

use CodeIgniter\Model;

class SppModel extends Model
{
    protected $table            = 'spp';
    protected $primaryKey       = 'id_spp';
    protected $returnType       = 'array';
    protected $allowedFields    = ['tahun_ajaran', 'nominal'];

    protected $useTimestamps    = true;
}
