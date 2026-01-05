<?php

namespace App\Models;

use CodeIgniter\Model;

class DataRuasModel extends Model
{
    protected $table            = 'tbl_data_ruas';
    protected $primaryKey       = 'id';
    protected $protectFields    = true;
    protected $allowedFields    = ['kode_ruas', 'panjang', 'nilai_investasi', 'ekuitas', 'pinjaman', 'firr', 'eirr', 'no_ppjt',         'tanggal_ppjt', 'amandemen', 'tanggal_amandemen', 'tipe_investasi', 'spmk', 'konsesi', 'status', 'realisasi_investasi', 'alokasi_pmn', 'penyerapan_pmn', 'mulai_konstruksi', 'akhir_konstruksi', 'progres_lahan', 'progres_konstruksi', 'km_terbangun', 'date_created', 'kecepatan_rencana', 'jenis_perkerasan', 'simpang_susun', 'junction', 'gerbang_tol', 'tip', 'grade', 'underbridge', 'underpass', 'overpass', 'jpo', 'box_underpass', 'box_culvert', 'csp'];


    public function getDataWithNamaRuas()
    {
        return $this->select('tbl_data_ruas.*, tbl_nama_ruas.nama_ruas')
            ->join('tbl_nama_ruas', 'tbl_nama_ruas.kode_ruas = tbl_data_ruas.kode_ruas')
            ->findAll();
    }


    public function getRuasJTTB()
    {
        $subQuery = '(SELECT 
                    kode_ruas, 
                    MAX(created_at_seksi) AS max_created
                  FROM tbl_seksi_ruas
                  GROUP BY kode_ruas) latest';

        return $this->select(
            'tbl_data_ruas.*,
             k.pho,
             r.nama_ruas',
        )
            ->join($subQuery, 'latest.kode_ruas = tbl_data_ruas.kode_ruas', 'left')
            ->join(
                'tbl_seksi_ruas k',
                'k.kode_ruas = latest.kode_ruas 
             AND k.created_at_seksi = latest.max_created',
                'left'
            )
            ->join('tbl_nama_ruas r', 'r.kode_ruas = tbl_data_ruas.kode_ruas', 'left')
            ->groupStart()
            ->where('tbl_data_ruas.km_terbangun !=', '-')
            ->Where('tbl_data_ruas.status !=', 'belum konstruksi')
            ->Where('tbl_data_ruas.km_terbangun !=', null)
            ->groupEnd()
            ->findAll();
    }

    // public function getRuasWithLatestKontrak()
    // {
    //     $subQuery = '(SELECT 
    //                 kode_ruas, 
    //                 MAX(created_at_kontrak) AS max_created
    //               FROM tbl_kontrak_ruas
    //               GROUP BY kode_ruas) latest';

    //     return $this->select(
    //         'tbl_data_ruas.*,
    //          k.mulai_konstruksi_kontrak,
    //          k.berakhir_kontrak'
    //     )
    //         ->join($subQuery, 'latest.kode_ruas = tbl_data_ruas.kode_ruas', 'left')
    //         ->join(
    //             'tbl_kontrak_ruas k',
    //             'k.kode_ruas = latest.kode_ruas 
    //          AND k.created_at_kontrak = latest.max_created',
    //             'left'
    //         )
    //         ->findAll();
    // }
}
