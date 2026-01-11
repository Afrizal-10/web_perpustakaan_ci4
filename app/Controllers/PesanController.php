<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PesanKontakModel;

class PesanController extends BaseController
{

    // Ambil Semua Data Pesan
    public function index()
    {
        $model = new PesanKontakModel();

        return view('admin/pesan', [
            'pesan' => $model->orderBy('id_pesan', 'DESC')->findAll()
        ]);
    }

    // Kirim Pesan
    public function kirim()
    {
        $model = new PesanKontakModel();

        $model->insert([
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'npm'          => $this->request->getPost('npm'),
            'email'        => $this->request->getPost('email'),
            'pesan'        => $this->request->getPost('pesan'),
            'created_at'   => date('Y-m-d H:i:s'),
        ]);

        return redirect()->back()->with('success', 'Pesan berhasil dikirim');
    }

    // Hapus Pesan
    public function hapus($id)
    {
        $model = new PesanKontakModel();
        $model->delete($id);

        return redirect()->back()->with('success', 'Pesan berhasil dihapus');
    }
}
