<?php

namespace App\Models;

use CodeIgniter\Model;

class PolylinesModel extends Model
{
    protected $table            = 'tbl_polylines';
    protected $primaryKey       = 'id';
    protected $protectFields    = true;
    protected $allowedFields    = ['kode_polyline', 'warna', 'file'];

}
