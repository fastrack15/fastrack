<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table            = 'tbl_user';
    protected $primaryKey       = 'id';
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'username', 'password', 'role', 'email', 'phone_number', 'ruas_id'];

    public function getUserWithRuas()
    {
        return $this->select('tbl_user.*, tbl_ruas.name as ruas_name, tbl_ruas.initial as ruas_initial')
            ->join('tbl_ruas', 'tbl_user.ruas_id = tbl_ruas.id', 'left')
            ->findAll();
    }
}
