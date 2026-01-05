<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\RuasModel;
use App\Models\UserModel;

class UserController extends BaseController
{
    protected $userModel;
    protected $ruasModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->ruasModel = new RuasModel();
    }

    public function index()
    {

        $users = $this->userModel->findAll();
        $ruas = $this->ruasModel->orderBy('divisi', 'DESC')->orderBy('name', 'ASC')->findAll();

        $data = [
            'users' => $users,
            'ruas' => $ruas
        ];

        return view('user/index', $data);
    }

    public function store()
    {
        $getData = $this->request->getPost();

        // dd(intval($getData['ruas_id'][0]));

        // Normalize ruas selection to an array, filter out empty values,
        // $selectRuas = $this->request->getPost('ruas_id');

        // $selectRuas = $this->normalizeRuasSelection($selectRuas);

        // Simpan user baru
        $this->userModel->insert([
            'name' => $getData['name'],
            'username' => $getData['username'],
            'email' => $getData['email'],
            'password' => hash_hmac('md5', $getData['password'], 'hkautomate'),
            'role' => $getData['role'],
            'ruas_id' => intval($getData['ruas_id'][0] ?? null),
            'phone_number' => '-'
        ]);

        return redirect()->back()->with('success', 'User added successfully.');
    }

    public function resetPassword($id)
    {
        $newPassword = $this->request->getPost('password');

        // Reset password user
        $this->userModel->update($id, [
            'password' => hash_hmac('md5', $newPassword, 'hkautomate')
        ]);
        return redirect()->back()->with('success', 'Password reset successfully.');
    }

    public function update($id)
    {
        $getData = $this->request->getPost();

        // Update user
        $this->userModel->update($id, [
            'name' => $getData['name'],
            'username' => $getData['username'],
            'email' => $getData['email'],
            'role' => $getData['role'],
            'phone_number' => $getData['phone_number'],
        ]);

        return redirect()->back()->with('success', 'User updated successfully.');
    }

    public function updateRuas($id)
    {
        $selectRuas = intval($this->request->getPost('ruas_id')[0] ?? null);

        // $selectRuas = $this->normalizeRuasSelection($selectRuas);

        // Update user ruas
        $this->userModel->update($id, [
            'ruas_id' => $selectRuas
        ]);

        return redirect()->back()->with('success', 'User Ruas updated successfully.');
    }

    public function delete($id)
    {
        // Hapus user
        $this->userModel->delete($id);

        return redirect()->back()->with('success', 'User deleted successfully.');
    }

    // public function normalizeRuasSelection($ruasSelection)
    // {
    //     // (array) will turn null or single value into an array
    //     $ruasIds = array_filter((array) $ruasSelection, function ($v) {
    //         return $v !== '' && $v !== null;
    //     });

    //     // sanitize to integers and unique
    //     $ruasIds = array_map('intval', array_unique($ruasIds));

    //     // after $ruasIds di-normalize
    //     return $ruasIds = !empty($ruasIds) ? implode(',', $ruasIds) : null;
    // }
}
