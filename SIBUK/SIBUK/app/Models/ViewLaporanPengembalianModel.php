<?php

namespace App\Models;

use CodeIgniter\Model;

class ViewLaporanPengembalianModel extends Model
{
    protected $table      = 'view_laporan_pengembalian';
    protected $primaryKey = 'id_pengembalian';
    protected $returnType = 'array';

    protected $allowedFields = [
        'id_pengembalian',
        'kode_peminjaman',
        'nama_anggota',
        'tanggal_kembali',
        'terlambat_hari',
        'denda',
        'keterangan',
        'nama_petugas',
    ];

    protected $useAutoIncrement = false;
    protected $useTimestamps    = false;
}