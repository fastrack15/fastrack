<?php

namespace App\Models;

use CodeIgniter\Model;

class HardcopyModel extends Model
{
    protected $table            = 'tbl_hardcopy';
    protected $primaryKey       = 'id';
    protected $protectFields    = true;
    protected $allowedFields    = ['name'];
}
