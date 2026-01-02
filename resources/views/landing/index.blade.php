@extends('layouts.app')

@section('content')

    {{-- KONDISI 1: PENCARIAN GAGAL --}}
    @if($searchPerformed && $beritaList->isEmpty())
        <div class="bg-white p-6 rounded-xl shadow-2xl mb-8">
            <h1 class="text-3xl font-extrabold text-blue-800 mb-2 border-b-4 border-blue-600 pb-1 inline-block">
                Tidak ada yang ditemukan
            </h1>
            <p class="text-lg text-gray-700 mt-4">
                Maaf, tapi tidak ada yang cocok dengan istilah pencarian Anda ("{{ $searchQuery }}"). Silakan coba lagi dengan beberapa kata kunci yang berbeda.
            </p>
        </div>
        
    @else
        
        {{-- KONDISI 2: TAMPILKAN HASIL PENCARIAN ATAU INFO VIRAL DEFAULT --}}
        
        {{-- INFO VIRAL SECTION --}}
        <section class="mb-8 bg-white p-4 rounded-xl shadow-2xl">
            <h2 class="text-xl font-bold text-gray-800 mb-4 border-b-2 border-blue-600 pb-1 inline-block">
                {{ $searchPerformed ? 'Hasil Pencarian' : 'INFO VIRAL' }}
            </h2>
            
            {{-- Grid Berita Kecil Viral --}}
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
                @forelse ($beritaList->take(5) as $berita)
                    @php
                        // Logika Path Gambar untuk item viral
                        $imageFileName = is_object($berita) ? $berita->main_image_path : $berita['main_image_path'];
                        $isStoragePath = str_contains($imageFileName, 'news_images/');
                        $imageSrc = $isStoragePath 
                                    ? asset('storage/' . $imageFileName)
                                    : asset('image/' . $imageFileName);
                    @endphp
                    <div class="rounded-lg overflow-hidden transform hover:shadow-lg transition duration-300">
                         <a href="{{ $berita->slug ? route('berita.show', $berita->slug) : '#' }}">
                            <img src="{{ $imageSrc }}" alt="{{ $berita->title }}" class="w-full h-auto object-cover">
                            <div class="p-1.5 bg-gray-50">
                                <p class="text-xs font-medium leading-tight line-clamp-3">{{ $berita->title }}</p>
                            </div>
                        </a>
                    </div>
                @empty
                    @if(!$searchPerformed)
                        <p class="col-span-5 text-center text-gray-500 p-4">Belum ada berita yang diterbitkan.</p>
                    @endif
                @endforelse
            </div>

            {{-- Hero Section --}}
            @if($beritaList->first())
                @php 
                    $hero = $beritaList->first(); 
                    $isStoragePath = str_contains($hero->main_image_path, 'news_images/');
                    $heroImageSrc = $isStoragePath 
                                    ? asset('storage/' . $hero->main_image_path)
                                    : asset('image/' . $hero->main_image_path);
                @endphp
                
                <div class="relative bg-gray-900 rounded-lg overflow-hidden shadow-2xl h-96">
                    <a href="{{ $berita->slug ? route('berita.show', $berita->slug) : '#' }}" class="absolute inset-0 block">
                        <img src="{{ $heroImageSrc }}" alt="{{ $hero->title }}" class="w-full h-full object-cover opacity-70">
                        
                        {{-- Overlay sederhana untuk membuat teks lebih mudah dibaca --}}
                        <div class="absolute inset-0 bg-black opacity-30"></div> 
                        
                        <div class="absolute bottom-0 left-0 p-6 text-white z-10">
                            <span class="bg-blue-600 text-xs font-semibold px-2 py-1 rounded-sm">{{ $hero->category }}</span>
                            <h3 class="text-3xl md:text-4xl font-extrabold mt-2 leading-tight drop-shadow-lg">
                                {{ $hero->title }}
                            </h3>
                            <p class="text-sm mt-1 opacity-90">
                                <span class="font-semibold">{{ $hero->user->name ?? 'Redaksi' }}</span> | {{ $hero->created_at->format('d F Y') }}
                            </p>
                        </div>
                    </a>
                    <button class="absolute top-1/2 right-4 transform -translate-y-1/2 bg-black bg-opacity-50 text-white p-2 rounded-full hover:bg-opacity-75 transition duration-150 z-20">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </button>
                </div>
            @endif {{-- Penutup @if($beritaList->first()) --}}
        </section>

        {{-- BERITA TERKAIT SECTION --}}
        <section class="mt-8 bg-white p-4 rounded-xl shadow-2xl">
            <h2 class="text-xl font-bold text-gray-800 mb-4 border-b-2 border-blue-600 pb-1 inline-block">BERITA TERKAIT</h2>
            
            @forelse ($beritaList->skip(1) as $berita)
                @php
                    // Logika Path Gambar untuk komponen Berita Card
                    $imageSrcForComponent = str_contains($berita->main_image_path, 'news_images/') 
                                ? 'storage/' . $berita->main_image_path
                                : 'image/' . $berita->main_image_path;
                @endphp
                @include('components.berita_card', [
                    'title' => $berita->title, 
                    'category' => $berita->category, 
                    'time' => $berita->created_at->diffForHumans(), 
                    'imageUrl' => $imageSrcForComponent, 
                    'slug' => $berita->slug
                ])
            @empty
                @if(!$searchPerformed)
                    <p class="text-center text-gray-500 p-8">Belum ada berita tambahan yang diterbitkan.</p>
                @endif
            @endforelse {{-- Penutup @forelse ($beritaList->skip(1) as $berita) --}}
        </section>
    @endif {{-- Penutup @if($searchPerformed && $beritaList->isEmpty()) --}}
    
@endsection {{-- Penutup @section('content') --}}