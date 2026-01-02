<?php

namespace App\Http\Controllers;

// app/Http/Controllers/DashboardController.php

use Illuminate\Routing\Controller;

class DashboardController extends Controller
{
    // Mengarahkan ke halaman default user: Upload Berita
    public function userIndex()
    {
        // Asumsi Model Role sudah terbuat dan User ID 1 = User
        if (auth()->user()->role_id == 1) {
             return view('dashboard.user.upload');
        }
        
        // Untuk peran lain, kita redirect ke dashboard umum (akan dibuat nanti)
        return view('dashboard.index'); 
    }
}
