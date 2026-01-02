<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function store(Request $request) 
    {
        // 1. Validasi
        $request->validate([
            'title'       => 'required|max:255',
            'content'     => 'required',
            'category_id' => 'required',
            'main_image'  => 'nullable|image|max:2048', 
        ]);

        $news = new \App\Models\News();
        $news->user_id = \Illuminate\Support\Facades\Auth::id();
        $news->title = $request->title;
        $news->content = $request->content;
        $news->slug = \Illuminate\Support\Str::slug($request->title) . '-' . time();
        $news->category_id = $request->category_id;

        // 2. Logika Nama Kategori (Dinamis sesuai pilihan Blade)
        $categories = [
            1 => 'Daerah',
            2 => 'Nasional',
            3 => 'Hukum & Kriminal',
            4 => 'Politik',
            5 => 'Ekonomi',
            6 => 'Olahraga',
            7 => 'Pendidikan',
            8 => 'Life Style',
        ];
        $news->category = $categories[$request->category_id] ?? 'Umum';

        // 3. Logika Gambar
        if ($request->hasFile('main_image')) {
            $path = $request->file('main_image')->store('news_images', 'public');
            $news->main_image_path = $path;
        }

        // 4. Penentuan Status dan Simpan
        if ($request->action_type === 'draft') {
            $news->status = 'Draft';
            $news->save();
            return redirect()->route('dashboard.draft')->with('success', 'Berita disimpan sebagai Draft!');
        } else {
            $news->status = 'Menunggu Review';
            $news->save();
            return redirect()->route('dashboard.user_news')->with('success', 'Berita berhasil dikirim!');
        }
    }

    public function destroy($id)
    {
        // 1. Cari berita berdasarkan ID (ID 23 dalam kasus kamu)
        $news = News::findOrFail($id);

        // 2. Keamanan: Pastikan hanya pemilik berita yang bisa menghapus
        // User ID 1 (kamu) harus cocok dengan user_id di data berita
        if ($news->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menghapus berita ini.');
        }

        // 3. Hapus data dari database
        $news->delete();

        // 4. Kembali ke halaman draft dengan pesan sukses
        return redirect()->route('dashboard.draft')->with('success', 'Berita berhasil dihapus!');
    }

        public function edit($id)
    {
        // Cari berita berdasarkan ID (ID 28 dalam kasus Anda)
        $news = News::findOrFail($id);

        // Keamanan: Pastikan hanya pemilik yang bisa mengedit
        if ($news->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        // Arahkan ke file blade edit (Sesuaikan path folder Anda)
        return view('Dashboard.User.edit_berita', compact('news'));
    }

    public function update(Request $request, $id)
    {
        // 1. Validasi Data
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required', // Pastikan sudah diubah dari category_id di Blade
            'content' => 'required',
            'main_image' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
        ]);

        $news = \App\Models\News::findOrFail($id);

        // 2. Update Data Dasar
        $news->title = $request->title;
        $news->slug = \Illuminate\Support\Str::slug($request->title);
        $news->category = $request->category;
        $news->content = $request->content;

        // 3. Logika Perubahan Status (Alur ke Antrian Tugas)
        // Jika tombol 'Kirim Berita' ditekan, status jadi 'Pending' agar muncul di Manajemen Tugas
        if ($request->action_type === 'submit') {
            $news->status = 'Pending'; 
            $message = 'Berita berhasil dikirim ke antrian tugas!';
        } else {
            // Jika tombol 'Simpan Perubahan' ditekan, tetap 'Draft'
            $news->status = 'Draft';
            $message = 'Perubahan draft berhasil disimpan.';
        }

        // 4. Handle Gambar (Hapus [] di Blade agar tidak error)
        if ($request->hasFile('main_image')) {
            if ($news->main_image_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($news->main_image_path);
            }
            $path = $request->file('main_image')->store('news_images', 'public');
            $news->main_image_path = $path;
        }

        $news->save();

        // 5. Redirect ke halaman yang sesuai
        return redirect()->route('dashboard.draft')->with('success', $message);
    }

}