<?php

namespace App\Models;

use CodeIgniter\Model;

class MarkerModel extends Model
{
    protected $table            = 'tbl_markers';
    protected $primaryKey       = 'id';
    protected $protectFields    = true;
    protected $allowedFields    = ['title', 'sta', 'latitude', 'longitude', 'stream'];
}
