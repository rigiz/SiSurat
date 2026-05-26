@extends('layouts.app')
@section('title', 'Profil & Password')
@section('page-title', 'Profil & Password')

@section('content')

{{-- Profile Header --}}
<div style="background:linear-gradient(135deg,#1565C0,#2196F3);
            border-radius:12px;padding:20px;margin-bottom:16px;
            display:flex;align-items:center;gap:16px;">
    <div style="width:52px;height:52px;border-radius:50%;
              background:white;display:flex;align-items:center;justify-content:center;
              font-size:18px;font-weight:500;
              color:{{ auth()->user()->isAdmin() ? '#1565C0' : '#2E7D32' }};">
        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
    </div>
    <div>
        <div style="font-size:15px;font-weight:500;color:white;">{{ auth()->user()->name }}</div>
        <div style="font-size:12px;color:#BBDEFB;margin-top:2px;">
            {{ auth()->user()->isAdmin() ? 'Administrator' : 'Kepala Bagian' }}
            &nbsp;|&nbsp; {{ auth()->user()->email }}
        </div>
    </div>
</div>

<div class="row g-3">

    {{-- Form Profil --}}
    <div class="col-6">
        <div class="card-surat mb-3">
            <div style="border-left:3px solid #2196F3;padding-left:12px;margin-bottom:16px;">
                <div class="card-title-sm">Data Profil</div>
                <div style="font-size:11px;color:#90CAF9;margin-top:2px;">Update nama dan email</div>
            </div>

            @if(session('success'))
            <div class="alert py-2 px-3 mb-3"
                style="background:#E8F5E9;color:#2E7D32;border:0.5px solid #C8E6C9;
                    border-radius:8px;font-size:12px;">
                <i class="bi bi-check-circle me-1"></i>{{ session('success') }}
            </div>
            @endif

            <form method="POST" action="{{ route('profil.update') }}">
                @csrf @method('PUT')
                <div class="form-group mb-3">
                    <label class="form-label-sm">Nama Lengkap</label>
                    <input class="form-control-sm-custom" type="text" name="name"
                        value="{{ old('name', auth()->user()->name) }}" required>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label-sm">Email</label>
                    <input class="form-control-sm-custom" type="email" name="email"
                        value="{{ old('email', auth()->user()->email) }}" required>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label-sm">Role</label>
                    <input class="form-control-sm-custom" type="text"
                        value="{{ auth()->user()->isAdmin() ? 'Administrator' : 'Kepala Bagian' }}"
                        disabled style="background:#F5FAFE;color:#90CAF9;">
                </div>
                <button type="submit" class="btn-primary-sm">
                    <i class="bi bi-floppy"></i> Update Profil
                </button>
            </form>
        </div>

        {{-- Form Ganti Password --}}
        <div class="card-surat">
            <div style="border-left:3px solid #FF9800;padding-left:12px;margin-bottom:16px;">
                <div class="card-title-sm">Ganti Password</div>
                <div style="font-size:11px;color:#90CAF9;margin-top:2px;">Pastikan password kuat</div>
            </div>

            @error('password_lama')
            <div class="alert py-2 px-3 mb-3"
                style="background:#FFEBEE;color:#C62828;border:0.5px solid #FFCDD2;
                    border-radius:8px;font-size:12px;">
                <i class="bi bi-exclamation-circle me-1"></i>{{ $message }}
            </div>
            @enderror

            <form method="POST" action="{{ route('profil.password') }}">
                @csrf @method('PUT')
                <div class="form-group mb-3">
                    <label class="form-label-sm">Password Lama</label>
                    <input class="form-control-sm-custom" type="password"
                        name="password_lama" placeholder="••••••••" required>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label-sm">Password Baru</label>
                    <input class="form-control-sm-custom" type="password"
                        name="password" placeholder="Minimal 6 karakter" required>
                </div>
                <div class="form-group mb-3">
                    <label class="form-label-sm">Konfirmasi Password Baru</label>
                    <input class="form-control-sm-custom" type="password"
                        name="password_confirmation" placeholder="Ulangi password baru" required>
                </div>

                <div style="background:#FFF8E1;border:0.5px solid #FFE082;
                    border-radius:8px;padding:8px 12px;margin-bottom:12px;">
                    <div style="font-size:11px;color:#E65100;">
                        ⚠️ Setelah ganti password, Anda akan diminta login ulang.
                    </div>
                </div>

                <button type="submit" class="btn-primary-sm">
                    <i class="bi bi-lock"></i> Ganti Password
                </button>
            </form>
        </div>
    </div>

    {{-- Log Aktivitas --}}
    <div class="col-6">
        <div class="card-surat">
            <div class="card-title-sm mb-3">
                <i class="bi bi-clock-history me-1" style="color:#2196F3;"></i>
                Aktivitas Terakhir
            </div>
            <table class="w-100" style="border-collapse:collapse;">
                <thead class="tbl-head">
                    <tr>
                        <th>Waktu</th>
                        <th>Aktivitas</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody class="tbl-body">
                    @forelse($aktivitas as $log)
                    <tr>
                        <td style="font-size:11px;color:#90CAF9;white-space:nowrap;">
                            {{ $log->created_at->format('d M Y H:i') }}
                        </td>
                        <td style="font-size:11px;">{{ $log->aktivitas }}</td>
                        <td style="font-size:11px;color:#90CAF9;">{{ $log->ip_address }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align:center;color:#90CAF9;padding:16px;font-size:12px;">
                            Belum ada aktivitas
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection