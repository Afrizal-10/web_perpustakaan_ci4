<?php

namespace App\Models;

use CodeIgniter\Model;

class PengembalianModel extends Model
{
    protected $table         = 'pengembalian';
    protected $primaryKey    = 'id_pengembalian';
    protected $returnType    = 'array';

    protected $allowedFields = [
        'id_peminjaman',
        'tgl_pengembalian',
        'status',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    protected $useTimestamps  = true;
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
    protected $deletedField   = 'deleted_at';
    protected $useSoftDeletes = true;

    //RIWAYAT PENGEMBALIAN OLEH ANGGOTA (UNTUK HALAMAN RIWAYAT)
    public function getRiwayatByAnggota($idAnggota)
    {
        return $this->select('
                pengembalian.*,
                peminjaman.tanggal_pinjam,
                peminjaman.tanggal_kembali,
                peminjaman.jumlah_pinjam,
                buku.id_buku,
                buku.judul,
                buku.cover,
                denda.jumlah_denda,
                denda.status AS status_denda
            ')
            ->join('peminjaman', 'peminjaman.id_peminjaman = pengembalian.id_peminjaman')
            ->join('buku', 'buku.id_buku = peminjaman.id_buku')
            ->join('denda', 'denda.id_pengembalian = pengembalian.id_pengembalian', 'left')
            ->where('peminjaman.id_anggota', $idAnggota)
            ->orderBy('pengembalian.created_at', 'DESC')
            ->where('peminjaman.is_hidden', 0)
            ->findAll();
    }

    public function getPengembalianDetail()
    {
    return $this->select('
            pengembalian.*,
            peminjaman.id_peminjaman,
            peminjaman.tanggal_pinjam,
            peminjaman.tanggal_kembali,
            peminjaman.jumlah_pinjam,
            anggota.nama AS nama_anggota,
            buku.judul,
            buku.cover,
            denda.jumlah_denda,
            denda.status AS status_denda
        ')
        ->join('peminjaman', 'peminjaman.id_peminjaman = pengembalian.id_peminjaman')
        ->join('anggota', 'anggota.id_anggota = peminjaman.id_anggota')
        ->join('buku', 'buku.id_buku = peminjaman.id_buku')
        ->join('denda', 'denda.id_pengembalian = pengembalian.id_pengembalian', 'left')
        ->orderBy('pengembalian.created_at', 'DESC')
        ->findAll();
    }
}
