<?php

namespace App\Models;

use CodeIgniter\Model;

class DendaModel extends Model
{
    protected $table         = 'denda';
    protected $primaryKey    = 'id_denda';
    protected $returnType    = 'array';
    protected $allowedFields = [
        'id_pengembalian',
        'jumlah_denda',
        'status',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function getDendaDetail()
    {
        return $this->select('denda.*, pengembalian.tgl_pengembalian, pengembalian.status as status_pengembalian, 
                              peminjaman.tanggal_kembali, peminjaman.id_anggota, peminjaman.id_buku,
                              anggota.nama, buku.judul')
                    ->join('pengembalian', 'pengembalian.id_pengembalian = denda.id_pengembalian')
                    ->join('peminjaman', 'peminjaman.id_peminjaman = pengembalian.id_peminjaman')
                    ->join('anggota', 'anggota.id_anggota = peminjaman.id_anggota')
                    ->join('buku', 'buku.id_buku = peminjaman.id_buku')
                    ->findAll();
    }
}
