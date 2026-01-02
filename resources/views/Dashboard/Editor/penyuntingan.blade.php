@extends('layouts.dashboard', ['title' => 'Penyuntingan'])

@section('dashboard_content')
<div class="min-h-screen bg-white p-10">
    <h1 class="text-4xl font-bold text-[#3498db] mb-10 tracking-wide" style="font-family: 'Arial', sans-serif;">
        Detail Penyuntingan
    </h1>

    <form action="{{ route('dashboard.publish', $news->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="flex flex-col lg:flex-row gap-12">
            
            <div class="flex-1">
                <div class="mb-8">
                    <label class="block text-lg font-bold text-black mb-2">Judul Berita</label>
                    <input type="text" name="title" value="{{ $news->title }}" 
                           placeholder="Masukkan judul berita..."
                           class="w-full border border-gray-300 rounded-lg py-3 px-4 focus:outline-none focus:border-blue-400 bg-white shadow-sm">
                </div>

                <div class="mb-6">
                    <label class="block text-lg font-bold text-black mb-2">Isi Berita</label>
                    <div class="border border-gray-300 rounded-lg overflow-hidden shadow-sm">
                        <div class="bg-gray-50 border-b border-gray-300 p-2 flex items-center gap-4 text-gray-600">
                            <div class="flex gap-4 border-r pr-4 border-gray-300">
                                <button type="button" class="font-serif font-bold hover:text-black">B</button>
                                <button type="button" class="italic hover:text-black">I</button>
                                <button type="button" class="line-through hover:text-black">S</button>
                                <svg class="w-4 h-4 cursor-pointer hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.828a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                <span class="font-bold text-xs cursor-pointer hover:text-black">TT</span>
                            </div>
                            <div class="flex gap-4 border-r pr-4 border-gray-300">
                                <svg class="w-4 h-4 cursor-pointer hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path></svg>
                                <svg class="w-4 h-4 cursor-pointer hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                                <svg class="w-4 h-4 cursor-pointer hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                                <svg class="w-4 h-4 cursor-pointer hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                            </div>
                            <div class="flex-grow"></div>
                            <div class="flex gap-4">
                                <svg class="w-4 h-4 cursor-pointer hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path></svg>
                                <svg class="w-4 h-4 cursor-pointer hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 10h-10a8 8 0 00-8 8v2m18-8l-6 6m6-6l-6-6"></path></svg>
                            </div>
                        </div>
                        <textarea name="content" rows="12" 
                                  placeholder="Your description..."
                                  class="w-full p-4 focus:outline-none text-gray-500 bg-white italic resize-none">{{ $news->content }}</textarea>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-1/3">
                <div class="mb-8">
                    <label class="block text-lg font-bold text-black mb-2">Kategori</label>
                    <div class="relative">
                        <select name="category" class="w-full border border-gray-300 rounded-lg py-3 px-4 appearance-none bg-white focus:outline-none focus:border-blue-400 shadow-sm text-gray-500">
                            <option value="" disabled selected>Pilih kategori</option>
                            <option value="Daerah" {{ $news->category == 'Daerah' ? 'selected' : '' }}>Daerah</option>
                            <option value="Nasional" {{ $news->category == 'Nasional' ? 'selected' : '' }}>Nasional</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>

                <div class="mb-8">
                    <label class="block text-lg font-bold text-black mb-2">Prioritas Berita</label>
                    <div class="relative">
                        <select name="priority" class="w-full border border-gray-300 rounded-lg py-3 px-4 appearance-none bg-white focus:outline-none focus:border-blue-400 shadow-sm text-gray-500">
                            <option value="" disabled selected>Pilih Prioritas Berita</option>
                            <option value="Biasa">HEADLINE</option>
                            <option value="Penting">BERITA TERKAIT</option>
                            <option value="Urgent">BERITA UMUM</option>
                        </select>
                        <div class="absolute inset-y-0 right-0 flex items-center px-3 pointer-events-none text-gray-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-2">
            <label class="block text-lg font-bold text-black mb-4">Lampiran Gambar</label>
            <div class="flex gap-6">
                @for ($i = 0; $i < 3; $i++)
                <div class="w-48 h-48 bg-[#f3f4f6] rounded-2xl flex items-center justify-center border border-gray-200">
                    @if($i == 0 && $news->main_image_path)
                        <img src="{{ asset('storage/' . $news->main_image_path) }}" alt="Kiriman Masyarakat"  class="w-full h-full object-cover rounded-2xl">
                    @else
                        <svg class="w-20 h-20 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    @endif
                </div>
                @endfor
            </div>
        </div>

        <div class="mt-12">
            <button type="submit" class="bg-[#5cb85c] hover:bg-[#4cae4c] text-white font-bold py-3 px-8 rounded-lg text-sm tracking-wide transition-all shadow-sm">
                Terbitkan Sekarang
            </button>
        </div>
    </form>
</div>

<style>
    /* Menghilangkan panah default select di beberapa browser */
    select {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
    }
</style>
@endsection