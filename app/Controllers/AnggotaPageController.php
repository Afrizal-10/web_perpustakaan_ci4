<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;
use App\Models\AnggotaModel;

class AnggotaPageController extends BaseController
{
    protected $anggotaModel;

    public function __construct()
    {
        $this->anggotaModel = new AnggotaModel();
    }

    // Fungsi helper untuk ambil data anggota dari session
    private function getAnggota()
    {
        $id = session()->get('id_anggota');
        if (!$id) return null;

        return $this->anggotaModel->find($id);
    }

    public function home()
    {
        $anggota = $this->getAnggota();
        if (!$anggota) return redirect()->to('/login');

        return view('anggota/home', ['anggota' => $anggota]);
    }

    public function buku()
    {
        $anggota = $this->getAnggota();
        if (!$anggota) return redirect()->to('/login');

        return view('anggota/buku', ['anggota' => $anggota]);
    }

    public function layanan()
    {
        $anggota = $this->getAnggota();
        if (!$anggota) return redirect()->to('/login');

        return view('anggota/layanan', ['anggota' => $anggota]);
    }

   public function detailRiwayat($id)
{
    if (!$this->request->isAJAX()) {
        return $this->response->setJSON(['error' => 'Invalid request']);
    }

    $model = new PeminjamanModel();
    $data  = $model->getDetailRiwayat($id);

    if (!$data) {
        return $this->response->setJSON(['error' => 'Data tidak ditemukan']);
    }

    // ===============================
    // HITUNG STATUS TELAT & DENDA
    // ===============================
    $data['status_proses'] = empty($data['tgl_pengembalian'])
        ? 'dipinjam'
        : 'dikembalikan';

    $data['status_waktu'] = null;
    $data['telat_hari']   = 0;
    $data['total_denda']  = 0;

    $dendaPerHari = 2000;

    if ($data['status_proses'] === 'dikembalikan') {
        $tglBatas   = new \DateTime($data['tanggal_kembali']);
        $tglKembali = new \DateTime($data['tgl_pengembalian']);

        if ($tglKembali > $tglBatas) {
            $data['status_waktu'] = 'telat';
            $data['telat_hari']   = $tglBatas->diff($tglKembali)->days;
            $data['total_denda']  = $data['telat_hari'] * $dendaPerHari;
        } else {
            $data['status_waktu'] = 'tepat';
        }
    }

    return $this->response->setJSON($data);
}



    public function riwayat()
    {
        $anggota = $this->getAnggota();
        if (!$anggota) return redirect()->to('/login');

        $model = new PeminjamanModel();
        $riwayat = $model->getRiwayatAnggota($anggota['id_anggota']);

        return view('anggota/riwayat', [
            'anggota' => $anggota,
            'riwayat' => $riwayat
        ]);
    }

    public function contact()
    {
        $anggota = $this->getAnggota();
        if (!$anggota) return redirect()->to('/login');

        return view('anggota/contact', ['anggota' => $anggota]);
    }
}
