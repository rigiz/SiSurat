<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SuratKeluar;

class SuratKeluarSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nomor_surat'   => 'SK/2026/001',
                'tanggal_surat' => '2026-01-07',
                'tujuan'        => 'Dinas Pendidikan Kota',
                'perihal'       => 'Konfirmasi Kehadiran Rapat Koordinasi',
                'keterangan'    => 'Surat konfirmasi kehadiran rapat koordinasi',
                'status'        => 'selesai',
                'created_by'    => 1,
            ],
            [
                'nomor_surat'   => 'SK/2026/002',
                'tanggal_surat' => '2026-01-15',
                'tujuan'        => 'BPJS Ketenagakerjaan',
                'perihal'       => 'Pembayaran Iuran Januari 2026',
                'keterangan'    => 'Bukti pembayaran iuran BPJS Ketenagakerjaan',
                'status'        => 'selesai',
                'created_by'    => 1,
            ],
            [
                'nomor_surat'   => 'SK/2026/003',
                'tanggal_surat' => '2026-02-10',
                'tujuan'        => 'Kantor Pajak Pratama',
                'perihal'       => 'Pengiriman Laporan SPT Tahunan 2025',
                'keterangan'    => 'Laporan SPT tahunan perusahaan tahun 2025',
                'status'        => 'terkirim',
                'created_by'    => 1,
            ],
            [
                'nomor_surat'   => 'SK/2026/004',
                'tanggal_surat' => '2026-02-20',
                'tujuan'        => 'PT Mitra Jaya Abadi',
                'perihal'       => 'Penawaran Kerjasama Distribusi',
                'keterangan'    => 'Proposal kerjasama distribusi produk',
                'status'        => 'selesai',
                'created_by'    => 1,
            ],
            [
                'nomor_surat'   => 'SK/2026/005',
                'tanggal_surat' => '2026-03-05',
                'tujuan'        => 'Kementerian Tenaga Kerja',
                'perihal'       => 'Laporan Data Karyawan 2026',
                'keterangan'    => 'Laporan jumlah dan data karyawan aktif',
                'status'        => 'selesai',
                'created_by'    => 1,
            ],
            [
                'nomor_surat'   => 'SK/2026/006',
                'tanggal_surat' => '2026-03-15',
                'tujuan'        => 'PT Supplier Utama',
                'perihal'       => 'Persetujuan Kerjasama Pengadaan',
                'keterangan'    => 'Surat persetujuan kerjasama pengadaan peralatan',
                'status'        => 'terkirim',
                'created_by'    => 1,
            ],
            [
                'nomor_surat'   => 'SK/2026/007',
                'tanggal_surat' => '2026-04-03',
                'tujuan'        => 'Dinas Kesehatan',
                'perihal'       => 'Konfirmasi Jadwal Pemeriksaan Kesehatan',
                'keterangan'    => 'Konfirmasi jadwal dan jumlah peserta',
                'status'        => 'terkirim',
                'created_by'    => 1,
            ],
            [
                'nomor_surat'   => 'SK/2026/008',
                'tanggal_surat' => '2026-04-07',
                'tujuan'        => 'Bank Mandiri',
                'perihal'       => 'Permohonan Fasilitas Kredit',
                'keterangan'    => 'Pengajuan fasilitas kredit modal usaha',
                'status'        => 'draft',
                'created_by'    => 1,
            ],
        ];

        foreach ($data as $item) {
            SuratKeluar::create($item);
        }
    }
}
