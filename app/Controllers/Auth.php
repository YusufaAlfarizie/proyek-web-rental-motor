<?php

namespace App\Controllers;

use App\Models\AdminModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('login')) {
            return redirect()->to('/admin');
        }

        return view('auth/login');
    }

    public function proses()
    {
        $adminModel = new AdminModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $admin = $adminModel->where(['username' => $username, 'password' => $password])->first();

        if ($admin) {
            session()->set([
                'login' => true,
                'username' => $admin['username']
            ]);

            return redirect()->to('/admin');
        } else {
            session()->setFlashdata('error', 'Username atau Password salah!');
            return redirect()->to('/auth');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth');
    }
}
