<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\RuasModel;

class CategoryController extends BaseController
{
    protected $categoryModel;
    protected $ruasModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
        $this->ruasModel = new RuasModel();
    }

    public function index()
    {
        $parentCategories = $this->categoryModel
            ->groupStart()
            ->where('is_parent', 1)
            ->where('parent', 0)
            ->orGroupStart()
            ->where('is_parent', 0)
            ->where('parent', 0)
            ->groupEnd()
            ->groupEnd()
            ->orderBy('category_code', 'ASC')
            ->findAll();

        $childCategories = $this->categoryModel
            ->where('is_parent', 0)
            ->where('parent !=', 0)
            ->orderBy('category_code', 'ASC')
            ->findAll();

        $data = [
            'parentCategories' => $parentCategories,
            'childCategories' => $childCategories,
            'ruas' => $this->ruasModel->where('initial !=', 'ALL')->findAll()
        ];
        return view('category/index', $data);
    }

    public function parentStore()
    {
        $getData = $this->request->getPost();

        // Simpan category baru
        $this->categoryModel->save([
            'category_code' => $getData['category_code'],
            'name' => $getData['name'],
            'parent' => 0,
            'is_parent' => isset($getData['is_parent']) ? 1 : 0,
            'is_divisi' => isset($getData['is_divisi']) ? 1 : 0,
            'ruas_id' => isset($getData['is_divisi']) ? $getData['ruas_id'] : 0,
        ]);

        return redirect()->back()->with('parent-success', 'Category added successfully.');
    }

    public function parentUpdate($id)
    {
        $getData = $this->request->getPost();

        // Update data category parent
        $this->categoryModel->update($id, [
            'category_code' => $getData['category_code'],
            'name' => $getData['name'],
            'is_parent' => isset($getData['is_parent']) ? 1 : 0,
            'is_divisi' => isset($getData['is_divisi']) ? 1 : 0,
            'ruas_id' => isset($getData['is_divisi']) ? $getData['ruas_id'] : 0,
        ]);

        return redirect()->back()->with('parent-success', 'Category updated successfully.');
    }

    public function parentDelete($id)
    {
        // Hapus category parent beserta childnya
        $this->categoryModel->where('id', $id)->orWhere('parent', $id)->delete();

        return redirect()->back()->with('parent-success', 'Category and its children deleted successfully.');
    }

    public function childStore()
    {
        $getData = $this->request->getPost();

        $parent = $this->categoryModel->find($getData['parent']);

        // Simpan category child baru
        $this->categoryModel->save([
            'category_code' => $getData['category_code'],
            'name' => $getData['name'],
            'parent' => $getData['parent'],
            'is_parent' => 0,
            'is_divisi' => $parent['is_divisi'],
            'ruas_id' => $parent['ruas_id']
        ]);

        return redirect()->back()->with('child-success', 'Child category added successfully.');
    }

    public function childUpdate($id)
    {
        $getData = $this->request->getPost();

        $parent = $this->categoryModel->find($getData['parent']);

        // Update data category child
        $this->categoryModel->update($id, [
            'category_code' => $getData['category_code'],
            'name' => $getData['name'],
            'parent' => $getData['parent'],
            'is_divisi' => $parent['is_divisi'],
            'ruas_id' => $parent['ruas_id']
        ]);

        return redirect()->back()->with('child-success', 'Child category updated successfully.');
    }

    public function childDelete($id)
    {
        // Hapus category child
        $this->categoryModel->where('id', $id)->delete();

        return redirect()->back()->with('child-success', 'Child category deleted successfully.');
    }
}
