<?php

namespace App\Models;

use CodeIgniter\Model;

class DocumentModel extends Model
{
    protected $table            = 'tbl_document';
    protected $primaryKey       = 'id';
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id',
        'subject',
        'filename',
        'ruas_id',
        'category_id',
        'criteria_id',
        'document_code',
        'tags',
        'upload_by',
        'filesize',
        'filetype',
        'upload_date',
        'description',
        'downloads',
        'views',
        'hardcopy_id',
        'position',
        'link_eksternal',
        'document_date',
        'can_download',
        'can_view',
        'is_deleted',
    ];

    public function getPlaceWithDocuments()
    {
        return $this->select('tbl_document.*, tbl_ruas.name as ruas_name')
            ->join('tbl_ruas', 'tbl_document.ruas_id = tbl_ruas.id', 'left')
            ->findAll();
    }

    public function getDataDetail($id)
    {
        $builder = $this->select([
            'tbl_document.*',
            'tbl_ruas.name as ruas_name',
            'tbl_category.name as category_name',
            'tbl_criteria.name as criteria_name',
            'tbl_user.name as upload_by_name',
            'tbl_hardcopy.name as hardcopy_name',
        ])
            ->join('tbl_ruas', 'tbl_document.ruas_id = tbl_ruas.id', 'left')
            ->join('tbl_category', 'tbl_document.category_id = tbl_category.id', 'left')
            ->join('tbl_criteria', 'tbl_document.criteria_id = tbl_criteria.id', 'left')
            ->join('tbl_user', 'tbl_document.upload_by = tbl_user.id', 'left')
            ->join('tbl_hardcopy', 'tbl_document.hardcopy_id = tbl_hardcopy.id', 'left');

        $builder->where('tbl_document.id', $id);

        return $builder->first();
    }

    public function getData($ruasFilter = null, $start, $length, $searchValue = null, $ruas_id = null, $category_id = null, $criteria_id = null, $tags = null, $orderColumn = null, $orderDir = 'asc')
    {
        $builder = $this->select([
            'tbl_document.id',
            'tbl_document.subject',
            'tbl_document.filename',
            'tbl_document.document_code',
            'tbl_document.tags',
            'tbl_document.upload_date',
            'tbl_document.description',
            'tbl_document.position',
            'tbl_document.ruas_id',
            'tbl_document.category_id',
            'tbl_document.criteria_id',
            'tbl_document.hardcopy_id',
            'tbl_document.upload_by',
            'tbl_document.link_eksternal',
            'tbl_document.filesize',
            'tbl_document.filetype',
            'tbl_document.document_date',
            'tbl_ruas.name as ruas_name',
            'tbl_category.name as category_name',
            'tbl_category.category_code as category_code',
            'tbl_criteria.name as criteria_name',
            'tbl_criteria.criteria_code as criteria_code',
            'tbl_user.name as upload_by_name',
            'tbl_hardcopy.name as hardcopy_name',
        ])
            ->join('tbl_ruas', 'tbl_document.ruas_id = tbl_ruas.id', 'left')
            ->join('tbl_category', 'tbl_document.category_id = tbl_category.id', 'left')
            ->join('tbl_criteria', 'tbl_document.criteria_id = tbl_criteria.id', 'left')
            ->join('tbl_user', 'tbl_document.upload_by = tbl_user.id', 'left')
            ->join('tbl_hardcopy', 'tbl_document.hardcopy_id = tbl_hardcopy.id', 'left');

        $builder->where('tbl_document.is_deleted', 0);

        // 🔹 Filter berdasarkan role user
        if (is_array($ruasFilter) && !empty($ruasFilter)) {
            $builder->whereIn('tbl_document.ruas_id', $ruasFilter);
        }

        if (!empty($searchValue)) {
            $builder->groupStart()
                ->like('tbl_document.subject', $searchValue)
                ->orLike('tbl_document.filename', $searchValue)
                ->orLike('tbl_document.filetype', $searchValue)
                ->orLike('tbl_ruas.name', $searchValue)
                ->orLike('tbl_document.filesize', $searchValue)
                ->orWhere("DATE_FORMAT(tbl_document.document_date, '%d-%m-%Y') LIKE", "%{$searchValue}%")
                ->groupEnd();
        }
        if ($ruas_id) $builder->where('tbl_document.ruas_id', $ruas_id);
        if ($category_id) $builder->where('tbl_document.category_id', $category_id);
        if ($criteria_id) $builder->where('tbl_document.criteria_id', $criteria_id);
        // Filter tags — support array of tags sent from client (selectedTags)
        if (!empty($tags)) {
            $tagsArr = is_array($tags) ? $tags : [$tags];
            $builder->groupStart();
            foreach ($tagsArr as $tag) {
                $tag = trim((string) $tag);
                if ($tag === '') continue;
                $escaped = $this->db->escapeLikeString($tag);
                // $builder->orWhere("CONCAT(' ', COALESCE(tbl_document.tags, ''), ' ') LIKE '% " . $escaped . " %' ESCAPE '!'");
                // Ganti baris orWhere Anda dengan ini:
                $builder->orWhere("CONCAT(' ', REPLACE(COALESCE(tbl_document.tags, ''), ',', ' '), ' ') LIKE '% " . $escaped . " %' ESCAPE '!'");
            }
            $builder->groupEnd();
        }

        // --- Tambahan: ORDER BY dinamis dari datatables
        $validColumns = [
            'subject' => 'tbl_document.subject',
            'filename' => 'tbl_document.filename',
            'filetype' => 'tbl_document.filetype',
            'ruas_name' => 'tbl_ruas.name',
            'document_date' => 'tbl_document.document_date',
            'filesize' => 'tbl_document.filesize',
        ];

        if (!empty($orderColumn) && isset($validColumns[$orderColumn])) {
            $builder->orderBy($validColumns[$orderColumn], $orderDir);
        }


        return $builder->limit($length, $start)->get()->getResultArray();
    }

    public function getFilteredCount($ruasFilter = null, $searchValue = null, $ruas_id = null, $category_id = null, $criteria_id = null, $tags = null)
    {
        $builder = $this->select('tbl_document.id')
            ->join('tbl_ruas', 'tbl_document.ruas_id = tbl_ruas.id', 'left')
            ->join('tbl_category', 'tbl_document.category_id = tbl_category.id', 'left')
            ->join('tbl_criteria', 'tbl_document.criteria_id = tbl_criteria.id', 'left')
            ->join('tbl_user', 'tbl_document.upload_by = tbl_user.id', 'left')
            ->join('tbl_hardcopy', 'tbl_document.hardcopy_id = tbl_hardcopy.id', 'left');

        $builder->where('tbl_document.is_deleted', 0);

        // 🔹 Filter berdasarkan role user
        if (is_array($ruasFilter) && !empty($ruasFilter)) {
            $builder->whereIn('tbl_document.ruas_id', $ruasFilter);
        }

        if (!empty($searchValue)) {
            $builder->groupStart()
                ->like('tbl_document.subject', $searchValue)
                ->orLike('tbl_document.filename', $searchValue)
                ->orLike('tbl_document.filetype', $searchValue)
                ->orLike('tbl_ruas.name', $searchValue)
                ->orLike('tbl_document.filesize', $searchValue)
                ->orWhere("DATE_FORMAT(tbl_document.document_date, '%d-%m-%Y') LIKE", "%{$searchValue}%")
                ->groupEnd();
        }

        if ($ruas_id) $builder->where('tbl_document.ruas_id', $ruas_id);
        if ($category_id) $builder->where('tbl_document.category_id', $category_id);
        if ($criteria_id) $builder->where('tbl_document.criteria_id', $criteria_id);
        // Filter tags — support array of tags sent from client (selectedTags)
        if (!empty($tags)) {
            $tagsArr = is_array($tags) ? $tags : [$tags];
            $builder->groupStart();
            foreach ($tagsArr as $tag) {
                $tag = trim((string) $tag);
                if ($tag === '') continue;
                $escaped = $this->db->escapeLikeString($tag);
                // $builder->orWhere("CONCAT(' ', COALESCE(tbl_document.tags, ''), ' ') LIKE '% " . $escaped . " %' ESCAPE '!'");
                // Ganti baris orWhere Anda dengan ini:
                $builder->orWhere("CONCAT(' ', REPLACE(COALESCE(tbl_document.tags, ''), ',', ' '), ' ') LIKE '% " . $escaped . " %' ESCAPE '!'");
            }
            $builder->groupEnd();
        }

        return $builder->countAllResults();
    }


    public function countAllDocuments($ruasFilter = null)
    {
        $builder = $this->table('tbl_document');

        $builder->where('tbl_document.is_deleted', 0);

        // 🔹 Filter berdasarkan role user
        if (is_array($ruasFilter) && !empty($ruasFilter)) {
            $builder->whereIn('tbl_document.ruas_id', $ruasFilter);
        }

        return $builder->countAllResults();
    }

    public function getUploadStatsLast31Days(int $ruasId = 0): array
    {
        $db = \Config\Database::connect();

        $builder = $db->table($this->table);
        $builder->select("
        DATE(upload_date) as upload_date,
        COUNT(*) as total,
        COALESCE(SUM(filesize), 0) as filesize
    ");
        $builder->where("upload_date >=", date('Y-m-d', strtotime('-30 days')));
        $builder->where("is_deleted !=", 1);

        if ($ruasId !== 0) {
            $builder->where("ruas_id", $ruasId);
        }

        $builder->groupBy("DATE(upload_date)");
        $builder->orderBy("upload_date", "ASC");

        $query = $builder->get()->getResultArray();

        // Siapkan struktur default 31 hari
        $dates = [];
        for ($i = 30; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-{$i} days"));
            $dates[$date] = [
                'total'    => 0,
                'filesize' => 0,
            ];
        }

        // Mapping hasil query ke array tanggal
        foreach ($query as $row) {
            $dates[$row['upload_date']] = [
                'total'    => (int) $row['total'],
                'filesize' => (int) $row['filesize'],
            ];
        }

        return [
            'labels'     => array_keys($dates),
            'values'     => array_column($dates, 'total'),
            'filesizes'  => array_column($dates, 'filesize'),
        ];
    }

    // public function getUploadStatsLast31Days($ruasId = 0)
    // {
    //     $db = \Config\Database::connect();

    //     // Ambil total upload per tanggal (31 hari terakhir)
    //     $builder = $db->table($this->table);
    //     $builder->select("DATE(upload_date) as upload_date, COUNT(*) as total");
    //     $builder->where("upload_date >=", date('Y-m-d', strtotime('-30 days')));
    //     $builder->where("is_deleted !=", 1);

    //     // 🔍 Jika ruas_id bukan 0, tambahkan filter
    //     if ($ruasId != 0) {
    //         $builder->where("ruas_id", $ruasId);
    //     }

    //     $builder->groupBy("DATE(upload_date)");
    //     $builder->orderBy("upload_date", "ASC");
    //     $query = $builder->get()->getResultArray();

    //     // Siapkan semua tanggal dalam 31 hari terakhir
    //     $dates = [];
    //     for ($i = 30; $i >= 0; $i--) {
    //         $date = date('Y-m-d', strtotime("-{$i} days"));
    //         $dates[$date] = 0;
    //     }

    //     // Isi data hasil query
    //     foreach ($query as $row) {
    //         $dates[$row['upload_date']] = (int)$row['total'];
    //     }

    //     // Format data
    //     $labels = array_keys($dates);  // daftar tanggal YYYY-mm-dd
    //     $values = array_values($dates); // jumlah upload per tanggal

    //     return [
    //         'labels' => $labels,
    //         'values' => $values,
    //     ];
    // }

    // 🚀 Optimized Top methods with JOINs (for dashboard)

    public function getTopRuasByFilesWithJoin($limit = 8)
    {
        return $this->select('tbl_document.ruas_id, tbl_ruas.name as ruas_name, COUNT(*) as total_file')
            ->join('tbl_ruas', 'tbl_document.ruas_id = tbl_ruas.id', 'left')
            ->where('tbl_document.is_deleted !=', 1)
            ->groupBy('tbl_document.ruas_id')
            ->orderBy('total_file', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function getTopRuasBySizeWithJoin($limit = 8)
    {
        return $this->select('tbl_document.ruas_id, tbl_ruas.name as ruas_name, SUM(tbl_document.filesize) as total_size')
            ->join('tbl_ruas', 'tbl_document.ruas_id = tbl_ruas.id', 'left')
            ->where('tbl_document.is_deleted !=', 1)
            ->groupBy('tbl_document.ruas_id')
            ->orderBy('total_size', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function getTopUserUploadsWithJoin($limit = 8)
    {
        return $this->select('tbl_document.upload_by, tbl_user.name as user_name, COUNT(*) as total_uploads')
            ->join('tbl_user', 'tbl_document.upload_by = tbl_user.id', 'left')
            ->where('tbl_document.is_deleted !=', 1)
            ->groupBy('tbl_document.upload_by')
            ->orderBy('total_uploads', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function getTopCategoryBySizeWithJoin($limit = 8)
    {
        return $this->select('tbl_document.category_id, tbl_category.name as cat_name, SUM(tbl_document.filesize) as total_size')
            ->join('tbl_category', 'tbl_document.category_id = tbl_category.id', 'left')
            ->where('tbl_document.is_deleted !=', 1)
            ->groupBy('tbl_document.category_id')
            ->orderBy('total_size', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    public function getTopCriteriaBySizeWithJoin($limit = 8)
    {
        return $this->select('tbl_document.criteria_id, tbl_criteria.name as cri_name, SUM(tbl_document.filesize) as total_size')
            ->join('tbl_criteria', 'tbl_document.criteria_id = tbl_criteria.id', 'left')
            ->where('tbl_document.is_deleted !=', 1)
            ->groupBy('tbl_document.criteria_id')
            ->orderBy('total_size', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }




    // public function countAllDocuments()
    // {
    //     return $this->db->table('tbl_document')->where('is_deleted', 0)->countAllResults();
    // }



    /**
     * Return documents with related human-readable names joined in.
     * Joins: tbl_ruas (place), tbl_category (category), tbl_criteria (criteria), tbl_user (uploader)
     */
    // public function getWithRelations($ruas, $ruasFilter = null, $category = null, $criteria = null, $tags = null)
    // {
    //     $builder = $this->select([
    //         'tbl_document.id',
    //         'tbl_document.subject',
    //         'tbl_document.filename',
    //         'tbl_document.document_code',
    //         'tbl_document.tags',
    //         'tbl_document.upload_date',
    //         'tbl_document.description',
    //         'tbl_document.position',
    //         'tbl_document.ruas_id',
    //         'tbl_document.category_id',
    //         'tbl_document.criteria_id',
    //         'tbl_document.hardcopy_id',
    //         'tbl_document.upload_by',
    //         'tbl_document.filesize',
    //         'tbl_document.filetype',
    //         'tbl_document.document_date',
    //         'tbl_ruas.name as ruas_name',
    //         'tbl_category.name as category_name',
    //         'tbl_category.category_code as category_code',
    //         'tbl_criteria.name as criteria_name',
    //         'tbl_criteria.criteria_code as criteria_code',
    //         'tbl_user.name as upload_by_name',
    //         'tbl_hardcopy.name as hardcopy_name',
    //     ])
    //         ->join('tbl_ruas', 'tbl_document.ruas_id = tbl_ruas.id', 'left')
    //         ->join('tbl_category', 'tbl_document.category_id = tbl_category.id', 'left')
    //         ->join('tbl_criteria', 'tbl_document.criteria_id = tbl_criteria.id', 'left')
    //         ->join('tbl_user', 'tbl_document.upload_by = tbl_user.id', 'left')
    //         ->join('tbl_hardcopy', 'tbl_document.hardcopy_id = tbl_hardcopy.id', 'left');

    //     // Terapkan filter jika ada
    //     if ($ruas !== 'all') {
    //         $builder->where('tbl_document.ruas_id', $ruas);
    //     }

    //     if (!empty($ruasFilter)) {
    //         $builder->where('tbl_document.ruas_id', $ruasFilter);
    //     }

    //     if (!empty($category)) {
    //         $builder->where('tbl_document.category_id', $category);
    //     }

    //     if (!empty($criteria)) {
    //         $builder->where('tbl_document.criteria_id', $criteria);
    //     }

    //     if (!empty($tags)) {
    //         if (is_array($tags)) {
    //             // Jika tags berupa array, buat kondisi LIKE dengan OR
    //             $builder->groupStart();
    //             foreach ($tags as $tag) {
    //                 $builder->orLike('tbl_document.tags', $tag);
    //             }
    //             $builder->groupEnd();
    //         } else {
    //             // Jika hanya satu tag (string)
    //             $builder->like('tbl_document.tags', $tags);
    //         }
    //     }


    //     $builder->orderBy('tbl_document.upload_date', 'DESC');

    //     return $builder->findAll();
    // }
    // public function getFilteredCount($searchValue = null, $ruas_id = null, $category_id = null, $criteria_id = null, $tags = null)
    // {
    //     $builder = $this->select([
    //         'tbl_document.id',
    //         'tbl_document.subject',
    //         'tbl_document.filename',
    //         'tbl_document.document_code',
    //         'tbl_document.tags',
    //         'tbl_document.upload_date',
    //         'tbl_document.description',
    //         'tbl_document.position',
    //         'tbl_document.ruas_id',
    //         'tbl_document.category_id',
    //         'tbl_document.criteria_id',
    //         'tbl_document.hardcopy_id',
    //         'tbl_document.upload_by',
    //         'tbl_document.filesize',
    //         'tbl_document.filetype',
    //         'tbl_document.document_date',
    //         'tbl_ruas.name as ruas_name',
    //         'tbl_category.name as category_name',
    //         'tbl_category.category_code as category_code',
    //         'tbl_criteria.name as criteria_name',
    //         'tbl_criteria.criteria_code as criteria_code',
    //         'tbl_user.name as upload_by_name',
    //         'tbl_hardcopy.name as hardcopy_name',
    //     ])
    //         ->join('tbl_ruas', 'tbl_document.ruas_id = tbl_ruas.id', 'left')
    //         ->join('tbl_category', 'tbl_document.category_id = tbl_category.id', 'left')
    //         ->join('tbl_criteria', 'tbl_document.criteria_id = tbl_criteria.id', 'left')
    //         ->join('tbl_user', 'tbl_document.upload_by = tbl_user.id', 'left')
    //         ->join('tbl_hardcopy', 'tbl_document.hardcopy_id = tbl_hardcopy.id', 'left');


    //     if ($searchValue) {
    //         $builder->groupStart()
    //             ->like('tbl_document.subject', $searchValue)
    //             ->orLike('tbl_document.description', $searchValue)
    //             ->orLike('tbl_document.tags', $searchValue)
    //             ->groupEnd();
    //     }

    //     if ($ruas_id) $builder->where('tbl_document.ruas_id', $ruas_id);
    //     if ($category_id) $builder->where('tbl_document.category_id', $category_id);
    //     if ($criteria_id) $builder->where('tbl_document.criteria_id', $criteria_id);
    //     if ($tags) $builder->like('tbl_document.tags', $tags);

    //     return $builder->distinct()->countAllResults();
    // }
}
