<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SuratMasuk;

class SuratMasukSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'nomor_surat'    => 'SM/2026/001',
                'tanggal_surat'  => '2026-01-05',
                'tanggal_terima' => '2026-01-06',
                'pengirim'       => 'Dinas Pendidikan Kota',
                'perihal'        => 'Undangan Rapat Koordinasi',
                'keterangan'     => 'Rapat koordinasi bulanan bersama dinas terkait',
                'status'         => 'selesai',
                'created_by'     => 1,
            ],
            [
                'nomor_surat'    => 'SM/2026/002',
                'tanggal_surat'  => '2026-01-10',
                'tanggal_terima' => '2026-01-11',
                'pengirim'       => 'BPJS Ketenagakerjaan',
                'perihal'        => 'Pemberitahuan Iuran Bulan Januari',
                'keterangan'     => 'Tagihan iuran BPJS bulan Januari 2026',
                'status'         => 'selesai',
                'created_by'     => 1,
            ],
            [
                'nomor_surat'    => 'SM/2026/003',
                'tanggal_surat'  => '2026-02-03',
                'tanggal_terima' => '2026-02-04',
                'pengirim'       => 'Kantor Pajak Pratama',
                'perihal'        => 'Laporan SPT Tahunan 2025',
                'keterangan'     => 'Permintaan laporan SPT tahunan perusahaan',
                'status'         => 'diproses',
                'created_by'     => 1,
            ],
            [
                'nomor_surat'    => 'SM/2026/004',
                'tanggal_surat'  => '2026-02-15',
                'tanggal_terima' => '2026-02-16',
                'pengirim'       => 'Bank Mandiri',
                'perihal'        => 'Konfirmasi Rekening Perusahaan',
                'keterangan'     => 'Verifikasi data rekening perusahaan',
                'status'         => 'selesai',
                'created_by'     => 1,
            ],
            [
                'nomor_surat'    => 'SM/2026/005',
                'tanggal_surat'  => '2026-03-01',
                'tanggal_terima' => '2026-03-02',
                'pengirim'       => 'Kementerian Tenaga Kerja',
                'perihal'        => 'Sosialisasi UU Ketenagakerjaan Terbaru',
                'keterangan'     => 'Undangan sosialisasi peraturan ketenagakerjaan',
                'status'         => 'selesai',
                'created_by'     => 1,
            ],
            [
                'nomor_surat'    => 'SM/2026/006',
                'tanggal_surat'  => '2026-03-10',
                'tanggal_terima' => '2026-03-11',
                'pengirim'       => 'PT Supplier Utama',
                'perihal'        => 'Penawaran Kerjasama Pengadaan',
                'keterangan'     => 'Penawaran pengadaan peralatan kantor',
                'status'         => 'diproses',
                'created_by'     => 1,
            ],
            [
                'nomor_surat'    => 'SM/2026/007',
                'tanggal_surat'  => '2026-04-01',
                'tanggal_terima' => '2026-04-02',
                'pengirim'       => 'Dinas Kesehatan',
                'perihal'        => 'Program Pemeriksaan Kesehatan Karyawan',
                'keterangan'     => 'Jadwal pemeriksaan kesehatan tahunan',
                'status'         => 'baru',
                'created_by'     => 1,
            ],
            [
                'nomor_surat'    => 'SM/2026/008',
                'tanggal_surat'  => '2026-04-05',
                'tanggal_terima' => '2026-04-06',
                'pengirim'       => 'Asosiasi Pengusaha Indonesia',
                'perihal'        => 'Undangan Forum Bisnis Nasional',
                'keterangan'     => 'Forum bisnis dan networking nasional',
                'status'         => 'baru',
                'created_by'     => 1,
            ],
            [
                'nomor_surat'    => 'SM/2026/009',
                'tanggal_surat'  => '2026-04-08',
                'tanggal_terima' => '2026-04-09',
                'pengirim'       => 'BPJS Kesehatan',
                'perihal'        => 'Pemberitahuan Update Data Peserta',
                'keterangan'     => 'Update data peserta BPJS Kesehatan',
                'status'         => 'baru',
                'created_by'     => 1,
            ],
            [
                'nomor_surat'    => 'SM/2026/010',
                'tanggal_surat'  => '2026-04-09',
                'tanggal_terima' => '2026-04-10',
                'pengirim'       => 'Dinas Pendidikan Provinsi',
                'perihal'        => 'Beasiswa Karyawan Program S2',
                'keterangan'     => 'Informasi program beasiswa S2 untuk karyawan',
                'status'         => 'baru',
                'created_by'     => 1,
            ],
        ];

        foreach ($data as $item) {
            SuratMasuk::create($item);
        }
    }
}
