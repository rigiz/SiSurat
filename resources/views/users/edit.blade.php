@extends('layouts.app')
@section('title', 'Edit User')
@section('page-title', 'Edit User')

@section('content')
<div class="card-surat">

    <div style="border-left:3px solid #FF9800;padding-left:12px;margin-bottom:16px;">
        <div class="card-title-sm">Edit User — {{ $user->name }}</div>
        <div style="font-size:11px;color:#90CAF9;margin-top:2px;">Ubah data user</div>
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

    <form method="POST" action="{{ route('users.update', $user) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-6">
                <label class="form-label-sm">Nama Lengkap <span style="color:#C62828;">*</span></label>
                <input class="form-control-sm-custom" type="text" name="name"
                    value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="col-6">
                <label class="form-label-sm">Email <span style="color:#C62828;">*</span></label>
                <input class="form-control-sm-custom" type="email" name="email"
                    value="{{ old('email', $user->email) }}" required>
            </div>
            <div class="col-6">
                <label class="form-label-sm">Role <span style="color:#C62828;">*</span></label>
                <select class="form-control-sm-custom" name="role" required>
                    <option value="admin" {{ old('role',$user->role)=='admin' ? 'selected':'' }}>Admin</option>
                    <option value="kabag" {{ old('role',$user->role)=='kabag' ? 'selected':'' }}>Kepala Bagian</option>
                </select>
            </div>
            <div class="col-6">
                <label class="form-label-sm">Status</label>
                <div style="display:flex;align-items:center;gap:8px;margin-top:8px;">
                    <input type="checkbox" name="is_active" id="isActive" value="1"
                        {{ $user->is_active ? 'checked' : '' }}
                        style="width:16px;height:16px;accent-color:#2196F3;">
                    <label for="isActive" style="font-size:12px;color:#0D47A1;cursor:pointer;">
                        User Aktif
                    </label>
                </div>
            </div>

            {{-- Ganti Password (opsional) --}}
            <div class="col-12">
                <div style="border-top:0.5px solid #E3F2FD;padding-top:14px;margin-top:4px;">
                    <div style="font-size:12px;font-weight:500;color:#0D47A1;margin-bottom:10px;">
                        <i class="bi bi-lock me-1"></i> Ganti Password
                        <span style="font-size:10px;color:#90CAF9;font-weight:400;">(kosongkan jika tidak ingin diganti)</span>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <label class="form-label-sm">Password Baru</label>
                            <input class="form-control-sm-custom" type="password" name="password"
                                placeholder="Minimal 6 karakter">
                        </div>
                        <div class="col-6">
                            <label class="form-label-sm">Konfirmasi Password</label>
                            <input class="form-control-sm-custom" type="password"
                                name="password_confirmation" placeholder="Ulangi password baru">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex gap-2 justify-content-end mt-4"
            style="border-top:0.5px solid #E3F2FD;padding-top:14px;">
            <a href="{{ route('users.index') }}" class="btn-outline-sm">Batal</a>
            <button type="submit" class="btn-primary-sm">
                <i class="bi bi-floppy"></i> Update User
            </button>
        </div>
    </form>
</div>
@endsection