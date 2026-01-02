<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\NewsController; 
use App\Http\Controllers\PublicController;
use App\Http\Controllers\WorkflowController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\CheckUserRole; 
use App\Models\User;
use Illuminate\Support\Facades\Hash; 


// =========================================================================
// 1. ROUTE PUBLIK & DETAIL PUBLIK
// =========================================================================

Route::get('/debug-edit/{news}', [WorkflowController::class, 'editTask'])
        ->name('dashboard.edit_task');
        
Route::get('/', [PublicController::class, 'index'])->name('landing'); 

// Rute Publik untuk melihat detail berita (menggunakan slug)
Route::get('/berita/{slug}', [PublicController::class, 'show'])->name('berita.show'); 


Route::get('/manajemen-staf/kelola/{user}', [WorkflowController::class, 'editStaff'])
        ->middleware(CheckUserRole::class . ':Editor')
        ->name('staff.edit');

Route::patch('/manajemen-staf/update/{user}', [WorkflowController::class, 'updateStaff'])
        ->middleware(CheckUserRole::class . ':Editor')
        ->name('staff.update');





// =========================================================================
// 2. ROUTE AUTENTIKASI
// =========================================================================
Route::get('/login', function () { return view('auth.login'); })->name('login');
Route::post('/login', function (Request $request) {
    // ... (Logika login Anda tetap sama) ...
    $credentials = $request->only('email', 'password');
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard.index'))->with('success', 'Login berhasil!');
    }
    
    $user = User::where('email', $credentials['email'])->first();
    if ($user && Hash::check($credentials['password'], $user->password)) { 
        Auth::login($user); 
        $request->session()->regenerate();
        return redirect()->intended(route('dashboard.index'))->with('success', 'Login berhasil! (Mode Development)');
    }

    return back()->withInput()->withErrors(['email' => 'Kombinasi email dan password salah.']);
})->name('login.post');

Route::get('/register', function () { return view('auth.register'); })->name('register'); 
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/')->with('success', 'Anda telah logout.');
})->name('logout');



// =========================================================================
// 3. ROUTE DASHBOARD PROTEKSI (RBAC)
// =========================================================================

// FIX: Route alias untuk 'dashboard' (Mengatasi Redirect Auth)
Route::get('/dashboard', function () {
    return redirect()->route('dashboard.index');
})->name('dashboard');


// GRUP UTAMA DASHBOARD
Route::middleware(['auth', CheckUserRole::class . ':User|Wartawan|Editor'])
    ->prefix('dashboard')
    ->name('dashboard.') // Awalan nama route: dashboard.
    ->group(function () {
    
    // Logika Pengarahan Utama setelah login (Route: dashboard.index)
Route::get('/', function () {
    $roleId = Auth::user()->role_id; // Mengambil angka ID Role
    if ($roleId == 3) { 
        return redirect()->route('dashboard.review'); // Ke halaman Editor
    } 
    if ($roleId == 2) { 
        return redirect()->route('dashboard.tugas_baru'); // Ke halaman Wartawan
    } 
    return redirect()->route('dashboard.upload'); 
})->name('index');

    // ------------------------------------
    // === MASYARAKAT (USER) ROUTES ===
    // ------------------------------------
    Route::get('/upload', [WorkflowController::class, 'showUploadForm'])->name('upload');
    Route::post('/upload', [WorkflowController::class, 'store'])->name('post.store');
    Route::post('/upload-berita', [WorkflowController::class, 'store'])->name('post.store');

// Daftar Berita panggil fungsi showUserNews
    Route::get('/daftar', [WorkflowController::class, 'showUserNews'])->name('user_news');

    // Draft Berita HARUS panggil fungsi showUserDrafts (BEDA FUNGSI!)
    Route::get('/draft', [WorkflowController::class, 'showUserDrafts'])->name('draft');

    // Pastikan ada baris seperti ini
    Route::get('/dashboard/draft', [WorkflowController::class, 'showDraft'])->name('dashboard.draft');
    
    // PENGATURAN AKUN
    Route::get('/pengaturan', [UserController::class, 'edit'])->name('pengaturan'); 
    Route::patch('/pengaturan/profile', [UserController::class, 'updateProfile'])->name('profile.update'); 
    Route::patch('/pengaturan/password', [UserController::class, 'updatePassword'])->name('password.update'); 

    // Rute EDIT/UPDATE/DELETE Berita oleh USER (Menggunakan NewsController)
    Route::get('/berita/{news}/edit', [NewsController::class, 'edit'])->name('berita.edit');
    Route::match(['put', 'patch'], '/berita/{news}', [NewsController::class, 'update'])->name('berita.update');
    Route::delete('/berita/{news}', [NewsController::class, 'destroy'])->name('berita.destroy');
    

    // ------------------------------------
    // === WARTAWAN & EDITOR WORKFLOW ROUTES ===
    // ------------------------------------
    
    // 1. Antrian Semua Tugas (Editor)
    Route::get('/review', [WorkflowController::class, 'showEditingQueue'])
        ->middleware(CheckUserRole::class . ':Editor')
        ->name('review'); 
    
    // 2. Arsip Publikasi (Editor Sidebar)
    Route::get('/archive', [WorkflowController::class, 'showEditorArchive'])
        ->middleware(CheckUserRole::class . ':Editor')
        ->name('archive'); 

    Route::get('/arsip-keputusan', [WorkflowController::class, 'showWartawanArchive'])
        ->middleware('auth') 
        ->name('arsip_keputusan');

    // 3. Manajemen Staf (Editor Sidebar)
    Route::get('/staff-management', [WorkflowController::class, 'showStaffManagement'])
        ->middleware(CheckUserRole::class . ':Editor')
        ->name('staff'); 
    
    // Publish
    Route::post('/publish/{news}', [WorkflowController::class, 'publish'])
        ->middleware(CheckUserRole::class . ':Editor')
        ->name('publish'); 
    
    // Tugas Baru (Wartawan/Editor)
    Route::get('/tugas/baru', [WorkflowController::class, 'showNewTasks'])
        ->middleware(CheckUserRole::class . ':Wartawan|Editor')
        ->name('tugas_baru');
        
    // Ambil Tugas
    Route::post('/tugas/ambil/{news}', [WorkflowController::class, 'takeTask'])
        ->middleware(CheckUserRole::class . ':Wartawan|Editor')
        ->name('tugas.ambil');
        
    // Tugas Saya (Meliput/Review)
    Route::get('/tugas/saya', [WorkflowController::class, 'showMyTasks'])
        ->middleware(CheckUserRole::class . ':Wartawan|Editor')
        ->name('meliput'); // Nama Route: dashboard.meliput

    // Arsip Keputusan (Wartawan) - DIHAPUS agar tidak bentrok dengan 'archive' Editor.
    // Jika perlu, gunakan satu route 'archive' dengan logika view di controller berdasarkan role.
    
    // Edit Tugas (Formulir Edit/Detail untuk Wartawan/Editor)
    // FIXING THE MISSING ROUTE NAME:
    Route::get('/task/edit/{news}', [WorkflowController::class, 'editTask'])
        ->middleware(CheckUserRole::class . ':Wartawan|Editor')
        ->name('editTask'); // Nama Route: dashboard.editTask

    // Update Tugas (Simpan)
    Route::patch('/update/{news}', [WorkflowController::class, 'updateTask'])
        ->middleware(CheckUserRole::class . ':Wartawan|Editor')
        ->name('update');
    
    // Tolak Tugas
    Route::post('/tugas/tolak/{news}', [WorkflowController::class, 'rejectTask'])->name('tugas.tolak');
    
    Route::patch('/dashboard/task/submit/{id}', [WorkflowController::class, 'kirimKeEditor'])
        ->name('wartawan.kirim_ke_editor');

        // Di dalam grup Route::middleware(['auth', ...])->prefix('dashboard')
    Route::get('/archive/detail/{news}', [WorkflowController::class, 'showArchiveDetail'])
        ->middleware(CheckUserRole::class . ':Editor')
        ->name('archive.detail');

    // Route untuk fitur "Tarik Berita" (Tombol Merah)
    Route::post('/archive/unpublish/{news}', [WorkflowController::class, 'unpublish'])
        ->middleware(CheckUserRole::class . ':Editor')
        ->name('archive.unpublish');

    Route::get('/berita/detail/{news}', [WorkflowController::class, 'editTask'])->name('berita.detail');


    // ------------------------------------
    // === ADMIN/MANAGEMENT ROUTES ===
    // ------------------------------------
    Route::get('/staff-management', [WorkflowController::class, 'showStaffManagement'])
            ->middleware(CheckUserRole::class . ':Editor')
            ->name('staff'); 

        // 2. Rute Edit Staf (PENTING: Gunakan {id} agar cocok dengan Controller)
        Route::get('/manajemen-staf/kelola/{id}', [WorkflowController::class, 'editStaff'])
            ->middleware(CheckUserRole::class . ':Editor')
            ->name('staff.edit');

        // 3. Rute Update Staf
        Route::patch('/manajemen-staf/update/{id}', [WorkflowController::class, 'updateStaff'])
            ->middleware(CheckUserRole::class . ':Editor')
            ->name('staff.update');



}); // <-- Penutup GRUP UTAMA DASHBOARD