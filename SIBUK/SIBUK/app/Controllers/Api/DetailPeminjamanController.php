<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class DetailPeminjamanController extends ResourceController
{
    protected $format = 'json';
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        $data = $this->db->table('detail_peminjaman')
            ->select('
                detail_peminjaman.*,
                peminjaman.kode_peminjaman,
                buku.kode_buku,
                buku.judul_buku
            ')
            ->join('peminjaman', 'peminjaman.id_peminjaman = detail_peminjaman.id_peminjaman', 'left')
            ->join('buku', 'buku.id_buku = detail_peminjaman.id_buku', 'left')
            ->orderBy('detail_peminjaman.id_detail', 'DESC')
            ->get()
            ->getResultArray();

        return $this->respond([
            'status' => true,
            'message' => 'Data detail peminjaman berhasil diambil',
            'data' => $data
        ]);
    }

    public function show($id = null)
    {
        $data = $this->db->table('detail_peminjaman')
            ->select('
                detail_peminjaman.*,
                peminjaman.kode_peminjaman,
                buku.kode_buku,
                buku.judul_buku
            ')
            ->join('peminjaman', 'peminjaman.id_peminjaman = detail_peminjaman.id_peminjaman', 'left')
            ->join('buku', 'buku.id_buku = detail_peminjaman.id_buku', 'left')
            ->where('detail_peminjaman.id_detail', $id)
            ->get()
            ->getRowArray();

        if (!$data) {
            return $this->respond([
                'status' => false,
                'message' => 'Detail peminjaman tidak ditemukan'
            ], 404);
        }

        return $this->respond([
            'status' => true,
            'message' => 'Detail peminjaman berhasil diambil',
            'data' => $data
        ]);
    }
}