<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * Halaman profile & ganti password yang dipakai bersama oleh
 * semua role (admin, dokter, pasien). Route-nya didaftarkan di
 * masing-masing grup role agar sidebar & middleware tetap sesuai.
 */
class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user()->load('poli');

        return view('profile.edit', compact('user'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|string|min:6|different:current_password',
            'password_confirmation' => 'required|same:password',
        ], [
            'current_password.required' => 'Password lama wajib diisi.',
            'current_password.current_password' => 'Password lama yang Anda masukkan salah.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal :min karakter.',
            'password.different' => 'Password baru harus berbeda dengan password lama.',
            'password_confirmation.required' => 'Konfirmasi password baru wajib diisi.',
            'password_confirmation.same' => 'Konfirmasi password baru tidak cocok dengan password baru.',
        ]);

        $user = Auth::user();
        $user->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()
            ->route($user->role . '.profile')
            ->with('success', 'Password berhasil diganti.');
    }
}
