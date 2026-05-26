@extends('layouts.app')
@section('title', 'Pencarian Surat')
@section('page-title', 'Pencarian Surat')

@section('content')

{{-- Search Hero --}}
<div style="background:linear-gradient(135deg,#1565C0,#2196F3);
            border-radius:12px;padding:20px;margin-bottom:16px;">
    <div style="font-size:15px;font-weight:500;color:white;margin-bottom:12px;">
        <i class="bi bi-search me-2"></i>Cari Surat
    </div>
    <form method="GET" action="{{ route('pencarian.index') }}">
        <div style="background:white;border-radius:8px;padding:8px 14px;
                display:flex;align-items:center;gap:8px;margin-bottom:10px;">
            <i class="bi bi-search" style="color:#90CAF9;font-size:14px;"></i>
            <input type="text" name="q" value="{{ $q }}"
                placeholder="Cari nomor surat, pengirim, tujuan, perihal..."
                style="border:none;outline:none;font-size:13px;flex:1;color:#0D47A1;"
                autofocus>
            <button type="submit"
                style="background:#2196F3;color:white;border:none;border-radius:6px;
                     padding:5px 14px;font-size:12px;font-weight:500;cursor:pointer;">
                Cari
            </button>
        </div>

        {{-- Filter Jenis --}}
        <div class="d-flex gap-2">
            @foreach(['semua' => 'Semua', 'masuk' => 'Surat Masuk', 'keluar' => 'Surat Keluar'] as $val => $label)
            <label style="background:#BBDEFB44;color:white;font-size:11px;padding:4px 12px;
                      border-radius:20px;cursor:pointer;border:0.5px solid #BBDEFB66;
                      {{ $jenis == $val ? 'background:#BBDEFB88;' : '' }}">
                <input type="radio" name="jenis" value="{{ $val }}"
                    {{ $jenis == $val ? 'checked' : '' }}
                    style="display:none;" onchange="this.form.submit()">
                {{ $label }}
            </label>
            @endforeach
        </div>
    </form>
</div>

{{-- Hasil Pencarian --}}
@if($q)
<div style="font-size:12px;color:#90CAF9;margin-bottom:12px;">
    Menampilkan <strong style="color:#0D47A1;">{{ $totalHasil }}</strong>
    hasil untuk <strong style="color:#2196F3;">"{{ $q }}"</strong>
</div>

{{-- Hasil Surat Masuk --}}
@if($suratMasuk->count() > 0)
<div class="card-surat mb-3">
    <div class="card-title-sm mb-3">
        <i class="bi bi-envelope-arrow-down-fill me-1" style="color:#2196F3;"></i>
        Surat Masuk ({{ $suratMasuk->count() }} hasil)
    </div>
    <table class="w-100" style="border-collapse:collapse;">
        <thead class="tbl-head">
            <tr>
                <th>No. Surat</th>
                <th>Tgl Terima</th>
                <th>Pengirim</th>
                <th>Perihal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody class="tbl-body">
            @foreach($suratMasuk as $s)
            <tr>
                <td style="font-weight:500;color:#1565C0;">{{ $s->nomor_surat }}</td>
                <td style="color:#90CAF9;font-size:11px;">{{ $s->tanggal_terima->format('d M Y') }}</td>
                <td>{{ $s->pengirim }}</td>
                <td>{{ Str::limit($s->perihal, 30) }}</td>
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
                    <a href="{{ route('surat-masuk.show', $s) }}" class="btn-outline-sm">
                        Detail
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

{{-- Hasil Surat Keluar --}}
@if($suratKeluar->count() > 0)
<div class="card-surat">
    <div class="card-title-sm mb-3">
        <i class="bi bi-envelope-arrow-up-fill me-1" style="color:#4CAF50;"></i>
        Surat Keluar ({{ $suratKeluar->count() }} hasil)
    </div>
    <table class="w-100" style="border-collapse:collapse;">
        <thead class="tbl-head">
            <tr>
                <th>No. Surat</th>
                <th>Tgl Surat</th>
                <th>Tujuan</th>
                <th>Perihal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody class="tbl-body">
            @foreach($suratKeluar as $s)
            <tr>
                <td style="font-weight:500;color:#1565C0;">{{ $s->nomor_surat }}</td>
                <td style="color:#90CAF9;font-size:11px;">{{ $s->tanggal_surat->format('d M Y') }}</td>
                <td>{{ $s->tujuan }}</td>
                <td>{{ Str::limit($s->perihal, 30) }}</td>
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
                    <a href="{{ route('surat-keluar.show', $s) }}" class="btn-outline-sm">
                        Detail
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

{{-- Tidak Ada Hasil --}}
@if($totalHasil == 0)
<div style="text-align:center;padding:40px;color:#90CAF9;">
    <i class="bi bi-search" style="font-size:36px;display:block;margin-bottom:12px;"></i>
    <div style="font-size:14px;font-weight:500;color:#BBDEFB;">Tidak ada hasil ditemukan</div>
    <div style="font-size:12px;margin-top:4px;">Coba kata kunci yang berbeda</div>
</div>
@endif

@else
{{-- Belum Ada Pencarian --}}
<div style="text-align:center;padding:40px;color:#90CAF9;">
    <i class="bi bi-search" style="font-size:36px;display:block;margin-bottom:12px;color:#BBDEFB;"></i>
    <div style="font-size:13px;color:#BBDEFB;">Masukkan kata kunci untuk mencari surat</div>
    <div style="font-size:11px;margin-top:6px;">
        Bisa cari berdasarkan nomor surat, pengirim, tujuan, atau perihal
    </div>
</div>
@endif

@endsection