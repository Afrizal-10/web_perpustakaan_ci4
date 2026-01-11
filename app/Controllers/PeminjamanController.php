<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PeminjamanModel;
use App\Models\BukuModel;

class PeminjamanController extends BaseController
{
    protected $peminjaman;
    protected $buku;

    public function __construct()
    {
        $this->peminjaman = new PeminjamanModel();
        $this->buku       = new BukuModel();
    }

    // Tampilkan daftar peminjaman
    public function index()
    {
        return view('admin/peminjaman', [
            'title'      => 'Daftar Peminjaman',
            'peminjaman' => $this->peminjaman->getPeminjamanDetail()
        ]);
    }

    // Simpan peminjaman baru
    public function store()
    {
        $id_buku = $this->request->getPost('id_buku');
        $jumlah  = $this->request->getPost('jumlah_pinjam');

        $dataBuku = $this->buku->find($id_buku);
        if ($dataBuku['jumlah'] < $jumlah) {
            return $this->response->setJSON([
                'status'  => false,
                'message' => 'Stok buku tidak mencukupi!'
            ]);
        }

        $this->peminjaman->insert([
            'id_buku'         => $id_buku,
            'id_anggota'      => $this->request->getPost('id_anggota'),
            'tanggal_pinjam'  => $this->request->getPost('tanggal_pinjam'),
            'tanggal_kembali' => $this->request->getPost('tanggal_kembali'),
            'jumlah_pinjam'   => $jumlah,
            'status'          => 'dipinjam'
        ]);

        $stokBaru = $dataBuku['jumlah'] - $jumlah;
        $this->buku->update($id_buku, ['jumlah' => $stokBaru]);

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'Peminjaman berhasil dicatat'
        ]);
    }

// Peminjaman Buku Oleh Anggota
    public function pinjam()
    {
    $idBuku   = $this->request->getPost('id_buku');
    $jumlah   = $this->request->getPost('jumlah_pinjam');

    // ambil id anggota dari session
    $idAnggota = session()->get('id_anggota');

    if (!$idAnggota) {
        return redirect()->to('/login')
                         ->with('error', 'Silakan login terlebih dahulu');
    }

    $dataBuku = $this->buku->find($idBuku);

    if (!$dataBuku || $dataBuku['jumlah'] < $jumlah) {
        return redirect()->back()
                         ->with('error', 'Stok buku tidak mencukupi');
    }

    // simpan peminjaman
    $this->peminjaman->insert([
        'id_buku'         => $idBuku,
        'id_anggota'      => $idAnggota,
        'tanggal_pinjam'  => $this->request->getPost('tanggal_pinjam'),
        'tanggal_kembali' => $this->request->getPost('tanggal_kembali'),
        'jumlah_pinjam'   => $jumlah,
        'status'          => 'dipinjam'
    ]);

    // kurangi stok
    $this->buku->update($idBuku, [
        'jumlah' => $dataBuku['jumlah'] - $jumlah
    ]);

    return redirect()->to('/anggota/riwayat')
                     ->with('success', 'Buku berhasil dipinjam');
    }

    // Hapus Riwayat Buku Peminjaman
    public function hapusRiwayat($id)
    {
        $model = new PeminjamanModel();

        $data = $model->find($id);

        if (!$data) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Data tidak ditemukan'
            ]);
        }

        // soft delete / sembunyikan
        $model->update($id, ['is_hidden' => 1]);

        return $this->response->setJSON([
            'success' => true
        ]);
    }


    // Hapus peminjaman (history)
    public function delete($id)
    {
        $this->peminjaman->delete($id);
        return redirect()->to('/admin/peminjaman')->with('success', 'Data berhasil dihapus');
    }
}
