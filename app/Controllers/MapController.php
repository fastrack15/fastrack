<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DataRuasModel;
use App\Models\KontrakModel;
use App\Models\MarkerModel;
use App\Models\NamaRuasModel;
use App\Models\PolylinesModel;
use App\Models\SeksiModel;

class MapController extends BaseController
{
    protected $namaRuasModel;
    protected $dataRuasModel;
    protected $kontrakModel;
    protected $seksiModel;
    protected $markerModel;
    protected $polylineModel;

    public function __construct()
    {
        $this->namaRuasModel = new NamaRuasModel();
        $this->dataRuasModel = new DataRuasModel();
        $this->seksiModel = new SeksiModel();
        $this->kontrakModel = new KontrakModel();
        $this->markerModel = new MarkerModel();
        $this->polylineModel = new PolylinesModel();
    }

    public function index()
    {
        // JTTS
        $ruasJTTS = $this->namaRuasModel->findAll();
        $panjangJTTS = $this->dataRuasModel->selectSum('panjang')->first()['panjang'];
        $panjangJTTS = round($panjangJTTS, 0);
        $dataRuasWithNames = $this->dataRuasModel->getDataWithNamaRuas();
        $kodeRuasJTTS = array_column($ruasJTTS, 'kode_ruas');
        $totalJTTS = countUniqueNumericRuas($kodeRuasJTTS);

        // JTTK
        $ruasJTTK = $this->dataRuasModel->select('kode_ruas')->where('status !=', 'belum konstruksi')->findAll();
        $ruasJTTK = array_column($ruasJTTK, 'kode_ruas');
        $totalJTTK = countUniqueNumericRuas($ruasJTTK);
        $panjangJTTK = $this->dataRuasModel->selectSum('panjang')->where('status !=', 'belum konstruksi')->first()['panjang'];
        $panjangJTTK = round($panjangJTTK, 0);
        $dataRuasJTTK = $this->dataRuasModel->where('status !=', 'belum konstruksi')->getDataWithNamaRuas();

        // JTTB
        $ruasJTTB = $this->dataRuasModel->select('kode_ruas')->where('status !=', 'belum konstruksi')->findAll();
        $ruasJTTB = array_column($ruasJTTB, 'kode_ruas');
        $totalJTTB = countUniqueNumericRuas($ruasJTTB);
        $panjangJTTB = $this->dataRuasModel->selectSum('km_terbangun')->where('status !=', 'belum konstruksi')->first()['km_terbangun'];
        $panjangJTTB = round($panjangJTTB, 0);
        $dataRuasJTTB = $this->dataRuasModel->getRuasJTTB();
        // dd($dataRuasJTTB);

        // JTO
        $ruasJTO = $this->seksiModel->select('kode_ruas')->where('status_seksi', 'operasi')->findAll();
        $ruasJTO = array_column($ruasJTO, 'kode_ruas');
        $panjangJTO = $this->seksiModel->selectSum('panjang_seksi')->where('status_seksi', 'operasi')->first()['panjang_seksi'];
        $panjangJTO = round($panjangJTO, 0);
        $totalJTO = countUniqueNumericRuas($ruasJTO);
        $dataRuasJTO = $this->seksiModel->getRuasJTO();

        // JTSK
        $panjangJTSK = $panjangJTTK - $panjangJTO;
        $ruasJTSK = $this->seksiModel->select('kode_ruas')->where('status_seksi', 'konstruksi')->findAll();
        $ruasJSTK = array_column($ruasJTSK, 'kode_ruas');
        $totalJTSK = countUniqueNumericRuas($ruasJSTK);
        $dataRuasJTSK = $this->kontrakModel->getJTSK();
        // dd($dataRuasJTSK);

        $data = [
            'total_JTTS' => $totalJTTS,
            'panjang_JTTS' => $panjangJTTS,
            'data_ruas_JTTS' => $dataRuasWithNames,
            'total_JTTK' => $totalJTTK,
            'panjang_JTTK' => $panjangJTTK,
            'data_ruas_JTTK' => $dataRuasJTTK,
            'total_JTTB' => $totalJTTB,
            'panjang_JTTB' => $panjangJTTB,
            'total_JTO' => $totalJTO,
            'panjang_JTO' => $panjangJTO,
            'panjang_JTSK' => $panjangJTSK,
            'total_JTSK' => $totalJTSK,
            'data_ruas_JTTB' => $dataRuasJTTB,
            'data_ruas_JTO' => $dataRuasJTO,
            'data_ruas_JTSK' => $dataRuasJTSK
        ];
        return view('map', $data);
    }

    public function detail($kodeRuas)
    {
        $dataRuasPopUp = $this->dataRuasModel->where('kode_ruas', $kodeRuas)->first();
        $dataSeksiPopUp = $this->seksiModel->where('kode_ruas',$kodeRuas)->findAll();

        return $this->response->setJSON([
            'ruas' => $dataRuasPopUp,
            'seksi' => $dataSeksiPopUp
        ]);
    }

    public function data()
    {
        $markers = $this->markerModel->findAll();
        $polylines = $this->polylineModel->findAll();

        return $this->response->setJSON([
            'markers' => $markers,
            'polylines' => $polylines
        ]);
    }

    public function admin()
    {
        $polylines = $this->polylineModel->findAll();
        $markers = $this->markerModel->findAll();
        $ruas = $this->namaRuasModel->findAll();

        $data = [
            'polylines' => $polylines,
            'markers' => $markers,
            'ruas' => $ruas
        ];

        return view('admin-map/index', $data);
    }

    public function addPolyline() {
        $getData = $this->request->getPost();
        $file = $this->request->getFile('file');

        dd([$getData, $file]);
    }
}
