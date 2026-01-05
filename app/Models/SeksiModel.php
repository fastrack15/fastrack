<?php

namespace App\Models;

use CodeIgniter\Model;

class SeksiModel extends Model
{
    protected $table            = 'tbl_seksi_ruas';
    protected $primaryKey       = 'id';
    protected $protectFields    = true;
    protected $allowedFields    = ['kode_ruas', 'seksi', 'panjang_seksi', 'pho', 'fho', 'slfo', 'status_seksi', 'gate_aktif', 'kepmen_operasi', 'leger_jalan', 'created_at_seksi'];

    public function getRuasJTO()
    {
        return $this->select(
            'tbl_seksi_ruas.*,
             r.nama_ruas',
        )
            ->join(
                'tbl_nama_ruas r',
                'r.kode_ruas = tbl_seksi_ruas.kode_ruas',
                'left'
            )
            ->where('tbl_seksi_ruas.status_seksi !=', 'konstruksi')
            ->findAll();
    }
}
