<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class BukuController extends ResourceController
{
    protected $format = 'json';
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    private function input()
    {
        $json = $this->request->getJSON(true);
        return $json ?? $this->request->getVar();
    }

    public function index()
    {
        $keyword = $this->request->getGet('keyword');

        $builder = $this->db->table('buku');
        $builder->select('
            buku.*,
            kategori.nama_kategori,
            rak.nama_rak,
            rak.lokasi
        ');

        $builder->join(
            'kategori',
            'kategori.id_kategori = buku.id_kategori',
            'left'
        );

        $builder->join(
            'rak',
            'rak.id_rak = buku.id_rak',
            'left'
        );

        if ($keyword) {
            $builder->groupStart()
                ->like('buku.kode_buku', $keyword)
                ->orLike('buku.judul_buku', $keyword)
                ->orLike('buku.penulis', $keyword)
                ->orLike('buku.penerbit', $keyword)
                ->groupEnd();
        }

        $data = $builder
            ->orderBy('buku.id_buku', 'DESC')
            ->get()
            ->getResultArray();

        return $this->respond([
            'status' => true,
            'message' => 'Data buku berhasil diambil',
            'data' => $data
        ]);
    }

    public function show($id = null)
    {
        $data = $this->db->table('buku')
            ->select('
                buku.*,
                kategori.nama_kategori,
                rak.nama_rak,
                rak.lokasi
            ')
            ->join(
                'kategori',
                'kategori.id_kategori = buku.id_kategori',
                'left'
            )
            ->join(
                'rak',
                'rak.id_rak = buku.id_rak',
                'left'
            )
            ->where('buku.id_buku', $id)
            ->get()
            ->getRowArray();

        if (!$data) {
            return $this->respond([
                'status' => false,
                'message' => 'Data buku tidak ditemukan'
            ], 404);
        }

        return $this->respond([
            'status' => true,
            'message' => 'Detail buku berhasil diambil',
            'data' => $data
        ]);
    }

    public function create()
    {
        $input = $this->input();

        if (empty($input['judul_buku'])) {
            return $this->respond([
                'status' => false,
                'message' => 'Judul buku wajib diisi'
            ], 400);
        }

        // Generate kode buku otomatis
        $last = $this->db->table('buku')
            ->select('id_buku')
            ->orderBy('id_buku', 'DESC')
            ->get()
            ->getRowArray();

        $nextId = ($last['id_buku'] ?? 0) + 1;

        $kodeBuku = 'BKU' . str_pad(
            $nextId,
            4,
            '0',
            STR_PAD_LEFT
        );

        $data = [
            'kode_buku'    => $kodeBuku,
            'judul_buku'   => $input['judul_buku'],
            'penulis'      => $input['penulis'] ?? '',
            'penerbit'     => $input['penerbit'] ?? '',
            'tahun_terbit' => $input['tahun_terbit'] ?? null,
            'id_kategori'  => $input['id_kategori'] ?? null,
            'id_rak'       => $input['id_rak'] ?? null,
            'stok'         => $input['stok'] ?? 0,
        ];

        $insert = $this->db->table('buku')->insert($data);

        if (!$insert) {
            return $this->respond([
                'status' => false,
                'message' => 'Gagal menambahkan buku'
            ], 400);
        }

        return $this->respondCreated([
            'status' => true,
            'message' => 'Data buku berhasil ditambahkan',
            'data' => $data
        ]);
    }

    public function update($id = null)
    {
        $input = $this->input();

        $cek = $this->db->table('buku')
            ->where('id_buku', $id)
            ->get()
            ->getRowArray();

        if (!$cek) {
            return $this->respond([
                'status' => false,
                'message' => 'Data buku tidak ditemukan'
            ], 404);
        }

        $data = [
            'judul_buku'   => $input['judul_buku'] ?? $cek['judul_buku'],
            'penulis'      => $input['penulis'] ?? $cek['penulis'],
            'penerbit'     => $input['penerbit'] ?? $cek['penerbit'],
            'tahun_terbit' => $input['tahun_terbit'] ?? $cek['tahun_terbit'],
            'id_kategori'  => $input['id_kategori'] ?? $cek['id_kategori'],
            'id_rak'       => $input['id_rak'] ?? $cek['id_rak'],
            'stok'         => $input['stok'] ?? $cek['stok'],
        ];

        $this->db->table('buku')
            ->where('id_buku', $id)
            ->update($data);

        return $this->respond([
            'status' => true,
            'message' => 'Data buku berhasil diupdate'
        ]);
    }

    public function delete($id = null)
    {
        $cek = $this->db->table('buku')
            ->where('id_buku', $id)
            ->get()
            ->getRowArray();

        if (!$cek) {
            return $this->respond([
                'status' => false,
                'message' => 'Data buku tidak ditemukan'
            ], 404);
        }

        $this->db->table('buku')
            ->where('id_buku', $id)
            ->delete();

        return $this->respondDeleted([
            'status' => true,
            'message' => 'Data buku berhasil dihapus'
        ]);
    }
}