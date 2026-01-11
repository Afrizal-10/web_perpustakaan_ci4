<?php

namespace App\Controllers;

use App\Models\UserModel;

class PetugasController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    // Lihat Semua Petugas
    public function index()
    {
        $data['petugas'] = $this->userModel
            ->where('role', 'petugas')
            ->orderBy('id_user', 'DESC')
            ->findAll();

        return view('admin/petugas', $data);
    }

    // Tambah Petugas
    public function store()
    {
        $this->userModel->insert([
            'nama'     => $this->request->getPost('nama'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'role'     => 'petugas'
        ]);

        return redirect()->to('/admin/petugas')
            ->with('success', 'Petugas berhasil ditambahkan');
    }

    // Edit Petugas
    public function update($id)
    {
        $data = [
            'nama'  => $this->request->getPost('nama'),
            'email' => $this->request->getPost('email'),
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            );
        }

        
        $this->userModel
            ->where('id_user', $id)
            ->where('role', 'petugas')
            ->set($data)
            ->update();

        return redirect()->to('/admin/petugas')
            ->with('success', 'Petugas berhasil diupdate');
    }

    // Hapus Petugas
    public function delete($id)
    {
        // Super admin tidak bisa dihapus/terhapus
        $this->userModel
            ->where('id_user', $id)
            ->where('role', 'petugas')
            ->delete();

        return redirect()->to('/admin/petugas')
            ->with('success', 'Petugas berhasil dihapus');
    }
}
