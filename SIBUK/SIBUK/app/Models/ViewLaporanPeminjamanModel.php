<?php

namespace App\Models;

use CodeIgniter\Model;

class ViewLaporanPeminjamanModel extends Model
{
    protected $table      = 'view_laporan_peminjaman';
    protected $primaryKey = 'id_peminjaman';
    protected $returnType = 'array';

    protected $allowedFields = [
        'id_peminjaman',
        'kode_peminjaman',
        'kode_anggota',
        'nama_anggota',
        'kode_buku',
        'judul_buku',
        'jumlah',
        'tanggal_pinjam',
        'tanggal_jatuh_tempo',
        'status',
        'nama_petugas',
    ];

    protected $useAutoIncrement = false;
    protected $useTimestamps    = false;
}