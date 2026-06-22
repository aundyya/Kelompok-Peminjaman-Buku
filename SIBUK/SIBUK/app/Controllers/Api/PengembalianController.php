<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class PengembalianController extends ResourceController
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
        $data = $this->db->table('pengembalian')
            ->select('
                pengembalian.*,
                peminjaman.kode_peminjaman,
                peminjaman.tanggal_pinjam,
                peminjaman.tanggal_jatuh_tempo,
                anggota.kode_anggota,
                anggota.nama_anggota,
                petugas.nama_petugas
            ')
            ->join('peminjaman', 'peminjaman.id_peminjaman = pengembalian.id_peminjaman', 'left')
            ->join('anggota', 'anggota.id_anggota = peminjaman.id_anggota', 'left')
            ->join('petugas', 'petugas.id_petugas = pengembalian.id_petugas', 'left')
            ->orderBy('pengembalian.id_pengembalian', 'DESC')
            ->get()
            ->getResultArray();

        return $this->respond([
            'status' => true,
            'message' => 'Data pengembalian berhasil diambil',
            'data' => $data
        ]);
    }

    public function show($id = null)
    {
        $data = $this->db->table('pengembalian')
            ->select('
                pengembalian.*,
                peminjaman.kode_peminjaman,
                peminjaman.tanggal_pinjam,
                peminjaman.tanggal_jatuh_tempo,
                anggota.kode_anggota,
                anggota.nama_anggota,
                petugas.nama_petugas
            ')
            ->join('peminjaman', 'peminjaman.id_peminjaman = pengembalian.id_peminjaman', 'left')
            ->join('anggota', 'anggota.id_anggota = peminjaman.id_anggota', 'left')
            ->join('petugas', 'petugas.id_petugas = pengembalian.id_petugas', 'left')
            ->where('pengembalian.id_pengembalian', $id)
            ->get()
            ->getRowArray();

        if (!$data) {
            return $this->respond([
                'status' => false,
                'message' => 'Data pengembalian tidak ditemukan'
            ], 404);
        }

        return $this->respond([
            'status' => true,
            'message' => 'Detail pengembalian berhasil diambil',
            'data' => $data
        ]);
    }

    public function create()
    {
        $input = $this->input();

        $idPeminjaman = $input['id_peminjaman'] ?? null;
        $idPetugas = $input['id_petugas'] ?? null;
        $tanggalKembali = $input['tanggal_kembali'] ?? date('Y-m-d');
        $dendaPerHari = $input['denda_per_hari'] ?? 1000;
        $keterangan = $input['keterangan'] ?? 'Buku telah dikembalikan';

        if (!$idPeminjaman || !$idPetugas) {
            return $this->respond([
                'status' => false,
                'message' => 'id_peminjaman dan id_petugas wajib diisi'
            ], 400);
        }

        $peminjaman = $this->db->table('peminjaman')
            ->where('id_peminjaman', $idPeminjaman)
            ->get()
            ->getRowArray();

        if (!$peminjaman) {
            return $this->respond([
                'status' => false,
                'message' => 'Data peminjaman tidak ditemukan'
            ], 404);
        }

        if ($peminjaman['status'] === 'Dikembalikan') {
            return $this->respond([
                'status' => false,
                'message' => 'Peminjaman ini sudah dikembalikan'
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

        $cekPengembalian = $this->db->table('pengembalian')
            ->where('id_peminjaman', $idPeminjaman)
            ->get()
            ->getRowArray();

        if ($cekPengembalian) {
            return $this->respond([
                'status' => false,
                'message' => 'Data pengembalian sudah ada'
            ], 400);
        }

        $jatuhTempo = strtotime($peminjaman['tanggal_jatuh_tempo']);
        $kembali = strtotime($tanggalKembali);

        $terlambatHari = 0;

        if ($kembali > $jatuhTempo) {
            $terlambatHari = floor(($kembali - $jatuhTempo) / (60 * 60 * 24));
        }

        $denda = $terlambatHari * $dendaPerHari;

        $this->db->transStart();

        $this->db->table('pengembalian')->insert([
            'id_peminjaman' => $idPeminjaman,
            'id_petugas' => $idPetugas,
            'tanggal_kembali' => $tanggalKembali,
            'terlambat_hari' => $terlambatHari,
            'denda' => $denda,
            'keterangan' => $keterangan,
        ]);

        $detail = $this->db->table('detail_peminjaman')
            ->where('id_peminjaman', $idPeminjaman)
            ->get()
            ->getResultArray();

        foreach ($detail as $item) {
            $this->db->table('buku')
                ->where('id_buku', $item['id_buku'])
                ->set('stok', 'stok + ' . (int)$item['jumlah'], false)
                ->update();
        }

        $this->db->table('peminjaman')
            ->where('id_peminjaman', $idPeminjaman)
            ->update([
                'status' => 'Dikembalikan'
            ]);

        $this->db->transComplete();

        return $this->respondCreated([
            'status' => true,
            'message' => 'Pengembalian berhasil disimpan',
            'data' => [
                'id_peminjaman' => $idPeminjaman,
                'tanggal_kembali' => $tanggalKembali,
                'terlambat_hari' => $terlambatHari,
                'denda' => $denda
            ]
        ]);
    }
}