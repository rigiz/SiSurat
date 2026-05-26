@extends('layouts.app')
@section('title', 'Detail Surat Masuk')
@section('page-title', 'Detail Surat Masuk')

@section('content')
<div class="card-surat">

    {{-- Header --}}
    <div style="background:linear-gradient(90deg,#1565C0,#2196F3);border-radius:10px;padding:14px 18px;margin-bottom:16px;display:flex;align-items:center;justify-content:space-between;">
        <div style="color:white;">
            <div style="font-size:13px;font-weight:500;">{{ $suratMasuk->nomor_surat }}</div>
            <div style="font-size:11px;opacity:.8;margin-top:2px;">Detail Surat Masuk</div>
        </div>
        <div class="d-flex gap-2">
            @if($suratMasuk->file_path)
            <a href="{{ route('surat-masuk.download', $suratMasuk) }}"
                style="background:white;color:#1565C0;border-radius:6px;padding:5px 12px;font-size:11px;font-weight:500;text-decoration:none;">
                <i class="bi bi-download"></i> Download
            </a>
            @endif
            @if(auth()->user()->isAdmin())
            <a href="{{ route('surat-masuk.edit', $suratMasuk) }}"
                style="background:#FF9800;color:white;border-radius:6px;padding:5px 12px;font-size:11px;font-weight:500;text-decoration:none;">
                <i class="bi bi-pencil"></i> Edit
            </a>
            @endif
        </div>
    </div>

    {{-- Detail Rows --}}
    @php
    $rows = [
    ['Nomor Surat', $suratMasuk->nomor_surat],
    ['Tanggal Surat', $suratMasuk->tanggal_surat->translatedFormat('d F Y')],
    ['Tanggal Terima', $suratMasuk->tanggal_terima->translatedFormat('d F Y')],
    ['Pengirim', $suratMasuk->pengirim],
    ['Perihal', $suratMasuk->perihal],
    ['Keterangan', $suratMasuk->keterangan ?: '-'],
    ['Diinput Oleh', $suratMasuk->creator->name ?? '-'],
    ['Tanggal Input', $suratMasuk->created_at->translatedFormat('d F Y, H:i')],
    ];
    @endphp

    @foreach($rows as [$label, $value])
    <div style="display:grid;grid-template-columns:160px 1fr;gap:6px;padding:8px 0;border-bottom:0.5px solid #F0F8FF;align-items:start;">
        <div style="font-size:11px;color:#90CAF9;font-weight:500;">{{ $label }}</div>
        <div style="font-size:12px;color:#0D47A1;">{{ $value }}</div>
    </div>
    @endforeach

    {{-- Status --}}
    <div style="display:grid;grid-template-columns:160px 1fr;gap:6px;padding:8px 0;border-bottom:0.5px solid #F0F8FF;align-items:start;">
        <div style="font-size:11px;color:#90CAF9;font-weight:500;">Status</div>
        <div>
            @if($suratMasuk->status == 'baru')
            <span class="pill pill-blue">Baru</span>
            @elseif($suratMasuk->status == 'diproses')
            <span class="pill pill-amber">Diproses</span>
            @else
            <span class="pill pill-green">Selesai</span>
            @endif
        </div>
    </div>

    {{-- File --}}
    <div style="display:grid;grid-template-columns:160px 1fr;gap:6px;padding:8px 0;align-items:start;">
        <div style="font-size:11px;color:#90CAF9;font-weight:500;">File Lampiran</div>
        <div>
            @if($suratMasuk->file_path)
            <span class="pill pill-blue me-2">{{ $suratMasuk->file_type }}</span>
            <span style="font-size:12px;color:#0D47A1;">{{ $suratMasuk->file_name }}</span>
            @else
            <span style="font-size:12px;color:#90CAF9;">Tidak ada file</span>
            @endif
        </div>
    </div>

    <div class="d-flex gap-2 mt-4" style="border-top:0.5px solid #E3F2FD;padding-top:14px;">
        <a href="{{ route('surat-masuk.index') }}" class="btn-outline-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

</div>
@endsection