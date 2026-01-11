<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PengembalianModel;
use App\Models\PeminjamanModel;
use App\Models\BukuModel;

class PengembalianController extends BaseController
{
    protected $pengembalian;
    protected $peminjaman;
    protected $buku;

    public function __construct()
    {
        $this->pengembalian = new PengembalianModel();
        $this->peminjaman   = new PeminjamanModel();
        $this->buku         = new BukuModel();
    }

    // Tampilkan daftar pengembalian
    public function index()
    {
        return view('admin/pengembalian', [
            'title' => 'Daftar Pengembalian',
            'pengembalian' => $this->pengembalian->getPengembalianDetail()
        ]);
    }

    // Proses pengembalian dari peminjaman
    public function kembalikan($id_peminjaman)
    {
    $dataPinjam = $this->peminjaman->find($id_peminjaman);

    if (!$dataPinjam || $dataPinjam['status'] != 'dipinjam') {
        return redirect()->to('/admin/peminjaman')
                         ->with('error', 'Data peminjaman tidak ditemukan atau sudah dikembalikan.');
    }

    $tgl_kembali = new \DateTime($dataPinjam['tanggal_kembali']);
    $tgl_pengembalian = new \DateTime(); // hari ini

    // Hitung keterlambatan
    $interval = $tgl_kembali->diff($tgl_pengembalian);
    $hari_telat = max(0, (int) $interval->format('%r%a'));

    $status_pengembalian = $hari_telat > 0 ? 'telat' : 'tepat';

    // Simpan ke tabel pengembalian
    $this->pengembalian->insert([
        'id_peminjaman'    => $id_peminjaman,
        'tgl_pengembalian' => $tgl_pengembalian->format('Y-m-d'),
        'status'           => $status_pengembalian
    ]);

    // Update status peminjaman
    $this->peminjaman->update($id_peminjaman, ['status' => 'dikembalikan']);

    // Kembalikan stok buku
    $dataBuku = $this->buku->find($dataPinjam['id_buku']);
    $stokBaru = $dataBuku['jumlah'] + $dataPinjam['jumlah_pinjam'];
    $this->buku->update($dataPinjam['id_buku'], ['jumlah' => $stokBaru]);

    // Catat denda jika telat
    if ($hari_telat > 0) {
        $denda = $hari_telat * 2000;
        $db = \Config\Database::connect();
        $db->table('denda')->insert([
            'id_pengembalian' => $this->pengembalian->getInsertID(),
            'jumlah_denda'    => $denda,
            'status'          => 'belum_bayar'
        ]);
    }

    return redirect()->to('/admin/pengembalian')->with('success', 'Buku berhasil dikembalikan');
    }

    public function delete($id_pengembalian)
    {
    $pengembalian = $this->pengembalian->find($id_pengembalian);

    if (!$pengembalian) {
        return redirect()->to('/admin/pengembalian')
                         ->with('error', 'Data pengembalian tidak ditemukan.');
    }

    // Soft delete: record pengembalian hilang dari view, tapi tetap ada di DB
    $this->pengembalian->delete($id_pengembalian);

    return redirect()->to('/admin/pengembalian')
                     ->with('success', 'Data pengembalian berhasil dihapus.');
    }

}
