<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;
use App\Models\User; 
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PublicController extends Controller
{
    /**
     * Menampilkan Landing Page dengan dukungan pencarian dan fallback dummy data.
     */
    public function index(Request $request)
    {
        // Definisikan Fallback News (Jika DB kosong)
        $fallbackNews = collect([
            (object)[ 
                'id' => 100, 'title' => 'DUGAAN KORUPSI KOMINFO MAROS TEMUI TITIK TERANG', 'slug' => 'dugaan-korupsi-kominfo-maros',
                'category' => 'Daerah', 'main_image_path' => 'berita 6.jpg', 'user' => (object)['name' => 'Admin Dummy'], 
                'created_at' => Carbon::now(),
            ],
            (object)[
                'id' => 101, 'title' => 'TERUNGKAP KAMERA WARGA, KAPOLRES TURUN TANGAN BERSIHKAN SAMPAH', 'slug' => 'polres-turun-tangan-bersihkan-sampah',
                'category' => 'News', 'main_image_path' => 'berita 1.jpg', 'user' => (object)['name' => 'Admin Dummy'], 
                'created_at' => Carbon::now()->subHours(2),
            ],
        ]);

        $searchQuery = $request->input('q'); 
        $searchPerformed = false;

        $query = News::with('user')
                     ->where('status', 'Diterbitkan')
                     ->orderByDesc('published_at');
                     
        if ($searchQuery) {
            $query->where(function($q) use ($searchQuery) {
                $q->where('title', 'like', '%' . $searchQuery . '%')
                  ->orWhere('content', 'like', '%' . $searchQuery . '%');
            });
            $searchPerformed = true;
        }

        $publishedNews = $query->limit(100)->get(); 
        
        if ($publishedNews->isEmpty() && !$searchPerformed) {
            $publishedNews = $fallbackNews;
        }

        return view('landing.index', [
            'beritaList' => $publishedNews,
            'searchQuery' => $searchQuery,
            'searchPerformed' => $searchPerformed
        ]);
    }

    /**
     * Menampilkan Halaman Detail Berita.
     */
    public function show($slug)
    {
        // Mencari berdasarkan slug dan status Diterbitkan
        $berita = News::where('slug', $slug)
                      ->with('user') 
                      ->where('status', 'Diterbitkan')
                      ->first(); // Mengganti firstOrFail() dengan first() untuk custom 404

        // Jika tidak ditemukan (termasuk status tidak Diterbitkan), lemparkan 404
        if (!$berita) {
             abort(404);
        }

        return view('pages.berita_detail', compact('berita'));
    }
}