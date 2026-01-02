<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route; // Wajib diimpor
use App\Http\Middleware\CheckUserRole; // Wajib diimpor

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // 1. DAFTARKAN MIDDLEWARE SEBAGAI ALIAS DI ROUTER
        // Kita menggunakan alias yang unik ("role.access") untuk menghindari konflik dengan class "role"
        Route::aliasMiddleware('role.access', CheckUserRole::class);
        
        // 2. Tambahkan Middleware ke Group 'web' (Opsional, tapi aman)
        // Jika Anda memiliki RouteServiceProvider.php, sebaiknya letakkan di sana.
        // Jika tidak, biarkan di sini.
    }
}