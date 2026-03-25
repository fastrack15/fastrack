<?php

namespace App\Models;

use CodeIgniter\Model;

class NamaRuasModel extends Model
{
    protected $table            = 'tbl_nama_ruas';
    protected $primaryKey       = 'id';
    protected $protectFields    = true;
    protected $allowedFields    = ['kode_ruas', 'nama_ruas'];
}
