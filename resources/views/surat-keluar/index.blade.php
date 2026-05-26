@extends('layouts.app')
@section('title', 'Surat Keluar')
@section('page-title', 'Surat Keluar')

@section('content')
<div class="card-surat">

    <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="card-title-sm">
            <i class="bi bi-envelope-arrow-up-fill me-1" style="color:#4CAF50;"></i>
            Daftar Surat Keluar
        </div>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('surat-keluar.create') }}" class="btn-primary-sm">
            <i class="bi bi-plus-lg"></i> Tambah Surat Keluar
        </a>
        @endif
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('surat-keluar.index') }}" class="d-flex gap-2 mb-3">
        <input type="text" name="q" value="{{ request('q') }}"
            placeholder="Cari nomor, tujuan, perihal..."
            style="border:0.5px solid #90CAF9;border-radius:8px;padding:6px 10px;font-size:12px;color:#0D47A1;outline:none;width:260px;">

        <select name="status"
            style="border:0.5px solid #90CAF9;border-radius:8px;padding:6px 10px;font-size:12px;color:#0D47A1;outline:none;">
            <option value="">Semua Status</option>
            <option value="draft" {{ request('status')=='draft'    ? 'selected':'' }}>Draft</option>
            <option value="terkirim" {{ request('status')=='terkirim' ? 'selected':'' }}>Terkirim</option>
            <option value="selesai" {{ request('status')=='selesai'  ? 'selected':'' }}>Selesai</option>
        </select>

        <select name="bulan"
            style="border:0.5px solid #90CAF9;border-radius:8px;padding:6px 10px;font-size:12px;color:#0D47A1;outline:none;">
            <option value="">Semua Bulan</option>
            @foreach(range(1,12) as $b)
            <option value="{{ $b }}" {{ request('bulan')==$b ? 'selected':'' }}>
                {{ \Carbon\Carbon::create()->month($b)->translatedFormat('F') }}
            </option>
            @endforeach
        </select>

        <button type="submit" class="btn-primary-sm">
            <i class="bi bi-search"></i> Filter
        </button>
        <a href="{{ route('surat-keluar.index') }}" class="btn-outline-sm">Reset</a>
    </form>

    {{-- Table --}}
    <table class="w-100" style="border-collapse:collapse;">
        <thead class="tbl-head">
            <tr>
                <th>No. Surat</th>
                <th>Tgl Surat</th>
                <th>Tujuan</th>
                <th>Perihal</th>
                <th>File</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody class="tbl-body">
            @forelse($suratKeluar as $s)
            <tr>
                <td style="font-weight:500;color:#1565C0;">{{ $s->nomor_surat }}</td>
                <td style="color:#90CAF9;font-size:11px;">{{ $s->tanggal_surat->format('d M Y') }}</td>
                <td>{{ $s->tujuan }}</td>
                <td>{{ Str::limit($s->perihal, 30) }}</td>
                <td>
                    @if($s->file_path)
                    <span class="pill pill-green">{{ $s->file_type }}</span>
                    @else
                    <span class="pill pill-gray">-</span>
                    @endif
                </td>
                <td>
                    @if($s->status == 'draft')
                    <span class="pill pill-gray">Draft</span>
                    @elseif($s->status == 'terkirim')
                    <span class="pill pill-blue">Terkirim</span>
                    @else
                    <span class="pill pill-green">Selesai</span>
                    @endif
                </td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('surat-keluar.show', $s) }}" class="btn-outline-sm">Detail</a>
                        @if($s->file_path)
                        <a href="{{ route('surat-keluar.download', $s) }}"
                            class="btn-outline-sm" style="color:#2196F3;">
                            <i class="bi bi-download"></i>
                        </a>
                        @endif
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('surat-keluar.edit', $s) }}"
                            class="btn-outline-sm" style="color:#FF9800;">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('surat-keluar.destroy', $s) }}"
                            onsubmit="return confirm('Hapus surat ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn-danger-sm">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" style="text-align:center;color:#90CAF9;padding:24px;font-size:12px;">
                    <i class="bi bi-inbox" style="font-size:24px;display:block;margin-bottom:8px;"></i>
                    Belum ada data surat keluar
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    <div class="d-flex align-items-center justify-content-between mt-3"
        style="border-top:0.5px solid #E3F2FD;padding-top:10px;">
        <div style="font-size:11px;color:#90CAF9;">
            Menampilkan {{ $suratKeluar->firstItem() ?? 0 }}–{{ $suratKeluar->lastItem() ?? 0 }}
            dari {{ $suratKeluar->total() }} data
        </div>
        <div class="d-flex gap-1">
            @if($suratKeluar->onFirstPage())
            <span class="page-btn" style="opacity:.4;">‹</span>
            @else
            <a href="{{ $suratKeluar->previousPageUrl() }}" class="page-btn">‹</a>
            @endif

            @foreach($suratKeluar->getUrlRange(1, $suratKeluar->lastPage()) as $page => $url)
            <a href="{{ $url }}"
                class="page-btn {{ $page == $suratKeluar->currentPage() ? 'active' : '' }}">
                {{ $page }}
            </a>
            @endforeach

            @if($suratKeluar->hasMorePages())
            <a href="{{ $suratKeluar->nextPageUrl() }}" class="page-btn">›</a>
            @else
            <span class="page-btn" style="opacity:.4;">›</span>
            @endif
        </div>
    </div>

</div>
@endsection