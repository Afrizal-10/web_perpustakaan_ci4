<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BukuModel;
use App\Models\AnggotaModel;
use App\Models\PeminjamanModel;

class AdminController extends BaseController
{
    protected $bukuModel;
    protected $anggotaModel;
    protected $peminjamanModel;

    public function __construct()
    {
        $this->bukuModel = new BukuModel();
        $this->anggotaModel = new AnggotaModel();
        $this->peminjamanModel = new PeminjamanModel();
    }

    public function dashboard()
    {
        $totalBuku = $this->bukuModel->countAllResults();
        $totalAnggota = $this->anggotaModel->countAllResults();
        $bukuDipinjam = $this->peminjamanModel->where('status', 'dipinjam')->countAllResults();

        return view('admin/dashboard', [
            'title' => 'Dashboard Admin',
            'totalBuku' => $totalBuku,
            'totalAnggota' => $totalAnggota,
            'bukuDipinjam' => $bukuDipinjam
        ]);
    }
}
