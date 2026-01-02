<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\News;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use App\Models\User;


class WorkflowController extends Controller
{
    // ====================================================================
    // WARTAWAN LOGIC (Role ID 2)
    // ====================================================================
    
    /**
     * Menampilkan antrian tugas baru yang siap diambil Wartawan.
     */
    public function showNewTasks(Request $request) 
    {
        // Status: Menunggu Review dari User, dan belum ditugaskan ke siapapun (reviewer_id NULL)
        $query = News::where('status', 'Menunggu Review')
                          ->whereNull('reviewer_id'); 
        
        // Logika search dan sort...
        // Anda bisa menambahkan logika filter/sort di sini, contoh:
        // if ($request->filled('search')) { ... }
        
        $newTasks = $query->orderBy('created_at', 'desc')->get(); 

        return view('dashboard.wartawan.antrian_tugas', compact('newTasks'));
    }

    /**
     * Mengambil tugas baru dari antrian.
     */
    public function takeTask(News $news)
    {
        // Otentikasi: Hanya untuk Wartawan ke atas (Role ID 2+)
        if (Auth::user()->role_id < 2) {
            return back()->with('error', 'Anda tidak memiliki akses untuk mengambil tugas ini.');
        }

        // Cek: Tugas sudah diambil atau belum (menggunakan reviewer_id)
        if ($news->reviewer_id !== null) { 
            return back()->with('error', 'Tugas ini sudah diambil oleh pihak lain.');
        }

        // Ambil Tugas & Ubah Status
        $news->reviewer_id = Auth::id(); 
        $news->status = 'Sedang Meliput'; // Status untuk proses Pengerjaan/Meliput oleh Wartawan
        $news->save();

        return redirect()->route('dashboard.meliput')->with('success', 'Tugas berhasil diambil. Silakan mulai meliput.');
    }

    /**
     * Menampilkan berita yang sedang dikerjakan atau direvisi oleh Wartawan yang login.
     */
    public function showMyTasks(Request $request) 
    {
        // Tugas Saya: reviewer_id diisi oleh ID Wartawan yang login
        $query = News::where('reviewer_id', Auth::id())
                          ->whereIn('status', ['Sedang Meliput', 'Perlu Revisi', 'Sedang Ditinjau']);
        
        // Logika search dan sort...
        $myTasks = $query->orderBy('updated_at', 'desc')->get();

        return view('dashboard.wartawan.tugas_saya', compact('myTasks'));
    }

    public function showWartawanArchive()
    {
        // Mengambil data berita untuk arsip
        $archiveList = \App\Models\News::whereIn('status', [
                'Lolos Validasi',  // TAMBAHKAN INI: Agar berita yang baru dikirim muncul
                'Diterbitkan', 
                'Ditolak', 
                'Perlu Revisi',
                'Published',
                'Lolos'            // Tambahkan juga jika Anda sempat menggunakan status 'Lolos' singkat
            ])
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('Dashboard.Wartawan.arsip_keputusan', compact('archiveList'));
    }

        public function publishNews(Request $request, $id)
    {
        $news = \App\Models\News::findOrFail($id);
        
        // Buat slug otomatis dari judul jika slug masih kosong
        $generatedSlug = $news->slug;
        if (empty($news->slug)) {
            // Kita gunakan Str::slug + ID unik agar tidak ada slug yang kembar
            $generatedSlug = \Illuminate\Support\Str::slug($news->title) . '-' . $news->id;
        }

        $news->update([
            'status' => 'Diterbitkan', // Pastikan status sama dengan yang dipanggil di Landing Page
            'slug' => $generatedSlug,  // WAJIB: Update slug-nya di sini
            'reviewer_id' => Auth::id(),
            'published_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Berita berhasil diterbitkan!');
    }


        public function kirimKeEditor(Request $request, $id)
    {
        $news = \App\Models\News::findOrFail($id);

        // SESUAIKAN STATUS: Ubah ke 'Pending' agar sama dengan filter di NewsController/Editor
        $news->status = 'Lolos Validasi'; 

        
        // Simpan foto liputan jika ada
        if ($request->hasFile('foto_liputan')) {
            $path = $request->file('foto_liputan')->store('news_images', 'public');
            $news->main_image_path = $path;
        }

        $news->save();

        return redirect()->route('dashboard.meliput')->with('success', 'Berita berhasil dikirim ke Editor!');
    }

     public function rejectTask(Request $request, \App\Models\News $news)
    {
        // 1. Validasi input alasan penolakan
        // Di Blade, pastikan nama inputnya adalah 'reason' ( <textarea name="reason"> )
        $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        // 2. Update data berita
        $news->update([
            'status'           => 'Ditolak',
            'rejection_reason' => $request->reason,
            'reviewer_id'      => \Illuminate\Support\Facades\Auth::id(),
            'updated_at'       => now()
        ]);

        // 3. Redirect ke rute yang benar (Sesuai web.php kamu)
        return redirect()
            ->route('dashboard.arsip_keputusan')
            ->with('success', 'Berita berhasil ditolak dan dipindahkan ke Arsip.');
    }

    

    

    // ====================================================================
    // USER LOGIC (Role ID 1)
    // ====================================================================
    
    /**
     * Menampilkan form untuk user mengupload berita baru.
     */
    public function showUploadForm()
    {
        return view('dashboard.user.upload');
    }

    /**
     * Menampilkan daftar berita yang dibuat oleh user yang sedang login.
     */
public function showUserNews(Request $request) 
{
    // Mengambil berita dengan berbagai status untuk halaman DAFTAR BERITA
    $daftarBerita = News::where('user_id', Auth::id())
                ->whereIn('status', ['Draft', 'Ditolak', 'Menunggu Review', 'Sedang Meliput', 'Diterbitkan'])
                ->orderBy('created_at', 'desc')
                ->get();

    // Pastikan ini memanggil 'daftar' (sesuai nama file daftar.blade.php kamu)
    return view('Dashboard.User.daftar', compact('daftarBerita'));
}

public function showUserDrafts(Request $request) 
{
    $draftBerita = News::where('user_id', Auth::id())
                ->where('status', 'Draft')
                ->orderBy('created_at', 'desc')
                ->get();

    // HARUS ke file 'draft' (Jangan sampai tertulis 'daftar' di sini!)
    return view('Dashboard.User.draft', compact('draftBerita'));
}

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

    // ====================================================================
    // EDITOR LOGIC (Role ID 3+)
    // ====================================================================
    
    /**
     * Menampilkan antrian berita yang siap disunting/direview oleh Editor.
     */
    public function showEditingQueue(Request $request) 
    {
        $query = News::whereIn('status', ['Siap Review', 'Lolos Validasi', 'Pending']) 
                    ->with('user');
        
        // Pastikan nama variabelnya adalah $beritaAntrian
        $beritaAntrian = $query->orderBy('updated_at', 'asc')->paginate(10); 

        // Kirim variabel tersebut ke view
        return view('dashboard.editor.review', compact('beritaAntrian'));
    }
    
    /**
     * Menangani proses publikasi berita oleh Editor.
     */
    public function publish(News $news)
    {
        // Kolom editor_id untuk mencatat siapa yang mempublikasi final
        $news->reviewer_id = Auth::id(); 
        $news->status = 'Diterbitkan';

        if (!$news->slug) {
        $news->slug = \Illuminate\Support\Str::slug($news->title);
        }

        $news->published_at = Carbon::now();
        $news->save();
        
        return redirect()->route('dashboard.review')->with('success', 'Berita berhasil dipublikasikan!');
    }

    /**
     * Menampilkan detail tugas untuk disunting atau direview.
     */
    public function editTask($id)
    {
        // 1. Ambil data berita berdasarkan ID
        $news = \App\Models\News::findOrFail($id);

        // 2. Cek Role menggunakan Facade Auth agar lebih stabil
        // Kita cek: Jika user login memiliki role_id = 3 (Editor)
        if (\Illuminate\Support\Facades\Auth::user()->role_id == 3) {
            return view('Dashboard.Editor.penyuntingan', compact('news'));
        }

        // 3. Jika bukan Editor, tampilkan halaman cek berita wartawan
        // Pastikan folder 'Wartawan' huruf W-nya sesuai dengan folder aslimu
        return view('Dashboard.Wartawan.cek_berita', compact('news'));
    }

    /**
     * Menolak berita dan mengirimkannya kembali untuk direvisi.
     */


    public function showEditorArchive()
    {
        $editorId = Auth::id(); 

        $editorData = \App\Models\News::where('reviewer_id', Auth::id())
            ->whereIn('status', ['Diterbitkan', 'Ditarik'])
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('Dashboard.Editor.archive', compact('editorData'));
    }

    public function showStaffManagement()
    {
        // Mengambil semua user yang memiliki peran 'Wartawan'
        // Menggunakan relasi 'role' (pastikan model User punya relasi role)
        $staffList = \App\Models\User::whereHas('role', function($query) {
            $query->where('name', 'Wartawan');
        })->get();

        // Jika kamu tidak menggunakan relasi tapi kolom 'role_id', gunakan ini:
        // $staffList = \App\Models\User::where('role_id', 2)->get(); 

        return view('Dashboard.Editor.manajemen_staf', compact('staffList'));
    }


        public function showArchiveDetail($id)
    {
        // Mengambil data berita beserta user (wartawan) yang meloloskan
        $news = \App\Models\News::with('user')->findOrFail($id);
        
        return view('Dashboard.Editor.detail_arsip', compact('news'));
    }

    public function unpublish(News $news)
    {
        // Mengubah status kembali ke 'Ditarik' atau 'Draft' agar tidak muncul di publik
        $news->update([
            'status' => 'Ditarik',
            'published_at' => null
        ]);

        return redirect()->route('dashboard.archive')->with('success', 'Berita berhasil ditarik dari publikasi.');
    }





    // ====================================================================
    // GENERAL LOGIC
    // ====================================================================

    /**
     * Menampilkan arsip keputusan (diterbitkan/ditolak).
     */

    
    /**
     * Menampilkan jadwal publikasi (untuk Editor).
     */

    public function editStaff($id) // Pakai $id, bukan User $user
    {
        $user = \App\Models\User::findOrFail($id);
        
        // Pastikan folder 'Dashboard' dan 'Editor' huruf besarnya sama dengan folder aslimu
        // Kalau folder di VS Code kamu huruf kecil, ganti jadi 'dashboard.editor.kelola_staff'
       return view('dashboard.Editor.kelola_staff', compact('user'));
    }

    public function updateStaff(Request $request, $id)
    {
        $user = \App\Models\User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'role_id' => 'required'
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->username = $request->username;
        $user->role_id = $request->role_id;
        $user->status = $request->status;

        if ($request->filled('password')) {
            $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('dashboard.staff')->with('success', 'Data staf berhasil diperbarui!');
    }

    public function showSchedule()
    {
        return view('dashboard.editor.schedule', ['title' => 'Jadwal Publikasi']); 
    }

    /**
     * Menampilkan manajemen staf (untuk Editor/Admin).
     */

}