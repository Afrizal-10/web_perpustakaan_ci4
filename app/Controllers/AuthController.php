<?php

namespace App\Controllers;

use App\Models\AnggotaModel;
use App\Models\UserModel;

class AuthController extends BaseController
{
    protected $anggotaModel;
    protected $userModel;

    public function __construct()
    {
        $this->anggotaModel = new AnggotaModel();
        $this->userModel    = new UserModel();
    }

   
    public function login()
    {
        return view('auth/login');
    }

    //Login Prosess
    public function loginProcess()
    {
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        // Cek ke tabel users apakah loginnya sebagai super admin/petugas
        $user = $this->userModel->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'id_user' => $user['id_user'],
                'nama'    => $user['nama'],
                'role'    => $user['role'] ?? 'petugas',
                'isLogin' => true
            ]);

            return redirect()->to('/admin/dashboard');
        }

        // Cek ke tabel anggota
        $anggota = $this->anggotaModel->where('email', $email)->first();

        if ($anggota && password_verify($password, $anggota['password'])) {
            session()->set([
                'id_anggota' => $anggota['id_anggota'],
                'nama'       => $anggota['nama'],
                'role'       => 'anggota',
                'isLogin'    => true
            ]);

            return redirect()->to('/anggota/home');
        }

        return redirect()->back()->with('error', 'Email atau password salah');
    }

    // Registrasi Anggota
    public function register()
    {
        return view('auth/register');
    }

    public function registerProcess()
    {
        $this->anggotaModel->insert([
            'nama'     => $this->request->getPost('nama'),
            'npm'      => $this->request->getPost('npm'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
        ]);

        return redirect()->to('/login')
            ->with('success', 'Registrasi berhasil, silakan login');
    }

    // Logout
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}
