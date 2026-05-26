<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Models\AktivitasLog;
use App\Http\Requests\SuratMasukRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratMasukController extends Controller
{
    public function index(Request $request)
    {
        $query = SuratMasuk::with('creator')->latest();

        // Filter pencarian
        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($qb) use ($q) {
                $qb->where('nomor_surat', 'like', "%$q%")
                    ->orWhere('pengirim',   'like', "%$q%")
                    ->orWhere('perihal',    'like', "%$q%");
            });
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter bulan
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal_terima', $request->bulan);
        }

        $suratMasuk = $query->paginate(10)->withQueryString();

        return view('surat-masuk.index', compact('suratMasuk'));
    }

    public function create()
    {
        // Generate nomor surat otomatis
        $lastSurat = SuratMasuk::withTrashed()->latest()->first();
        $nextNo    = $lastSurat ? (intval(substr($lastSurat->nomor_surat, -3)) + 1) : 1;
        $nomorAuto = 'SM/' . date('Y') . '/' . str_pad($nextNo, 3, '0', STR_PAD_LEFT);
        if (!auth()->user()->isAdmin()) abort(403);
        return view('surat-masuk.create', compact('nomorAuto'));
    }

    public function store(SuratMasukRequest $request)
    {
        $data = $request->validated();
        $data['created_by'] = auth()->id();

        // Upload file
        if ($request->hasFile('file_surat')) {
            $file            = $request->file('file_surat');
            $fileName        = time() . '_' . $file->getClientOriginalName();
            $filePath        = $file->storeAs('surat-masuk', $fileName, 'public');
            $data['file_path'] = $filePath;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_type'] = strtoupper($file->getClientOriginalExtension());
        }

        $surat = SuratMasuk::create($data);

        // Log aktivitas
        AktivitasLog::create([
            'user_id'   => auth()->id(),
            'aktivitas' => 'Menambah Surat Masuk ' . $surat->nomor_surat,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('surat-masuk.index')
            ->with('success', 'Surat masuk berhasil ditambahkan!');
    }

    public function show(SuratMasuk $suratMasuk)
    {
        return view('surat-masuk.show', compact('suratMasuk'));
    }

    public function edit(SuratMasuk $suratMasuk)
    {
        if (!auth()->user()->isAdmin()) abort(403);
        return view('surat-masuk.edit', compact('suratMasuk'));
    }

    public function update(SuratMasukRequest $request, SuratMasuk $suratMasuk)
    {
        $data = $request->validated();

        // Upload file baru jika ada
        if ($request->hasFile('file_surat')) {
            // Hapus file lama
            if ($suratMasuk->file_path) {
                Storage::disk('public')->delete($suratMasuk->file_path);
            }
            $file              = $request->file('file_surat');
            $fileName          = time() . '_' . $file->getClientOriginalName();
            $filePath          = $file->storeAs('surat-masuk', $fileName, 'public');
            $data['file_path'] = $filePath;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_type'] = strtoupper($file->getClientOriginalExtension());
        }

        $suratMasuk->update($data);

        AktivitasLog::create([
            'user_id'   => auth()->id(),
            'aktivitas' => 'Mengedit Surat Masuk ' . $suratMasuk->nomor_surat,
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('surat-masuk.index')
            ->with('success', 'Surat masuk berhasil diupdate!');
    }

    public function destroy(SuratMasuk $suratMasuk)
    {
        if (!auth()->user()->isAdmin()) abort(403);

        AktivitasLog::create([
            'user_id'   => auth()->id(),
            'aktivitas' => 'Menghapus Surat Masuk ' . $suratMasuk->nomor_surat,
            'ip_address' => request()->ip(),
        ]);

        $suratMasuk->delete();

        return redirect()->route('surat-masuk.index')
            ->with('success', 'Surat masuk berhasil dihapus!');
    }

    public function download(SuratMasuk $suratMasuk)
    {
        if (!$suratMasuk->file_path) {
            return back()->with('error', 'File tidak tersedia.');
        }

        AktivitasLog::create([
            'user_id'   => auth()->id(),
            'aktivitas' => 'Download Surat Masuk ' . $suratMasuk->nomor_surat,
            'ip_address' => request()->ip(),
        ]);

        return Storage::disk('public')->download(
            $suratMasuk->file_path,
            $suratMasuk->file_name
        );
    }
}
