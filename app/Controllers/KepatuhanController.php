<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\CriteriaModel;
use App\Models\DocumentModel;
use PhpOffice\PhpSpreadsheet\Calculation\Statistical\Distributions\F;

class KepatuhanController extends BaseController
{
    protected $categoryModel;
    protected $criteriaModel;
    protected $documentModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
        $this->criteriaModel = new CriteriaModel();
        $this->documentModel = new DocumentModel();
    }

    public function index()
    {
        // 1. AMBIL CRITERIA DARI DATABASE
        // $filterCriteria = $this->criteriaModel->select('id')->where('category_id', 53)->whereNotIn('id', [190, 191])->findAll();

        // 2. EXTRACT ID SAJA
        // $arrayFilter = array_column($filterCriteria, 'id');

        $criterias = $this->criteriaModel->select(['id', 'name', 'category_id'])->where('category_id', 53)->whereIn('id', [141, 164, 165, 166, 167, 168, 169, 170, 171, 172, 173, 174, 175, 176, 177, 178, 179, 180, 181, 182, 183, 184, 185, 186, 187, 188, 189, 291, 321, 324, 253, 255])->findAll();

        // 3. ARRAY MANUAL FREKUENSI (INI YANG KAMU MAU)
        $frequencyMap = [
            141 => 'semester',
            164 => 'harian',
            165 => 'mingguan',
            166 => 'mingguan',
            167 => 'bulanan',
            168 => 'bulanan',
            169 => 'bulanan',
            170 => 'mingguan',
            171 => 'mingguan',
            172 => 'bulanan',
            173 => 'bulanan',
            174 => 'mingguan',
            175 => 'mingguan',
            176 => 'mingguan',
            177 => 'bulanan',
            178 => 'bulanan',
            179 => 'bulanan',
            180 => 'bulanan',
            181 => 'bulanan',
            182 => 'bulanan',
            183 => 'mingguan',
            184 => 'mingguan',
            185 => 'mingguan',
            186 => 'mingguan',
            187 => 'mingguan',
            188 => 'bulanan',
            189 => 'bulanan',
            291 => 'bulanan',
            321 => 'bulanan',
            324 => 'bulanan',
            253 => 'bulanan',
            255 => 'bulanan',
        ];

        // 4. Gabungkan frekuensi ke criteria
        foreach ($criterias as &$criteria) {
            $criteria['frequency'] = $frequencyMap[$criteria['id']] ?? null;
            $criteria['cutoff_label'] = $criteria['frequency']
                ? getcutofflabel($criteria['frequency'])
                : '-';
        }
        unset($criteria); // best practice

        // 5. SORTING CRITERIA BERDASARKAN FREKUENSI
        $frequencyOrder = [
            'harian' => 1,
            'mingguan' => 2,
            'dua mingguan' => 3,
            'bulanan' => 4,
            'semester' => 5,
        ];

        usort($criterias, function ($a, $b) use ($frequencyOrder) {
            $orderA = $frequencyOrder[$a['frequency']] ?? 99;
            $orderB = $frequencyOrder[$b['frequency']] ?? 99;

            return $orderA <=> $orderB;
        });

        // RUAS YANG DITAMPILKAN (STATIC SESUAI VIEW)
        $ruasList = [
            'Betjam1A' => 28,
            'Betjam1B' => 28,
            'Betjam2A' => 28,
            'Betjam2B' => 28,
            'Paltung12' => 29,
            'Paltung3' => 29,
            'Palstruk' => 29,
            'LingkarPKU' => 24,
            'Sicipa' => 15,
            // 'Sibanceh' => 11
        ];

        // TRACKING RESULT
        $tracking = [];
        $ruasTotal = [];
        $ruasPatuh = [];

        foreach ($ruasList as $ruasName => $ruasId) {
            $ruasTotal[$ruasName] = 0;
            $ruasPatuh[$ruasName] = 0;
        }

        foreach ($criterias as $criteria) {

            if (empty($criteria['frequency'])) {
                continue;
            }

            [$start, $end] = getcutoffrange($criteria['frequency']);

            foreach ($ruasList as $ruasName => $ruasId) {

                $ruasTotal[$ruasName]++;

                $ruas = strtolower($ruasName);

                // 1️⃣ Cek dokumen dalam range cutoff (patuh)
                $docInRange = $this->documentModel
                    ->select('id, document_code, filename')
                    ->where('ruas_id', $ruasId)
                    ->where('criteria_id', $criteria['id'])
                    ->like('tags', $ruas)
                    ->where('document_date >=', $start)
                    ->where('document_date <=', $end)
                    ->where('is_deleted', 0)
                    ->orderBy('document_date', 'DESC')
                    ->first();

                if ($docInRange) {

                    $tracking[$criteria['id']][$ruasName] = [
                        'data' => $docInRange,
                        'status' => 'patuh'
                    ];

                    $ruasPatuh[$ruasName]++;
                } else {

                    // 2️⃣ Ambil dokumen terakhir walaupun di luar range
                    $lastDoc = $this->documentModel
                        ->select('id, document_code, filename')
                        ->where('ruas_id', $ruasId)
                        ->where('criteria_id', $criteria['id'])
                        ->like('tags', $ruas)
                        ->where('is_deleted', 0)
                        ->orderBy('document_date', 'DESC')
                        ->first();

                    if ($lastDoc) {
                        $tracking[$criteria['id']][$ruasName] = [
                            'data' => $lastDoc,
                            'status' => 'tidak_patuh'
                        ];
                    } else {
                        $tracking[$criteria['id']][$ruasName] = null;
                    }
                }
            }
        }

        // // inisialisasi
        // foreach ($ruasList as $ruasName => $ruasId) {
        //     $ruasTotal[$ruasName] = 0;
        //     $ruasPatuh[$ruasName] = 0;
        // }

        // // hitung
        // foreach ($criterias as $criteria) {

        //     if (empty($criteria['frequency'])) {
        //         continue;
        //     }

        //     [$start, $end] = getcutoffrange($criteria['frequency']);

        //     foreach ($ruasList as $ruasName => $ruasId) {

        //         $ruasTotal[$ruasName]++;

        //         $ruas = strtolower(str_replace(' ', '', $ruasName));

        //         $doc = $this->documentModel
        //             ->select('id, document_code, filename')
        //             ->where('ruas_id', $ruasId)
        //             ->where('criteria_id', $criteria['id'])
        //             ->like('tags', $ruas)
        //             ->where('document_date >=', $start)
        //             ->where('document_date <=', $end)
        //             ->where('is_deleted', 0)
        //             ->first();

        //         $tracking[$criteria['id']][$ruasName] = $doc;

        //         if (!empty($doc)) {
        //             $ruasPatuh[$ruasName]++;
        //         }
        //     }
        // }

        $ruasPercent = [];
        foreach ($ruasList as $ruasName => $ruasId) {
            $ruasPercent[$ruasName] = $ruasTotal[$ruasName] > 0
                ? round(($ruasPatuh[$ruasName] / $ruasTotal[$ruasName]) * 100, 1)
                : 0;
        }


        $data = [
            'criterias'   => $criterias,
            'ruasList' => $ruasList,
            'tracking' => $tracking,
            'ruasPercent' => $ruasPercent,
        ];

        return view('kepatuhan/index', $data);
    }

    // public function index()
    // {
    //     // ruas statis
    //     $ruasList = [
    //         'Betejam 1A',
    //         'Betejam 1B',
    //         'Betejam 2A',
    //     ];

    //     // criteria + frekuensi (punyamu)
    //     $criterias = [
    //         ['id' => 14, 'name' => 'Dok A', 'frequency' => 'bulanan'],
    //         ['id' => 15, 'name' => 'Dok B', 'frequency' => 'mingguan'],
    //     ];

    //     $tracking = [];

    //     foreach ($criterias as $criteria) {
    //         [$start, $end] = getcutoffrange($criteria['frequency']);

    //         foreach ($ruasList as $ruasName) {
    //             $exists = $this->documentModel
    //                 ->where('ruas_id', 28)
    //                 ->where('tags', $ruasName)
    //                 ->where('upload_date >=', $start)
    //                 ->where('upload_date <=', $end)
    //                 ->countAllResults() > 0;

    //             $tracking[$criteria['id']][$ruasName] = $exists;
    //         }
    //     }

    //     return view('kepatuhan/index', [
    //         'criterias' => $criterias,
    //         'ruasList'  => $ruasList,
    //         'tracking'  => $tracking,
    //     ]);
    // }

}
