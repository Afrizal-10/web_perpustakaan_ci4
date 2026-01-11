<?php

namespace App\Models;

use CodeIgniter\Model;

class PesanKontakModel extends Model
{
    protected $table      = 'pesan_kontak';
    protected $primaryKey = 'id_pesan';

    protected $allowedFields = [
        'nama_lengkap',
        'npm',
        'email',
        'pesan',
        'created_at',
    ];

    protected $useTimestamps = false;
}
