<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\RuasModel;

class RuasController extends BaseController
{
    protected $ruasModel;

    public function __construct()
    {
        $this->ruasModel = new RuasModel();
    }
    public function index()
    {
        // Urutkan terlebih dahulu berdasarkan 'divisi' (DESC), lalu berdasarkan 'name' (ASC)
        $places = $this->ruasModel->orderBy('divisi', 'DESC')->orderBy('name', 'ASC')->findAll();

        $data = [
            'places' => $places
        ];

        return view('ruas/index', $data);
    }

    public function store()
    {
        $getData = $this->request->getPost();

        // Simpan ruas baru
        $this->ruasModel->save([
            'name' => $getData['name'],
            'initial' => $getData['initial'],
            'divisi' => empty($getData['divisi']) ? 0 : $getData['divisi'],
            'description' => $getData['description']
        ]);

        return redirect()->back()->with('success', 'Ruas added successfully.');
    }

    public function update($id)
    {
        $getData = $this->request->getPost();


        // Update data ruas
        $this->ruasModel->update($id, [
            'name' => $getData['name'],
            'initial' => $getData['initial'],
            'divisi' => empty($getData['divisi']) ? 0 : $getData['divisi'],
            'description' => $getData['description']
        ]);

        return redirect()->back()->with('success', 'Ruas updated successfully.');
    }

    public function delete($id)
    {
        // Hapus data ruas
        $this->ruasModel->delete($id);

        return redirect()->back()->with('success', 'Ruas deleted successfully.');
    }
}
