<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Models\SuratKeluar;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMasuk    = SuratMasuk::count();
        $totalKeluar   = SuratKeluar::count();
        $bulanIni      = SuratMasuk::whereMonth('tanggal_terima', now()->month)
            ->whereYear('tanggal_terima', now()->year)
            ->count()
            + SuratKeluar::whereMonth('tanggal_surat', now()->month)
            ->whereYear('tanggal_surat', now()->year)
            ->count();
        $suratTerbaru  = SuratMasuk::latest()->take(5)->get();
        $keluarTerbaru = SuratKeluar::latest()->take(5)->get();
        $suratMasukBaru = SuratMasuk::where('status', 'baru')->count();

        return view('dashboard', compact(
            'totalMasuk',
            'totalKeluar',
            'bulanIni',
            'suratTerbaru',
            'keluarTerbaru',
            'suratMasukBaru'
        ));
    }
}
