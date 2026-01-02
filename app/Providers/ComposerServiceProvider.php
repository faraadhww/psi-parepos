<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Auth;
use App\Models\News; 

class ComposerServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void // BARIS INI KINI BERADA DI TEMPAT YANG BENAR DALAM CLASS
    {
        // View Composer ini dijalankan setiap kali layouts.Dashboard dimuat
        View::composer('layouts.Dashboard', function ($view) {
            
            // Cek otentikasi
            if (!Auth::check()) {
                // Inisialisasi semua variabel ke 0 jika user belum login
                $reviewCount = 0; 
                $newTaskCount = 0; 
                $myTaskCount = 0; 
                $myDraftCount = 0; 
                $roleId = 0;
                $view->with(compact('reviewCount', 'newTaskCount', 'myTaskCount', 'myDraftCount', 'roleId'));
                return;
            }
            
            $roleId = Auth::user()->role_id;
            $userId = Auth::id();
            
            // ==========================================================
            // LANGKAH PENTING: INISIALISASI VARIABEL KE NOL
            // ==========================================================
            $reviewCount = 0;    // Untuk Editor: Semua Tugas
            $newTaskCount = 0;   // Untuk Wartawan: Antrian Tugas Baru
            $myTaskCount = 0;    // Tugas yang sedang ditangani user (Wartawan/Editor)
            $myDraftCount = 0;   // Untuk User: Berita Draft/Ditolak/Menunggu Review

            // === LOGIKA BADGE ===
            
            // Editor/Admin (Role ID 3+)
            if ($roleId >= 3) { 
                // Antrian Review (Berita yang siap di-review)
                $reviewCount = News::whereIn('status', ['Siap Review', 'Lolos Validasi']) 
                                     ->whereNull('reviewer_id')
                                     ->count();
                
                // Tugas Saya (Review yang sedang di-handle Editor)
                $myTaskCount = News::where('reviewer_id', $userId)
                                     ->whereIn('status', ['Sedang Ditinjau', 'Perlu Revisi'])
                                     ->count();
            }

            // Wartawan (Role ID 2)
            if ($roleId == 2) { 
                // Antrian Tugas Baru (Berita dari User, siap diambil Wartawan)
                $newTaskCount = News::where('status', 'Menunggu Review')
                                     ->whereNull('reviewer_id') 
                                     ->count();
                
                // Tugas Saya (yang sedang dikerjakan/diliput Wartawan)
                $myTaskCount = News::where('reviewer_id', $userId) 
                                     ->whereIn('status', ['Sedang Meliput', 'Perlu Revisi'])
                                     ->count();
            }

            // User Umum (Role ID 1)
            if ($roleId == 1) {
                // Draft/Daftar Berita (Status yang butuh perhatian User)
                $myDraftCount = News::where('user_id', $userId)
                                     ->whereIn('status', ['Draft', 'Ditolak', 'Menunggu Review'])
                                     ->count();
            }

            $view->with(compact('reviewCount', 'newTaskCount', 'myTaskCount', 'myDraftCount', 'roleId'));
        });
    }
}