<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\CriteriaModel;
use App\Models\DocumentModel;
use App\Models\RuasModel;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Home extends BaseController
{
    protected $categoryModel;
    protected $criteriaModel;
    protected $documentModel;
    protected $ruasModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
        $this->criteriaModel = new CriteriaModel();
        $this->documentModel = new DocumentModel();
        $this->ruasModel = new RuasModel();
    }

    public function index()
    {
        $places = $this->ruasModel->where('initial !=', 'ALL')->orderBy('divisi', 'DESC')->orderBy('name', 'ASC')->findAll();

        $data = [
            'places' => $places
        ];

        return view('dashboard', $data);
    }

    public function terms()
    {

        $data['categories'] = $this->categoryModel->getCategoryHierarchy();

        return view('terms', $data);
    }

    public function getCriteria($category_id)
    {
        // Use model method that orders criteria_code numerically (1,2,..,10)
        $criteria = $this->criteriaModel->getByCategoryOrdered((int) $category_id);

        return $this->response->setJSON($criteria);
    }

    public function getCategory($ruas_id = null)
    {

        // Ambil semua ruas yang punya is_divisi = 1
        $ruasIds = array_column(
            $this->ruasModel->select('id')->where('divisi', 1)->findAll(),
            'id'
        );

        // Jika ruas_id yang diklik ada di daftar divisi
        if (empty($ruas_id)) {
            // Semua ruas
            $category = $this->categoryModel->getCategoryHierarchy(null, false);
        } elseif (in_array($ruas_id, $ruasIds)) {
            // Ruas divisi
            $category = $this->categoryModel->getCategoryHierarchy($ruas_id, true);
        } else {
            // Ruas non-divisi
            $category = $this->categoryModel->getCategoryHierarchy($ruas_id, false);
        }

        return $this->response->setJSON($category);
    }

    public function getTags()
    {
        $tags = $this->documentModel->select('tags')->findAll();
        $tagsArray = array_column($tags, 'tags');

        $allTags = [];

        foreach ($tagsArray as $tagString) {
            $parts = preg_split('/[\s,]+/', trim($tagString));
            $allTags = array_merge($allTags, $parts);
        }

        // Hapus value kosong
        $allTags = array_filter($allTags);

        // (Opsional) Samakan huruf kecil semua supaya tidak case sensitive
        $allTags = array_map('strtolower', $allTags);

        // Hitung jumlah kemunculan
        $tagCounts = array_count_values($allTags);

        // Urutkan dari yang terbanyak
        arsort($tagCounts);

        // Ambil 20 teratas
        $top20Tags = array_slice($tagCounts, 0, 20, true);


        return $this->response->setJSON($top20Tags);
    }

    public function getFilter($id)
    {
        helper('filesize');

        // Query count ruas
        $countRuas = ($id == 0)
            ? $this->ruasModel->countAll()
            : $this->ruasModel->where('id', $id)->countAllResults();

        // Base builder untuk document
        $builder = $this->documentModel
            ->where('is_deleted !=', 1);

        if ($id != 0) {
            $builder->where('ruas_id', $id);
        }

        // Hitung total dokumen
        $countDocument = $builder->countAllResults(false); // false = jangan reset query builder

        // Ambil total filesize langsung dari database
        $totalFilesize = $builder->selectSum('filesize', 'total_size')->get()->getRow()->total_size ?? 0;

        // Format ukuran file total
        $formattedFilesize = formatFileSize($totalFilesize);

        $data = [
            'countRuas' => $countRuas,
            'countDocument' => $countDocument,
            'countFilesize' => $formattedFilesize,
        ];

        return $this->response->setJSON($data);
    }

    public function chartData($ruasId = 0)
    {
        $data = $this->documentModel->getUploadStatsLast31Days($ruasId);

        return $this->response->setJSON($data);
    }

    public function preview($link_eksternal)
    {
        $document = $this->documentModel->where('link_eksternal', $link_eksternal)->first();
        $place = $this->ruasModel->find($document['ruas_id']);
        $category = $this->categoryModel->find($document['category_id']);
        $criteria = $this->criteriaModel->find($document['criteria_id']);

        // Build relative path under public/ and filesystem path to verify existence
        $relativePath = 'uploads/' . $place['initial'] . '/' . $category['category_code'] . '/' . $criteria['criteria_code'] . '/' . $document['filename'];
        $filesystemPath = FCPATH . $relativePath;

        $fileExists = is_file($filesystemPath);

        // Encode filename portion to avoid URI disallowed characters issues
        $encodedFilename = rawurlencode($document['filename']);
        $fileUrl = base_url('uploads/' . $place['initial'] . '/' . $category['category_code'] . '/' . $criteria['criteria_code'] . '/' . $encodedFilename);

        return view('preview', [
            'document'   => $document,
            'path'       => $relativePath,
            'fileUrl'    => $fileUrl,
            'fileExists' => $fileExists,
        ]);
    }

    public function restore()
    {
        $data['documents'] = $this->documentModel->where('is_deleted', 1)->findAll();
        return view('restore/index', $data);
    }

    public function restoreDocument($id)
    {
        $document = $this->documentModel->find($id);
        if ($document && $document['is_deleted'] == 1) {
            $this->documentModel->update($id, ['is_deleted' => 0]);
            return redirect()->back()->with('success', 'Document restored successfully.');
        }
        return redirect()->back()->with('error', 'Document not found or not deleted.');
    }

    public function loadAccordion()
    {
        helper(['filesize', 'text']);

        // 🚀 Enable query caching for this heavy operation
        $cache = \Config\Services::cache();
        $cacheKey = 'dashboard_accordion_' . session()->get('user_id');

        // Try cache first (5 minute TTL for dashboard)
        if ($cachedData = $cache->get($cacheKey)) {
            return view('partial/accordion_project', ['accordionData' => $cachedData]);
        }

        $ruasModel     = $this->ruasModel;
        $categoryModel = $this->categoryModel;
        $criteriaModel = $this->criteriaModel;
        $documentModel = $this->documentModel;

        // 🔹 Ambil semua ruas (kecuali initial ALL)
        $ruasList = $ruasModel->where('initial !=', 'ALL')->orderBy('name', 'ASC')->findAll();

        // 🔹 Ambil semua ruas yang divisi = 1
        $ruasDivisiList = $ruasModel->where('divisi', 1)->findAll();
        $ruasDivisiIds = array_column($ruasDivisiList, 'id');

        // 🔹 Fungsi bantu untuk natural sort
        $sortByCode = function ($a, $b, $key) {
            return strnatcmp($a[$key], $b[$key]);
        };

        $accordionData = [];

        foreach ($ruasList as $ruas) {
            $ruasId = (int)$ruas['id'];
            $isDivisi = in_array($ruasId, $ruasDivisiIds);

            // 🔹 Statistik total dokumen & filesize per ruas
            $docStats = $documentModel
                ->select('COUNT(*) as total, SUM(filesize) as total_size')
                ->where('ruas_id', $ruasId)
                ->where('is_deleted !=', 1)
                ->get()
                ->getRow();

            $ruasItem = [
                'ruas'       => $ruas,
                'total_docs' => (int)($docStats->total ?? 0),
                'total_size' => formatFileSize($docStats->total_size ?? 0),
                'categories' => [],
            ];

            // 🔹 Ambil kategori sesuai aturan divisi / non-divisi
            if ($isDivisi) {
                $categories = $categoryModel->where('is_divisi', 1)
                    ->where('ruas_id', $ruasId)
                    ->findAll();
            } else {
                $categories = $categoryModel->where('is_divisi', 0)
                    ->where('ruas_id', 0)
                    ->findAll();
            }

            // 🔹 Build map id => category dan buat children array
            $categoriesById = [];
            foreach ($categories as $cat) {
                $cat['children'] = [];
                $categoriesById[$cat['id']] = $cat;
            }

            // 🔹 Buat hierarchy parent → subcategory / independents
            $hierarchy = [];
            foreach ($categoriesById as $id => &$cat) {
                if ((int)$cat['is_parent'] === 1 && (int)$cat['parent'] === 0) {
                    $hierarchy[$id] = &$cat; // parent utama
                } elseif ((int)$cat['parent'] !== 0 && isset($categoriesById[$cat['parent']])) {
                    $categoriesById[$cat['parent']]['children'][] = &$cat; // subcategory
                } elseif ((int)$cat['is_parent'] === 0 && (int)$cat['parent'] === 0) {
                    $hierarchy[$id] = &$cat; // kategori independent
                }
            }
            unset($cat);

            // 🔹 Loop tiap category utama
            foreach ($hierarchy as &$cat) {
                $catId = (int)$cat['id'];

                // Kumpulkan category id parent + children
                $categoryIds = [$catId];
                $childIds = [];
                if (!empty($cat['children'])) {
                    foreach ($cat['children'] as $c) {
                        $childIds[] = (int)$c['id'];
                        $categoryIds[] = (int)$c['id'];
                    }
                }

                // Kumpulkan criteria id yang terkait
                $criteriaIds = [];
                $parentCriteria = $criteriaModel->where('category_id', $catId)->findAll();
                foreach ($parentCriteria as $pc) {
                    $criteriaIds[] = (int)$pc['id'];
                }
                if (!empty($childIds)) {
                    $childCriteria = $criteriaModel->whereIn('category_id', $childIds)->findAll();
                    foreach ($childCriteria as $cc) {
                        $criteriaIds[] = (int)$cc['id'];
                    }
                }

                // 🔹 Hitung total dokumen di parent (semua anak termasuk)
                $builder = $documentModel;
                $builder = $builder->where('is_deleted !=', 1)->where('ruas_id', $ruasId);
                $builder = $builder->groupStart()
                    ->whereIn('category_id', $categoryIds);
                if (!empty($criteriaIds)) {
                    $builder = $builder->orWhereIn('criteria_id', $criteriaIds);
                }
                $builder = $builder->groupEnd();

                $parentStats = $builder->select('COUNT(*) as total, SUM(filesize) as total_size')->get()->getRow();

                $cat['total_docs'] = (int)($parentStats->total ?? 0);
                $cat['total_size'] = formatFileSize($parentStats->total_size ?? 0);

                // 🔹 Subcategory processing
                if (!empty($cat['children'])) {
                    foreach ($cat['children'] as &$subcat) {
                        $subId = (int)$subcat['id'];

                        $subCriteria = $criteriaModel->where('category_id', $subId)->findAll();
                        $subCriteriaIds = array_map(function ($x) {
                            return (int)$x['id'];
                        }, $subCriteria);

                        $subBuilder = $documentModel;
                        $subBuilder = $subBuilder->where('is_deleted !=', 1)->where('ruas_id', $ruasId);
                        $subBuilder = $subBuilder->groupStart()->where('category_id', $subId);
                        if (!empty($subCriteriaIds)) {
                            $subBuilder = $subBuilder->orWhereIn('criteria_id', $subCriteriaIds);
                        }
                        $subBuilder = $subBuilder->groupEnd();

                        $subStats = $subBuilder->select('COUNT(*) as total, SUM(filesize) as total_size')->get()->getRow();

                        $subcat['total_docs'] = (int)($subStats->total ?? 0);
                        $subcat['total_size'] = formatFileSize($subStats->total_size ?? 0);

                        // Criteria list with stats
                        $criteriaList = $criteriaModel->where('category_id', $subId)->findAll();
                        $criteriaData = [];
                        foreach ($criteriaList as $cri) {
                            $criStats = $documentModel
                                ->select('COUNT(*) as total, SUM(filesize) as total_size')
                                ->where('criteria_id', (int)$cri['id'])
                                ->where('category_id', $subId)
                                ->where('ruas_id', $ruasId)
                                ->where('is_deleted !=', 1)
                                ->get()
                                ->getRow();

                            $cri['total_docs'] = (int)($criStats->total ?? 0);
                            $cri['total_size'] = formatFileSize($criStats->total_size ?? 0);
                            $criteriaData[] = $cri;
                        }

                        // 🔹 Sort criteria di dalam subcategory
                        usort($criteriaData, function ($a, $b) use ($sortByCode) {
                            return $sortByCode($a, $b, 'criteria_code');
                        });

                        $subcat['criteria'] = $criteriaData;
                    }
                    unset($subcat);

                    // 🔹 Sort subcategory berdasarkan category_code
                    usort($cat['children'], function ($a, $b) use ($sortByCode) {
                        return $sortByCode($a, $b, 'category_code');
                    });
                } else {
                    // 🔹 Criteria langsung di kategori (tanpa subcategory)
                    $criteriaList = $criteriaModel->where('category_id', $catId)->findAll();
                    $criteriaData = [];
                    foreach ($criteriaList as $cri) {
                        $criStats = $documentModel
                            ->select('COUNT(*) as total, SUM(filesize) as total_size')
                            ->where('criteria_id', (int)$cri['id'])
                            ->where('category_id', $catId)
                            ->where('ruas_id', $ruasId)
                            ->where('is_deleted !=', 1)
                            ->get()
                            ->getRow();

                        $cri['total_docs'] = (int)($criStats->total ?? 0);
                        $cri['total_size'] = formatFileSize($criStats->total_size ?? 0);
                        $criteriaData[] = $cri;
                    }

                    // 🔹 Sort criteria
                    usort($criteriaData, function ($a, $b) use ($sortByCode) {
                        return $sortByCode($a, $b, 'criteria_code');
                    });

                    $cat['criteria'] = $criteriaData;
                }
            }
            unset($cat);

            $ruasItem['categories'] = $hierarchy;
            $accordionData[] = $ruasItem;
        }

        $data['accordionData'] = $accordionData;

        // 🚀 Cache hasil untuk 5 menit
        $cache->save($cacheKey, $accordionData, 300);

        return view('partial/accordion_project', $data);
    }

    public function loadTopProjects()
    {
        helper('filesize');

        // 🚀 Enable query caching
        $cache = \Config\Services::cache();
        $cacheKey = 'dashboard_top_projects_' . session()->get('user_id');

        if ($cachedData = $cache->get($cacheKey)) {
            return view('partial/top_bar', $cachedData);
        }

        $documentModel = $this->documentModel;

        // 🚀 Gunakan method dari DocumentModel dengan JOIN
        $topRuasFiles = $documentModel->getTopRuasByFilesWithJoin(8);
        $topRuasFilesize = $documentModel->getTopRuasBySizeWithJoin(8);
        $topUserUpload = $documentModel->getTopUserUploadsWithJoin(8);
        $topCategoryFiles = $documentModel->getTopCategoryBySizeWithJoin(8);
        $topCriteriaFiles = $documentModel->getTopCriteriaBySizeWithJoin(8);

        // 🔹 Format filesize
        foreach ($topRuasFilesize as &$row) {
            $row['formatted_size'] = formatFileSize($row['total_size']);
        }
        foreach ($topCategoryFiles as &$row) {
            $row['formatted_size'] = formatFileSize($row['total_size']);
        }
        foreach ($topCriteriaFiles as &$row) {
            $row['formatted_size'] = formatFileSize($row['total_size']);
        }

        $data = [
            'topRuasFiles'     => $topRuasFiles,
            'topRuasFilesize'  => $topRuasFilesize,
            'topUserUpload'    => $topUserUpload,
            'topCategoryFiles' => $topCategoryFiles,
            'topCriteriaFiles' => $topCriteriaFiles,
        ];

        // 🚀 Cache hasil untuk 5 menit
        $cache->save($cacheKey, $data, 300);

        return view('partial/top_bar', $data);
    }

    public function regenerateLinks()
    {
        set_time_limit(0);

        $documents = $this->documentModel->select('id')->findAll();

        if (!$documents) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Tidak ada data untuk diperbarui.'
            ]);
        }

        $str = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz";

        $updates = [];

        foreach ($documents as $doc) {
            $updates[] = [
                'id' => $doc['id'],
                'link_eksternal' => substr(str_shuffle($str), 0, 8)
            ];
        }

        // Hanya 1 query → super cepat
        $this->documentModel->updateBatch($updates, 'id');

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Berhasil regenerate semua link eksternal!'
        ]);
    }

    public function summaryData()
    {
        $ruasModel     = $this->ruasModel;
        $categoryModel = $this->categoryModel;
        $criteriaModel = $this->criteriaModel;
        $documentModel = $this->documentModel;

        // 1. Tarik semua data master di awal (Eager Loading)
        $ruasList = $ruasModel
            ->where('initial !=', 'ALL')
            ->orderBy('name', 'ASC')
            ->findAll();

        // Ambil semua kategori & subkategori sekaligus
        $allCategories = $categoryModel->findAll();

        // Kelompokkan kategori: Utama (ruas_id 0 & is_divisi 0) dan Subkategori (parent != 0)
        $mainCategories = array_filter($allCategories, fn($c) => $c['is_divisi'] == 0 && $c['ruas_id'] == 0 && $c['parent'] == 0);

        $subCategories  = [];
        foreach ($allCategories as $c) {
            if ($c['parent'] != 0 && $c['is_parent'] == 0) {
                $subCategories[$c['parent']][] = $c;
            }
        }

        // Ambil semua kriteria dan kelompokkan berdasarkan category_id
        $allCriterias = $criteriaModel->findAll();
        $criteriaMap = [];
        foreach ($allCriterias as $cri) {
            $criteriaMap[$cri['category_id']][] = $cri;
        }

        // 2. OPTIMASI UTAMA: Ambil semua hitungan dokumen dalam SATU QUERY
        $documentCounts = $documentModel
            ->select('ruas_id, category_id, criteria_id, COUNT(*) as total')
            ->where('is_deleted !=', 1)
            ->groupBy('ruas_id, category_id, criteria_id')
            ->findAll();

        // Mapping hasil count ke array agar akses cepat: [ruas_id][category_id][criteria_id]
        $countMap = [];
        foreach ($documentCounts as $doc) {
            $countMap[$doc['ruas_id']][$doc['category_id']][$doc['criteria_id']] = (int)$doc['total'];
        }

        // 3. Setup Spreadsheet
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray([['Ruas', 'Category', 'Subcategory', 'Criteria', 'Total Files']], null, 'A1');

        $row = 2;
        $dataToExport = []; // Menampung semua baris untuk sekali insert (lebih cepat)

        // 4. Proses data di memori (Tanpa query database lagi)
        foreach ($ruasList as $ruas) {
            $ruasId   = (int)$ruas['id'];
            $ruasName = $ruas['name'];

            foreach ($mainCategories as $cat) {
                $catId = (int)$cat['id'];
                $subs  = $subCategories[$catId] ?? [];

                if (empty($subs)) {
                    // Skenario: Kategori Tanpa Subkategori
                    $criterias = $criteriaMap[$catId] ?? [];
                    foreach ($criterias as $cri) {
                        $criId = (int)$cri['id'];
                        $total = $countMap[$ruasId][$catId][$criId] ?? 0;

                        $dataToExport[] = [
                            $ruasName,
                            $cat['category_code'] . ' - ' . $cat['name'],
                            '',
                            $cri['criteria_code'] . ' - ' . $cri['name'],
                            $total
                        ];
                    }
                } else {
                    // Skenario: Kategori Dengan Subkategori
                    foreach ($subs as $sub) {
                        $subId     = (int)$sub['id'];
                        $criterias = $criteriaMap[$subId] ?? [];
                        foreach ($criterias as $cri) {
                            $criId = (int)$cri['id'];
                            $total = $countMap[$ruasId][$subId][$criId] ?? 0;

                            $dataToExport[] = [
                                $ruasName,
                                $cat['category_code'] . ' - ' . $cat['name'],
                                $sub['category_code'] . ' - ' . $sub['name'],
                                $cri['criteria_code'] . ' - ' . $cri['name'],
                                $total
                            ];
                        }
                    }
                }
            }
        }

        // Masukkan semua data sekaligus ke sheet
        if (!empty($dataToExport)) {
            $sheet->fromArray($dataToExport, null, 'A2');
        }

        // Autosize kolom
        foreach (range('A', 'E') as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        // Output
        $filename = 'rekap_dokumen_per_criteria.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment; filename=\"{$filename}\"");
        (new Xlsx($spreadsheet))->save('php://output');
        exit;
    }

    // public function summaryData()
    // {
    //     $ruasModel     = $this->ruasModel;
    //     $categoryModel = $this->categoryModel;
    //     $criteriaModel = $this->criteriaModel;
    //     $documentModel = $this->documentModel;

    //     $ruasList = $ruasModel
    //         ->where('initial !=', 'ALL')
    //         ->orderBy('name', 'ASC')
    //         ->findAll();

    //     $spreadsheet = new Spreadsheet();
    //     $sheet = $spreadsheet->getActiveSheet();

    //     // Header
    //     $sheet->fromArray(
    //         [['Ruas', 'Category', 'Subcategory', 'Criteria', 'Total Files']],
    //         null,
    //         'A1'
    //     );

    //     $row = 2;

    //     foreach ($ruasList as $ruas) {
    //         $ruasId   = (int) $ruas['id'];
    //         $ruasName = $ruas['name'];

    //         // Category (non-divisi, samakan dengan dashboard)
    //         $categories = $categoryModel
    //             ->where('is_divisi', 0)
    //             ->where('ruas_id', 0)
    //             ->findAll();

    //         foreach ($categories as $cat) {
    //             $catId = (int) $cat['id'];

    //             // Subcategory
    //             $subcats = $categoryModel
    //                 ->where('parent', $catId)
    //                 ->findAll();

    //             // =========================
    //             // CATEGORY TANPA SUBCATEGORY
    //             // =========================
    //             if (empty($subcats)) {
    //                 $criterias = $criteriaModel
    //                     ->where('category_id', $catId)
    //                     ->findAll();

    //                 foreach ($criterias as $cri) {
    //                     $total = $documentModel
    //                         ->where('ruas_id', $ruasId)
    //                         ->where('category_id', $catId)
    //                         ->where('criteria_id', (int)$cri['id'])
    //                         ->where('is_deleted !=', 1)
    //                         ->countAllResults();

    //                     $sheet->fromArray([
    //                         $ruasName,
    //                         $cat['category_code'] . ' - ' . $cat['name'],
    //                         '',
    //                         $cri['criteria_code'] . ' - ' . $cri['name'],
    //                         $total
    //                     ], null, "A{$row}");

    //                     $row++;
    //                 }
    //                 continue;
    //             }

    //             // =========================
    //             // CATEGORY DENGAN SUBCATEGORY
    //             // =========================
    //             foreach ($subcats as $sub) {
    //                 $subId = (int) $sub['id'];

    //                 $criterias = $criteriaModel
    //                     ->where('category_id', $subId)
    //                     ->findAll();

    //                 foreach ($criterias as $cri) {
    //                     $total = $documentModel
    //                         ->where('ruas_id', $ruasId)
    //                         ->where('category_id', $subId)
    //                         ->where('criteria_id', (int)$cri['id'])
    //                         ->where('is_deleted !=', 1)
    //                         ->countAllResults();

    //                     $sheet->fromArray([
    //                         $ruasName,
    //                         $cat['category_code'] . ' - ' . $cat['name'],
    //                         $sub['category_code'] . ' - ' . $sub['name'],
    //                         $cri['criteria_code'] . ' - ' . $cri['name'],
    //                         $total
    //                     ], null, "A{$row}");

    //                     $row++;
    //                 }
    //             }
    //         }
    //     }

    //     foreach (range('A', $sheet->getHighestColumn()) as $column) {
    //         $sheet->getColumnDimension($column)->setAutoSize(true);
    //     }

    //     // Output Excel
    //     $filename = 'rekap_dokumen_per_criteria.xlsx';

    //     header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    //     header("Content-Disposition: attachment; filename=\"{$filename}\"");

    //     (new Xlsx($spreadsheet))->save('php://output');
    //     exit;
    // }
}
