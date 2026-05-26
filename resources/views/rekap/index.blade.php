@extends('layouts.app')
@section('title', 'Rekap Laporan')
@section('page-title', 'Rekap Laporan')

@section('content')

{{-- Filter Periode --}}
<div class="card-surat mb-3">
    <div class="card-title-sm mb-3">
        <i class="bi bi-funnel-fill me-1" style="color:#2196F3;"></i>
        Filter Periode
    </div>
    <form method="GET" action="{{ route('rekap.index') }}" class="d-flex gap-2 align-items-end">
        <div>
            <label class="form-label-sm">Bulan</label>
            <select name="bulan" class="form-control-sm-custom">
                @foreach(range(1,12) as $b)
                <option value="{{ $b }}" {{ $bulan == $b ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::createFromDate(date('Y'), $b, 1)->translatedFormat('F') }}
                </option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="form-label-sm">Tahun</label>
            <select name="tahun" class="form-control-sm-custom">
                @foreach(range(date('Y'), date('Y')-4) as $t)
                <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-primary-sm">
            <i class="bi bi-search"></i> Tampilkan
        </button>
        <a href="{{ route('rekap.export', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
            class="btn-outline-sm" style="color:#C62828;border-color:#FFCDD2;">
            <i class="bi bi-file-earmark-pdf"></i> Export PDF
        </a>
    </form>
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-3">
    <div class="col-4">
        <div class="stat-card">
            <div class="stat-label">Total Surat Masuk</div>
            <div class="stat-value" style="color:#1565C0;">{{ $totalMasuk }}</div>
            <div class="stat-sub">{{ $namaBulan }} {{ $tahun }}</div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-card green">
            <div class="stat-label">Total Surat Keluar</div>
            <div class="stat-value" style="color:#2E7D32;">{{ $totalKeluar }}</div>
            <div class="stat-sub">{{ $namaBulan }} {{ $tahun }}</div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-card teal">
            <div class="stat-label">Total Keseluruhan</div>
            <div class="stat-value" style="color:#00838F;">{{ $totalSemua }}</div>
            <div class="stat-sub">{{ $namaBulan }} {{ $tahun }}</div>
        </div>
    </div>
</div>

{{-- Statistik Status --}}
<div class="row g-3 mb-3">
    <div class="col-6">
        <div class="card-surat">
            <div class="card-title-sm mb-3">
                <i class="bi bi-envelope-arrow-down-fill me-1" style="color:#2196F3;"></i>
                Status Surat Masuk
            </div>
            <div class="d-flex flex-column gap-2">
                <div class="d-flex justify-content-between align-items-center"
                    style="padding:8px 12px;background:#E3F2FD;border-radius:8px;">
                    <span style="font-size:12px;color:#1565C0;">Baru</span>
                    <span class="pill pill-blue">{{ $masukBaru }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center"
                    style="padding:8px 12px;background:#FFF8E1;border-radius:8px;">
                    <span style="font-size:12px;color:#E65100;">Diproses</span>
                    <span class="pill pill-amber">{{ $masukDiproses }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center"
                    style="padding:8px 12px;background:#E8F5E9;border-radius:8px;">
                    <span style="font-size:12px;color:#2E7D32;">Selesai</span>
                    <span class="pill pill-green">{{ $masukSelesai }}</span>
                </div>
            </div>
        </div>
    </div>
    <div class="col-6">
        <div class="card-surat">
            <div class="card-title-sm mb-3">
                <i class="bi bi-envelope-arrow-up-fill me-1" style="color:#4CAF50;"></i>
                Status Surat Keluar
            </div>
            <div class="d-flex flex-column gap-2">
                <div class="d-flex justify-content-between align-items-center"
                    style="padding:8px 12px;background:#F5F5F5;border-radius:8px;">
                    <span style="font-size:12px;color:#616161;">Draft</span>
                    <span class="pill pill-gray">{{ $keluarDraft }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center"
                    style="padding:8px 12px;background:#E3F2FD;border-radius:8px;">
                    <span style="font-size:12px;color:#1565C0;">Terkirim</span>
                    <span class="pill pill-blue">{{ $keluarTerkirim }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center"
                    style="padding:8px 12px;background:#E8F5E9;border-radius:8px;">
                    <span style="font-size:12px;color:#2E7D32;">Selesai</span>
                    <span class="pill pill-green">{{ $keluarSelesai }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Surat Masuk --}}
<div class="card-surat mb-3">
    <div class="card-title-sm mb-3">
        <i class="bi bi-table me-1" style="color:#2196F3;"></i>
        Detail Surat Masuk — {{ $namaBulan }} {{ $tahun }}
    </div>
    <table class="w-100" style="border-collapse:collapse;">
        <thead class="tbl-head">
            <tr>
                <th>No</th>
                <th>No. Surat</th>
                <th>Tgl Terima</th>
                <th>Pengirim</th>
                <th>Perihal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody class="tbl-body">
            @forelse($suratMasuk as $i => $s)
            <tr>
                <td style="color:#90CAF9;">{{ $i + 1 }}</td>
                <td style="font-weight:500;color:#1565C0;">{{ $s->nomor_surat }}</td>
                <td style="color:#90CAF9;font-size:11px;">
                    {{ $s->tanggal_terima->format('d M Y') }}
                </td>
                <td>{{ $s->pengirim }}</td>
                <td>{{ Str::limit($s->perihal, 35) }}</td>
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
                <td colspan="6"
                    style="text-align:center;color:#90CAF9;padding:20px;font-size:12px;">
                    Tidak ada surat masuk pada periode ini
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Tabel Surat Keluar --}}
<div class="card-surat">
    <div class="card-title-sm mb-3">
        <i class="bi bi-table me-1" style="color:#4CAF50;"></i>
        Detail Surat Keluar — {{ $namaBulan }} {{ $tahun }}
    </div>
    <table class="w-100" style="border-collapse:collapse;">
        <thead class="tbl-head">
            <tr>
                <th>No</th>
                <th>No. Surat</th>
                <th>Tgl Surat</th>
                <th>Tujuan</th>
                <th>Perihal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody class="tbl-body">
            @forelse($suratKeluar as $i => $s)
            <tr>
                <td style="color:#90CAF9;">{{ $i + 1 }}</td>
                <td style="font-weight:500;color:#1565C0;">{{ $s->nomor_surat }}</td>
                <td style="color:#90CAF9;font-size:11px;">
                    {{ $s->tanggal_surat->format('d M Y') }}
                </td>
                <td>{{ $s->tujuan }}</td>
                <td>{{ Str::limit($s->perihal, 35) }}</td>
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
                <td colspan="6"
                    style="text-align:center;color:#90CAF9;padding:20px;font-size:12px;">
                    Tidak ada surat keluar pada periode ini
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection