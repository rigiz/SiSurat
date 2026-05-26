@extends('layouts.app')
@section('title', 'Detail Surat Keluar')
@section('page-title', 'Detail Surat Keluar')

@section('content')
<div class="card-surat">

    <div style="background:linear-gradient(90deg,#2E7D32,#4CAF50);border-radius:10px;
              padding:14px 18px;margin-bottom:16px;
              display:flex;align-items:center;justify-content:space-between;">
        <div style="color:white;">
            <div style="font-size:13px;font-weight:500;">{{ $suratKeluar->nomor_surat }}</div>
            <div style="font-size:11px;opacity:.8;margin-top:2px;">Detail Surat Keluar</div>
        </div>
        <div class="d-flex gap-2">
            @if($suratKeluar->file_path)
            <a href="{{ route('surat-keluar.download', $suratKeluar) }}"
                style="background:white;color:#2E7D32;border-radius:6px;padding:5px 12px;
                  font-size:11px;font-weight:500;text-decoration:none;">
                <i class="bi bi-download"></i> Download
            </a>
            @endif
            @if(auth()->user()->isAdmin())
            <a href="{{ route('surat-keluar.edit', $suratKeluar) }}"
                style="background:#FF9800;color:white;border-radius:6px;padding:5px 12px;
                  font-size:11px;font-weight:500;text-decoration:none;">
                <i class="bi bi-pencil"></i> Edit
            </a>
            @endif
        </div>
    </div>

    @php
    $rows = [
    ['Nomor Surat', $suratKeluar->nomor_surat],
    ['Tanggal Surat', $suratKeluar->tanggal_surat->translatedFormat('d F Y')],
    ['Tujuan', $suratKeluar->tujuan],
    ['Perihal', $suratKeluar->perihal],
    ['Keterangan', $suratKeluar->keterangan ?: '-'],
    ['Diinput Oleh', $suratKeluar->creator->name ?? '-'],
    ['Tanggal Input', $suratKeluar->created_at->translatedFormat('d F Y, H:i')],
    ];
    @endphp

    @foreach($rows as [$label, $value])
    <div style="display:grid;grid-template-columns:160px 1fr;gap:6px;
                padding:8px 0;border-bottom:0.5px solid #F0F8FF;align-items:start;">
        <div style="font-size:11px;color:#90CAF9;font-weight:500;">{{ $label }}</div>
        <div style="font-size:12px;color:#0D47A1;">{{ $value }}</div>
    </div>
    @endforeach

    <div style="display:grid;grid-template-columns:160px 1fr;gap:6px;
              padding:8px 0;border-bottom:0.5px solid #F0F8FF;align-items:start;">
        <div style="font-size:11px;color:#90CAF9;font-weight:500;">Status</div>
        <div>
            @if($suratKeluar->status == 'draft')
            <span class="pill pill-gray">Draft</span>
            @elseif($suratKeluar->status == 'terkirim')
            <span class="pill pill-blue">Terkirim</span>
            @else
            <span class="pill pill-green">Selesai</span>
            @endif
        </div>
    </div>

    <div style="display:grid;grid-template-columns:160px 1fr;gap:6px;
              padding:8px 0;align-items:start;">
        <div style="font-size:11px;color:#90CAF9;font-weight:500;">File Lampiran</div>
        <div>
            @if($suratKeluar->file_path)
            <span class="pill pill-green me-2">{{ $suratKeluar->file_type }}</span>
            <span style="font-size:12px;color:#0D47A1;">{{ $suratKeluar->file_name }}</span>
            @else
            <span style="font-size:12px;color:#90CAF9;">Tidak ada file</span>
            @endif
        </div>
    </div>

    <div class="d-flex gap-2 mt-4" style="border-top:0.5px solid #E3F2FD;padding-top:14px;">
        <a href="{{ route('surat-keluar.index') }}" class="btn-outline-sm">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

</div>
@endsection