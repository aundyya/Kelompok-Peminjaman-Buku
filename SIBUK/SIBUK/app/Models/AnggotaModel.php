<?php

namespace App\Models;

use CodeIgniter\Model;

class AnggotaModel extends Model
{
    protected $table            = 'anggota';
    protected $primaryKey       = 'id_anggota';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';

    protected $allowedFields = [
        'kode_anggota',
        'nama_anggota',
        'jenis_kelamin',
        'alamat',
        'no_hp',
        'tanggal_daftar',
        'status',
    ];

    protected $useTimestamps = false;
}