@extends('layouts.app')
@section('title', 'Edit Surat Masuk')
@section('page-title', 'Edit Surat Masuk')

@section('content')
<div class="card-surat">

    <div style="border-left:3px solid #FF9800;padding-left:12px;margin-bottom:16px;">
        <div class="card-title-sm">Edit Surat Masuk — {{ $suratMasuk->nomor_surat }}</div>
        <div style="font-size:11px;color:#90CAF9;margin-top:2px;">Ubah data surat masuk</div>
    </div>

    @if($errors->any())
    <div class="alert py-2 px-3 mb-3"
        style="background:#FFEBEE;color:#C62828;border:0.5px solid #FFCDD2;border-radius:8px;font-size:12px;">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('surat-masuk.update', $suratMasuk) }}" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="row g-3">
            <div class="col-6">
                <label class="form-label-sm">Nomor Surat <span style="color:#C62828;">*</span></label>
                <input class="form-control-sm-custom" type="text" name="nomor_surat"
                    value="{{ old('nomor_surat', $suratMasuk->nomor_surat) }}" required>
            </div>
            <div class="col-6">
                <label class="form-label-sm">Status <span style="color:#C62828;">*</span></label>
                <select class="form-control-sm-custom" name="status" required>
                    <option value="baru" {{ old('status',$suratMasuk->status)=='baru'     ? 'selected':'' }}>Baru</option>
                    <option value="diproses" {{ old('status',$suratMasuk->status)=='diproses' ? 'selected':'' }}>Diproses</option>
                    <option value="selesai" {{ old('status',$suratMasuk->status)=='selesai'  ? 'selected':'' }}>Selesai</option>
                </select>
            </div>
            <div class="col-6">
                <label class="form-label-sm">Tanggal Surat <span style="color:#C62828;">*</span></label>
                <input class="form-control-sm-custom" type="date" name="tanggal_surat"
                    value="{{ old('tanggal_surat', $suratMasuk->tanggal_surat->format('Y-m-d')) }}" required>
            </div>
            <div class="col-6">
                <label class="form-label-sm">Tanggal Terima <span style="color:#C62828;">*</span></label>
                <input class="form-control-sm-custom" type="date" name="tanggal_terima"
                    value="{{ old('tanggal_terima', $suratMasuk->tanggal_terima->format('Y-m-d')) }}" required>
            </div>
            <div class="col-6">
                <label class="form-label-sm">Pengirim <span style="color:#C62828;">*</span></label>
                <input class="form-control-sm-custom" type="text" name="pengirim"
                    value="{{ old('pengirim', $suratMasuk->pengirim) }}" required>
            </div>
            <div class="col-6">
                <label class="form-label-sm">Perihal <span style="color:#C62828;">*</span></label>
                <input class="form-control-sm-custom" type="text" name="perihal"
                    value="{{ old('perihal', $suratMasuk->perihal) }}" required>
            </div>
            <div class="col-12">
                <label class="form-label-sm">Keterangan</label>
                <textarea class="form-control-sm-custom" name="keterangan" rows="3"
                    style="resize:none;">{{ old('keterangan', $suratMasuk->keterangan) }}</textarea>
            </div>
            <div class="col-12">
                <label class="form-label-sm">Upload File Baru (kosongkan jika tidak diganti)</label>
                @if($suratMasuk->file_path)
                <div style="font-size:11px;color:#2196F3;margin-bottom:6px;">
                    <i class="bi bi-paperclip"></i> File saat ini: {{ $suratMasuk->file_name }}
                </div>
                @endif
                <input type="file" class="form-control-sm-custom" name="file_surat"
                    accept=".pdf,.docx,.jpg,.jpeg,.png">
                <div style="font-size:10px;color:#90CAF9;margin-top:3px;">PDF, DOCX, JPG — maksimal 10MB</div>
            </div>
        </div>

        <div class="d-flex gap-2 justify-content-end mt-4"
            style="border-top:0.5px solid #E3F2FD;padding-top:14px;">
            <a href="{{ route('surat-masuk.index') }}" class="btn-outline-sm">Batal</a>
            <button type="submit" class="btn-primary-sm">
                <i class="bi bi-floppy"></i> Update Surat
            </button>
        </div>
    </form>

</div>
@endsection