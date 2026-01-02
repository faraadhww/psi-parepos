@extends('layouts.dashboard', ['title' => 'Upload Berita']) 

@section('dashboard_content')

    {{-- Judul Halaman --}}
    <h1 class="text-3xl font-extrabold text-blue-800 mb-6 border-b-4 border-blue-600 pb-2 inline-block drop-shadow-md">
        Upload Berita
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

    {{-- FORMULIR UTAMA --}}
  <form action="{{ route('dashboard.post.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Row 1: Judul, Isi Berita, Kategori --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            
            {{-- Kolom Kiri (2/3): Judul dan Isi Berita --}}
            <div class="md:col-span-2 space-y-4">
                
                {{-- Judul Berita --}}
                <div>
                    <label for="judul" class="block text-sm font-semibold text-gray-700 after:content-['*'] after:ml-1 after:text-red-500">Judul Berita</label>
                    <input type="text" id="judul" name="title" placeholder="Masukkan judul berita..." required 
                           class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 text-base border focus:ring-blue-500 focus:border-blue-500">
                </div>

                {{-- Isi Berita (Placeholder WYSIWYG) --}}
                <div>
                    <label for="konten" class="block text-sm font-semibold text-gray-700 after:content-['*'] after:ml-1 after:text-red-500">Isi Berita</label>
                    
                    {{-- Toolbar WYSIWYG Menggunakan Ikon SVG --}}
                    <div class="flex space-x-2 p-1.5 border-x border-t border-gray-300 bg-gray-50 rounded-t-md text-gray-500">
                        
                        <span class="text-sm font-bold cursor-pointer hover:text-gray-700">B</span> 
                        <span class="text-sm italic cursor-pointer hover:text-gray-700">I</span> 
                        <span class="text-sm underline cursor-pointer hover:text-gray-700">U</span>
                        
                        {{-- Ikon SVG (Link, Image, Align, Undo/Redo) --}}
                        <svg class="h-4 w-4 cursor-pointer hover:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101"></path></svg>
                        <svg class="h-4 w-4 cursor-pointer hover:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 16m-2-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2z"></path></svg>
                        <svg class="h-4 w-4 cursor-pointer hover:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16"></path></svg>
                        <svg class="h-4 w-4 cursor-pointer hover:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                        <svg class="h-4 w-4 cursor-pointer hover:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h10M4 18h16"></path></svg>
                        
                        <svg class="h-4 w-4 ml-auto cursor-pointer hover:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l-4 4-4-4m4-4l-4 4m4-4l4 4m0-8V6a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h7l-4 4m4-4v4a2 2 0 002 2h4a2 2 0 002-2v-4a2 2 0 00-2-2h-4"></path></svg>
                        <svg class="h-4 w-4 cursor-pointer hover:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l4 4 4-4m-4-4l4 4m-4-4l-4 4m0-8V6a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2h-7l4 4m-4-4v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4a2 2 0 012-2h4"></path></svg>
                    </div>

                    <textarea id="konten" name="content" rows="8" placeholder="Your description..." required 
                              class="block w-full border-gray-300 shadow-sm p-2 text-base border focus:outline-none focus:ring-blue-500 focus:border-blue-500 resize-none"></textarea>
                    
                    <p class="text-right text-xs text-gray-500 mt-1">0 / 5000 Kata</p>
                </div>
            </div>

            {{-- Kolom Kanan (1/3): Kategori --}}
            <div class="space-y-4">
                
                {{-- Kategori Dropdown --}}
                <div>
                    <label for="kategori" class="block text-sm font-semibold text-gray-700 after:content-['*'] after:ml-1 after:text-red-500">Kategori</label>
                    <select id="kategori" name="category_id" required 
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm p-2 text-base border focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Pilih kategori</option>
                            <option value="1" {{ old('category_id') == '1' ? 'selected' : '' }}>Daerah</option>
                            <option value="2" {{ old('category_id') == '2' ? 'selected' : '' }}>Nasional</option>
                            <option value="3" {{ old('category_id') == '3' ? 'selected' : '' }}>Hukum & Kriminal</option>
                            <option value="4" {{ old('category_id') == '4' ? 'selected' : '' }}>Politik</option>
                            <option value="5" {{ old('category_id') == '5' ? 'selected' : '' }}>Ekonomi</option>
                            <option value="6" {{ old('category_id') == '6' ? 'selected' : '' }}>Olahraga</option>
                            <option value="7" {{ old('category_id') == '7' ? 'selected' : '' }}>Pendidikan</option>
                            <option value="8" {{ old('category_id') == '8' ? 'selected' : '' }}>Life Style</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Row 2: Upload Gambar --}}
        <div>
            <label class="block text-sm font-semibold text-gray-700">Upload Gambar</label>
            <div class="mt-2 flex justify-center items-center h-40 border-2 border-gray-300 border-dashed rounded-lg p-5 bg-white relative">
                 
                 {{-- INPUT FILE SEBENARNYA (Menjadikan seluruh area clickable) --}}
                <input type="file" id="gambar_upload" name="main_image" accept="image/*" 
                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" 
                onchange="document.getElementById('file_status').textContent = this.files.length + ' file dipilih'">
                
                <div class="text-center">
                    <svg class="mx-auto h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 16m-2-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2z"></path></svg>
                    <p class="text-xs text-gray-600 mt-1">
                        Drag & drop gambar atau <label for="gambar_upload" class="font-bold text-blue-600 cursor-pointer hover:text-blue-700">Pilih Gambar</label>
                    </p>
                    <p id="file_status" class="text-xs text-gray-500 mt-1">Ketentuan: Maks. 5 Gambar | Maks. 5MB/Gambar | Format: JPG, PNG</p>
                </div>
            </div>
        </div>

        {{-- Row 3: Tombol Submit --}}
        <div class="flex space-x-4 pt-4 border-t border-gray-200">
            <button type="submit" name="action_type" value="draft"
                    class="py-1.5 px-5 border border-transparent shadow-sm text-sm font-medium rounded-md text-gray-700 bg-gray-400 hover:bg-gray-500 transition">
                Simpan Draft
            </button>
            <button type="submit" name="action_type" value="submit"
                    class="py-1.5 px-5 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 transition">
                Kirim Berita
            </button>
        </div>
    </form>

@endsection