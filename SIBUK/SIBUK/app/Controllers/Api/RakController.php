<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class RakController extends ResourceController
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
        $data = $this->db->table('rak')
            ->orderBy('id_rak', 'DESC')
            ->get()
            ->getResultArray();

        return $this->respond([
            'status' => true,
            'message' => 'Data rak berhasil diambil',
            'data' => $data
        ]);
    }

    public function show($id = null)
    {
        $data = $this->db->table('rak')
            ->where('id_rak', $id)
            ->get()
            ->getRowArray();

        if (!$data) {
            return $this->respond([
                'status' => false,
                'message' => 'Data rak tidak ditemukan'
            ], 404);
        }

        return $this->respond([
            'status' => true,
            'message' => 'Detail rak berhasil diambil',
            'data' => $data
        ]);
    }

    public function create()
    {
        $input = $this->input();

        $data = [
            'nama_rak' => $input['nama_rak'] ?? null,
            'lokasi'   => $input['lokasi'] ?? null,
        ];

        if (!$data['nama_rak']) {
            return $this->respond([
                'status' => false,
                'message' => 'Nama rak wajib diisi'
            ], 400);
        }

        $this->db->table('rak')->insert($data);

        return $this->respondCreated([
            'status' => true,
            'message' => 'Data rak berhasil ditambahkan'
        ]);
    }

    public function update($id = null)
    {
        $input = $this->input();

        $cek = $this->db->table('rak')
            ->where('id_rak', $id)
            ->get()
            ->getRowArray();

        if (!$cek) {
            return $this->respond([
                'status' => false,
                'message' => 'Data rak tidak ditemukan'
            ], 404);
        }

        $data = [
            'nama_rak' => $input['nama_rak'] ?? null,
            'lokasi'   => $input['lokasi'] ?? null,
        ];

        $data = array_filter($data, fn($value) => $value !== null);

        $this->db->table('rak')
            ->where('id_rak', $id)
            ->update($data);

        return $this->respond([
            'status' => true,
            'message' => 'Data rak berhasil diupdate'
        ]);
    }

    public function delete($id = null)
    {
        $cek = $this->db->table('rak')
            ->where('id_rak', $id)
            ->get()
            ->getRowArray();

        if (!$cek) {
            return $this->respond([
                'status' => false,
                'message' => 'Data rak tidak ditemukan'
            ], 404);
        }

        $this->db->table('rak')
            ->where('id_rak', $id)
            ->delete();

        return $this->respondDeleted([
            'status' => true,
            'message' => 'Data rak berhasil dihapus'
        ]);
    }
}