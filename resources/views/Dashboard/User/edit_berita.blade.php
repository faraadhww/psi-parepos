@extends('layouts.dashboard', ['title' => 'Edit Berita'])

@section('dashboard_content')

    {{-- Judul Halaman --}}
    <h1 class="text-3xl font-extrabold text-blue-800 mb-6 border-b-4 border-blue-600 pb-2 inline-block drop-shadow-md">
        Edit Berita
    </h1>

    {{-- Notifikasi Sukses/Error --}}
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-3 mb-4 rounded-md shadow-md" role="alert">
            {{ session('success') }}
        </div>
    @endif
    @if($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-3 mb-4 rounded-md shadow-md" role="alert">
            <p class="font-bold">Gagal Validasi!</p>
            @foreach ($errors->all() as $error)
                <p class="text-sm">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- FORMULIR UTAMA EDIT --}}
    {{-- Action diarahkan ke route update, menggunakan method POST tetapi di-override menjadi PATCH --}}
    <form action="{{ route('dashboard.berita.update', $news->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH') {{-- PENTING untuk operasi update --}}

        {{-- Row 1: Judul, Isi Berita, Kategori --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            
            {{-- Kolom Kiri (2/3): Judul dan Isi Berita --}}
            <div class="md:col-span-2 space-y-4">
                
                {{-- Judul Berita --}}
                <div>
                    <label for="judul" class="block text-sm font-semibold text-gray-700">Judul Berita</label>
                    <input type="text" id="judul" name="title" placeholder="Masukkan judul berita..." required 
                            value="{{ old('title', $news->title) }}" {{-- Memuat data lama --}}
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 text-base border focus:ring-blue-500 focus:border-blue-500">
                </div>

                {{-- Isi Berita (WYSIWYG Placeholder) --}}
                <div>
                    <label for="konten" class="block text-sm font-semibold text-gray-700">Isi Berita</label>
                    
                    {{-- Toolbar WYSIWYG Placeholder --}}
                    <div class="flex space-x-2 p-1.5 border-x border-t border-gray-300 bg-gray-50 rounded-t-md text-gray-500">
                        {{-- Ikon Placeholder --}}
                        <span class="text-sm font-bold cursor-pointer hover:text-gray-700">B</span> 
                        <span class="text-sm italic cursor-pointer hover:text-gray-700">I</span> 
                        <span class="text-sm underline cursor-pointer hover:text-gray-700">U</span>
                        
                        {{-- Placeholder SVG Icons --}}
                        <svg class="h-4 w-4 cursor-pointer hover:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101"></path></svg>
                        <svg class="h-4 w-4 cursor-pointer hover:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 16m-2-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2z"></path></svg>
                        <svg class="h-4 w-4 cursor-pointer hover:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16"></path></svg>
                        <svg class="h-4 w-4 cursor-pointer hover:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        <svg class="h-4 w-4 cursor-pointer hover:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h10M4 18h16"></path></svg>
                        
                        <svg class="h-4 w-4 ml-auto cursor-pointer hover:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l-4 4-4-4m4-4l-4 4m4-4l4 4m0-8V6a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h7l-4 4m4-4v4a2 2 0 002 2h4a2 2 0 002-2v-4a2 2 0 00-2-2h-4"></path></svg>
                        <svg class="h-4 w-4 cursor-pointer hover:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l4 4 4-4m-4-4l4 4m-4-4l-4 4m0-8V6a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2h-7l4 4m-4-4v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4a2 2 0 012-2h4"></path></svg>
                    </div>

                    <textarea id="konten" name="content" rows="8" placeholder="Your description..." required 
                              class="block w-full border-gray-300 shadow-sm p-2 text-base border focus:outline-none focus:ring-blue-500 focus:border-blue-500 resize-none rounded-b-md">{{ old('content', $news->content) }}</textarea>
                    
                    <p class="text-right text-xs text-gray-500 mt-1">0 / 5000 Kata</p>
                </div>
            </div>

            {{-- Kolom Kanan (1/3): Kategori --}}
            <div class="space-y-4">
                
                {{-- Kategori Dropdown --}}
                <div>
                    <label for="kategori" class="block text-sm font-semibold text-gray-700">Kategori</label>
                    <select id="kategori" name="category" required 
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 text-base border focus:ring-blue-500 focus:border-blue-500">
                    <option value="">Pilih kategori</option>
                    {{-- Value harus teks (Daerah/Nasional) sesuai validasi Controller Anda --}}
                    <option value="Daerah" @if(old('category', $news->category) == 'Daerah') selected @endif>Daerah</option>
                    <option value="Nasional" @if(old('category', $news->category) == 'Nasional') selected @endif>Nasional</option>
                </select>
                </div>
            </div>
        </div>

        {{-- Row 2: Gambar Saat Ini & Tambahkan/Ganti Gambar (REVISI STRUKTUR) --}}
        <div class="grid grid-cols-1 gap-5 border-t border-gray-200 pt-6">
            
            {{-- A. Gambar Saat Ini --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Gambar Saat Ini</label>
                <div class="flex space-x-4 overflow-x-auto pb-2">
                    
                    {{-- Placeholder/Loop Gambar Lama --}}
                    {{-- Ganti dengan loop data gambar Anda yang sebenarnya --}}
                    <div class="flex justify-center items-center flex-shrink-0 h-32 w-40 border border-gray-300 rounded-lg bg-gray-100 text-gray-500 shadow-sm">
                        <span class="text-xs text-center p-2">Gambar Lama 1</span>
                    </div>
                    <div class="flex justify-center items-center flex-shrink-0 h-32 w-40 border border-gray-300 rounded-lg bg-gray-100 text-gray-500 shadow-sm">
                        <span class="text-xs text-center p-2">Gambar Lama 2</span>
                    </div>
                    {{-- End Placeholder/Loop --}}

                    @if(empty($news->images) && empty($news->main_image_path))
                        <div class="flex justify-center items-center h-32 w-40 border border-gray-300 rounded-lg bg-gray-100 text-gray-500 shadow-sm">
                            <span class="text-xs">Tidak Ada Gambar</span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- B. Tambahkan/Ganti Gambar (Ditempatkan di bawah Gambar Saat Ini) --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Tambahkan/Ganti Gambar</label>
                <div class="mt-2 flex justify-center items-center h-40 border-2 border-gray-300 border-dashed rounded-lg p-5 bg-white relative">
                     
                    {{-- INPUT FILE SEBENARNYA --}}
                    <input type="file" id="gambar_upload" name="main_image" accept="image/*"
                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" 
                    onchange="document.getElementById('file_status_edit').textContent = '1 file dipilih: ' + this.files[0].name">
                    
                    <div class="text-center">
                        <svg class="mx-auto h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 16m-2-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2z"></path></svg>
                        <p class="text-xs text-gray-600 mt-1">
                            Drag & drop gambar atau <label for="gambar_upload" class="font-bold text-blue-600 cursor-pointer hover:text-blue-700">Pilih Gambar</label>
                        </p>
                        <p id="file_status_edit" class="text-xs text-gray-500 mt-1">Ketentuan: Maks. 5 Gambar | Maks. 5MB/Gambar | Format: JPG, PNG</p>
                    </div>
                </div>
            </div>

        </div> {{-- End Row 2 --}}


        {{-- Row 3: Tombol Submit --}}
        <div class="flex space-x-4 pt-4 border-t border-gray-200">
            {{-- Tombol Simpan Perubahan (Status tetap Draft) --}}
            <button type="submit" name="action_type" value="draft"
                    class="py-1.5 px-5 border border-transparent shadow-sm text-sm font-medium rounded-md text-gray-700 bg-gray-400 hover:bg-gray-500 transition">
                Simpan Perubahan
            </button>
            
            {{-- Tombol Kirim Berita (Status Menjadi Menunggu Review) --}}
            <button type="submit" name="action_type" value="submit"
                    class="py-1.5 px-5 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition">
                Kirim Berita
            </button>
        </div>
    </form>

@endsection