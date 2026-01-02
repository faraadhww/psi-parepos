<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\User; 
use App\Models\Role; // <-- SANGAT KRITIS: Ini harus diimpor

class CheckUserRole
{
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        // 1. Pengecekan Otentikasi
        if (!Auth::check()) { 
            return redirect('/login');
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();
        
        // 2. Memastikan user memiliki peran yang valid
        // Jika relasi 'role' tidak valid, kita log out untuk keamanan
        if (!$user || !$user->role) {
             Auth::logout();
             return redirect('/login')->with('error', 'Akun tidak memiliki peran yang valid.');
        }

        // Ambil nama peran pengguna
        $userRoleName = $user->role->name; 

        // Pisahkan peran yang diizinkan (parameter dari route)
        $allowedRoles = explode('|', $roles); // Menggunakan variabel $roles dari parameter input

        // 3. Logic Otorisasi
        if (in_array($userRoleName, $allowedRoles)) {
            return $next($request);
        }
        
        // Redirect jika akses ditolak
        return redirect('/')->with('error', 'Akses ditolak. Peran Anda tidak diizinkan.');
    }
}