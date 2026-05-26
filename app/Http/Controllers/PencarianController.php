<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Models\SuratKeluar;
use Illuminate\Http\Request;

class PencarianController extends Controller
{
    public function index(Request $request)
    {
        $q            = $request->q;
        $jenis        = $request->jenis ?? 'semua';
        $suratMasuk   = collect();
        $suratKeluar  = collect();
        $totalHasil   = 0;

        if ($q) {
            if ($jenis == 'semua' || $jenis == 'masuk') {
                $suratMasuk = SuratMasuk::where(function ($qb) use ($q) {
                    $qb->where('nomor_surat', 'like', "%$q%")
                        ->orWhere('pengirim',   'like', "%$q%")
                        ->orWhere('perihal',    'like', "%$q%")
                        ->orWhere('keterangan', 'like', "%$q%");
                })->latest()->get();
            }

            if ($jenis == 'semua' || $jenis == 'keluar') {
                $suratKeluar = SuratKeluar::where(function ($qb) use ($q) {
                    $qb->where('nomor_surat', 'like', "%$q%")
                        ->orWhere('tujuan',    'like', "%$q%")
                        ->orWhere('perihal',   'like', "%$q%")
                        ->orWhere('keterangan', 'like', "%$q%");
                })->latest()->get();
            }

            $totalHasil = $suratMasuk->count() + $suratKeluar->count();
        }

        return view('pencarian.index', compact(
            'q',
            'jenis',
            'suratMasuk',
            'suratKeluar',
            'totalHasil'
        ));
    }
}
