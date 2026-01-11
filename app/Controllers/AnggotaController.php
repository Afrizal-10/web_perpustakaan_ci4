<?php

namespace App\Controllers;

use App\Models\AnggotaModel;

class AnggotaController extends BaseController
{
    protected $anggotaModel;

    public function __construct()
    {
        $this->anggotaModel = new AnggotaModel();
    }

    // Lihat Semua Anggota
    public function index()
    {
        $data['anggota'] = $this->anggotaModel->findAll();
        return view('admin/anggota', $data);
    }

    // Tambah Anggota
    public function store()
    {
    $model = new \App\Models\AnggotaModel();

    $data = [
        'nama'     => $this->request->getPost('nama'),
        'npm'      => $this->request->getPost('npm'),
        'email'    => $this->request->getPost('email'),
        'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
    ];

    $model->insert($data);
    return redirect()->to('/admin/anggota')->with('success', 'Anggota berhasil ditambahkan');
    }


    // Edit Anggta
    public function update($id)
    {
        $data = [
            'nama'  => $this->request->getPost('nama'),
            'npm'   => $this->request->getPost('npm'),
            'email' => $this->request->getPost('email'),
        ];

        if ($this->request->getPost('password')) {
            $data['password'] = password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            );
        }

        $this->anggotaModel->update($id, $data);

        return redirect()->back()->with('success', 'Data anggota berhasil diperbarui');
    }

    // Hapus Anggota
    public function delete($id)
    {
        $this->anggotaModel->delete($id);
        return redirect()->back()->with('success', 'Anggota berhasil dihapus');
    }
}
