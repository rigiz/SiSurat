@extends('layouts.app')
@section('title', 'Tambah User')
@section('page-title', 'Tambah User')

@section('content')
<div class="card-surat">

    <div style="border-left:3px solid #2196F3;padding-left:12px;margin-bottom:16px;">
        <div class="card-title-sm">Form Tambah User</div>
        <div style="font-size:11px;color:#90CAF9;margin-top:2px;">Isi semua field bertanda *</div>
    </div>

    @if($errors->any())
    <div class="alert py-2 px-3 mb-3"
        style="background:#FFEBEE;color:#C62828;border:0.5px solid #FFCDD2;
                border-radius:8px;font-size:12px;">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('users.store') }}">
        @csrf
        <div class="row g-3">
            <div class="col-6">
                <label class="form-label-sm">Nama Lengkap <span style="color:#C62828;">*</span></label>
                <input class="form-control-sm-custom" type="text" name="name"
                    value="{{ old('name') }}" placeholder="Nama lengkap" required>
            </div>
            <div class="col-6">
                <label class="form-label-sm">Email <span style="color:#C62828;">*</span></label>
                <input class="form-control-sm-custom" type="email" name="email"
                    value="{{ old('email') }}" placeholder="email@perusahaan.com" required>
            </div>
            <div class="col-6">
                <label class="form-label-sm">Password <span style="color:#C62828;">*</span></label>
                <input class="form-control-sm-custom" type="password" name="password"
                    placeholder="Minimal 6 karakter" required>
            </div>
            <div class="col-6">
                <label class="form-label-sm">Konfirmasi Password <span style="color:#C62828;">*</span></label>
                <input class="form-control-sm-custom" type="password" name="password_confirmation"
                    placeholder="Ulangi password" required>
            </div>
            <div class="col-6">
                <label class="form-label-sm">Role <span style="color:#C62828;">*</span></label>
                <select class="form-control-sm-custom" name="role" required>
                    <option value="">-- Pilih Role --</option>
                    <option value="admin" {{ old('role')=='admin'  ? 'selected':'' }}>Admin</option>
                    <option value="kabag" {{ old('role')=='kabag'  ? 'selected':'' }}>Kepala Bagian</option>
                </select>
            </div>
        </div>

        <div class="d-flex gap-2 justify-content-end mt-4"
            style="border-top:0.5px solid #E3F2FD;padding-top:14px;">
            <a href="{{ route('users.index') }}" class="btn-outline-sm">Batal</a>
            <button type="submit" class="btn-primary-sm">
                <i class="bi bi-floppy"></i> Simpan User
            </button>
        </div>
    </form>
</div>
@endsection