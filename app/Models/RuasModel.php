<?php

namespace App\Models;

use CodeIgniter\Model;

class RuasModel extends Model
{
    protected $table            = 'tbl_ruas';
    protected $primaryKey       = 'id';
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'initial', 'divisi', 'description'];

    public function getRuasOptions($ruas)
    {
        $builder = $this->select('*');
        $builder->where('initial !=', 'ALL');

        if ($ruas !== 'all') {
            $builder->where('id', $ruas);
        }

        $builder->orderBy('divisi', 'DESC');
        $builder->orderBy('name', 'ASC');
        return $builder->findAll();
    }

    public function getAccessibleRuas($currentUser)
    {
        // Ambil ID semua ruas yang merupakan divisi
        $ruasDivisiIds = array_column(
            $this->where('divisi', 1)->findAll(),
            'id'
        );

        // Reset builder agar query berikutnya bersih
        $this->resetQuery();

        // Jika user adalah admin
        if ($currentUser['role'] === 'admin') {
            return $this->where('initial !=', 'ALL')
                ->orderBy('divisi', 'DESC')
                ->findAll();
        }

        // Jika ruas_id user termasuk ke dalam ruasDivisiIds
        if (in_array($currentUser['ruas_id'], $ruasDivisiIds)) {
            return $this->groupStart()
                ->where('divisi', 0)
                ->orWhere('id', $currentUser['ruas_id'])
                ->groupEnd()
                ->where('initial !=', 'ALL')
                ->orderBy('divisi', 'DESC')
                ->findAll();
        }

        // Jika ruas_id user tidak termasuk ruasDivisiIds
        return $this->where('id', $currentUser['ruas_id'])
            ->where('initial !=', 'ALL')
            ->orderBy('divisi', 'DESC')
            ->findAll();
    }
}
