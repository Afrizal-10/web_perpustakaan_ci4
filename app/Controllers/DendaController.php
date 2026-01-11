<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\DendaModel;
use App\Models\PengembalianModel;
use App\Models\PeminjamanModel;
use App\Models\AnggotaModel;
use App\Models\BukuModel;

class DendaController extends BaseController
{
    protected $dendaModel;
    protected $pengembalianModel;
    protected $peminjamanModel;
    protected $anggotaModel;
    protected $bukuModel;

    public function __construct()
    {
        $this->dendaModel       = new DendaModel();
        $this->pengembalianModel = new PengembalianModel();
        $this->peminjamanModel   = new PeminjamanModel();
        $this->anggotaModel      = new AnggotaModel();
        $this->bukuModel         = new BukuModel();
    }

    // Tampilkan Semua Data Denda
    public function index()
    {
    // Ambil data denda sama detail pengembalian & peminjaman
    $dendaData = $this->dendaModel->getDendaDetail();

    foreach ($dendaData as &$row) {
        // Konversi ke timestamp
        $tgl_kembali = strtotime($row['tanggal_kembali']); // tanggal harus dikembalikan
        $tgl_pengembalian = strtotime($row['tgl_pengembalian']); // tanggal dikembalikan

        // Hitung selisih hari
        $selisih_detik = $tgl_pengembalian - $tgl_kembali;
        $telat = floor($selisih_detik / (60 * 60 * 24)); // hitung hari
        $row['telat'] = max(0, $telat); // jika kurang dari 0, set 0
    }

    return view('admin/denda', [
        'denda' => $dendaData
    ]);
    }

    // Tanda denda sudah dibayar
    public function bayar($id)
    {
        $denda = $this->dendaModel->find($id);

        if (!$denda) {
            return redirect()->to('/admin/denda')->with('error', 'Data denda tidak ditemukan.');
        }

        $this->dendaModel->update($id, ['status' => 'lunas']);

        return redirect()->to('/admin/denda')->with('success', 'Denda berhasil dibayar.');
    }

    // Hapus Data Denda
    public function delete($id)
    {
        $this->dendaModel->delete($id);
        return redirect()->to('/admin/denda')->with('success', 'Data denda berhasil dihapus.');
    }
}
