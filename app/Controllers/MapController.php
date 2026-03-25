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
        $dataSeksiPopUp = $this->seksiModel->where('kode_ruas', $kodeRuas)->findAll();
        $dataKontrakPopUp = $this->kontrakModel->where('kode_ruas', $kodeRuas)->orderBy('created_at_kontrak', 'ASC')->findAll();
        $dataProgress = $this->dataRuasModel->select(['progres_lahan', 'progres_konstruksi'])->where('kode_ruas', $kodeRuas)->first();

        return $this->response->setJSON([
            'ruas' => $dataRuasPopUp,
            'seksi' => $dataSeksiPopUp,
            'kontrak' => $dataKontrakPopUp,
            'progress' => $dataProgress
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

    public function addPolyline()
    {
        $getData = $this->request->getPost();
        $file = $this->request->getFile('file');
        $originalName = $file->getName();

        $file->move('data', $originalName);

        $upload = $this->polylineModel->save([
            'kode_polyline' => $getData['nama_ruas'],
            'warna' => $getData['warna'],
            'file' => $originalName
        ]);

        if (!$upload) {
            return redirect()->back()->with('error', 'Gagal mengunggah polyline.');
        }

        return redirect()->to('beranda/map/admin')->with('success-polyline', 'Polyline berhasil diunggah.');
    }

    public function deletePolyline($id)
    {
        $polyline = $this->polylineModel->find($id);

        if (!$polyline) {
            return redirect()->back()->with('error', 'Polyline tidak ditemukan.');
        }

        // Hapus file polyline dari server
        $filePath = 'data/' . $polyline['file'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        // Hapus data polyline dari database
        $this->polylineModel->delete($id);

        return redirect()->to('beranda/map/admin')->with('success-polyline', 'Polyline berhasil dihapus.');
    }

    public function updatePolyline($id)
    {
        $polyline = $this->polylineModel->find($id);

        if (!$polyline) {
            return redirect()->back()->with('error', 'Polyline tidak ditemukan.');
        }

        $getData = $this->request->getPost();

        // Update data polyline di database
        $this->polylineModel->update($id, [
            'kode_polyline' => $getData['nama_ruas'],
            'warna' => $getData['warna'],
        ]);

        return redirect()->to('beranda/map/admin')->with('success-polyline', 'Polyline berhasil diperbarui.');
    }

    public function addMarker()
    {
        $getData = $this->request->getPost();

        $longlat = $getData['longlat'];
        $longlat = explode(',', $longlat);
        $latitude = $longlat[0];
        $longitude = $longlat[1];

        $upload = $this->markerModel->save([
            'title' => $getData['title'],
            'sta' => $getData['sta'],
            'latitude' => $latitude,
            'longitude' => $longitude,
            'stream' => $getData['stream']
        ]);

        if (!$upload) {
            return redirect()->back()->with('error', 'Gagal menambahkan marker.');
        }

        return redirect()->to('beranda/map/admin')->with('success-marker', 'Marker berhasil ditambahkan.');
    }

    public function deleteMarker($id)
    {
        $marker = $this->markerModel->find($id);

        if (!$marker) {
            return redirect()->back()->with('error', 'Marker tidak ditemukan.');
        }

        // Hapus data marker dari database
        $this->markerModel->delete($id);

        return redirect()->to('beranda/map/admin')->with('success-marker', 'Marker berhasil dihapus.');
    }

    public function updateMarker($id)
    {
        $marker = $this->markerModel->find($id);

        if (!$marker) {
            return redirect()->back()->with('error', 'Marker tidak ditemukan.');
        }

        $getData = $this->request->getPost();

        $longlat = $getData['longlat'];
        $longlat = explode(',', $longlat);
        $latitude = $longlat[0];
        $longitude = $longlat[1];

        // Update data marker di database
        $this->markerModel->update($id, [
            'title' => $getData['title'],
            'sta' => $getData['sta'],
            'latitude' => $latitude,
            'longitude' => $longitude,
            'stream' => $getData['stream']
        ]);

        return redirect()->to('beranda/map/admin')->with('success-marker', 'Marker berhasil diperbarui.');
    }
}
