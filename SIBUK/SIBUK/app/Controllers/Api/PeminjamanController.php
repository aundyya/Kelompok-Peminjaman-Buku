<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class PeminjamanController extends ResourceController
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
        $data = $this->db->table('peminjaman')
            ->select('
                peminjaman.*,
                anggota.kode_anggota,
                anggota.nama_anggota,
                petugas.nama_petugas
            ')
            ->join('anggota', 'anggota.id_anggota = peminjaman.id_anggota', 'left')
            ->join('petugas', 'petugas.id_petugas = peminjaman.id_petugas', 'left')
            ->orderBy('peminjaman.id_peminjaman', 'DESC')
            ->get()
            ->getResultArray();

        foreach ($data as &$row) {
            $row['detail_buku'] = $this->db->table('detail_peminjaman')
                ->select('
                    detail_peminjaman.*,
                    buku.kode_buku,
                    buku.judul_buku,
                    buku.penulis,
                    buku.penerbit
                ')
                ->join('buku', 'buku.id_buku = detail_peminjaman.id_buku', 'left')
                ->where('detail_peminjaman.id_peminjaman', $row['id_peminjaman'])
                ->get()
                ->getResultArray();
        }

        return $this->respond([
            'status' => true,
            'message' => 'Data peminjaman berhasil diambil',
            'data' => $data
        ]);
    }

    public function show($id = null)
    {
        $data = $this->db->table('peminjaman')
            ->select('
                peminjaman.*,
                anggota.kode_anggota,
                anggota.nama_anggota,
                anggota.no_hp,
                petugas.nama_petugas
            ')
            ->join('anggota', 'anggota.id_anggota = peminjaman.id_anggota', 'left')
            ->join('petugas', 'petugas.id_petugas = peminjaman.id_petugas', 'left')
            ->where('peminjaman.id_peminjaman', $id)
            ->get()
            ->getRowArray();

        if (!$data) {
            return $this->respond([
                'status' => false,
                'message' => 'Data peminjaman tidak ditemukan'
            ], 404);
        }

        $data['detail_buku'] = $this->db->table('detail_peminjaman')
            ->select('
                detail_peminjaman.*,
                buku.kode_buku,
                buku.judul_buku,
                buku.penulis,
                buku.penerbit
            ')
            ->join('buku', 'buku.id_buku = detail_peminjaman.id_buku', 'left')
            ->where('detail_peminjaman.id_peminjaman', $id)
            ->get()
            ->getResultArray();

        return $this->respond([
            'status' => true,
            'message' => 'Detail peminjaman berhasil diambil',
            'data' => $data
        ]);
    }

    public function create()
    {
        $input = $this->input();

        $idAnggota = $input['id_anggota'] ?? null;
        $idPetugas = $input['id_petugas'] ?? null;
        $tanggalPinjam = $input['tanggal_pinjam'] ?? date('Y-m-d');
        $tanggalJatuhTempo = $input['tanggal_jatuh_tempo'] ?? null;
        $buku = $input['buku'] ?? [];

        if (is_string($buku)) {
            $buku = json_decode($buku, true);
        }

        if (!$idAnggota || !$idPetugas || !$tanggalJatuhTempo || empty($buku)) {
            return $this->respond([
                'status' => false,
                'message' => 'id_anggota, id_petugas, tanggal_jatuh_tempo, dan buku wajib diisi'
            ], 400);
        }

        $anggota = $this->db->table('anggota')
            ->where('id_anggota', $idAnggota)
            ->where('status', 'Aktif')
            ->get()
            ->getRowArray();

        if (!$anggota) {
            return $this->respond([
                'status' => false,
                'message' => 'Anggota tidak ditemukan atau tidak aktif'
            ], 400);
        }

        $petugas = $this->db->table('petugas')
            ->where('id_petugas', $idPetugas)
            ->get()
            ->getRowArray();

        if (!$petugas) {
            return $this->respond([
                'status' => false,
                'message' => 'Petugas tidak ditemukan'
            ], 400);
        }

        $this->db->transStart();

        foreach ($buku as $item) {
            $idBuku = $item['id_buku'] ?? null;
            $jumlah = $item['jumlah'] ?? 1;

            $cekBuku = $this->db->table('buku')
                ->where('id_buku', $idBuku)
                ->get()
                ->getRowArray();

            if (!$cekBuku) {
                $this->db->transRollback();

                return $this->respond([
                    'status' => false,
                    'message' => 'Buku tidak ditemukan'
                ], 400);
            }

            if ($cekBuku['stok'] < $jumlah) {
                $this->db->transRollback();

                return $this->respond([
                    'status' => false,
                    'message' => 'Stok buku ' . $cekBuku['judul_buku'] . ' tidak mencukupi'
                ], 400);
            }
        }

        $kodePeminjaman = 'PMJ' . date('YmdHis');

        $this->db->table('peminjaman')->insert([
            'kode_peminjaman'    => $kodePeminjaman,
            'id_anggota'         => $idAnggota,
            'id_petugas'         => $idPetugas,
            'tanggal_pinjam'     => $tanggalPinjam,
            'tanggal_jatuh_tempo'=> $tanggalJatuhTempo,
            'status'             => 'Dipinjam',
        ]);

        $idPeminjaman = $this->db->insertID();

        foreach ($buku as $item) {
            $idBuku = $item['id_buku'];
            $jumlah = $item['jumlah'] ?? 1;

            $this->db->table('detail_peminjaman')->insert([
                'id_peminjaman' => $idPeminjaman,
                'id_buku'       => $idBuku,
                'jumlah'        => $jumlah,
            ]);

            $this->db->table('buku')
                ->where('id_buku', $idBuku)
                ->set('stok', 'stok - ' . (int)$jumlah, false)
                ->update();
        }

        $this->db->transComplete();

        return $this->respondCreated([
            'status' => true,
            'message' => 'Peminjaman berhasil disimpan',
            'data' => [
                'id_peminjaman' => $idPeminjaman,
                'kode_peminjaman' => $kodePeminjaman
            ]
        ]);
    }

    public function update($id = null)
    {
        $input = $this->input();

        $cek = $this->db->table('peminjaman')
            ->where('id_peminjaman', $id)
            ->get()
            ->getRowArray();

        if (!$cek) {
            return $this->respond([
                'status' => false,
                'message' => 'Data peminjaman tidak ditemukan'
            ], 404);
        }

        $data = [
            'tanggal_pinjam'      => $input['tanggal_pinjam'] ?? null,
            'tanggal_jatuh_tempo' => $input['tanggal_jatuh_tempo'] ?? null,
            'status'              => $input['status'] ?? null,
        ];

        $data = array_filter($data, fn($value) => $value !== null);

        $this->db->table('peminjaman')
            ->where('id_peminjaman', $id)
            ->update($data);

        return $this->respond([
            'status' => true,
            'message' => 'Data peminjaman berhasil diupdate'
        ]);
    }

    public function delete($id = null)
    {
        $cek = $this->db->table('peminjaman')
            ->where('id_peminjaman', $id)
            ->get()
            ->getRowArray();

        if (!$cek) {
            return $this->respond([
                'status' => false,
                'message' => 'Data peminjaman tidak ditemukan'
            ], 404);
        }

        if ($cek['status'] === 'Dipinjam') {
            return $this->respond([
                'status' => false,
                'message' => 'Peminjaman yang masih aktif tidak boleh dihapus'
            ], 400);
        }

        $this->db->table('peminjaman')
            ->where('id_peminjaman', $id)
            ->delete();

        return $this->respondDeleted([
            'status' => true,
            'message' => 'Data peminjaman berhasil dihapus'
        ]);
    }
}