<?php

namespace App\Models;

use CodeIgniter\Model;

class KontrakModel extends Model
{
    protected $table            = 'tbl_kontrak_ruas';
    protected $primaryKey       = 'id';
    protected $protectFields    = true;
    protected $allowedFields    = ['kode_ruas', 'paket_kontrak', 'kontraktor', 'konsultan_rta', 'supervisi', 'nilai_kontrak', 'mulai_konstruksi_kontrak', 'jangka_waktu', 'berakhir_kontrak', 'progres_lahan_kontrak', 'progres_konstruksi_kontrak', 'created_at_kontrak'];

    public function getJTSK()
    {
        return $this->select('tbl_kontrak_ruas.*, tbl_nama_ruas.nama_ruas')
            ->join(
                'tbl_nama_ruas',
                'tbl_nama_ruas.kode_ruas = tbl_kontrak_ruas.kode_ruas',
                'left'
            )
            ->findAll();
    }
}
