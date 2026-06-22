<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class PetugasController extends ResourceController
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
        $data = $this->db->table('petugas')
            ->orderBy('id_petugas', 'DESC')
            ->get()
            ->getResultArray();

        return $this->respond([
            'status' => true,
            'message' => 'Data petugas berhasil diambil',
            'data' => $data
        ]);
    }

    public function show($id = null)
    {
        $data = $this->db->table('petugas')
            ->where('id_petugas', $id)
            ->get()
            ->getRowArray();

        if (!$data) {
            return $this->respond([
                'status' => false,
                'message' => 'Data petugas tidak ditemukan'
            ], 404);
        }

        return $this->respond([
            'status' => true,
            'message' => 'Detail petugas berhasil diambil',
            'data' => $data
        ]);
    }

    public function create()
    {
        $input = $this->input();

        $data = [
            'nama_petugas' => $input['nama_petugas'] ?? null,
            'username'     => $input['username'] ?? null,
            'password'     => $input['password'] ?? null,
            'level'        => $input['level'] ?? 'petugas',
        ];

        if (!$data['nama_petugas'] || !$data['username'] || !$data['password']) {
            return $this->respond([
                'status' => false,
                'message' => 'Nama petugas, username, dan password wajib diisi'
            ], 400);
        }

        $cek = $this->db->table('petugas')
            ->where('username', $data['username'])
            ->get()
            ->getRowArray();

        if ($cek) {
            return $this->respond([
                'status' => false,
                'message' => 'Username sudah digunakan'
            ], 400);
        }

        $this->db->table('petugas')->insert($data);

        return $this->respondCreated([
            'status' => true,
            'message' => 'Data petugas berhasil ditambahkan'
        ]);
    }

    public function update($id = null)
    {
        $input = $this->input();

        $cek = $this->db->table('petugas')
            ->where('id_petugas', $id)
            ->get()
            ->getRowArray();

        if (!$cek) {
            return $this->respond([
                'status' => false,
                'message' => 'Data petugas tidak ditemukan'
            ], 404);
        }

        $data = [
            'nama_petugas' => $input['nama_petugas'] ?? null,
            'username'     => $input['username'] ?? null,
            'password'     => $input['password'] ?? null,
            'level'        => $input['level'] ?? null,
        ];

        $data = array_filter($data, fn($value) => $value !== null);

        $this->db->table('petugas')
            ->where('id_petugas', $id)
            ->update($data);

        return $this->respond([
            'status' => true,
            'message' => 'Data petugas berhasil diupdate'
        ]);
    }

    public function delete($id = null)
    {
        $cek = $this->db->table('petugas')
            ->where('id_petugas', $id)
            ->get()
            ->getRowArray();

        if (!$cek) {
            return $this->respond([
                'status' => false,
                'message' => 'Data petugas tidak ditemukan'
            ], 404);
        }

        $this->db->table('petugas')
            ->where('id_petugas', $id)
            ->delete();

        return $this->respondDeleted([
            'status' => true,
            'message' => 'Data petugas berhasil dihapus'
        ]);
    }
}