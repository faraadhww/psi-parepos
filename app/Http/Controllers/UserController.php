<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User; // Pastikan Model User diimpor

class UserController extends Controller
{
    /**
     * Menampilkan halaman pengaturan akun pengguna.
     * Route: dashboard.pengaturan (GET)
     * @return \Illuminate\Contracts\View\View
     */
    public function edit()
    {
        return view('dashboard.user.pengaturan');
    }

    /**
     * Memperbarui Nama dan Email pengguna.
     * Route: dashboard.profile.update (PATCH)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User $user */ // <-- TYPE HINT untuk Intelephense
        $user = Auth::user();

        // 1. Validasi Input
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            // Pastikan email unik, kecuali untuk email pengguna saat ini
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
        ]);

        // 2. Update Data
        $user->name = $request->input('name');
        $user->email = $request->input('email');
        $user->save(); // Method 'save' sekarang dikenali

        // 3. Redirect dengan pesan sukses
        return redirect()->route('dashboard.pengaturan')
                         ->with('success', 'Informasi profil berhasil diperbarui.');
    }

    /**
     * Memperbarui Password pengguna.
     * Route: dashboard.password.update (PATCH)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePassword(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        /** @var \App\Models\User $user */ // <-- TYPE HINT untuk Intelephense
        $user = Auth::user();

        // 2. Verifikasi Password Lama
        if (!Hash::check($request->current_password, $user->password)) {
            // Jika password lama tidak cocok
            throw ValidationException::withMessages([
                'current_password' => ['Password lama yang Anda masukkan salah.'],
            ])->redirectTo(route('dashboard.pengaturan')); 
        }

        // 3. Update Password Baru
        $user->password = Hash::make($request->new_password);
        $user->save(); // Method 'save' sekarang dikenali

        // 4. Redirect dengan pesan sukses
        return redirect()->route('dashboard.pengaturan')
                         ->with('success', 'Password berhasil diperbarui. Silakan login kembali dengan password baru Anda.');
    }
}