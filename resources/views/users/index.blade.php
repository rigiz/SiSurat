@extends('layouts.app')
@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')

@section('content')
<div class="card-surat">

    <div class="d-flex align-items-center justify-content-between mb-3">
        <div class="card-title-sm">
            <i class="bi bi-people-fill me-1" style="color:#2196F3;"></i>
            Daftar User
        </div>
        <a href="{{ route('users.create') }}" class="btn-primary-sm">
            <i class="bi bi-plus-lg"></i> Tambah User
        </a>
    </div>

    <div class="d-flex flex-column gap-2">
        @forelse($users as $user)
        <div style="background:white;border:0.5px solid #BBDEFB;border-radius:10px;
                  padding:12px 14px;display:flex;align-items:center;gap:12px;">

            {{-- Avatar --}}
            <div style="width:40px;height:40px;border-radius:50%;
                    background:{{ $user->role == 'admin' ? '#2196F3' : '#4CAF50' }};
                    color:white;display:flex;align-items:center;justify-content:center;
                    font-size:13px;font-weight:500;flex-shrink:0;">
                {{ strtoupper(substr($user->name, 0, 2)) }}
            </div>

            {{-- Info --}}
            <div style="flex:1;">
                <div style="font-size:13px;font-weight:500;color:#0D47A1;">
                    {{ $user->name }}
                    @if($user->id === auth()->id())
                    <span style="font-size:10px;color:#90CAF9;">(Anda)</span>
                    @endif
                </div>
                <div style="font-size:11px;color:#90CAF9;margin-top:2px;">{{ $user->email }}</div>
            </div>

            {{-- Role Badge --}}
            <div>
                @if($user->role == 'admin')
                <span class="pill pill-blue">Admin</span>
                @else
                <span class="pill pill-green">Kepala Bagian</span>
                @endif
            </div>

            {{-- Status --}}
            <div>
                @if($user->is_active)
                <span class="pill pill-green">Aktif</span>
                @else
                <span class="pill pill-gray">Nonaktif</span>
                @endif
            </div>

            {{-- Aksi --}}
            <div class="d-flex gap-1">
                <a href="{{ route('users.edit', $user) }}"
                    class="btn-outline-sm" style="color:#FF9800;">
                    <i class="bi bi-pencil"></i> Edit
                </a>
                @if($user->id !== auth()->id())
                <form method="POST" action="{{ route('users.destroy', $user) }}"
                    onsubmit="return confirm('Hapus user {{ $user->name }}?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-danger-sm">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
                @endif
            </div>
        </div>
        @empty
        <div style="text-align:center;color:#90CAF9;padding:24px;font-size:12px;">
            Belum ada user
        </div>
        @endforelse
    </div>

</div>
@endsection