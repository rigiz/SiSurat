@extends('layouts.app')
@section('title', 'Surat Masuk')
@section('page-title', 'Surat Masuk')

@section('content')
<div class="card-surat">

    {{-- Header --}}
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="card-title-sm">
            <i class="bi bi-envelope-arrow-down-fill me-1" style="color:#2196F3;"></i>
            Daftar Surat Masuk
        </div>
        @if(auth()->user()->isAdmin())
        <a href="{{ route('surat-masuk.create') }}" class="btn-primary-sm">
            <i class="bi bi-plus-lg"></i> Tambah Surat Masuk
        </a>
        @endif
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('surat-masuk.index') }}" class="d-flex gap-2 mb-3">
        <input type="text" name="q" value="{{ request('q') }}"
            placeholder="Cari nomor, pengirim, perihal..."
            style="border:0.5px solid #90CAF9;border-radius:8px;padding:6px 10px;font-size:12px;color:#0D47A1;outline:none;width:260px;">

        <select name="status" style="border:0.5px solid #90CAF9;border-radius:8px;padding:6px 10px;font-size:12px;color:#0D47A1;outline:none;">
            <option value="">Semua Status</option>
            <option value="baru" {{ request('status')=='baru'     ? 'selected':'' }}>Baru</option>
            <option value="diproses" {{ request('status')=='diproses' ? 'selected':'' }}>Diproses</option>
            <option value="selesai" {{ request('status')=='selesai'  ? 'selected':'' }}>Selesai</option>
        </select>

        <select name="bulan" style="border:0.5px solid #90CAF9;border-radius:8px;padding:6px 10px;font-size:12px;color:#0D47A1;outline:none;">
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
        <a href="{{ route('surat-masuk.index') }}" class="btn-outline-sm">Reset</a>
    </form>

    {{-- Table --}}
    <table class="w-100" style="border-collapse:collapse;">
        <thead class="tbl-head">
            <tr>
                <th>No. Surat</th>
                <th>Tgl Terima</th>
                <th>Pengirim</th>
                <th>Perihal</th>
                <th>File</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody class="tbl-body">
            @forelse($suratMasuk as $s)
            <tr>
                <td style="font-weight:500;color:#1565C0;">{{ $s->nomor_surat }}</td>
                <td style="color:#90CAF9;font-size:11px;">{{ $s->tanggal_terima->format('d M Y') }}</td>
                <td>{{ $s->pengirim }}</td>
                <td>{{ Str::limit($s->perihal, 30) }}</td>
                <td>
                    @if($s->file_path)
                    <span class="pill pill-blue">{{ $s->file_type }}</span>
                    @else
                    <span class="pill pill-gray">-</span>
                    @endif
                </td>
                <td>
                    @if($s->status == 'baru')
                    <span class="pill pill-blue">Baru</span>
                    @elseif($s->status == 'diproses')
                    <span class="pill pill-amber">Diproses</span>
                    @else
                    <span class="pill pill-green">Selesai</span>
                    @endif
                </td>
                <td>
                    <div class="d-flex gap-1">
                        <a href="{{ route('surat-masuk.show', $s) }}" class="btn-outline-sm">Detail</a>
                        @if($s->file_path)
                        <a href="{{ route('surat-masuk.download', $s) }}" class="btn-outline-sm" style="color:#2196F3;">
                            <i class="bi bi-download"></i>
                        </a>
                        @endif
                        @if(auth()->user()->isAdmin())
                        <a href="{{ route('surat-masuk.edit', $s) }}" class="btn-outline-sm" style="color:#FF9800;">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form method="POST" action="{{ route('surat-masuk.destroy', $s) }}"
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
                    Belum ada data surat masuk
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    <div class="d-flex align-items-center justify-content-between mt-3"
        style="border-top:0.5px solid #E3F2FD;padding-top:10px;">
        <div style="font-size:11px;color:#90CAF9;">
            Menampilkan {{ $suratMasuk->firstItem() }}–{{ $suratMasuk->lastItem() }}
            dari {{ $suratMasuk->total() }} data
        </div>
        <div class="d-flex gap-1">
            @if($suratMasuk->onFirstPage())
            <span class="page-btn" style="opacity:.4;">‹</span>
            @else
            <a href="{{ $suratMasuk->previousPageUrl() }}" class="page-btn">‹</a>
            @endif

            @foreach($suratMasuk->getUrlRange(1, $suratMasuk->lastPage()) as $page => $url)
            <a href="{{ $url }}" class="page-btn {{ $page == $suratMasuk->currentPage() ? 'active' : '' }}">
                {{ $page }}
            </a>
            @endforeach

            @if($suratMasuk->hasMorePages())
            <a href="{{ $suratMasuk->nextPageUrl() }}" class="page-btn">›</a>
            @else
            <span class="page-btn" style="opacity:.4;">›</span>
            @endif
        </div>
    </div>

</div>
@endsection