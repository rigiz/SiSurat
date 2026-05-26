<?php

namespace App\Http\Controllers;

use App\Models\AktivitasLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function index()
    {
        $user      = auth()->user();
        $aktivitas = AktivitasLog::where('user_id', $user->id)
            ->latest()->take(10)->get();

        return view('profil.index', compact('user', 'aktivitas'));
    }

    public function updateProfil(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . auth()->id(),
        ]);

        auth()->user()->update([
            'name'  => $request->name,
            'email' => $request->email,
        ]);

        AktivitasLog::create([
            'user_id'    => auth()->id(),
            'aktivitas'  => 'Update profil',
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Profil berhasil diupdate!');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => 'required',
            'password'      => 'required|min:6|confirmed',
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password.required'      => 'Password baru wajib diisi.',
            'password.min'           => 'Password minimal 6 karakter.',
            'password.confirmed'     => 'Konfirmasi password tidak cocok.',
        ]);

        // Cek password lama
        if (!Hash::check($request->password_lama, auth()->user()->password)) {
            return back()->withErrors(['password_lama' => 'Password lama tidak sesuai!']);
        }

        auth()->user()->update([
            'password' => Hash::make($request->password),
        ]);

        AktivitasLog::create([
            'user_id'    => auth()->id(),
            'aktivitas'  => 'Ganti password',
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Password berhasil diganti!');
    }
}
