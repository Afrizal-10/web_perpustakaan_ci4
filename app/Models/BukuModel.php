<?php

namespace App\Models;

use CodeIgniter\Model;

class BukuModel extends Model
{
    protected $table      = 'buku';
    protected $primaryKey = 'id_buku';

    protected $allowedFields = [
        'judul',
        'penulis',
        'tahun_terbit',
        'tahun_registrasi',
        'penerbit',
        'jumlah',
        'deskripsi',
        'cover'
    ];

    protected $useTimestamps = false;
}