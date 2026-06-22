<?php

namespace App\Models;

use CodeIgniter\Model;

class PengembalianModel extends Model
{
    protected $table            = 'pengembalian';
    protected $primaryKey       = 'id_pengembalian';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'id_peminjaman',
        'id_petugas',
        'tanggal_kembali',
        'terlambat_hari',
        'denda',
        'keterangan',
        'created_at',
    ];

    protected $useTimestamps = false;
}