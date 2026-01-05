<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;
use CodeIgniter\HTTP\ResponseInterface;

class AuthController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {

        return view('login');
    }

    public function processLogin()
    {
        // Get POST data
        $getData = $this->request->getPost();

        // Validate input
        if (!isset($getData['username']) || !isset($getData['password']) || empty($getData['username']) || empty($getData['password']))  return redirect()->back()->with('warning', 'Username and Password are required.');

        // Sanitize input
        $username = $getData['username'];
        $password = $getData['password'];

        // Check user in database
        $user = $this->userModel->where('username', $username)->first();

        // Check if user exists
        if ($user) {
            // Verify password
            $checkPassword = hash_hmac('md5', $password, 'hkautomate');
            // Check if password matches
            if ($checkPassword === $user['password']) {
                // Set session data
                $sessionData = [
                    'user_id' => $user['id'],
                    'isLoggedIn' => true
                ];
                session()->set($sessionData);
                return redirect()->to('/beranda/document');
            } else {
                return redirect()->back()->with('error', 'Invalid password.')->withInput();
            }
        } else {
            return redirect()->back()->with('error', 'User not found.');
        }
    }

    public function logout()
    {
        // Destroy session
        session()->destroy();
        return redirect()->to('/login');
    }
}
