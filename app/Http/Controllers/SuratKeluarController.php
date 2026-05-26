<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use App\Models\AktivitasLog;
use App\Http\Requests\SuratKeluarRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratKeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = SuratKeluar::with('creator')->latest();

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qb) use ($q) {
                $qb->where('nomor_surat', 'like', "%$q%")
                    ->orWhere('tujuan',    'like', "%$q%")
                    ->orWhere('perihal',   'like', "%$q%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_surat', $request->bulan);
        }

        $suratKeluar = $query->paginate(10)->withQueryString();

        return view('surat-keluar.index', compact('suratKeluar'));
    }

    public function create()
    {
        if (!auth()->user()->isAdmin()) abort(403);
        $lastSurat = SuratKeluar::withTrashed()->latest()->first();
        $nextNo    = $lastSurat ? (intval(substr($lastSurat->nomor_surat, -3)) + 1) : 1;
        $nomorAuto = 'SK/' . date('Y') . '/' . str_pad($nextNo, 3, '0', STR_PAD_LEFT);

        return view('surat-keluar.create', compact('nomorAuto'));
    }

    public function store(SuratKeluarRequest $request)
    {
        if (!auth()->user()->isAdmin()) abort(403);
        $data = $request->validated();
        $data['created_by'] = auth()->id();

        if ($request->hasFile('file_surat')) {
            $file              = $request->file('file_surat');
            $fileName          = time() . '_' . $file->getClientOriginalName();
            $filePath          = $file->storeAs('surat-keluar', $fileName, 'public');
            $data['file_path'] = $filePath;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_type'] = strtoupper($file->getClientOriginalExtension());
        }

        $surat = SuratKeluar::create($data);

        AktivitasLog::create([
            'user_id'    => auth()->id(),
            'aktivitas'  => 'Menambah Surat Keluar ' . $surat->nomor_surat,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('surat-keluar.index')
            ->with('success', 'Surat keluar berhasil ditambahkan!');
    }

    public function show(SuratKeluar $suratKeluar)
    {
        return view('surat-keluar.show', compact('suratKeluar'));
    }

    public function edit(SuratKeluar $suratKeluar)
    {
        if (!auth()->user()->isAdmin()) abort(403);
        return view('surat-keluar.edit', compact('suratKeluar'));
    }

    public function update(SuratKeluarRequest $request, SuratKeluar $suratKeluar)
    {
        if (!auth()->user()->isAdmin()) abort(403);
        $data = $request->validated();

        if ($request->hasFile('file_surat')) {
            if ($suratKeluar->file_path) {
                Storage::disk('public')->delete($suratKeluar->file_path);
            }
            $file              = $request->file('file_surat');
            $fileName          = time() . '_' . $file->getClientOriginalName();
            $filePath          = $file->storeAs('surat-keluar', $fileName, 'public');
            $data['file_path'] = $filePath;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_type'] = strtoupper($file->getClientOriginalExtension());
        }

        $suratKeluar->update($data);

        AktivitasLog::create([
            'user_id'    => auth()->id(),
            'aktivitas'  => 'Mengedit Surat Keluar ' . $suratKeluar->nomor_surat,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('surat-keluar.index')
            ->with('success', 'Surat keluar berhasil diupdate!');
    }

    public function destroy(SuratKeluar $suratKeluar)
    {
        if (!auth()->user()->isAdmin()) abort(403);

        AktivitasLog::create([
            'user_id'    => auth()->id(),
            'aktivitas'  => 'Menghapus Surat Keluar ' . $suratKeluar->nomor_surat,
            'ip_address' => request()->ip(),
        ]);

        $suratKeluar->delete();

        return redirect()->route('surat-keluar.index')
            ->with('success', 'Surat keluar berhasil dihapus!');
    }

    public function download(SuratKeluar $suratKeluar)
    {
        if (!$suratKeluar->file_path) {
            return back()->with('error', 'File tidak tersedia.');
        }

        AktivitasLog::create([
            'user_id'    => auth()->id(),
            'aktivitas'  => 'Download Surat Keluar ' . $suratKeluar->nomor_surat,
            'ip_address' => request()->ip(),
        ]);

        return Storage::disk('public')->download(
            $suratKeluar->file_path,
            $suratKeluar->file_name
        );
    }
}
