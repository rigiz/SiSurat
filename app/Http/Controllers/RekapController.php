<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class RekapController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $suratMasuk = SuratMasuk::whereMonth('tanggal_terima', $bulan)
            ->whereYear('tanggal_terima', $tahun)
            ->latest()->get();

        $suratKeluar = SuratKeluar::whereMonth('tanggal_surat', $bulan)
            ->whereYear('tanggal_surat', $tahun)
            ->latest()->get();

        $totalMasuk  = $suratMasuk->count();
        $totalKeluar = $suratKeluar->count();
        $totalSemua  = $totalMasuk + $totalKeluar;

        // Statistik status surat masuk
        $masukBaru     = $suratMasuk->where('status', 'baru')->count();
        $masukDiproses = $suratMasuk->where('status', 'diproses')->count();
        $masukSelesai  = $suratMasuk->where('status', 'selesai')->count();

        // Statistik status surat keluar
        $keluarDraft    = $suratKeluar->where('status', 'draft')->count();
        $keluarTerkirim = $suratKeluar->where('status', 'terkirim')->count();
        $keluarSelesai  = $suratKeluar->where('status', 'selesai')->count();

        $namaBulan = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F');
        return view('rekap.index', compact(
            'suratMasuk',
            'suratKeluar',
            'totalMasuk',
            'totalKeluar',
            'totalSemua',
            'masukBaru',
            'masukDiproses',
            'masukSelesai',
            'keluarDraft',
            'keluarTerkirim',
            'keluarSelesai',
            'bulan',
            'tahun',
            'namaBulan'
        ));
    }

    public function exportPdf(Request $request)
    {
        $bulan = $request->bulan ?? date('m');
        $tahun = $request->tahun ?? date('Y');

        $suratMasuk  = SuratMasuk::whereMonth('tanggal_terima', $bulan)
            ->whereYear('tanggal_terima', $tahun)
            ->latest()->get();

        $suratKeluar = SuratKeluar::whereMonth('tanggal_surat', $bulan)
            ->whereYear('tanggal_surat', $tahun)
            ->latest()->get();

        $totalMasuk  = $suratMasuk->count();
        $totalKeluar = $suratKeluar->count();
        $namaBulan = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F');

        $pdf = Pdf::loadView('rekap.pdf', compact(
            'suratMasuk',
            'suratKeluar',
            'totalMasuk',
            'totalKeluar',
            'bulan',
            'tahun',
            'namaBulan'
        ))->setPaper('a4', 'portrait');

        return $pdf->download("Rekap_Surat_{$namaBulan}_{$tahun}.pdf");
    }
}
