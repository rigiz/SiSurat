@extends('layouts.app')
@section('title', 'Tambah Surat Masuk')
@section('page-title', 'Tambah Surat Masuk')

@section('content')
<div class="card-surat">

    <div style="border-left:3px solid #2196F3;padding-left:12px;margin-bottom:16px;">
        <div class="card-title-sm">Form Input Surat Masuk</div>
        <div style="font-size:11px;color:#90CAF9;margin-top:2px;">Isi semua field bertanda * untuk menyimpan data</div>
    </div>

    @if($errors->any())
    <div class="alert py-2 px-3 mb-3"
        style="background:#FFEBEE;color:#C62828;border:0.5px solid #FFCDD2;border-radius:8px;font-size:12px;">
        <i class="bi bi-exclamation-circle me-1"></i>
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('surat-masuk.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">
            <div class="col-6">
                <label class="form-label-sm">Nomor Surat <span style="color:#C62828;">*</span></label>
                <input class="form-control-sm-custom" type="text" name="nomor_surat"
                    value="{{ old('nomor_surat', $nomorAuto) }}" required>
            </div>
            <div class="col-6">
                <label class="form-label-sm">Status <span style="color:#C62828;">*</span></label>
                <select class="form-control-sm-custom" name="status" required>
                    <option value="baru" {{ old('status','baru')=='baru'     ? 'selected':'' }}>Baru</option>
                    <option value="diproses" {{ old('status')=='diproses' ? 'selected':'' }}>Diproses</option>
                    <option value="selesai" {{ old('status')=='selesai'  ? 'selected':'' }}>Selesai</option>
                </select>
            </div>
            <div class="col-6">
                <label class="form-label-sm">Tanggal Surat <span style="color:#C62828;">*</span></label>
                <input class="form-control-sm-custom" type="date" name="tanggal_surat"
                    value="{{ old('tanggal_surat', date('Y-m-d')) }}" required>
            </div>
            <div class="col-6">
                <label class="form-label-sm">Tanggal Terima <span style="color:#C62828;">*</span></label>
                <input class="form-control-sm-custom" type="date" name="tanggal_terima"
                    value="{{ old('tanggal_terima', date('Y-m-d')) }}" required>
            </div>
            <div class="col-6">
                <label class="form-label-sm">Pengirim <span style="color:#C62828;">*</span></label>
                <input class="form-control-sm-custom" type="text" name="pengirim"
                    value="{{ old('pengirim') }}" placeholder="Nama instansi/perusahaan" required>
            </div>
            <div class="col-6">
                <label class="form-label-sm">Perihal <span style="color:#C62828;">*</span></label>
                <input class="form-control-sm-custom" type="text" name="perihal"
                    value="{{ old('perihal') }}" placeholder="Subjek surat" required>
            </div>
            <div class="col-12">
                <label class="form-label-sm">Keterangan</label>
                <textarea class="form-control-sm-custom" name="keterangan" rows="3"
                    placeholder="Catatan tambahan (opsional)" style="resize:none;">{{ old('keterangan') }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label-sm">Upload File Surat</label>
                <div style="border:1.5px dashed #90CAF9;border-radius:8px;padding:20px;text-align:center;background:#F0F8FF;cursor:pointer;"
                    onclick="document.getElementById('fileSurat').click()">
                    <i class="bi bi-cloud-upload" style="font-size:28px;color:#90CAF9;display:block;margin-bottom:8px;"></i>
                    <div style="font-weight:500;color:#1565C0;font-size:12px;">Klik atau seret file ke sini</div>
                    <div style="font-size:10px;color:#90CAF9;margin-top:3px;">PDF, DOCX, JPG — maksimal 10MB</div>
                    <div id="namaFile" style="font-size:11px;color:#2196F3;margin-top:6px;"></div>
                </div>
                <input type="file" id="fileSurat" name="file_surat" class="d-none"
                    accept=".pdf,.docx,.jpg,.jpeg,.png"
                    onchange="document.getElementById('namaFile').textContent = this.files[0]?.name ?? ''">
            </div>
        </div>

        <div class="d-flex gap-2 justify-content-end mt-4"
            style="border-top:0.5px solid #E3F2FD;padding-top:14px;">
            <a href="{{ route('surat-masuk.index') }}" class="btn-outline-sm">Batal</a>
            <button type="submit" class="btn-primary-sm">
                <i class="bi bi-floppy"></i> Simpan Surat
            </button>
        </div>
    </form>

</div>
@endsection