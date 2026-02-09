<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\CriteriaModel;

class KepatuhanController extends BaseController
{
    protected $categoryModel;
    protected $criteriaModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
        $this->criteriaModel = new CriteriaModel();
    }

    public function index()
    {
        $categories = $this->categoryModel->select(['id', 'name'])->where('is_divisi', 0)->whereIn('category_code', ['A', 'D.9'])->findAll();

        $arrayCategory = array_column($categories, 'id');

        $criterias = $this->criteriaModel->select(['id', 'name', 'category_id'])->whereIn('category_id', $arrayCategory)->whereIn('id', [14, 15, 168, 186])->findAll();

        // 3. ARRAY MANUAL FREKUENSI (INI YANG KAMU MAU)
        $frequencyMap = [
            14  => 'bulanan',
            15  => 'mingguan',
            168 => 'mingguan',
            186 => 'bulanan',
        ];

        // 4. Gabungkan frekuensi ke criteria
        foreach ($criterias as &$criteria) {
            $criteria['frequency'] = $frequencyMap[$criteria['id']] ?? null;
        }
        unset($criteria); // best practice

        // 5. Group by category
        $groupedCriterias = [];
        foreach ($criterias as $criteria) {
            $groupedCriterias[$criteria['category_id']][] = $criteria;
        }

        $data = [
            'categories' => $categories,
            'groupedCriterias' => $groupedCriterias,
        ];

        return view('kepatuhan/index', $data);
    }
}
