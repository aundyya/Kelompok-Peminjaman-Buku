<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class AnggotaController extends ResourceController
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

        $builder = $this->db->table('anggota');

        if ($keyword) {
            $builder->groupStart()
                ->like('kode_anggota', $keyword)
                ->orLike('nama_anggota', $keyword)
                ->orLike('alamat', $keyword)
                ->orLike('no_hp', $keyword)
                ->groupEnd();
        }

        $data = $builder
            ->orderBy('id_anggota', 'DESC')
            ->get()
            ->getResultArray();

        return $this->respond([
            'status' => true,
            'message' => 'Data anggota berhasil diambil',
            'data' => $data
        ]);
    }

    public function show($id = null)
    {
        $data = $this->db->table('anggota')
            ->where('id_anggota', $id)
            ->get()
            ->getRowArray();

        if (!$data) {
            return $this->respond([
                'status' => false,
                'message' => 'Data anggota tidak ditemukan'
            ], 404);
        }

        return $this->respond([
            'status' => true,
            'message' => 'Detail anggota berhasil diambil',
            'data' => $data
        ]);
    }

    public function create()
    {
        $input = $this->input();

        if (
            empty($input['nama_anggota']) ||
            empty($input['jenis_kelamin'])
        ) {
            return $this->respond([
                'status' => false,
                'message' => 'Nama anggota dan jenis kelamin wajib diisi'
            ], 400);
        }

        // Generate kode anggota otomatis
        $last = $this->db->table('anggota')
            ->select('id_anggota')
            ->orderBy('id_anggota', 'DESC')
            ->get()
            ->getRowArray();

        $nextId = ($last['id_anggota'] ?? 0) + 1;

        $kodeAnggota = 'AGT' . str_pad(
            $nextId,
            4,
            '0',
            STR_PAD_LEFT
        );

        $data = [
            'kode_anggota'   => $kodeAnggota,
            'nama_anggota'   => $input['nama_anggota'],
            'jenis_kelamin'  => $input['jenis_kelamin'],
            'alamat'         => $input['alamat'] ?? '',
            'no_hp'          => $input['no_hp'] ?? '',
            'tanggal_daftar' => date('Y-m-d'),
            'status'         => $input['status'] ?? 'Aktif',
        ];

        $insert = $this->db->table('anggota')->insert($data);

        if (!$insert) {
            return $this->respond([
                'status' => false,
                'message' => 'Gagal menambahkan anggota'
            ], 400);
        }

        return $this->respondCreated([
            'status' => true,
            'message' => 'Data anggota berhasil ditambahkan',
            'data' => $data
        ]);
    }

    public function update($id = null)
    {
        $input = $this->input();

        $cek = $this->db->table('anggota')
            ->where('id_anggota', $id)
            ->get()
            ->getRowArray();

        if (!$cek) {
            return $this->respond([
                'status' => false,
                'message' => 'Data anggota tidak ditemukan'
            ], 404);
        }

        $data = [
            'nama_anggota'  => $input['nama_anggota'] ?? $cek['nama_anggota'],
            'jenis_kelamin' => $input['jenis_kelamin'] ?? $cek['jenis_kelamin'],
            'alamat'        => $input['alamat'] ?? $cek['alamat'],
            'no_hp'         => $input['no_hp'] ?? $cek['no_hp'],
            'status'        => $input['status'] ?? $cek['status'],
        ];

        $this->db->table('anggota')
            ->where('id_anggota', $id)
            ->update($data);

        return $this->respond([
            'status' => true,
            'message' => 'Data anggota berhasil diupdate'
        ]);
    }

    public function delete($id = null)
    {
        $cek = $this->db->table('anggota')
            ->where('id_anggota', $id)
            ->get()
            ->getRowArray();

        if (!$cek) {
            return $this->respond([
                'status' => false,
                'message' => 'Data anggota tidak ditemukan'
            ], 404);
        }

        $this->db->table('anggota')
            ->where('id_anggota', $id)
            ->delete();

        return $this->respondDeleted([
            'status' => true,
            'message' => 'Data anggota berhasil dihapus'
        ]);
    }
}