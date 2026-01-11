<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table            = 'peminjaman';
    protected $primaryKey       = 'id_peminjaman';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields    = [
        'id_buku',
        'id_anggota',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
        'jumlah_pinjam',
        'is_hidden'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // ADMIN
    public function getPeminjamanDetail()
    {
        return $this->select('peminjaman.*, buku.judul, anggota.nama')
            ->join('buku', 'buku.id_buku = peminjaman.id_buku')
            ->join('anggota', 'anggota.id_anggota = peminjaman.id_anggota')
            ->findAll();
    }

    public function getRiwayatAnggota($idAnggota)
    {
    return $this->select('
            peminjaman.*,
            buku.judul,
            buku.cover,
            pengembalian.id_pengembalian,
            pengembalian.tgl_pengembalian,
            denda.jumlah_denda,
            denda.status AS status_denda
        ')
        ->join('buku', 'buku.id_buku = peminjaman.id_buku')
        ->join('pengembalian', 'pengembalian.id_peminjaman = peminjaman.id_peminjaman', 'left')
        ->join('denda', 'denda.id_pengembalian = pengembalian.id_pengembalian', 'left')
        ->where('peminjaman.id_anggota', $idAnggota)
        ->orderBy('peminjaman.created_at', 'DESC')
        ->where('peminjaman.is_hidden', 0)
        ->findAll();
    }

    public function getDetailRiwayat($idPeminjaman)
    {
    return $this->select('
            peminjaman.*,
            buku.judul,
            buku.penulis,
            buku.cover,
            anggota.nama,
            pengembalian.id_pengembalian,
            pengembalian.tgl_pengembalian,
            denda.jumlah_denda,
            denda.status AS status_denda
        ')
        ->join('buku', 'buku.id_buku = peminjaman.id_buku')
        ->join('anggota', 'anggota.id_anggota = peminjaman.id_anggota')
        ->join('pengembalian', 'pengembalian.id_peminjaman = peminjaman.id_peminjaman', 'left')
        ->join('denda', 'denda.id_pengembalian = pengembalian.id_pengembalian', 'left')
        ->where('peminjaman.id_peminjaman', $idPeminjaman)
        ->first(); 
    }
}
