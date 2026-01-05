<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\CriteriaModel;

class CriteriaController extends BaseController
{
    protected $criteriaModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->criteriaModel = new CriteriaModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $criteria = $this->criteriaModel->getCategorywithCriteria();
        $categories = $this->categoryModel
            ->groupStart()
            ->where('is_parent', 0)
            ->where('parent', 0)
            ->groupEnd()
            ->orWhere('is_parent !=', 1)
            ->findAll();

        $data = [
            'criteria' => $criteria,
            'categories' => $categories // Kirim data kategori ke view
        ];

        return view('criteria/index', $data);
    }

    public function store()
    {
        $getData = $this->request->getPost();

        // Simpan criteria baru
        $this->criteriaModel->save([
            'criteria_code' => $getData['criteria_code'],
            'name' => $getData['name'],
            'category_id' => $getData['category_id']
        ]);

        return redirect()->back()->with('success', 'Criteria added successfully.');
    }

    public function update($id)
    {
        $getData = $this->request->getPost();

        // Update data criteria
        $this->criteriaModel->update($id, [
            'criteria_code' => $getData['criteria_code'],
            'name' => $getData['name'],
            'category_id' => $getData['category_id']
        ]);

        return redirect()->back()->with('success', 'Criteria updated successfully.');
    }

    public function delete($id)
    {
        // Hapus data criteria
        $this->criteriaModel->delete($id);

        return redirect()->back()->with('success', 'Criteria deleted successfully.');
    }
}
