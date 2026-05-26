@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Info Kabag (hanya muncul jika role kabag) --}}
@if(auth()->user()->isKabag())
<div class="alert-info-custom">
    <i class="bi bi-info-circle-fill" style="color:#2196F3;font-size:14px;"></i>
    <span>Anda hanya dapat memantau data, mengunduh file, dan mengekspor laporan. Tidak ada akses tambah/edit/hapus.</span>
</div>
@endif

{{-- Stat Cards --}}
<div class="row g-3 mb-3">
    <div class="col-3">
        <div class="stat-card">
            <div class="stat-label">Total Surat Masuk</div>
            <div class="stat-value" style="color:#1565C0;">{{ $totalMasuk }}</div>
            <div class="stat-sub">keseluruhan</div>
        </div>
    </div>
    <div class="col-3">
        <div class="stat-card green">
            <div class="stat-label">Total Surat Keluar</div>
            <div class="stat-value" style="color:#2E7D32;">{{ $totalKeluar }}</div>
            <div class="stat-sub">keseluruhan</div>
        </div>
    </div>
    <div class="col-3">
        <div class="stat-card amber">
            <div class="stat-label">Bulan Ini</div>
            <div class="stat-value" style="color:#E65100;">{{ $bulanIni }}</div>
            <div class="stat-sub">{{ \Carbon\Carbon::now()->translatedFormat('F Y') }}</div>
        </div>
    </div>
    <div class="col-3">
        <div class="stat-card teal">
            <div class="stat-label">Total Surat</div>
            <div class="stat-value" style="color:#00838F;">{{ $totalMasuk + $totalKeluar }}</div>
            <div class="stat-sub">semua data</div>
        </div>
    </div>
</div>

{{-- Tabel Surat Masuk & Keluar Terbaru --}}
<div class="row g-3">
    {{-- Surat Masuk Terbaru --}}
    <div class="col-6">
        <div class="card-surat">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="card-title-sm">
                    <i class="bi bi-envelope-arrow-down-fill me-1" style="color:#2196F3;"></i>
                    Surat Masuk Terbaru
                </div>
                <a href="{{ route('surat-masuk.index') }}" class="card-link"
                    style="font-size:11px;color:#2196F3;text-decoration:none;">
                    Lihat semua →
                </a>
            </div>

            <table class="w-100" style="border-collapse:collapse;">
                <thead class="tbl-head">
                    <tr>
                        <th>No. Surat</th>
                        <th>Pengirim</th>
                        <th>Perihal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody class="tbl-body">
                    @forelse($suratTerbaru as $s)
                    <tr>
                        <td style="font-weight:500;color:#1565C0;">{{ $s->nomor_surat }}</td>
                        <td style="color:#90CAF9;">{{ $s->pengirim }}</td>
                        <td>{{ Str::limit($s->perihal, 20) }}</td>
                        <td>
                            @if($s->status == 'baru')
                            <span class="pill pill-blue">Baru</span>
                            @elseif($s->status == 'diproses')
                            <span class="pill pill-amber">Diproses</span>
                            @else
                            <span class="pill pill-green">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align:center;color:#90CAF9;padding:16px;font-size:12px;">
                            Belum ada data surat masuk
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Surat Keluar Terbaru --}}
    <div class="col-6">
        <div class="card-surat">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div class="card-title-sm">
                    <i class="bi bi-envelope-arrow-up-fill me-1" style="color:#4CAF50;"></i>
                    Surat Keluar Terbaru
                </div>
                <a href="{{ route('surat-keluar.index') }}" class="card-link"
                    style="font-size:11px;color:#2196F3;text-decoration:none;">
                    Lihat semua →
                </a>
            </div>

            <table class="w-100" style="border-collapse:collapse;">
                <thead class="tbl-head">
                    <tr>
                        <th>No. Surat</th>
                        <th>Tujuan</th>
                        <th>Perihal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody class="tbl-body">
                    @forelse($keluarTerbaru as $s)
                    <tr>
                        <td style="font-weight:500;color:#1565C0;">{{ $s->nomor_surat }}</td>
                        <td style="color:#90CAF9;">{{ $s->tujuan }}</td>
                        <td>{{ Str::limit($s->perihal, 20) }}</td>
                        <td>
                            @if($s->status == 'draft')
                            <span class="pill pill-gray">Draft</span>
                            @elseif($s->status == 'terkirim')
                            <span class="pill pill-blue">Terkirim</span>
                            @else
                            <span class="pill pill-green">Selesai</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" style="text-align:center;color:#90CAF9;padding:16px;font-size:12px;">
                            Belum ada data surat keluar
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection