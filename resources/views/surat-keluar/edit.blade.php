@extends('layouts.app')
@section('title', 'Edit Surat Keluar')
@section('page-title', 'Edit Surat Keluar')

@section('content')
<div class="card-surat">

    <div style="border-left:3px solid #FF9800;padding-left:12px;margin-bottom:16px;">
        <div class="card-title-sm">Edit Surat Keluar — {{ $suratKeluar->nomor_surat }}</div>
        <div style="font-size:11px;color:#90CAF9;margin-top:2px;">Ubah data surat keluar</div>
    </div>

    @if($errors->any())
    <div class="alert py-2 px-3 mb-3"
        style="background:#FFEBEE;color:#C62828;border:0.5px solid #FFCDD2;border-radius:8px;font-size:12px;">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('surat-keluar.update', $suratKeluar) }}"
        enctype="multipart/form-data">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-6">
                <label class="form-label-sm">Nomor Surat <span style="color:#C62828;">*</span></label>
                <input class="form-control-sm-custom" type="text" name="nomor_surat"
                    value="{{ old('nomor_surat', $suratKeluar->nomor_surat) }}" required>
            </div>
            <div class="col-6">
                <label class="form-label-sm">Status <span style="color:#C62828;">*</span></label>
                <select class="form-control-sm-custom" name="status" required>
                    <option value="draft" {{ old('status',$suratKeluar->status)=='draft'    ? 'selected':'' }}>Draft</option>
                    <option value="terkirim" {{ old('status',$suratKeluar->status)=='terkirim' ? 'selected':'' }}>Terkirim</option>
                    <option value="selesai" {{ old('status',$suratKeluar->status)=='selesai'  ? 'selected':'' }}>Selesai</option>
                </select>
            </div>
            <div class="col-6">
                <label class="form-label-sm">Tanggal Surat <span style="color:#C62828;">*</span></label>
                <input class="form-control-sm-custom" type="date" name="tanggal_surat"
                    value="{{ old('tanggal_surat', $suratKeluar->tanggal_surat->format('Y-m-d')) }}" required>
            </div>
            <div class="col-6">
                <label class="form-label-sm">Tujuan <span style="color:#C62828;">*</span></label>
                <input class="form-control-sm-custom" type="text" name="tujuan"
                    value="{{ old('tujuan', $suratKeluar->tujuan) }}" required>
            </div>
            <div class="col-12">
                <label class="form-label-sm">Perihal <span style="color:#C62828;">*</span></label>
                <input class="form-control-sm-custom" type="text" name="perihal"
                    value="{{ old('perihal', $suratKeluar->perihal) }}" required>
            </div>
            <div class="col-12">
                <label class="form-label-sm">Keterangan</label>
                <textarea class="form-control-sm-custom" name="keterangan" rows="3"
                    style="resize:none;">{{ old('keterangan', $suratKeluar->keterangan) }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label-sm">Upload File Baru (kosongkan jika tidak diganti)</label>
                @if($suratKeluar->file_path)
                <div style="font-size:11px;color:#2196F3;margin-bottom:6px;">
                    <i class="bi bi-paperclip"></i> File saat ini: {{ $suratKeluar->file_name }}
                </div>
                @endif
                <input type="file" class="form-control-sm-custom" name="file_surat"
                    accept=".pdf,.docx,.jpg,.jpeg,.png">
                <div style="font-size:10px;color:#90CAF9;margin-top:3px;">PDF, DOCX, JPG — maksimal 10MB</div>
            </div>
        </div>

        <div class="d-flex gap-2 justify-content-end mt-4"
            style="border-top:0.5px solid #E3F2FD;padding-top:14px;">
            <a href="{{ route('surat-keluar.index') }}" class="btn-outline-sm">Batal</a>
            <button type="submit" class="btn-primary-sm">
                <i class="bi bi-floppy"></i> Update Surat
            </button>
        </div>
    </form>
</div>
@endsection