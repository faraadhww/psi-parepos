@extends('layouts.dashboard', ['title' => 'Daftar Berita'])

@section('dashboard_content')

    <h1 class="text-4xl font-extrabold text-blue-800 mb-6 border-b-4 border-blue-600 pb-2 inline-block drop-shadow-md">
        Daftar Berita
    </h1>
    
    {{-- Search Bar dan Filter --}}
    <div class="mb-6 flex items-center justify-between">
        <div class="relative flex items-center w-full max-w-sm border border-gray-300 rounded-md shadow-sm">
            <input type="text" placeholder="Search berita..." 
                   class="w-full p-2 pl-10 text-sm rounded-md focus:ring-blue-500 focus:border-blue-500 border-none">
            
            {{-- Search Icon SVG --}}
            <svg class="absolute left-3 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </div>
        
        {{-- Filter Icon SVG --}}
        <svg class="h-6 w-6 text-blue-600 cursor-pointer hover:text-blue-700 ml-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h18M3 10h18M3 16h18M3 20h18"></path></svg>
    </div>

    {{-- Daftar Card Berita --}}
    <div class="space-y-3">
        
        {{-- Loop untuk menampilkan data ACTUAL dari database --}}
        @forelse ($daftarBerita as $berita)
            @php
                // Logic untuk menentukan warna status
                $color = match($berita->status) {
                    'Menunggu Review' => 'bg-red-100 text-red-700',
                    'Sedang Ditinjau' => 'bg-yellow-100 text-yellow-700',
                    'Diterbitkan' => 'bg-green-100 text-green-700',
                    default => 'bg-gray-100 text-gray-700', // Ditolak/Draft
                };
            @endphp
            
            <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-200 flex items-center space-x-3 hover:shadow-md transition cursor-pointer">
                
                {{-- Placeholder Gambar / Gambar Aktual --}}
                <div class="w-16 h-12 bg-gray-200 rounded-md flex items-center justify-center flex-shrink-0">
                    @if(isset($berita->main_image_path) && $berita->main_image_path)
                        {{-- Memuat gambar actual --}}
                        <img src="{{ asset('storage/' . $berita->main_image_path) }}" alt="Gambar Berita" class="w-full h-full object-cover rounded-md">
                    @else
                        <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 16m-2-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2z"></path></svg>
                    @endif
                </div>
                
                {{-- Konten Berita --}}
                <div class="flex-grow min-w-0">
                    <h3 class="text-base font-semibold text-gray-900 truncate">{{ $berita->title }}</h3>
                    <div class="flex items-center space-x-3 mt-1 text-xs text-gray-500">
                        {{-- Menggunakan created_at dan formatting --}}
                        <span>Dikirim: {{ $berita->created_at->format('d M Y | H:i') }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 font-medium">{{ $berita->category }}</span>
                    </div>
                </div>

                {{-- Status di Kanan --}}
                <div class="flex-shrink-0">
                    <span class="inline-block px-3 py-1 text-xs rounded-full font-bold uppercase {{ $color }} whitespace-nowrap">
                        {{ $berita->status }}
                    </span>
                </div>
            </div>
        @empty
            <p class="text-center text-gray-500 p-8 border rounded-lg">Belum ada berita yang Anda unggah.</p>
        @endforelse

    </div>

@endsection