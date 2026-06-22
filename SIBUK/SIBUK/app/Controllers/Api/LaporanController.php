<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class LaporanController extends ResourceController
{
    protected $format = 'json';
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    /**
     * LAPORAN PEMINJAMAN
     * GET /laporan/peminjaman
     */
    public function peminjaman()
    {
        $tanggalAwal = $this->request->getGet('tanggal_awal');
        $tanggalAkhir = $this->request->getGet('tanggal_akhir');
        $status = $this->request->getGet('status');

        $builder = $this->db->table('peminjaman');

        $builder->select("
            peminjaman.*,
            anggota.kode_anggota,
            anggota.nama_anggota,
            petugas.nama_petugas
        ");

        $builder->join(
            'anggota',
            'anggota.id_anggota = peminjaman.id_anggota',
            'left'
        );

        $builder->join(
            'petugas',
            'petugas.id_petugas = peminjaman.id_petugas',
            'left'
        );

        if (!empty($tanggalAwal)) {
            $builder->where('tanggal_pinjam >=', $tanggalAwal);
        }

        if (!empty($tanggalAkhir)) {
            $builder->where('tanggal_pinjam <=', $tanggalAkhir);
        }

        if (!empty($status)) {
            $builder->where('peminjaman.status', $status);
        }

        $builder->orderBy('tanggal_pinjam', 'DESC');

        $data = $builder->get()->getResultArray();

        foreach ($data as &$row) {

            $row['detail_buku'] = $this->db
                ->table('detail_peminjaman')
                ->select("
                    detail_peminjaman.*,
                    buku.kode_buku,
                    buku.judul_buku
                ")
                ->join(
                    'buku',
                    'buku.id_buku = detail_peminjaman.id_buku',
                    'left'
                )
                ->where(
                    'detail_peminjaman.id_peminjaman',
                    $row['id_peminjaman']
                )
                ->get()
                ->getResultArray();
        }

        return $this->respond([
            'status' => true,
            'message' => 'Laporan peminjaman berhasil diambil',
            'jumlah_data' => count($data),
            'data' => $data
        ]);
    }

    /**
     * LAPORAN PENGEMBALIAN
     * GET /laporan/pengembalian
     */
    public function pengembalian()
    {
        $tanggalAwal = $this->request->getGet('tanggal_awal');
        $tanggalAkhir = $this->request->getGet('tanggal_akhir');

        $builder = $this->db->table('pengembalian');

        $builder->select("
            pengembalian.*,
            peminjaman.kode_peminjaman,
            anggota.nama_anggota,
            petugas.nama_petugas
        ");

        $builder->join(
            'peminjaman',
            'peminjaman.id_peminjaman = pengembalian.id_peminjaman',
            'left'
        );

        $builder->join(
            'anggota',
            'anggota.id_anggota = peminjaman.id_anggota',
            'left'
        );

        $builder->join(
            'petugas',
            'petugas.id_petugas = pengembalian.id_petugas',
            'left'
        );

        if (!empty($tanggalAwal)) {
            $builder->where(
                'tanggal_kembali >=',
                $tanggalAwal
            );
        }

        if (!empty($tanggalAkhir)) {
            $builder->where(
                'tanggal_kembali <=',
                $tanggalAkhir
            );
        }

        $builder->orderBy(
            'tanggal_kembali',
            'DESC'
        );

        $data = $builder->get()->getResultArray();

        return $this->respond([
            'status' => true,
            'message' => 'Laporan pengembalian berhasil diambil',
            'jumlah_data' => count($data),
            'data' => $data
        ]);
    }
}