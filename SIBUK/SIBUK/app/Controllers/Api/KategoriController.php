<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class KategoriController extends ResourceController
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
        $data = $this->db->table('kategori')
            ->orderBy('id_kategori', 'DESC')
            ->get()
            ->getResultArray();

        return $this->respond([
            'status' => true,
            'message' => 'Data kategori berhasil diambil',
            'data' => $data
        ]);
    }

    public function show($id = null)
    {
        $data = $this->db->table('kategori')
            ->where('id_kategori', $id)
            ->get()
            ->getRowArray();

        if (!$data) {
            return $this->respond([
                'status' => false,
                'message' => 'Data kategori tidak ditemukan'
            ], 404);
        }

        return $this->respond([
            'status' => true,
            'message' => 'Detail kategori berhasil diambil',
            'data' => $data
        ]);
    }

    public function create()
    {
        $input = $this->input();

        $data = [
            'nama_kategori' => $input['nama_kategori'] ?? null,
        ];

        if (!$data['nama_kategori']) {
            return $this->respond([
                'status' => false,
                'message' => 'Nama kategori wajib diisi'
            ], 400);
        }

        $this->db->table('kategori')->insert($data);

        return $this->respondCreated([
            'status' => true,
            'message' => 'Data kategori berhasil ditambahkan'
        ]);
    }

    public function update($id = null)
    {
        $input = $this->input();

        $cek = $this->db->table('kategori')
            ->where('id_kategori', $id)
            ->get()
            ->getRowArray();

        if (!$cek) {
            return $this->respond([
                'status' => false,
                'message' => 'Data kategori tidak ditemukan'
            ], 404);
        }

        $data = [
            'nama_kategori' => $input['nama_kategori'] ?? null,
        ];

        $data = array_filter($data, fn($value) => $value !== null);

        $this->db->table('kategori')
            ->where('id_kategori', $id)
            ->update($data);

        return $this->respond([
            'status' => true,
            'message' => 'Data kategori berhasil diupdate'
        ]);
    }

    public function delete($id = null)
    {
        $cek = $this->db->table('kategori')
            ->where('id_kategori', $id)
            ->get()
            ->getRowArray();

        if (!$cek) {
            return $this->respond([
                'status' => false,
                'message' => 'Data kategori tidak ditemukan'
            ], 404);
        }

        $this->db->table('kategori')
            ->where('id_kategori', $id)
            ->delete();

        return $this->respondDeleted([
            'status' => true,
            'message' => 'Data kategori berhasil dihapus'
        ]);
    }
}