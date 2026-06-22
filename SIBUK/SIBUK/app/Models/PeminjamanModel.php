<?php

namespace App\Models;

use CodeIgniter\Model;

class PeminjamanModel extends Model
{
    protected $table            = 'peminjaman';
    protected $primaryKey       = 'id_peminjaman';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'kode_peminjaman',
        'id_anggota',
        'id_petugas',
        'tanggal_pinjam',
        'tanggal_jatuh_tempo',
        'status',
        'created_at',
    ];

    protected $useTimestamps = false;
}