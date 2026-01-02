@extends('layouts.dashboard', ['title' => 'Draft Berita'])

@section('dashboard_content')

    <h1 class="text-4xl font-extrabold text-blue-800 mb-6 border-b-4 border-blue-600 pb-2 inline-block drop-shadow-md">
        Draft Berita
    </h1>
    
    {{-- Search Bar dan Filter --}}
    <div class="mb-6 flex items-center justify-between">
        <div class="relative flex items-center w-full max-w-sm border border-gray-300 rounded-md shadow-sm">
            <input type="text" placeholder="Search..." 
                   class="w-full p-2 pl-10 text-sm rounded-md focus:ring-blue-500 focus:border-blue-500 border-none">
            
            {{-- Search Icon SVG --}}
            <svg class="absolute left-3 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
        </div>
        
        {{-- Filter Icon SVG --}}
        <svg class="h-6 w-6 text-blue-600 cursor-pointer hover:text-blue-700 ml-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4h18M3 10h18M3 16h18M3 20h18"></path></svg>
    </div>

    {{-- Daftar Card Draft --}}
    <div class="space-y-3">
        
       @forelse ($draftBerita as $berita)
            <div class="bg-white p-3 rounded-lg shadow-sm border border-gray-200 flex items-center space-x-3 hover:shadow-md transition cursor-pointer">
                
                {{-- Placeholder Gambar --}}
                <div class="w-16 h-12 bg-gray-200 rounded-md flex items-center justify-center flex-shrink-0">
                    <svg class="h-6 w-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 16m-2-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2z"></path></svg>
                </div>
                
                {{-- Konten Draft --}}
                <div class="flex-grow min-w-0">
                    <h3 class="text-base font-semibold text-gray-900 truncate">{{ $berita->title }}</h3>
                    <p class="text-sm text-gray-600 line-clamp-2 mt-1">{{ $berita->content }}</p>
                    
                    {{-- Metadata --}}
                    <div class="flex items-center space-x-3 mt-2 text-xs text-gray-500">
                        <span>Disimpan: {{ $berita->created_at->format('d M Y, H:i WIB') }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 font-medium">{{ $berita->category }}</span>
                    </div>
                </div>

                {{-- Tombol Aksi (Edit & Delete) --}}
                <div class="flex flex-shrink-0 space-x-2">
                    {{-- Tombol Edit (Pensil) --}}
                    <a href="{{ route('dashboard.berita.edit', $berita->id) }}" class="text-indigo-600 hover:text-indigo-900">
                        Edit
                    </a>
                    
                    {{-- Tombol Delete (Tempat Sampah) --}}
                    <form action="{{ route('dashboard.berita.destroy', $berita->id) }}" method="POST" class="inline ml-3" 
                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus berita ini?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <p class="text-center text-gray-500 p-8 border rounded-lg">Belum ada draft berita yang tersimpan.</p>
        @endforelse

    </div>

@endsection